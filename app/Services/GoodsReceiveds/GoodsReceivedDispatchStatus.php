<?php

namespace App\Services\GoodsReceiveds;

use App\Models\DispatchItem;
use App\Models\GoodsReceived;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Read-only view of where each item received on a GRV went: the dispatches that
 * issued it (pending, approved, reversed or rejected), how much is still in stock,
 * and the dispatches on other batches whose shortfall was taken from this one
 * (StockShortfallAllocator).
 */
class GoodsReceivedDispatchStatus
{
    /** column on dispatch_items => [relation on GRV, stock table, number column, label] */
    protected const TYPES = [
        'inventory_id' => ['inventories', 'inventories', 'inventory_number', 'Inventory'],
        'tyre_id'      => ['tyres', 'tyres', 'tyre_number', 'Tyre'],
        'asset_id'     => ['assets', 'assets', 'asset_number', 'Asset'],
    ];

    public function forGoodsReceived(GoodsReceived $grv): Collection
    {
        $rows = collect();
        $hasShortfalls = Schema::hasTable('stock_shortfall_allocations');

        foreach (self::TYPES as $column => [$relation, $table, $numberColumn, $label]) {
            $items = $grv->{$relation}()->withTrashed()->with('product')->get();
            if ($items->isEmpty()) {
                continue;
            }
            $ids = $items->pluck('id');

            $lines = DispatchItem::with(['dispatch.horse', 'dispatch.vehicle', 'dispatch.trailer', 'dispatch.employee'])
                ->whereIn($column, $ids)
                ->whereHas('dispatch')
                ->get()
                ->groupBy($column);

            // Stock this batch gave to (donated) or took from (short) other batches.
            $donated = collect();
            $shortOnOwnLines = collect();
            if ($hasShortfalls && $table !== 'tyres') {
                $donated = DB::table('stock_shortfall_allocations')
                    ->where('item_type', $table)
                    ->whereIn('donor_id', $ids)
                    ->get()
                    ->groupBy('donor_id');
                $shortOnOwnLines = DB::table('stock_shortfall_allocations')
                    ->where('item_type', $table)
                    ->whereIn('item_id', $ids)
                    ->get()
                    ->groupBy('dispatch_item_id')
                    ->map(fn ($g) => (float) $g->sum('qty'));
            }
            $donorLines = $donated->isEmpty() ? collect() : DispatchItem::with(['dispatch.horse', 'dispatch.vehicle', 'dispatch.trailer', 'dispatch.employee', 'inventory', 'asset'])
                ->whereIn('id', $donated->flatten()->pluck('dispatch_item_id')->filter()->unique())
                ->whereHas('dispatch')
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $received = $this->received($column, $item);

                // Some old lines carry the id of an unrelated, later batch (another product,
                // or created before this batch existed): those never came from here.
                $dispatches = collect($lines->get($item->id, []))->reject(function ($line) use ($item, $column) {
                    if ($column === 'tyre_id') {
                        return false;
                    }
                    return ($line->product_id && $item->product_id && (int) $line->product_id !== (int) $item->product_id)
                        || ($line->created_at && $item->created_at && $line->created_at->lt($item->created_at));
                })->map(function ($line) use ($shortOnOwnLines) {
                    $fromOthers = (float) ($shortOnOwnLines[$line->id] ?? 0);
                    return $this->line($line, max($this->lineQty($line) - $fromOthers, 0), $fromOthers > 0
                        ? 'Batch was short: ' . $this->qty($fromOthers) . ' covered by other batches'
                        : null);
                });

                foreach ($donated->get($item->id, []) as $take) {
                    $line = $donorLines->get($take->dispatch_item_id);
                    if ($line) {
                        $dispatches->push($this->line($line, (float) $take->qty,
                            'Covered a shortfall on ' . ($line->stock_number ?: 'another batch')));
                    }
                }

                $dispatches = $dispatches->sortBy('date')->values();
                $live = fn ($status) => $dispatches->where('status', $status)->sum('qty');

                $rows->push([
                    'type' => $label,
                    'number' => $item->{$numberColumn},
                    'product' => trim(optional(optional($item->product)->brand)->name . ' ' . optional($item->product)->name),
                    'unit' => optional($item->product)->unit_of_measure,
                    'serial' => $item->serial_number ?? null,
                    'deleted' => method_exists($item, 'trashed') && $item->trashed(),
                    'reversed' => \App\Models\GoodsReceivedItemReversal::isReversed($table, $item->id),
                    'reversed_qty' => \App\Models\GoodsReceivedItemReversal::reversedQty($table, $item->id),
                    'qty' => $item->qty ?? 1,
                    'received' => $received,
                    'dispatched' => $live('approved'),
                    'pending' => $live('pending'),
                    'remaining' => is_numeric($item->balance ?? null) ? (float) $item->balance : null,
                    'dispatches' => $dispatches,
                ]);
            }
        }

        return $rows;
    }

    /** One-word state for the list cell badge. */
    public static function state(array $row): string
    {
        if ($row['dispatched'] <= 0 && $row['pending'] <= 0) {
            return 'none';
        }
        if ($row['remaining'] !== null && $row['remaining'] <= 0.0001) {
            return 'full';
        }
        return 'part';
    }

    protected function received(string $column, $item): float
    {
        $qty = is_numeric($item->qty ?? null) ? (float) $item->qty : 1;
        if ($column === 'inventory_id' && is_numeric($item->weight ?? null) && (float) $item->weight > 0) {
            $qty *= (float) $item->weight;
        }
        return $column === 'tyre_id' ? 1 : $qty;
    }

    /** Older dispatch lines (2025) kept the issued amount in weight and left qty empty. */
    protected function lineQty(DispatchItem $line): float
    {
        if (is_numeric($line->qty)) {
            return (float) $line->qty;
        }
        return is_numeric($line->weight) ? (float) $line->weight : 0;
    }

    protected function line(DispatchItem $line, float $qty, ?string $note): array
    {
        $d = $line->dispatch;
        $status = ($d->reversed_at || $line->reversed_at) ? 'reversed' : ($d->authorization ?: 'pending');

        $issuedTo = collect([
            optional($d->horse)->registration_number ? 'Horse ' . $d->horse->registration_number : null,
            optional($d->vehicle)->registration_number ? 'Vehicle ' . $d->vehicle->registration_number : null,
            optional($d->trailer)->registration_number ? 'Trailer ' . $d->trailer->registration_number : null,
            $d->employee ? trim($d->employee->name . ' ' . $d->employee->surname) : null,
        ])->filter()->implode(', ');

        return [
            'id' => $d->id,
            'number' => $d->dispatch_number ?: '#' . $d->id,
            'date' => $d->date,
            'status' => $status,
            'qty' => $qty,
            'issued_to' => $issuedTo ?: ($d->department ? ucfirst($d->department) : ''),
            'note' => $note,
        ];
    }

    protected function qty(float $qty): string
    {
        return rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.');
    }
}
