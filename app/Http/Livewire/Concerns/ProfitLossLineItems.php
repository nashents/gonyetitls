<?php

namespace App\Http\Livewire\Concerns;

use App\Models\CustomerFuelSupply;
use Carbon\Carbon;

/**
 * Shared by the horse / transporter Profit & Loss components (Index +
 * Preview), which list cost line items in the reporting currency.
 *
 *  - reportingAmount(): a foreign-currency bill line's own exchange_amount
 *    is missing on older bills (21 of 110 on COMDELTIC) - those counted as
 *    0. Falls back to the line total at the bill's rate.
 *  - customerFuelItems(): customer-supplied fuel has no Bill - it posts
 *    DR Fuel - COGS / CR AR through a CustomerFuelSupply - so a horse's P&L
 *    showed the litres in "Total Fuel Usage" but none of their cost
 *    (AGB3978 Aug-2026: 3 of 4 approved orders missing).
 *  - currencyLabel(): "ZAR (R) 19,891.15" - the line's original amount, so
 *    the reporting-currency Amount column isn't read as rand.
 *  - whereTripInPeriod(): trips fall in the period by start date or by
 *    offloading date, per the component's $dateBasis (horse P&L, default
 *    'offloading'); components without one keep start date.
 *
 * Expects $this->default_currency_id, $this->fromDt, $this->toDt.
 */
trait ProfitLossLineItems
{
    /**
     * A third-party transporter's deductions on the given trips: fuel and
     * other "Transporter" category trip expenses the company paid on its
     * behalf. They post to Transporter Recoverable (not COGS) and come off
     * the transporter payment bill, so the bill-based COGS query never sees
     * them (FNBC FPT00620, 2026-12-03: 600 L fuel deducted, P&L showed none).
     * Same figure as the payment bill: recoveryAmount() incl. any fuel
     * markup, in the reporting currency. Empty for company-fleet trips.
     */
    /**
     * Billed vs paid vs owed to a third-party transporter for the report's
     * trips: their approved transporter payment bills (gross freight, less
     * deductions = billed), what has been paid against them and the balance,
     * in the reporting currency. Bills not yet posted (trip not offloaded)
     * are counted separately as awaiting offload.
     */
    protected function transporterSettlement(int $transporterId, array $tripIds): array
    {
        $empty = ['rows' => [], 'gross' => 0.0, 'deductions' => 0.0, 'billed' => 0.0,
                  'paid' => 0.0, 'owed' => 0.0, 'awaiting' => 0.0, 'awaiting_count' => 0,
                  'brought_forward' => 0.0, 'brought_forward_rows' => [], 'total_owed' => 0.0];

        [$bfRows, $bf] = $this->transporterBroughtForward($transporterId, $tripIds);
        $empty['brought_forward_rows'] = $bfRows;
        $empty['brought_forward'] = $bf;
        $empty['total_owed'] = $bf;

        if (empty($tripIds)) {
            return $empty;
        }

        $bills = \App\Models\Bill::query()
            ->where('transporter_id', $transporterId)
            ->where('category', 'Trip Expense - Transporter Payment')
            ->whereIn('trip_id', $tripIds)
            ->with(['trip:id,trip_number,start_date', 'currency:id,name,symbol', 'bill_expenses:id,bill_id,subtotal,subtotal_incl'])
            ->orderBy('bill_date')
            ->orderBy('id')
            ->get();

        $result = $empty;
        foreach ($bills as $bill) {
            $foreign = (int) $bill->currency_id !== (int) $this->default_currency_id;
            $rate = (float) ($bill->exchange_rate ?: 0);
            $toBase = fn ($v) => $foreign ? ($rate > 0 ? round($v * $rate, 2) : 0.0) : round($v, 2);

            if ($bill->authorization !== 'approved') {
                $result['awaiting'] += $toBase((float) $bill->total);
                $result['awaiting_count']++;
                continue;
            }

            $lines = $bill->bill_expenses->map(fn ($l) => (float) ($l->subtotal_incl ?: $l->subtotal));
            $gross = $lines->filter(fn ($v) => $v > 0)->sum();
            $deductions = -$lines->filter(fn ($v) => $v < 0)->sum();
            $total = (float) $bill->total;
            $balance = max(0, (float) $bill->balance);

            $row = [
                'date'        => $bill->bill_date ? Carbon::parse($bill->bill_date)->format('Y-m-d') : null,
                'bill_number' => $bill->bill_number,
                'trip_ref'    => $bill->trip?->trip_number ?? ($bill->trip_id ? 'Trip #' . $bill->trip_id : ''),
                'status'      => $bill->status,
                'currency'    => $this->currencyLabel($bill->currency, $total),
                'gross'       => $toBase($gross),
                'deductions'  => $toBase($deductions),
                'billed'      => $toBase($total),
                'paid'        => $toBase($total - $balance),
                'owed'        => $toBase($balance),
            ];

            $result['rows'][] = $row;
            foreach (['gross', 'deductions', 'billed', 'paid', 'owed'] as $k) {
                $result[$k] += $row[$k];
            }
        }

        $result['total_owed'] = round($result['brought_forward'] + $result['owed'], 2);

        return $result;
    }

    /**
     * Still owed to the transporter today on items dated before the
     * report's start: unpaid balances of their own approved bills (not for
     * the report's trips, those are listed above) and suppliers journals
     * posted to them (an opening balance credit less prepayments matched to
     * it; a debit's unapplied part reduces it). Same "still owed now" basis
     * as the Owed column, in the reporting currency.
     *
     * @return array{0: array<int, array>, 1: float}
     */
    protected function transporterBroughtForward(int $transporterId, array $tripIds): array
    {
        $from = $this->fromDt ? Carbon::parse($this->fromDt)->toDateString() : null;
        if (!$from) {
            return [[], 0.0];
        }

        $linkedVendorId = \App\Models\Transporter::whereKey($transporterId)->value('vendor_id');
        $toBase = function ($currencyId, $rate, float $v): float {
            $foreign = (int) $currencyId !== (int) $this->default_currency_id;
            $rate = (float) ($rate ?: 0);

            return $foreign ? ($rate > 0 ? round($v * $rate, 2) : 0.0) : round($v, 2);
        };

        $rows = [];

        $bills = \App\Models\Bill::query()
            ->where('transporter_id', $transporterId)
            ->where(function ($q) use ($linkedVendorId) {
                $q->whereNull('vendor_id');
                if ($linkedVendorId) {
                    $q->orWhere('vendor_id', $linkedVendorId);
                }
            })
            ->where('authorization', 'approved')
            ->whereDate('bill_date', '<', $from)
            ->whereRaw('CAST(balance AS DECIMAL(20,2)) > 0')
            ->when(!empty($tripIds), fn ($q) => $q->where(fn ($q) => $q->whereNull('trip_id')->orWhereNotIn('trip_id', $tripIds)))
            ->with('currency:id,name,symbol')
            ->orderBy('bill_date')
            ->get(['id', 'bill_number', 'bill_date', 'currency_id', 'exchange_rate', 'balance']);

        foreach ($bills as $bill) {
            $rows[] = [
                'date'      => Carbon::parse($bill->bill_date)->format('Y-m-d'),
                'reference' => $bill->bill_number,
                'type'      => 'Bill',
                'currency'  => $this->currencyLabel($bill->currency, (float) $bill->balance),
                'owed'      => $toBase($bill->currency_id, $bill->exchange_rate, (float) $bill->balance),
            ];
        }

        if (\App\Services\VendorLedgerService::journalsHaveTransporter()) {
            $journals = \App\Models\SupplierJournal::posted()
                ->where('transporter_id', $transporterId)
                ->whereDate('date', '<', $from)
                ->with('currency:id,name,symbol')
                ->orderBy('date')
                ->get();

            foreach ($journals as $journal) {
                $open = $journal->isDebit() ? -$journal->unallocatedAmount() : $journal->outstandingAmount();
                if (abs($open) < 0.005) {
                    continue;
                }

                $rows[] = [
                    'date'      => $journal->date->format('Y-m-d'),
                    'reference' => $journal->journal_number . ($journal->reference ? ' (' . $journal->reference . ')' : ''),
                    'type'      => $journal->isDebit() ? 'Suppliers journal (debit)' : 'Suppliers journal (credit)',
                    'currency'  => $this->currencyLabel($journal->currency, $open),
                    'owed'      => $toBase($journal->currency_id, $journal->exchange_rate, $open),
                ];
            }
        }

        usort($rows, fn ($a, $b) => strcmp($a['date'], $b['date']));

        return [$rows, round(array_sum(array_column($rows, 'owed')), 2)];
    }

    protected function transporterDeductionItems(array $tripIds): array
    {
        if (empty($tripIds)) {
            return [];
        }

        $recovery = app(\App\Services\Accounting\TripExpenseRecoveryService::class);
        $items = [];

        $trips = \App\Models\Trip::query()
            ->whereIn('id', $tripIds)
            ->with(['company', 'horse:id,registration_number,fleet_number'])
            ->get();

        foreach ($trips as $trip) {
            foreach ($recovery->transporterDeductions($trip) as $e) {
                $amount = round($recovery->amountIn($e, $this->default_currency_id, $trip->company), 2);
                if (abs($amount) < 0.00001) {
                    continue;
                }

                $fuel = $e->fuel_id ? $e->fuel : null;
                $litres = $fuel ? (float) ($e->quantity ?: $fuel->quantity) : 0;
                $name = $fuel
                    ? 'Fuel' . ($litres > 0 ? ' (' . number_format($litres, 2) . ' L)' : '')
                    : (optional($e->expense)->name ?? optional($e->allowance)->name ?? 'Expense');

                $currency = \App\Models\Currency::find($e->currency_id);

                $items[] = [
                    'date'              => $trip->start_date ? Carbon::parse($trip->start_date)->format('Y-m-d') : null,
                    'bill_number'       => $fuel?->order_number ?? '',
                    'trip_ref'          => $trip->trip_number ?? ('Trip #' . $trip->id),
                    'account_name'      => 'Transporter Deductions',
                    'account_type_name' => 'Transporter Deductions',
                    'item_name'         => $name,
                    'resource_type'     => $trip->horse ? 'Truck' : 'Other',
                    'resource_name'     => $trip->horse?->identifier_label ?? '',
                    'expense_currency'  => $this->currencyLabel($currency, $recovery->recoveryAmount($e)),
                    'amount'            => $amount,
                ];
            }
        }

        return $items;
    }

    /**
     * Restricts a query on `trips` (a Trip query, a join or a whereHas on the
     * trip relation) to trips in the report period.
     *
     * Offloading date = the latest offloaded_date on the trip's delivery notes
     * (VARCHAR "2026-09-30T14:30", compared by calendar day); most Offloaded
     * trips have no delivery-note date (2,800 of 3,375 on 2026-11-03), so those
     * fall back to trip_status_date - the date the Offloaded status was set.
     * Trips not yet offloaded have neither and drop out of the period.
     */
    /**
     * [from, to] as 'Y-m-d' for whereRaw('LEFT(col, 10) BETWEEN ? AND ?').
     * Trip/bill/fuel dates are VARCHAR ("2026-12-03T09:44", "2026-12-04"),
     * so whereBetween against "Y-m-d 00:00:00".."Y-m-d 23:59:59" compares
     * text: "2026-12-03T09:44" sorts AFTER "2026-12-03 23:59:59" ('T' > ' ')
     * and dropped last-day trips, and "2026-12-01" sorts BEFORE
     * "2026-12-01 00:00:00" and dropped first-day bills (FNBC FPT00620,
     * 2026-12-03: a 1-3 Dec report missed the trip started on the 3rd).
     */
    protected function periodDays(): array
    {
        return [Carbon::parse($this->fromDt)->toDateString(), Carbon::parse($this->toDt)->toDateString()];
    }

    protected function whereTripInPeriod($query)
    {
        if ((property_exists($this, 'dateBasis') ? $this->dateBasis : 'start') !== 'offloading') {
            return $query->whereRaw('LEFT(trips.start_date, 10) BETWEEN ? AND ?', $this->periodDays());
        }

        return $query->whereRaw(
            "DATE(COALESCE(
                (SELECT MAX(dn.offloaded_date) FROM delivery_notes dn
                  WHERE dn.trip_id = trips.id AND dn.deleted_at IS NULL AND dn.offloaded_date <> ''),
                CASE WHEN trips.trip_status = 'Offloaded' THEN NULLIF(trips.trip_status_date, '') END
            )) BETWEEN ? AND ?",
            [Carbon::parse($this->fromDt)->toDateString(), Carbon::parse($this->toDt)->toDateString()]
        );
    }

    protected function reportingAmount($billExpense, $bill): float
    {
        $total = (float) ($billExpense->subtotal_incl ?: $billExpense->subtotal);

        if (! $bill || (int) $bill->currency_id === (int) $this->default_currency_id) {
            return $total;
        }

        if ((float) $billExpense->exchange_amount != 0.0) {
            return (float) $billExpense->exchange_amount;
        }

        $rate = (float) ($bill->exchange_rate ?: $billExpense->exchange_rate);

        return $rate > 0 ? round($total * $rate, 2) : 0.0;
    }

    /**
     * The Item column. Lines with no expense/product/inventory - fuel bills
     * (only bills.fuel_id/top_up_id), allowance lines, tyre/asset lines and
     * description-only lines - showed a bare "—"; fall back through those,
     * then the account name. Fallback relations are lazy-loaded (rare rows);
     * the bill must be selected with fuel_id + top_up_id.
     */
    protected function resolveBillExpenseName($bill_expense): string
    {
        $productName = fn ($product) => $product ? trim(($product->brand?->name ?? '') . ' ' . ($product->name ?? '')) : '';

        $name = $bill_expense->expense?->name
            ?: $productName($bill_expense->product)
            ?: $productName($bill_expense->inventory?->product)
            ?: ($bill_expense->tyre_id ? trim('Tyre ' . $productName($bill_expense->tyre?->product) . ' ' . ($bill_expense->tyre?->serial_number ?? '')) : '')
            ?: ($bill_expense->asset_id ? trim('Asset ' . $productName($bill_expense->asset?->product) . ' ' . ($bill_expense->asset?->asset_number ?? '')) : '')
            ?: ($bill_expense->allowance_id ? trim('Allowance ' . ($bill_expense->allowance?->name ?? '')) : '')
            ?: trim((string) $bill_expense->description);

        if ($name === '') {
            $bill = $bill_expense->bill;
            if ($bill?->fuel_id) {
                $name = trim('Fuel ' . ($bill->fuel?->order_number ?? ''));
            } elseif ($bill?->top_up_id) {
                $name = trim('Fuel top-up ' . ($bill->top_up?->order_number ?? ''));
            }
        }

        return $name ?: ($bill_expense->account?->name ?? '-');
    }

    protected function currencyLabel($currency, ?float $originalAmount = null): string
    {
        $label = trim(($currency?->name ?? '') . (! empty($currency?->symbol) ? ' (' . $currency->symbol . ')' : ''));

        if ($currency && (int) $currency->id !== (int) $this->default_currency_id && $originalAmount !== null) {
            $label .= ' ' . number_format($originalAmount, 2);
        }

        return $label;
    }

    /**
     * Header fuel figures for the horse: [orders, litres, uncosted order
     * numbers]. fuels.date is a string column ("2026-08-01" or
     * "2026-08-06T14:31"), so it's compared by calendar day - a bare
     * whereBetween against "Y-m-d 00:00:00" dropped orders dated on the
     * period's first day. "Uncosted" = approved but with neither a live Bill
     * nor a customer supply (e.g. its bill was deleted by hand), so its
     * litres are in the header but no cost is in the P&L.
     */
    protected function fuelStats(int $horseId): array
    {
        $fuels = \App\Models\Fuel::query()
            ->where('horse_id', $horseId)
            ->where('authorization', 'approved')
            ->whereRaw('LEFT(`date`, 10) BETWEEN ? AND ?', [
                Carbon::parse($this->fromDt)->toDateString(),
                Carbon::parse($this->toDt)->toDateString(),
            ])
            ->get(['id', 'order_number', 'quantity']);

        $billed = \App\Models\Bill::whereIn('fuel_id', $fuels->pluck('id'))->pluck('fuel_id')->all();
        $supplied = CustomerFuelSupply::whereIn('fuel_id', $fuels->pluck('id'))->pluck('fuel_id')->all();

        $uncosted = $fuels->reject(fn ($f) => in_array($f->id, $billed) || in_array($f->id, $supplied))
            ->pluck('order_number')->values()->all();

        return [$fuels->count(), (float) $fuels->sum('quantity'), $uncosted];
    }

    /**
     * Customer-supplied fuel for the horse, as P&L line items. Trip-linked
     * supplies are matched on the trip's period date (like trip bills, so the
     * cost lands in the same period as the freight it earned).
     */
    protected function customerFuelItems(int $horseId, array $accountIds): array
    {
        if (empty($accountIds)) {
            return [];
        }

        $supplies = CustomerFuelSupply::query()
            // Supplies with a supplier bill (2026-10-23 on) are already a bill line.
            ->whereNull('bill_id')
            ->whereIn('account_id', $accountIds)
            ->where(function ($q) use ($horseId) {
                $q->whereHas('trip', fn ($t) => $t->where('horse_id', $horseId))
                  ->orWhere(fn ($x) => $x->whereNull('trip_id')->whereHas('fuel', fn ($f) => $f->where('horse_id', $horseId)));
            })
            ->where(function ($q) {
                $q->whereHas('trip', fn ($t) => $this->whereTripInPeriod($t))
                  ->orWhere(fn ($x) => $x->whereNull('trip_id')->whereRaw('LEFT(date, 10) BETWEEN ? AND ?', $this->periodDays()));
            })
            ->with(['account.account_type:id,name', 'currency:id,name,symbol', 'trip:id,trip_number', 'fuel:id,order_number', 'customer:id,name'])
            ->orderBy('date')
            ->get();

        $items = [];
        foreach ($supplies as $supply) {
            $foreign = (int) $supply->currency_id !== (int) $this->default_currency_id;
            $amount = $foreign ? round((float) $supply->amount * (float) $supply->exchange_rate, 2) : (float) $supply->amount;
            if (abs($amount) < 0.00001) {
                continue;
            }

            $items[] = [
                'date'              => $supply->date ? Carbon::parse($supply->date)->format('Y-m-d') : null,
                'bill_number'       => $supply->supply_number,
                'trip_ref'          => $supply->trip?->trip_number ?? '',
                'account_name'      => $supply->account?->name ?? '-',
                'account_type_name' => $supply->account?->account_type?->name ?? 'Uncategorized',
                'item_name'         => trim('Customer-supplied fuel ' . ($supply->fuel?->order_number ?? '')
                                        . ($supply->customer ? ' (' . $supply->customer->name . ')' : '')),
                'expense_currency'  => $this->currencyLabel($supply->currency, (float) $supply->amount),
                'amount'            => $amount,
            ];
        }

        return $items;
    }

    /**
     * A trip amount in the reporting currency: as is for a reporting-currency
     * trip, else its stored reporting figure or amount x the trip's rate. A
     * foreign amount with no rate is not guessed (it used to count at rate 1):
     * it is left out and counted in missing_rates for the page to show.
     */
    protected function tripAmountInBase(\App\Models\Trip $trip, $amount, $exchange, bool $sameCurrency): float
    {
        if (! is_numeric($amount) || (float) $amount == 0.0) {
            return 0.0;
        }
        if ($sameCurrency) {
            return (float) $amount;
        }
        if (is_numeric($exchange) && (float) $exchange != 0.0) {
            return (float) $exchange;
        }
        if ((float) $trip->exchange_rate > 0) {
            return round((float) $amount * (float) $trip->exchange_rate, 2);
        }
        if (property_exists($this, 'missing_rates')) {
            $this->missing_rates++;
        }

        return 0.0;
    }
}
