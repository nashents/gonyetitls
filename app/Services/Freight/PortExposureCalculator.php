<?php

namespace App\Services\Freight;

use App\Models\ContainerChargeExposure;

/**
 * Fleet-wide Port & Demurrage/Detention Exposure Report: aggregates every
 * currently-open (stop_date IS NULL) ContainerChargeExposure row, grouped
 * by shipping line with charge_type as the bucket dimension.
 * Point-in-time only - no date filter, since "open exposure right now" is
 * the whole point. Complements (does not duplicate) the per-container
 * expand-row shown on the Containers tab (PortExposureService).
 *
 * Amounts are in the reporting (base) currency: an exposure carries its
 * tariff's currency and no rate of its own, so foreign ones are converted at
 * the latest active rate in Exchange Rates (an open exposure is a liability
 * today). One with no such rate is left out and counted in missingRates.
 */
class PortExposureCalculator
{
    /** currency_id => rate (null = none), per instance */
    private array $rates = [];

    public int $missingRates = 0;

    private function toBase(ContainerChargeExposure $exposure, $amount, bool $count = false): float
    {
        $amount = (float) ($amount ?? 0);
        $currencyId = $exposure->currency_id;

        if ($amount == 0.0 || ! $currencyId || \App\Support\BaseCurrencyRate::isBase($currencyId)) {
            return $amount;
        }

        if (! array_key_exists($currencyId, $this->rates)) {
            $this->rates[$currencyId] = \App\Models\ExchangeRate::where('currency_id', $currencyId)
                ->where('status', 1)->latest('id')->value('exchange_rate');
        }

        $rate = (float) ($this->rates[$currencyId] ?? 0);
        if ($rate <= 0) {
            if ($count) {
                $this->missingRates++;
            }

            return 0.0;
        }

        return round($amount * $rate, 2);
    }

    public function __construct(private ?int $shippingLineId = null)
    {
    }

    private ?\Illuminate\Support\Collection $open = null;

    /**
     * Open exposures, recalculated first: status, chargeable days and the
     * estimate advance with time alone, and are otherwise only refreshed when
     * a container row is expanded (PortExposureService::refreshOpenExposures).
     * Without this the report shows "Within Free Period" and 0 long after the
     * last free day. Loaded once per instance.
     */
    private function openExposures(): \Illuminate\Support\Collection
    {
        if ($this->open !== null) {
            return $this->open;
        }

        $service = app(PortExposureService::class);

        return $this->open = ContainerChargeExposure::whereNull('stop_date')
            ->when($this->shippingLineId, function ($query) {
                $query->whereHas('shipping_container', function ($q) {
                    $q->where('shipping_line_id', $this->shippingLineId);
                });
            })
            ->with('shipping_container.shipping_line')
            ->get()
            ->map(fn (ContainerChargeExposure $exposure) => $exposure->shipping_container
                ? $service->recalculate($exposure)
                : $exposure);
    }

    /**
     * @return array{
     *     0: array<int, array{label: string, buckets: array<string, float>, total: float, actual_total: float}>,
     *     1: array{buckets: array<string, float>, total: float, actual_total: float}
     * } [rows keyed by shipping_line_id, grand totals]
     */
    public function byShippingLine(): array
    {
        $chargeTypes = ContainerChargeExposure::chargeTypes(true);
        $bucketLabels = array_values($chargeTypes);

        $rows = [];
        $grandTotals = array_fill_keys($bucketLabels, 0.0);
        $grandTotal = 0.0;
        $grandActualTotal = 0.0;

        $this->missingRates = 0;
        foreach ($this->openExposures() as $exposure) {
            $estimated = $this->toBase($exposure, $exposure->estimated_exposure, true);
            $actual = $this->toBase($exposure, $exposure->actual_charge);
            $bucketLabel = $chargeTypes[$exposure->charge_type] ?? $exposure->charge_type;
            $shippingLine = $exposure->shipping_container?->shipping_line;
            $shippingLineId = $shippingLine?->id ?? 0;

            $rows[$shippingLineId] ??= [
                'label' => $shippingLine?->name ?? 'Unassigned Shipping Line',
                'buckets' => array_fill_keys($bucketLabels, 0.0),
                'total' => 0.0,
                'actual_total' => 0.0,
            ];

            $rows[$shippingLineId]['buckets'][$bucketLabel] += $estimated;
            $rows[$shippingLineId]['total'] += $estimated;
            $rows[$shippingLineId]['actual_total'] += $actual;

            $grandTotals[$bucketLabel] += $estimated;
            $grandTotal += $estimated;
            $grandActualTotal += $actual;
        }

        usort($rows, fn ($a, $b) => $b['total'] <=> $a['total']);

        return [$rows, ['buckets' => $grandTotals, 'total' => $grandTotal, 'actual_total' => $grandActualTotal]];
    }

    /**
     * @return array<string, int> counts of open exposures per status.
     */
    public function statusBreakdown(): array
    {
        return $this->openExposures()
            ->countBy('status')
            ->all();
    }

    /**
     * @return array<int, array{container_number: ?string, vendor: ?string, charge_type: string, status: string, chargeable_days: ?int, last_free_day: ?string, estimated_exposure: float, actual_charge: float}>
     */
    public function details(): array
    {
        $chargeTypes = ContainerChargeExposure::chargeTypes(true);

        return $this->openExposures()
            ->map(fn (ContainerChargeExposure $exposure) => [
                'container_number' => $exposure->shipping_container?->container_number,
                'vendor' => $exposure->shipping_container?->shipping_line?->name,
                'charge_type' => $chargeTypes[$exposure->charge_type] ?? $exposure->charge_type,
                'status' => $exposure->status,
                'chargeable_days' => $exposure->chargeable_days,
                'last_free_day' => optional($exposure->last_free_day)->format('Y-m-d'),
                'estimated_exposure' => $this->toBase($exposure, $exposure->estimated_exposure),
                'actual_charge' => $this->toBase($exposure, $exposure->actual_charge),
            ])
            ->sortByDesc('estimated_exposure')
            ->values()
            ->all();
    }
}
