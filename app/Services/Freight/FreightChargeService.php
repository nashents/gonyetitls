<?php

namespace App\Services\Freight;

use App\Models\FreightCharge;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FreightChargeService
{
    public function __construct(private FreightCostingService $costing)
    {
    }

    public function create(array $data): FreightCharge
    {
        return DB::transaction(function () use ($data) {
            $data['exchange_amount'] = $this->computeExchangeAmount($data);
            $charge = FreightCharge::create($data);

            $this->costing->recalculateJobTotals($charge->freight_job);

            return $charge;
        });
    }

    public function update(FreightCharge $charge, array $data): FreightCharge
    {
        return DB::transaction(function () use ($charge, $data) {
            $data['exchange_amount'] = $this->computeExchangeAmount(array_merge($charge->toArray(), $data));

            // On a live invoice the figures must keep matching the invoice line:
            // only references, dates, links and notes may change.
            if ($charge->blockingInvoice()) {
                $data = array_diff_key($data, array_flip(FreightCharge::INVOICED_LOCKED_FIELDS));
            }

            $charge->update($data);

            $this->costing->recalculateJobTotals($charge->freight_job);

            return $charge;
        });
    }

    public function delete(FreightCharge $charge): void
    {
        if ($invoice = $charge->blockingInvoice()) {
            throw new \DomainException("This charge is on invoice {$invoice->invoice_number}. Remove it from the invoice (or delete the invoice) first.");
        }

        DB::transaction(function () use ($charge) {
            $job = $charge->freight_job;
            $charge->delete();
            $this->costing->recalculateJobTotals($job);
        });
    }

    public function transitionStatus(FreightCharge $charge, string $status): FreightCharge
    {
        return DB::transaction(function () use ($charge, $status) {
            $charge->status = $status;

            if ($status === 'approved') {
                $charge->approved_by_id = Auth::id();
                $charge->approved_at = now();
            }

            $charge->save();

            $this->costing->recalculateJobTotals($charge->freight_job);

            return $charge;
        });
    }

    private function computeExchangeAmount(array $data): float
    {
        $amount = (float) ($data['amount'] ?? 0);
        $rate = (float) ($data['exchange_rate'] ?? 1) ?: 1;

        return round($amount * $rate, 2);
    }
}
