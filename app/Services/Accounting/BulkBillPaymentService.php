<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\Bill;
use App\Models\BillPayment;
use App\Models\Payment;
use App\Models\TransactionType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Bulk Bill Payments (Bills page): pay several approved bills from one paying
 * account in one go. Each bill gets the same records a single "Record Payment"
 * creates - a Payment (category Bill, Dbt) + a direct BillPayment - so
 * PaymentObserver posts each one to the ledger and payment history, deletion
 * and statements all work as for a manual payment.
 *
 * The account's float (accounts.balance) is checked against the batch total
 * under a row lock, so two people paying at once can't overdraw it.
 */
class BulkBillPaymentService
{
    /**
     * @param array $lines [['bill_id' => int, 'amount' => float|null], ...] - null/blank amount = full balance
     * @param array $meta  date, mode_of_payment, reference_code, notes, exchange_rate
     * @return array{count:int, total:float, payments:array<int,string>, float_left:float}
     *
     * @throws \RuntimeException with a message fit to show the user
     */
    public function pay(int $accountId, array $lines, array $meta): array
    {
        if (empty($lines)) {
            throw new \RuntimeException('Tick at least one bill to pay.');
        }

        return DB::transaction(function () use ($accountId, $lines, $meta) {
            $account = Account::lockForUpdate()->find($accountId);
            if (!$account) {
                throw new \RuntimeException('The paying account no longer exists.');
            }

            $billIds = collect($lines)->pluck('bill_id')->map(fn ($id) => (int) $id)->unique()->values();
            $bills = Bill::lockForUpdate()->whereIn('id', $billIds)->get()->keyBy('id');

            // Resolve + validate every line before writing anything.
            $planned = [];
            foreach ($lines as $line) {
                $bill = $bills->get((int) $line['bill_id']);
                if (!$bill) {
                    throw new \RuntimeException('A selected bill no longer exists - refresh and try again.');
                }
                if ($bill->authorization !== 'approved') {
                    throw new \RuntimeException("Bill {$bill->bill_number} isn't approved.");
                }
                if ((int) $bill->currency_id !== (int) $account->currency_id) {
                    throw new \RuntimeException("Bill {$bill->bill_number} is in a different currency from {$account->name}.");
                }

                $balance = round((float) $bill->balance, 2);
                if ($balance <= 0) {
                    throw new \RuntimeException("Bill {$bill->bill_number} is already fully paid.");
                }

                $amount = (isset($line['amount']) && $line['amount'] !== '' && $line['amount'] !== null)
                    ? round((float) $line['amount'], 2)
                    : $balance;

                if ($amount <= 0) {
                    throw new \RuntimeException("Enter an amount above zero for bill {$bill->bill_number}, or untick it.");
                }
                if ($amount - $balance > 0.005) {
                    throw new \RuntimeException("Bill {$bill->bill_number}: " . number_format($amount, 2)
                        . ' is more than its balance of ' . number_format($balance, 2) . '.');
                }

                $planned[] = [$bill, $amount];
            }

            $total = round(array_sum(array_column($planned, 1)), 2);
            $float = round((float) $account->balance, 2);
            if ($total - $float > 0.005) {
                throw new \RuntimeException('Transaction failed: the bills total ' . number_format($total, 2)
                    . " but {$account->name} only has " . number_format($float, 2) . ' available.');
            }

            $companyId = optional(optional(Auth::user()->employee)->company)->id ?? optional(Auth::user()->company)->id;
            $withdrawalId = TransactionType::where('name', 'Withdrawal')->value('id');
            $rate = is_numeric($meta['exchange_rate'] ?? null) && (float) $meta['exchange_rate'] > 0 ? (float) $meta['exchange_rate'] : null;
            $user = Auth::user();

            $numbers = [];
            foreach ($planned as [$bill, $amount]) {
                $newBalance = round((float) $bill->balance - $amount, 2);

                $payment = new Payment;
                $payment->company_id = $companyId;
                $payment->vendor_id = $bill->vendor_id;
                $payment->transporter_id = $bill->transporter_id;
                $payment->container_id = $bill->container_id;
                $payment->top_up_id = $bill->top_up_id;
                $payment->trip_id = $bill->trip_id;
                $payment->bill_id = $bill->id;
                $payment->transaction_type_id = $withdrawalId;
                $payment->movement = 'Dbt';
                $payment->description = $bill->notes;
                $payment->user_id = $user->id;
                $payment->currency_id = $bill->currency_id;
                $payment->payment_number = $this->nextPaymentNumber();
                $payment->name = $user->name;
                $payment->surname = $user->surname;
                $payment->notes = $meta['notes'] ?? null;
                $payment->category = 'Bill';
                $payment->mode_of_payment = $meta['mode_of_payment'] ?? null;
                $payment->reference_code = $meta['reference_code'] ?? null;
                $payment->account_id = $account->id;
                $payment->amount = $amount;
                $payment->exchange_rate = $rate;
                $payment->exchange_amount = $rate ? round($rate * $amount, 2) : null;
                $payment->balance = $newBalance;
                $payment->date = $meta['date'];
                $payment->save(); // PaymentObserver posts the journal

                $billPayment = new BillPayment;
                $billPayment->vendor_id = $bill->vendor_id;
                $billPayment->bill_id = $bill->id;
                $billPayment->payment_id = $payment->id;
                $billPayment->source = 'direct';
                $billPayment->currency_id = $bill->currency_id;
                $billPayment->amount = $amount;
                $billPayment->save();

                $bill->balance = $newBalance;
                $bill->status = $newBalance <= 0 ? 'Paid' : 'Partial';
                $bill->update();

                $numbers[$bill->id] = $payment->payment_number;
            }

            $account->balance = $float - $total;
            $account->update();

            return [
                'count' => count($planned),
                'total' => $total,
                'payments' => $numbers,
                'float_left' => round($float - $total, 2),
            ];
        });
    }

    /** Same numbering as a single bill payment (Bills\Index::paymentNumber). */
    protected function nextPaymentNumber(): string
    {
        $user = Auth::user();
        $name = optional($user->company)->name ?? optional(optional($user->employee)->company)->name ?? '';
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $initials = ($words[0][0] ?? '') . ($words[1][0] ?? '');

        // ids are shared by every company, so look past the company scope too.
        $last = Payment::withoutGlobalScopes()->max('id');

        return $initials . 'P' . str_pad(((int) $last) + 1, 5, '0', STR_PAD_LEFT);
    }
}
