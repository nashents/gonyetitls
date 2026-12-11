<?php

namespace App\Support;

use App\Models\Currency;
use App\Models\Customer;
use App\Services\CustomerLedgerService;

/**
 * Customer Portal account statement for one currency and period. Built on
 * CustomerLedgerService (the same ledger as the staff Customer Statements),
 * so the portal and the back office always agree.
 */
class CustomerPortalStatement
{
    public const TYPE_LABELS = [
        'invoice' => 'Invoice',
        'payment' => 'Payment',
        'credit_note' => 'Credit Note',
        'customer_fuel' => 'Fuel Supplied',
        'debtor_journal' => 'Account Adjustment',
    ];

    /**
     * @return array{currency: Currency, from: string, to: string, opening: float,
     *               rows: \Illuminate\Support\Collection, debits: float, credits: float, closing: float}
     */
    public static function build(Customer $customer, int $currencyId, string $from, string $to): array
    {
        $service = app(CustomerLedgerService::class);
        $ledger = $service->ledger($customer->id, $currencyId);

        $before = $ledger->filter(fn ($r) => $r->date < $from)->last();
        $opening = $before ? (float) $before->accrual_balance : 0.0;

        $rows = $ledger->filter(fn ($r) => $r->date >= $from && $r->date <= $to)->values()
            ->map(function ($r) {
                $signed = (float) $r->signed_amount;

                return (object) [
                    'date' => $r->date,
                    'type' => $r->transaction_type,
                    'label' => self::TYPE_LABELS[$r->transaction_type] ?? ucwords(str_replace('_', ' ', $r->transaction_type)),
                    'number' => $r->number,
                    'id' => $r->id,
                    'debit' => $signed > 0 ? $signed : 0.0,
                    'credit' => $signed < 0 ? abs($signed) : 0.0,
                    'balance' => (float) $r->accrual_balance,
                ];
            });

        $debits = round($rows->sum('debit'), 2);
        $credits = round($rows->sum('credit'), 2);

        return [
            'currency' => Currency::find($currencyId),
            'from' => $from,
            'to' => $to,
            'opening' => $opening,
            'rows' => $rows,
            'debits' => $debits,
            'credits' => $credits,
            'closing' => round($opening + $debits - $credits, 2),
        ];
    }
}
