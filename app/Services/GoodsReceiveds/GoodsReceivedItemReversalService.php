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
     * What reversing each selected item involves. $keys are "inventory_id:12" style.
     *
     * @return array<string, array{label:string, lines:array, blockers:array}>
     */
    public function preview(GoodsReceived $grv, array $keys): array
    {
        $out = [];
        foreach ($this->resolve($grv, $keys) as $key => [$column, $model]) {
            $out[$key] = [
                'label' => $this->grvReversal->label($model),
                'lines' => $this->dispatchLines($column, $model)->map(fn ($line) => [
                    'id' => $line->id,
                    'dispatch' => $line->dispatch->dispatch_number ?: '#' . $line->dispatch_id,
                    'qty' => (float) $line->qty,
                    'date' => $line->dispatch->date,
                ])->values()->all(),
                'blockers' => $this->blockers($column, $model),
            ];
        }

        return $out;
    }

    public function reverse(GoodsReceived $grv, array $keys, string $comments, int $userId): GoodsReceived
    {
        return DB::transaction(function () use ($grv, $keys, $comments, $userId) {
            $grv = GoodsReceived::lockForUpdate()->find($grv->id);

            if (!$grv || $grv->authorization !== 'approved' || $grv->reversed_at) {
                throw ValidationException::withMessages(['goods_received' => 'Only approved GRVs that are not reversed can have items reversed.']);
            }

            $items = $this->resolve($grv, $keys);
            if (!$items) {
                throw ValidationException::withMessages(['goods_received' => 'Select at least one item to reverse.']);
            }

            $blockers = [];
            foreach ($items as [$column, $model]) {
                foreach ($this->blockers($column, $model) as $reason) {
                    $blockers[] = $this->grvReversal->label($model) . ': ' . $reason;
                }
            }
            if ($blockers) {
                throw ValidationException::withMessages(['goods_received' => $blockers]);
            }

            $reason = "GRV {$grv->goods_received_number} item reversal: {$comments}";

            // 1. Bring the issued stock back: just these items' lines, grouped per dispatch.
            $byDispatch = [];
            foreach ($items as [$column, $model]) {
                foreach ($this->dispatchLines($column, $model) as $line) {
                    $byDispatch[$line->dispatch_id][] = $line->id;
                }
            }
            foreach ($byDispatch as $dispatchId => $lineIds) {
                $this->lineReversal->reverseLines(Dispatch::find($dispatchId), $lineIds, $reason, $userId);
            }

            // 2. Every remaining item selected: that is a whole-GRV reversal (bill deleted, GRV rejected).
            if (count($items) === count($this->grvReversal->items($grv))) {
                return $this->grvReversal->reverse($grv, $comments, $userId);
            }

            // 3. The items leave stock.
            $removed = 0.0;
            foreach ($items as [$column, $model]) {
                $model = $model->newQuery()->lockForUpdate()->find($model->id);
                $received = $this->received($column, $model);

                if ($column !== 'tyre_id' && (float) $model->balance < $received - self::EPSILON) {
                    throw ValidationException::withMessages(['goods_received' => $this->grvReversal->label($model)
                        . ' has only ' . (float) $model->balance . " of {$received} in stock after its dispatch lines were reversed."
                        . $this->grvReversal->otherUsage($column, $model->id)]);
                }

                $amount = is_numeric($model->subtotal ?? null) ? (float) $model->subtotal : 0;
                $removed += $amount;

                $model->status = 0;
                $model->balance = 0;
                $model->save();

                GoodsReceivedItemReversal::create([
                    'goods_received_id' => $grv->id,
                    'item_type' => self::TYPES[$column][0],
                    'item_id' => $model->id,
                    'qty' => $received,
                    'amount' => $amount,
                    'user_id' => $userId,
                    'comments' => $comments,
                ]);

                // 4. Its line comes off the supplier bill.
                if ($bill = $this->grvReversal->bill($grv)) {
                    BillExpense::where('bill_id', $bill->id)->where($column, $model->id)->get()->each(fn ($e) => $e->delete());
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
     * Why this item can't be reversed even after its approved dispatch lines are,
     * empty when it can.
     */
    public function blockers(string $column, $model): array
    {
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
        $other = $this->grvReversal->otherUsage($column, $model->id, $this->dispatchLines($column, $model)->pluck('id')->all());
        if ($other) {
            $reasons[] = 'It has been used outside dispatches.' . $other;
        }

        // A tyre fitted after its dispatch must come off first.
        if ($column === 'tyre_id' && ($active = \App\Models\TyreAssignment::activeForTyre($model->id))) {
            $fittedByLine = $this->dispatchLines($column, $model)->contains(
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
        return DispatchItem::with('dispatch')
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
