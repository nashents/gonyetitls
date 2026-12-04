<?php

namespace App\Services\Dispatches;

use App\Models\Asset;
use App\Models\Bill;
use App\Models\Dispatch;
use App\Models\DispatchItem;
use App\Models\Inventory;
use App\Models\TicketExpense;
use App\Models\Tyre;
use App\Models\TyreAssignment;
use App\Services\Accounting\InventoryJournalService;
use App\Services\Accounting\LedgerResyncService;
use App\Services\Inventory\StockShortfallAllocator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Line-level dispatch corrections, on top of the whole-dispatch reversal
 * (DispatchReversalService):
 *
 *  - reverseLines():       take back some lines of an approved dispatch. Their stock goes
 *                          back, the dispatch bill loses those lines and is reposted
 *                          (old journal reversed, new one posted). The dispatch stays approved.
 *  - cancelReversal():     undo a whole-dispatch reversal: re-issue its lines exactly as
 *                          approval did (stock out, ticket rows, tyre fitment, new bill + journal).
 *  - cancelLineReversal(): re-issue lines that were reversed on their own.
 *
 * Re-issuing is refused when the stock that came back has since gone elsewhere.
 */
class DispatchLineReversalService
{
    private const EPSILON = 0.0001;

    public function __construct(
        private DispatchReversalService $reversal,
        private DispatchAuthorizationService $authorization,
        private LedgerResyncService $resync,
    ) {
    }

    /** @param int[] $lineIds */
    public function reverseLines(Dispatch $dispatch, array $lineIds, string $reason, int $userId): Dispatch
    {
        return DB::transaction(function () use ($dispatch, $lineIds, $reason, $userId) {
            $dispatch = $this->lock($dispatch);

            if ($dispatch->authorization !== 'approved' || $dispatch->reversed_at) {
                throw ValidationException::withMessages(['dispatch' => "Only approved dispatches that are not reversed can have lines reversed."]);
            }

            $active = $dispatch->dispatch_items()->active()->get();
            $lines = $active->whereIn('id', array_map('intval', $lineIds))->values();

            if ($lines->isEmpty()) {
                throw ValidationException::withMessages(['dispatch' => 'Select at least one line that is still issued.']);
            }

            // Every remaining line: that is a whole-dispatch reversal.
            if ($lines->count() === $active->count()) {
                return $this->reversal->reverse($dispatch, $reason, $userId);
            }

            foreach ($lines as $line) {
                if ($problem = $this->reversal->tyreFittedElsewhere($line)) {
                    throw ValidationException::withMessages(['dispatch' => $problem]);
                }
            }

            foreach ($lines as $line) {
                $this->reversal->takeBackLine($line);
                $this->deleteTicketExpense($dispatch, $line);

                $line->reversed_at = now();
                $line->reversed_by_id = $userId;
                $line->reversal_comments = $reason;
                $line->save();
            }

            $this->syncTotal($dispatch);
            $this->syncBill($dispatch, $userId, "Dispatch {$dispatch->dispatch_number}: lines reversed - {$reason}");

            return $dispatch->fresh();
        });
    }

    /** Undo a whole-dispatch reversal. */
    public function cancelReversal(Dispatch $dispatch, ?string $comments, int $userId): Dispatch
    {
        return DB::transaction(function () use ($dispatch, $comments, $userId) {
            $dispatch = $this->lock($dispatch);

            if (!$dispatch->reversed_at) {
                throw ValidationException::withMessages(['dispatch' => 'This dispatch has not been reversed.']);
            }

            // Lines the whole reversal took back; lines reversed on their own before it stay reversed.
            $lines = $dispatch->dispatch_items()->whereNull('reversed_at')->where('status', 'returned')->get();

            $this->assertCanReissue($dispatch, $lines);

            $dispatch->authorization = 'approved';
            $dispatch->reversed_at = null;
            $dispatch->reversed_by_id = null;
            $dispatch->reversal_cancelled_at = now();
            $dispatch->reversal_cancelled_by_id = $userId;
            $dispatch->reversal_cancel_comments = trim(($comments ?? '') . ($dispatch->reversal_comments ? " (was reversed: {$dispatch->reversal_comments})" : ''));
            $dispatch->reversal_comments = null;
            $dispatch->save();

            $this->reissue($dispatch, $lines, $userId);

            return $dispatch->fresh();
        });
    }

    /** @param int[] $lineIds  lines reversed on their own, on a dispatch that is still approved */
    public function cancelLineReversal(Dispatch $dispatch, array $lineIds, int $userId): Dispatch
    {
        return DB::transaction(function () use ($dispatch, $lineIds, $userId) {
            $dispatch = $this->lock($dispatch);

            if ($dispatch->authorization !== 'approved' || $dispatch->reversed_at) {
                throw ValidationException::withMessages(['dispatch' => 'Cancel the reversal of the whole dispatch first.']);
            }

            $lines = $dispatch->dispatch_items()->whereNotNull('reversed_at')
                ->whereIn('id', array_map('intval', $lineIds))->get();

            if ($lines->isEmpty()) {
                throw ValidationException::withMessages(['dispatch' => 'Select at least one reversed line.']);
            }

            $this->assertCanReissue($dispatch, $lines);

            $this->reissue($dispatch, $lines, $userId);

            return $dispatch->fresh();
        });
    }

    /**
     * Why these lines can't be issued again, one message per line. Empty = fine.
     * The stock must still be free: not issued, transferred or reserved by a
     * pending dispatch since the reversal.
     */
    public function reissueProblems(Dispatch $dispatch, Collection $lines): array
    {
        $problems = [];
        $allocator = app(StockShortfallAllocator::class);
        $used = [];      // "table:id" => qty already planned in this run (own batches)
        $planned = [];   // table => [batch id => qty] planned from other batches

        foreach ($lines as $line) {
            $qty = (float) $line->qty;
            $product = optional($line->product)->name;

            if ($line->tyre_id) {
                $tyre = Tyre::find($line->tyre_id);
                $label = 'Tyre ' . ($tyre ? ($tyre->serial_number ?: $tyre->tyre_number) : "#{$line->tyre_id}");
                if (!$tyre || (float) $tyre->balance <= 0 || $tyre->disposed) {
                    $problems[] = "{$label} is no longer in stores.";
                } elseif ($active = TyreAssignment::activeForTyre($tyre->id)) {
                    $problems[] = "{$label} is fitted to {$active->locationLabel()}.";
                } elseif ($pending = $tyre->pendingDispatch()) {
                    $problems[] = "{$label} is on pending dispatch {$pending->dispatch_number}.";
                }
                continue;
            }

            [$table, $model] = $line->inventory_id
                ? ['inventories', Inventory::find($line->inventory_id)]
                : ($line->asset_id ? ['assets', Asset::find($line->asset_id)] : [null, null]);

            if (!$table) {
                continue;
            }
            $label = trim(($line->stock_number ?: 'Line #' . $line->id) . ($product ? " ({$product})" : ''));
            if (!$model) {
                $problems[] = "{$label}: the stock record no longer exists.";
                continue;
            }

            $key = "{$table}:{$model->id}";
            $own = max(0, (float) $model->available_balance - ($used[$key] ?? 0));
            $fromOwn = min($own, $qty);
            $used[$key] = ($used[$key] ?? 0) + $fromOwn;

            $short = round($qty - $fromOwn, 4);
            if ($short > self::EPSILON) {
                $plan = $allocator->plan($table, $model, $short, $planned[$table] ?? []);
                if ($plan['uncovered'] > self::EPSILON || $plan['reserved_used'] > self::EPSILON) {
                    $free = round($qty - $plan['uncovered'] - $plan['reserved_used'], 4);
                    $problems[] = "{$label}: needs {$this->fmt($qty)} but only {$this->fmt($free)} is free in the store. "
                        . 'The stock that came back has since been issued, transferred or reserved.';
                    continue;
                }
                foreach ($plan['takes'] as $batchId => $take) {
                    $planned[$table][$batchId] = ($planned[$table][$batchId] ?? 0) + $take;
                }
            }
        }

        // A tyre goes back to the wheel position it had; refuse if another tyre is on it now
        // (fitting would silently take that tyre off).
        if ($dispatch->department === 'tyre') {
            $fitment = app(TyreDispatchFitmentService::class);
            $units = $fitment->unitsFor($dispatch);
            foreach ($lines->whereNotNull('tyre_id') as $line) {
                if (blank($line->axle) || blank($line->position)) {
                    continue;
                }
                $occupant = $fitment->occupant($units, $line->fit_type ?: array_key_first($units), $line->axle, $line->position);
                if ($occupant && (int) $occupant->tyre_id !== (int) $line->tyre_id) {
                    $problems[] = "The {$line->axle} " . (TyreAssignment::POSITIONS[$line->position] ?? $line->position)
                        . ' position now has another tyre fitted. Unassign it first.';
                }
            }
        }

        return $problems;
    }

    private function assertCanReissue(Dispatch $dispatch, Collection $lines): void
    {
        if ($lines->isEmpty()) {
            throw ValidationException::withMessages(['dispatch' => 'There are no reversed lines to issue again.']);
        }
        if ($problems = $this->reissueProblems($dispatch, $lines)) {
            throw ValidationException::withMessages(['dispatch' => $problems]);
        }
    }

    /** Issue reversed lines again, as approval did, then bring the bill in line. */
    private function reissue(Dispatch $dispatch, Collection $lines, int $userId): void
    {
        foreach ($lines as $line) {
            $line->status = 'pending';   // the status approval leaves on a line
            $line->reversed_at = null;
            $line->reversed_by_id = null;
            $line->reversal_comments = null;
            $line->save();

            $this->authorization->issueLine($dispatch, $line);
        }

        if ($dispatch->department === 'tyre') {
            $this->authorization->fitTyres($dispatch, $this->authorization->defaultFitments($dispatch), $lines->pluck('id')->all());
        }

        $this->syncTotal($dispatch);
        $this->syncBill($dispatch, $userId, "Dispatch {$dispatch->dispatch_number}: reversal cancelled");
    }

    /** Dispatch total = what its still-issued lines are worth. */
    private function syncTotal(Dispatch $dispatch): void
    {
        $lines = $dispatch->dispatch_items()->active()->get();
        if (in_array($dispatch->department, ['inventory', 'tyre'])) {
            $dispatch->total = round($lines->sum(fn ($l) => (float) $l->amount), 2);
            $dispatch->total_items = $lines->count();
            $dispatch->save();
        }
    }

    /**
     * Make the dispatch's bill match its still-issued lines: one bill line per issued
     * dispatch line, total = dispatch total, and repost its journal (the old one is
     * reversed). A reversal deleted the bill, so cancelling one raises a new bill.
     */
    private function syncBill(Dispatch $dispatch, int $userId, string $reason): void
    {
        $dispatch->refresh();
        $active = $dispatch->dispatch_items()->active()->get();
        $withLines = in_array($dispatch->department, ['inventory', 'tyre']);

        $bill = Bill::where('dispatch_id', $dispatch->id)->first();

        if (!$bill) {
            $bill = $this->authorization->newBill($dispatch, $userId);
            if ($withLines) {
                foreach ($active as $line) {
                    $this->authorization->newBillExpense($bill, $line);
                }
            }
            app(InventoryJournalService::class)->postDispatchBill($bill);
            return;
        }

        if ($withLines) {
            $key = fn ($inv, $tyre, $asset, $amount) => implode('|', [(int) $inv, (int) $tyre, (int) $asset, number_format((float) $amount, 2, '.', '')]);
            $want = $active->groupBy(fn ($l) => $key($l->inventory_id, $l->tyre_id, $l->asset_id, $l->amount));
            $have = $bill->bill_expenses()->get()->groupBy(fn ($e) => $key($e->inventory_id, $e->tyre_id, $e->asset_id, $e->amount));

            foreach ($have as $k => $expenses) {
                $keep = count($want->get($k, []));
                $expenses->slice($keep)->each(fn ($e) => $e->delete());
            }
            foreach ($want as $k => $lines) {
                foreach ($lines->slice(count($have->get($k, []))) as $line) {
                    $this->authorization->newBillExpense($bill, $line);
                }
            }
        }

        $bill->total = $dispatch->total;
        $bill->balance = $dispatch->total;
        $bill->save();

        if ($bill->bill_expenses()->exists()) {
            $this->resync->resyncBill($bill->fresh(), $reason, true);
        }
    }

    /** dispatch_for == 'expenses' rows are only linked to the dispatch: remove one matching row. */
    private function deleteTicketExpense(Dispatch $dispatch, DispatchItem $line): void
    {
        if ($dispatch->dispatch_for !== 'expenses') {
            return;
        }
        TicketExpense::where('dispatch_id', $dispatch->id)
            ->where('product_id', $line->product_id)
            ->where('qty', $line->qty)
            ->first()
            ?->delete();
    }

    private function lock(Dispatch $dispatch): Dispatch
    {
        $locked = Dispatch::lockForUpdate()->find($dispatch->id);
        if (!$locked) {
            throw ValidationException::withMessages(['dispatch' => 'This dispatch could not be found.']);
        }

        return $locked;
    }

    private function fmt(float $n): string
    {
        return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    }
}
