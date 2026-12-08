<?php

namespace App\Support\Reports;

use App\Support\BaseCurrencyRate;

/**
 * Trip Summary totals in the reporting (base) currency.
 *
 * Every trip and trip expense counts whatever its currency: base-currency
 * figures as they are, foreign ones at their own reporting-currency amount
 * (exchange_customer_freight / exchange_amount) or native x exchange_rate.
 * A foreign figure with no rate is not guessed: it is left out and counted in
 * missingRates so the page can say so.
 *
 *  - revenue: customer freight
 *  - transporterCost: transporter freight on subcontracted trips (transporter_agreement)
 *  - commission: revenue - transporter freight on those subcontracted trips
 *  - expenses: trip expenses that are the company's own cost (category Self or
 *    blank); Transporter / Customer expenses are recovered from them, not a cost
 *  - grossProfit: revenue - transporterCost
 *  - netProfit: grossProfit - expenses
 */
class TripSummaryTotals
{
    public static function for($trips): array
    {
        $base = BaseCurrencyRate::baseId();
        $t = ['revenue' => 0.0, 'transporterCost' => 0.0, 'commission' => 0.0, 'expenses' => 0.0, 'missingRates' => 0];

        foreach ($trips ?? [] as $trip) {
            $foreign = self::isForeign($trip->currency_id, $base);
            $rate = (float) ($trip->exchange_rate ?: 0);

            $freight = self::toBase($trip->freight, $trip->exchange_customer_freight, $foreign, $rate, $t);
            $t['revenue'] += $freight ?? 0.0;

            if ((int) $trip->transporter_agreement === 1 && is_numeric($trip->transporter_freight)) {
                $transporter = self::toBase($trip->transporter_freight, $trip->exchange_transporter_freight, $foreign, $rate, $t);
                $t['transporterCost'] += $transporter ?? 0.0;
                if ($freight !== null && $transporter !== null) {
                    $t['commission'] += $freight - $transporter;
                }
            }

            foreach ($trip->trip_expenses ?? [] as $expense) {
                if (! in_array(strtolower((string) $expense->category), ['', 'self'], true)) {
                    continue;
                }
                $currency = $expense->currency_id ?: $trip->currency_id;
                $t['expenses'] += self::toBase($expense->amount, $expense->exchange_amount,
                    self::isForeign($currency, $base), (float) ($expense->exchange_rate ?: 0), $t) ?? 0.0;
            }
        }

        $t['grossProfit'] = $t['revenue'] - $t['transporterCost'];
        $t['netProfit'] = $t['grossProfit'] - $t['expenses'];

        return $t;
    }

    private static function isForeign($currencyId, $base): bool
    {
        return $currencyId && $base && (int) $currencyId !== (int) $base;
    }

    /** Base amount, or null (and counted as missing) when a foreign amount has no rate. */
    private static function toBase($native, $exchange, bool $foreign, float $rate, array &$t): ?float
    {
        if (! is_numeric($native) || (float) $native == 0.0) {
            return is_numeric($native) ? 0.0 : null;
        }
        if (! $foreign) {
            return (float) $native;
        }
        if (is_numeric($exchange) && (float) $exchange != 0.0) {
            return (float) $exchange;
        }
        if ($rate > 0) {
            return round((float) $native * $rate, 2);
        }
        $t['missingRates']++;

        return null;
    }
}
