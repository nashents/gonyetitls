<?php

namespace App\Observers;

use App\Models\Bill;
use App\Models\JournalEntry;
use App\Services\Accounting\BillJournalService;
use App\Services\Accounting\JournalReversalService;
use Illuminate\Support\Facades\Log;

class BillObserver
{
    /**
     * Deliberately does NOT post. A bill that was just inserted can't have
     * any bill_expenses yet (they need its id), so posting here always
     * wrote an Accounts Payable credit with no debit leg - and that entry
     * then blocked the correct post via BillJournalService's existing-entry
     * guard. A bill created already approved + to_be_paid is posted by
     * BillExpenseObserver instead, once its expense lines add up to the
     * bill total.
     */
    public function created(Bill $bill)
    {
        //
    }

    /**
     * A bill carrying a transporter that is linked to a vendor also
     * carries that vendor (TransporterVendorLinkService).
     */
    public function saving(Bill $bill)
    {
        app(\App\Services\Accounting\TransporterVendorLinkService::class)->stampBill($bill);
    }

    /**
     * Handle the Bill "updated" event.
     *
     * @param  \App\Models\Bill  $bill
     * @return void
     */
    public function updated(Bill $bill)
    {
        if ($bill->isDirty('authorization') && $bill->authorization === 'approved' && $bill->to_be_paid == True) {
            $this->post($bill);
        }

        if ($bill->wasChanged('authorization')) {
            $this->refreshContainerActualCharges($bill);
        }
    }

    /**
     * A freight bill's container cost lines feed the "Actual Charged" of
     * port storage / demurrage / detention exposures; a deleted or
     * rejected (or re-approved) bill changes that figure.
     */
    private function refreshContainerActualCharges(Bill $bill): void
    {
        try {
            $containerIds = \App\Models\FreightCost::where('bill_id', $bill->id)
                ->whereNotNull('shipping_container_id')
                ->pluck('shipping_container_id');

            if ($containerIds->isNotEmpty()) {
                app(\App\Services\Freight\PortExposureService::class)->refreshActualCharges($containerIds);
            }
        } catch (\Throwable $e) {
            Log::error('Container actual charge refresh failed: ' . $e->getMessage());
        }
    }

    /**
     * A posting failure here (e.g. a missing control account, or a bill
     * created with incomplete data by a flow that skipped a required
     * field) must never roll back the approval itself - without this catch,
     * an uncaught exception here propagates out of the model event into
     * whatever DB::transaction() the approval action is wrapped in,
     * silently reverting the authorization change too and leaving the user
     * with no indication anything went wrong. Matches PaymentObserver's
     * catch-and-log pattern; the bill is picked up by the existing
     * "unposted bills" count and manual "Post to Ledger" retry instead.
     */
    private function post(Bill $bill): void
    {
        try {
            app(BillJournalService::class)->post($bill);
        } catch (\Throwable $e) {
            Log::error('BillJournalService failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle the Bill "deleted" event.
     *
     * @param  \App\Models\Bill  $bill
     * @return void
     */
    public function deleted(Bill $bill)
    {
        // However it was deleted - including a source document's own removal
        // (trip expense, fuel order, ticket, workshop/purchase controllers) -
        // nothing under the bill may be left hanging: its allocations,
        // payments, posting and line items go with it. Idempotent, so a no-op
        // after BillDeletionService already did it.
        app(\App\Services\Accounting\BillDeletionService::class)->cascade(
            $bill,
            "Bill {$bill->bill_number} deleted",
            $bill->deleted_by_id
        );

        $this->refreshContainerActualCharges($bill);

        // After the refresh above (it finds the containers through bill_id):
        // freight cost lines on this bill become billable again.
        // Guarded: not every instance has the freight tables, and this must
        // never block an ordinary bill delete.
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('freight_costs')) {
                \App\Models\FreightCost::where('bill_id', $bill->id)
                    ->update(['bill_id' => null, 'accounting_status' => 'unposted']);
            }
        } catch (\Throwable $e) {
            Log::error("Unlinking freight costs from bill {$bill->id} failed: " . $e->getMessage());
        }
    }

    public function restored(Bill $bill)
    {
        $this->refreshContainerActualCharges($bill);
    }

    /**
     * Handle the Bill "force deleted" event.
     *
     * @param  \App\Models\Bill  $bill
     * @return void
     */
    public function forceDeleted(Bill $bill)
    {
        //
    }
}
