<?php

namespace App\Services\GoodsReceiveds;

use App\Models\Asset;
use App\Models\BillExpense;
use App\Models\Dispatch;
use App\Models\DispatchItem;
use App\Models\GoodsReceived;
use App\Models\GoodsReceivedItemReversal;
use App\Models\Inventory;
use App\Models\Tyre;
use App\Services\Accounting\LedgerResyncService;
use App\Services\Dispatches\DispatchLineReversalService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Reverse some items of an approved GRV (wrong goods going back to the supplier),
 * leaving the rest received.
 *
 * Items already issued come back first: only the approved dispatch LINES that hold
 * these exact items are reversed (DispatchLineReversalService), never whole dispatches.
 * Then each item leaves stock (balance 0, status 0), its line comes off the GRV
 * supplier bill and the bill is reposted (old journal reversed, new one posted:
 * DR Spares Inventory / CR Accounts Payable for what is left).
 *
 * Selecting every remaining item is a whole-GRV reversal (GoodsReceivedReversalService).
 */
class GoodsReceivedItemReversalService
{
    private const EPSILON = 0.0001;

    /** dispatch_items column => [stock table, model] */
    public const TYPES = [
        'inventory_id' => ['inventories', Inventory::class],
        'tyre_id' => ['tyres', Tyre::class],
        'asset_id' => ['assets', Asset::class],
    ];

    public function __construct(
        private GoodsReceivedReversalService $grvReversal,
        private DispatchLineReversalService $lineReversal,
        private LedgerResyncService $resync,
    ) {
    }

    /**
     * What reversing the selection involves, per item. $selection is
     * ["inventory_id:12" => ['qty' => 8, 'lines' => [dispatch_item ids]]]; qty null = the
     * whole item, lines null = every dispatch line holding it. A plain list of keys
     * means whole items with all their lines.
     *
     * @return array<string, array> label, received, qty, full, in_stock, reserved, returns,
     *                              available, lines[{id,dispatch,qty,date,ticked}], blockers, warnings
     */
    public function preview(GoodsReceived $grv, array $selection): array
    {
        $selection = $this->normalise($selection);
        $out = [];

        foreach ($this->resolve($grv, array_keys($selection)) as $key => [$column, $model]) {
            $received = $this->received($column, $model);
            $qty = $selection[$key]['qty'] === null ? $received : round((float) $selection[$key]['qty'], 4);
            $lines = $this->dispatchLines($column, $model);
            $tickedIds = $selection[$key]['lines'] === null
                ? $lines->pluck('id')->all()
                : array_values(array_intersect($lines->pluck('id')->all(), array_map('intval', $selection[$key]['lines'])));
            $full = $qty >= $received - self::EPSILON;

            $inStock = (float) $model->balance;
            $reserved = $column === 'tyre_id' ? 0.0 : (float) $model->reserved_qty;
            $returns = $this->returnsToBatch($column, $model, $lines->whereIn('id', $tickedIds));
            $available = round($inStock - $reserved + $returns, 4);

            $blockers = [];
            $warnings = [];
            if ($qty <= self::EPSILON) {
                $blockers[] = 'Enter a quantity above 0.';
            } elseif ($qty > $received + self::EPSILON) {
                $blockers[] = 'Only ' . $this->fmt($received) . ' is left on this GRV line.';
            } elseif ($full && ($strict = $this->blockers($column, $model, $tickedIds))) {
                $blockers = $strict;
            } elseif ($available < $qty - self::EPSILON) {
                $blockers[] = 'Reversing ' . $this->fmt($qty) . ' needs that much back in stores. The ticked dispatch lines bring back '
                    . $this->fmt($returns) . ', with ' . $this->fmt($inStock) . ' already in stock'
                    . ($reserved > 0 ? ' (' . $this->fmt($reserved) . ' held by pending dispatches)' : '')
                    . '. Tick more dispatch lines or lower the quantity.';
            } elseif ($returns > self::EPSILON && $available - $qty > self::EPSILON) {
                $warnings[] = $this->fmt($available - $qty) . ' of what the ticked lines bring back stays in stores. '
                    . 'Untick lines whose goods are staying on the trucks.';
            }

            $out[$key] = [
                'label' => $this->grvReversal->label($model),
                'received' => $received,
                'qty' => $qty,
                'full' => $full,
                'in_stock' => $inStock,
                'reserved' => $reserved,
                'returns' => $returns,
                'available' => $available,
                'lines' => $lines->map(fn ($line) => [
                    'id' => $line->id,
                    'dispatch' => $line->dispatch->dispatch_number ?: '#' . $line->dispatch_id,
                    'qty' => (float) $line->qty,
                    'date' => $line->dispatch->date,
                    'reg' => $this->registration($line->dispatch),
                    'ticked' => in_array($line->id, $tickedIds, true),
                ])->values()->all(),
                'ticked_ids' => $tickedIds,
                'blockers' => $blockers,
                'warnings' => $warnings,
            ];
        }

        return $out;
    }

    public function reverse(GoodsReceived $grv, array $selection, string $comments, int $userId): GoodsReceived
    {
        return DB::transaction(function () use ($grv, $selection, $comments, $userId) {
            $grv = GoodsReceived::lockForUpdate()->find($grv->id);

            if (!$grv || $grv->authorization !== 'approved' || $grv->reversed_at) {
                throw ValidationException::withMessages(['goods_received' => 'Only approved GRVs that are not reversed can have items reversed.']);
            }

            $selection = $this->normalise($selection);
            $items = $this->resolve($grv, array_keys($selection));
            if (!$items) {
                throw ValidationException::withMessages(['goods_received' => 'Select at least one item to reverse.']);
            }

            $plan = $this->preview($grv, $selection);
            $blockers = [];
            foreach ($plan as $p) {
                foreach ($p['blockers'] as $b) {
                    $blockers[] = "{$p['label']}: {$b}";
                }
            }
            if ($blockers) {
                throw ValidationException::withMessages(['goods_received' => $blockers]);
            }

            $reason = "GRV {$grv->goods_received_number} item reversal: {$comments}";

            // 1. Bring the wrong goods back: only the ticked lines, grouped per dispatch.
            $byDispatch = [];
            foreach ($plan as $p) {
                foreach ($p['ticked_ids'] as $lineId) {
                    $byDispatch[DispatchItem::whereKey($lineId)->value('dispatch_id')][] = $lineId;
                }
            }
            foreach ($byDispatch as $dispatchId => $lineIds) {
                $this->lineReversal->reverseLines(Dispatch::find($dispatchId), $lineIds, $reason, $userId);
            }

            // 2. Every remaining item, in full: that is a whole-GRV reversal (bill deleted, GRV rejected).
            $allFull = collect($plan)->every(fn ($p) => $p['full']);
            if ($allFull && count($items) === count($this->grvReversal->items($grv))) {
                return $this->grvReversal->reverse($grv, $comments, $userId);
            }

            // 3. The reversed quantity leaves stock and the GRV line.
            $removed = 0.0;
            foreach ($items as $key => [$column, $model]) {
                $p = $plan[$key];
                $model = $model->newQuery()->lockForUpdate()->find($model->id);
                $received = $this->received($column, $model);
                $qty = min($p['qty'], $received);
                $subtotal = is_numeric($model->subtotal ?? null) ? (float) $model->subtotal : 0;
                $full = $qty >= $received - self::EPSILON;

                $free = (float) $model->balance - ($column === 'tyre_id' ? 0 : (float) $model->reserved_qty);
                if ($free < $qty - self::EPSILON) {
                    throw ValidationException::withMessages(['goods_received' => "{$p['label']} has only " . $this->fmt($free)
                        . ' free in stores after its dispatch lines were reversed, ' . $this->fmt($qty) . ' needed.'
                        . $this->grvReversal->otherUsage($column, $model->id)]);
                }

                if ($full) {
                    $amount = $subtotal;
                    $model->status = 0;
                    $model->balance = 0;
                } else {
                    // Price the reversed part at the line's own unit value.
                    $amount = $received > 0 ? round($subtotal * $qty / $received, 2) : 0;
                    $weight = ($column === 'inventory_id' && is_numeric($model->weight ?? null) && (float) $model->weight > 0) ? (float) $model->weight : 1;
                    $model->balance = round((float) $model->balance - $qty, 4);
                    $model->qty = round(($received - $qty) / $weight, 4);
                    $model->subtotal = round($subtotal - $amount, 2);
                    // The line's total (and tax) shrink with the quantity left on it.
                    $keep = $received > 0 ? ($received - $qty) / $received : 0;
                    foreach (['total', 'tax_amount'] as $col) {
                        if (is_numeric($model->getAttribute($col))) {
                            $model->setAttribute($col, round((float) $model->getAttribute($col) * $keep, 2));
                        }
                    }
                    if ($model->balance <= self::EPSILON) {
                        $model->balance = 0;
                        $model->status = 0;
                    }
                }
                $model->save();
                $removed += $amount;

                GoodsReceivedItemReversal::create([
                    'goods_received_id' => $grv->id,
                    'item_type' => self::TYPES[$column][0],
                    'item_id' => $model->id,
                    'qty' => $qty,
                    'amount' => $amount,
                    'full' => $full,
                    'user_id' => $userId,
                    'comments' => $comments,
                ]);

                // 4. Its value comes off the supplier bill line.
                if ($bill = $this->grvReversal->bill($grv)) {
                    foreach (BillExpense::where('bill_id', $bill->id)->where($column, $model->id)->get() as $expense) {
                        if ($full) {
                            $expense->delete();
                            continue;
                        }
                        $left = round((float) $expense->subtotal - $amount, 2);
                        $expense->amount = $left;
                        $expense->subtotal = $left;
                        $expense->save();
                        break;
                    }
                }
            }

            if ($bill = $this->grvReversal->bill($grv)) {
                $balance = round((float) $bill->balance - $removed, 2);
                if ($balance < -0.009) {
                    throw ValidationException::withMessages(['goods_received' => "Supplier bill {$bill->bill_number} has more paid on it than the items left on the GRV are worth. "
                        . 'Reverse or reduce the payment first.']);
                }
                $total = round((float) $bill->total - $removed, 2);
                $bill->total = $total;
                $bill->subtotal = $total;
                $bill->balance = max(0, $balance);
                $bill->save();

                $this->resync->resyncBill($bill->fresh(), $reason, true);
            }

            return $grv->fresh();
        });
    }

    /**
     * Why the WHOLE item can't be reversed even after the ticked dispatch lines are,
     * empty when it can. (A partial quantity only needs enough free stock.)
     *
     * @param int[]|null $tickedIds lines that will be reversed; null = all of them
     */
    public function blockers(string $column, $model, ?array $tickedIds = null): array
    {
        $tickedIds = $tickedIds ?? $this->dispatchLines($column, $model)->pluck('id')->all();
        $reasons = [];
        [$table] = self::TYPES[$column];

        // Pending dispatches hold the item but have not issued it.
        $pending = DispatchItem::where($column, $model->id)->whereNull('reversed_at')
            ->whereHas('dispatch', fn ($d) => $d->where('authorization', 'pending'))
            ->with('dispatch')->get();
        foreach ($pending as $line) {
            $reasons[] = "It is on pending dispatch {$line->dispatch->dispatch_number}. Reject that dispatch or remove the line first.";
        }

        // Stock this item lent to another batch's dispatch line (shortfall cover).
        if ($column !== 'tyre_id' && \Illuminate\Support\Facades\Schema::hasTable('stock_shortfall_allocations')) {
            $lent = DB::table('stock_shortfall_allocations as s')
                ->join('dispatch_items as di', 'di.id', '=', 's.dispatch_item_id')
                ->join('dispatches as d', 'd.id', '=', 'di.dispatch_id')
                ->where('s.item_type', $table)->where('s.donor_id', $model->id)
                ->whereNull('di.deleted_at')->whereNull('di.reversed_at')
                ->whereNull('d.deleted_at')->whereNull('d.reversed_at')->where('d.authorization', 'approved')
                ->get(['d.dispatch_number', 's.qty']);
            foreach ($lent as $row) {
                $reasons[] = 'Dispatch ' . $row->dispatch_number . ' took ' . (float) $row->qty
                    . ' of it to cover a shortfall on another batch. Reverse that dispatch line first.';
            }
        }

        // Used outside dispatches (transfers, sales, issues, assignments ...). Job card rows
        // created by the dispatch lines being reversed don't count: reversing removes them.
        // Lines left unticked are still issued, so the whole item can't come back.
        $unticked = $this->dispatchLines($column, $model)->whereNotIn('id', $tickedIds);
        if ($unticked->isNotEmpty()) {
            $reasons[] = 'Dispatch ' . $unticked->map(fn ($l) => $l->dispatch->dispatch_number)->implode(', ')
                . ' still holds some of it. Tick those lines, or lower the quantity to reverse.';
        }

        $other = $this->grvReversal->otherUsage($column, $model->id, $tickedIds);
        if ($other) {
            $reasons[] = 'It has been used outside dispatches.' . $other;
        }

        // A tyre fitted after its dispatch must come off first.
        if ($column === 'tyre_id' && ($active = \App\Models\TyreAssignment::activeForTyre($model->id))) {
            $fittedByLine = $this->dispatchLines($column, $model)->whereIn('id', $tickedIds)->contains(
                fn ($line) => \App\Models\Movement::where('dispatch_item_id', $line->id)->where('tyre_assignment_id', $active->id)->exists()
            );
            if (!$fittedByLine) {
                $reasons[] = 'It is fitted to ' . $active->locationLabel() . '. Unassign it first.';
            }
        }

        return $reasons;
    }

    /** Approved, still-issued dispatch lines holding this exact item. */
    public function dispatchLines(string $column, $model)
    {
        return DispatchItem::with(['dispatch.horse', 'dispatch.vehicle', 'dispatch.trailer'])
            ->where($column, $model->id)
            ->active()
            ->whereHas('dispatch', fn ($d) => $d->where('authorization', 'approved')->whereNull('reversed_at'))
            ->when($column !== 'tyre_id', fn ($q) => $q
                // Old lines can carry the id of an unrelated, later batch: never from here.
                ->where(fn ($w) => $w->whereNull('product_id')->orWhere('product_id', $model->product_id))
                ->where('created_at', '>=', $model->created_at))
            ->orderBy('id')
            ->get();
    }

    /** Reg# of the horse / vehicle / trailer the dispatch went to, e.g. "AEU 8909 / ATX 1234". */
    private function registration(Dispatch $dispatch): string
    {
        return collect([$dispatch->horse, $dispatch->vehicle, $dispatch->trailer])
            ->filter()
            ->map(fn ($unit) => $unit->registration_number ?: $unit->fleet_number)
            ->filter()
            ->implode(' / ');
    }

    /** What reversing these lines puts back on this item's own batch (shortfalls go back to their donors). */
    private function returnsToBatch(string $column, $model, $lines): float
    {
        $total = 0.0;
        foreach ($lines as $line) {
            $qty = (float) $line->qty;
            if ($column !== 'tyre_id' && \Illuminate\Support\Facades\Schema::hasTable('stock_shortfall_allocations')) {
                $qty -= (float) DB::table('stock_shortfall_allocations')->where('dispatch_item_id', $line->id)->sum('qty');
            }
            $total += max(0, $qty);
        }

        return round($total, 4);
    }

    /** List of keys, or key => [qty, lines]: always key => ['qty' => ?float, 'lines' => ?int[]]. */
    private function normalise(array $selection): array
    {
        $out = [];
        foreach ($selection as $key => $value) {
            if (is_int($key)) {
                $out[(string) $value] = ['qty' => null, 'lines' => null];
                continue;
            }
            $qty = $value['qty'] ?? null;
            $out[$key] = [
                'qty' => ($qty === null || $qty === '') ? null : (float) $qty,
                'lines' => isset($value['lines']) && is_array($value['lines']) ? $value['lines'] : null,
            ];
        }

        return $out;
    }

    private function fmt(float $n): string
    {
        return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    }

    /** "inventory_id:12" keys => [column, model], only items of this GRV not already reversed. */
    private function resolve(GoodsReceived $grv, array $keys): array
    {
        $open = collect($this->grvReversal->items($grv))
            ->keyBy(fn ($pair) => $pair[0] . ':' . $pair[1]->id);

        return $open->only(array_values($keys))->all();
    }

    private function received(string $column, $model): float
    {
        if ($column === 'tyre_id') {
            return 1;
        }
        $qty = is_numeric($model->qty ?? null) ? (float) $model->qty : 1;
        if ($column === 'inventory_id' && is_numeric($model->weight ?? null) && (float) $model->weight > 0) {
            $qty *= (float) $model->weight;
        }

        return $qty;
    }
}
