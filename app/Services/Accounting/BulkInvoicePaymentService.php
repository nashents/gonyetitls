<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\TransactionType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Bulk Invoice Payments (Invoices page): record money received against several
 * approved invoices into one receiving account. Each invoice gets exactly what
 * a single "Record Payment" creates (Invoices\Index::recordPayment):
 *   Payment (category invoice, Crt, Deposit/Sales) + direct InvoicePayment,
 *   the amount split over the invoice lines oldest-first (trip payment
 *   tracking), invoice balance/status, account balance, and a Receipt.
 * PaymentObserver posts each Payment to the ledger.
 *
 * Same-currency only: the account must be held in the invoices' currency
 * (cross-currency receipts stay on the single Record Payment window).
 */
class BulkInvoicePaymentService
{
    /**
     * @param array $lines [['invoice_id' => int, 'amount' => float|null], ...] - blank amount = full balance
     * @param array $meta  date, mode_of_payment, reference_code, notes, exchange_rate
     * @return array{count:int, total:float, payments:array<int,string>, balance_after:float}
     *
     * @throws \RuntimeException with a message fit to show the user
     */
    public function pay(int $accountId, array $lines, array $meta): array
    {
        if (empty($lines)) {
            throw new \RuntimeException('Tick at least one invoice.');
        }

        return DB::transaction(function () use ($accountId, $lines, $meta) {
            $account = Account::lockForUpdate()->find($accountId);
            if (!$account) {
                throw new \RuntimeException('The receiving account no longer exists.');
            }

            $ids = collect($lines)->pluck('invoice_id')->map(fn ($id) => (int) $id)->unique()->values();
            $invoices = Invoice::lockForUpdate()->whereIn('id', $ids)->get()->keyBy('id');

            // Validate every line before writing anything.
            $planned = [];
            foreach ($lines as $line) {
                $invoice = $invoices->get((int) $line['invoice_id']);
                if (!$invoice) {
                    throw new \RuntimeException('A selected invoice no longer exists - refresh and try again.');
                }
                if ($invoice->authorization !== 'approved') {
                    throw new \RuntimeException("Invoice {$invoice->invoice_number} isn't approved.");
                }
                if ($account->currency_id && (int) $invoice->currency_id !== (int) $account->currency_id) {
                    throw new \RuntimeException("Invoice {$invoice->invoice_number} is in a different currency from {$account->name}.");
                }

                $balance = round((float) $invoice->balance, 2);
                if ($balance <= 0) {
                    throw new \RuntimeException("Invoice {$invoice->invoice_number} is already fully paid.");
                }

                $amount = (isset($line['amount']) && $line['amount'] !== '' && $line['amount'] !== null)
                    ? round((float) $line['amount'], 2)
                    : $balance;

                if ($amount <= 0) {
                    throw new \RuntimeException("Enter an amount above zero for invoice {$invoice->invoice_number}, or untick it.");
                }
                if ($amount - $balance > 0.005) {
                    throw new \RuntimeException("Invoice {$invoice->invoice_number}: " . number_format($amount, 2)
                        . ' is more than its balance of ' . number_format($balance, 2) . '.');
                }

                $planned[] = [$invoice, $amount];
            }

            $user = Auth::user();
            $companyId = optional(optional($user->employee)->company)->id ?? optional($user->company)->id;
            $depositId = TransactionType::where('name', 'Deposit')->value('id');
            $rate = is_numeric($meta['exchange_rate'] ?? null) && (float) $meta['exchange_rate'] > 0 ? (float) $meta['exchange_rate'] : null;
            $lineService = app(InvoicePaymentLineService::class);

            $numbers = [];
            $received = 0.0;
            foreach ($planned as [$invoice, $amount]) {
                $newBalance = round((float) $invoice->balance - $amount, 2);

                $payment = new Payment;
                $payment->company_id = $companyId;
                $payment->customer_id = $invoice->customer_id;
                $payment->user_id = $user->id;
                $payment->currency_id = $invoice->currency_id;
                $payment->payment_number = $this->nextNumber(Payment::class, 'P');
                $payment->transaction_type_id = $depositId;
                $payment->transaction_category = 'Sales';
                $payment->movement = 'Crt';
                $payment->notes = $meta['notes'] ?? null;
                $payment->mode_of_payment = $meta['mode_of_payment'] ?? null;
                $payment->category = 'invoice';
                $payment->reference_code = $meta['reference_code'] ?? null;
                $payment->account_id = $account->id;
                $payment->invoice_id = $invoice->id;
                $payment->amount = $amount;
                $payment->exchange_rate = $rate;
                $payment->exchange_amount = $rate ? round($rate * $amount, 2) : null;
                $payment->balance = $newBalance;
                $payment->date = $meta['date'];
                $payment->save(); // PaymentObserver posts the journal

                $invoicePayment = new InvoicePayment;
                $invoicePayment->customer_id = $invoice->customer_id;
                $invoicePayment->invoice_id = $invoice->id;
                $invoicePayment->payment_id = $payment->id;
                $invoicePayment->source = 'direct';
                $invoicePayment->currency_id = $invoice->currency_id;
                $invoicePayment->amount = $amount;
                $invoicePayment->save();

                // Same line split the single window defaults to: oldest line first.
                $split = $this->splitOverLines($lineService->lines($invoice), $amount);
                if ($split) {
                    $lineService->apply($invoicePayment, $invoice, $split);
                }

                $invoice->balance = $newBalance;
                $invoice->status = $newBalance <= 0 ? 'Paid' : 'Partial';
                $invoice->update();

                $received += $payment->cashAmount();

                $receipt = new Receipt;
                $receipt->payment_id = $payment->id;
                $receipt->company_id = $payment->company_id;
                $receipt->invoice_id = $payment->invoice_id;
                $receipt->currency_id = $payment->currency_id;
                $receipt->receipt_number = $this->nextNumber(Receipt::class, 'R');
                $receipt->user_id = $user->id;
                $receipt->amount = $amount;
                $receipt->balance = $newBalance;
                $receipt->date = $meta['date'];
                $receipt->save();

                $numbers[$invoice->id] = $payment->payment_number;
            }

            $account->balance = round((float) $account->balance + $received, 2);
            $account->update();

            return [
                'count' => count($planned),
                'total' => round($received, 2),
                'payments' => $numbers,
                'balance_after' => (float) $account->balance,
            ];
        });
    }

    /** invoice_item_id => amount, filling each line's outstanding in order. */
    protected function splitOverLines(array $lines, float $amount): array
    {
        $remaining = round($amount, 2);
        $split = [];
        foreach ($lines as $line) {
            if ($remaining <= 0) {
                break;
            }
            $share = round(min((float) $line['outstanding'], $remaining), 2);
            if ($share > 0) {
                $split[$line['id']] = $share;
                $remaining = round($remaining - $share, 2);
            }
        }

        return $split;
    }

    /** Same numbering as the single window ({initials}P00001 / {initials}R00001 from the last id). */
    protected function nextNumber(string $model, string $letter): string
    {
        $user = Auth::user();
        $name = optional($user->company)->name ?? optional(optional($user->employee)->company)->name ?? '';
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $initials = ($words[0][0] ?? '') . ($words[1][0] ?? '');

        // ids are shared by every company, so look past the company scope too.
        $last = $model::withoutGlobalScopes()->max('id');

        return $initials . $letter . str_pad(((int) $last) + 1, 5, '0', STR_PAD_LEFT);
    }
}
