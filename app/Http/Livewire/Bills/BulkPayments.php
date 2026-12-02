<?php

namespace App\Http\Livewire\Bills;

use App\Models\Account;
use App\Models\Bill;
use App\Models\Vendor;
use App\Services\Accounting\BulkBillPaymentService;
use App\Support\BaseCurrencyRate;
use Livewire\Component;

/**
 * Bulk Bill Payments window on the Bills page: pick the paying account, tick
 * approved unpaid bills in its currency, pay each in full (default) or a typed
 * amount. The account's float is shown live and checked again on save
 * (BulkBillPaymentService).
 */
class BulkPayments extends Component
{
    public $date;
    public $mode_of_payment;
    public $account_id;
    public $reference_code;
    public $notes;
    public $exchange_rate;

    public $vendor_id;          // optional filter
    public $search;

    /** bill_id => true for ticked bills */
    public $selected = [];
    /** bill_id => typed amount ('' = full balance) */
    public $amounts = [];

    public const MAX_BILLS_LISTED = 300;

    public function mount()
    {
        $this->date = now()->toDateString();
    }

    public function updatedAccountId()
    {
        // Bills are listed per currency: a new account may mean a new currency.
        $this->selected = [];
        $this->amounts = [];
        $account = $this->account();
        $this->exchange_rate = $account && !BaseCurrencyRate::isBase($account->currency_id)
            ? BaseCurrencyRate::predefinedRate($account->currency_id)
            : null;
        $this->resetErrorBag();
    }

    /** Ticking prefills the amount with the balance; unticking clears it. */
    public function updatedSelected($value, $billId)
    {
        if ($value) {
            if (blank($this->amounts[$billId] ?? null)) {
                $this->amounts[$billId] = $this->balanceText(Bill::whereKey($billId)->value('balance'));
            }
        } else {
            unset($this->amounts[$billId], $this->selected[$billId]);
        }
    }

    /** Typing an amount ticks the bill. */
    public function updatedAmounts($value, $billId)
    {
        if ($value !== '' && $value !== null) {
            $this->selected[$billId] = true;
        }
    }

    public function selectAllShown()
    {
        foreach ($this->bills() as $bill) {
            $this->selected[$bill->id] = true;
            if (blank($this->amounts[$bill->id] ?? null)) {
                $this->amounts[$bill->id] = $this->balanceText($bill->balance);
            }
        }
    }

    protected function balanceText($balance): string
    {
        return number_format(round((float) $balance, 2), 2, '.', '');
    }

    public function clearSelection()
    {
        $this->selected = [];
        $this->amounts = [];
    }

    protected function account(): ?Account
    {
        return $this->account_id ? Account::with('currency')->find($this->account_id) : null;
    }

    protected function billsQuery()
    {
        $account = $this->account();

        return Bill::with(['vendor:id,name', 'transporter:id,name'])
            ->where('authorization', 'approved')
            ->where('balance', '>', 0)
            ->when($account, fn ($q) => $q->where('currency_id', $account->currency_id))
            ->when($this->vendor_id, fn ($q) => $q->where('vendor_id', $this->vendor_id))
            ->when(filled($this->search), function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($w) => $w->where('bill_number', 'like', $term)
                    ->orWhere('invoice_number', 'like', $term)
                    ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', $term)));
            })
            ->orderBy('bill_date')
            ->orderBy('id');
    }

    protected function bills()
    {
        return $this->account_id ? $this->billsQuery()->limit(self::MAX_BILLS_LISTED)->get() : collect();
    }

    /** bill_id => amount to pay, for ticked bills (blank = full balance). */
    protected function plannedAmounts(): array
    {
        $ids = array_keys(array_filter($this->selected));
        if (!$ids) {
            return [];
        }

        $balances = Bill::whereIn('id', $ids)->pluck('balance', 'id');
        $planned = [];
        foreach ($ids as $id) {
            if (!$balances->has($id)) {
                continue;
            }
            $typed = $this->amounts[$id] ?? '';
            $planned[$id] = ($typed === '' || $typed === null) ? round((float) $balances[$id], 2) : round((float) $typed, 2);
        }

        return $planned;
    }

    public function pay(BulkBillPaymentService $service)
    {
        $account = $this->account();
        $needsRate = $account && !BaseCurrencyRate::isBase($account->currency_id);

        $this->validate([
            'date' => 'required|date',
            'mode_of_payment' => 'required|string',
            'account_id' => 'required|exists:accounts,id',
            'exchange_rate' => ($needsRate ? 'required' : 'nullable') . '|numeric|gt:0',
            'amounts.*' => 'nullable|numeric|gt:0',
        ], [
            'amounts.*.gt' => 'Amount must be above zero.',
            'amounts.*.numeric' => 'Amount must be a number.',
        ], [
            'mode_of_payment' => 'method of payment',
            'account_id' => 'paying account',
        ]);

        $lines = collect($this->plannedAmounts())
            ->map(fn ($amount, $billId) => ['bill_id' => $billId, 'amount' => $amount])
            ->values()->all();

        try {
            $result = $service->pay((int) $this->account_id, $lines, [
                'date' => $this->date,
                'mode_of_payment' => $this->mode_of_payment,
                'reference_code' => $this->reference_code,
                'notes' => $this->notes,
                'exchange_rate' => $needsRate ? $this->exchange_rate : null,
            ]);
        } catch (\RuntimeException $e) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
            return;
        }

        $symbol = $account->currency->symbol ?? '';
        $this->clearSelection();
        $this->reference_code = null;
        $this->notes = null;

        $this->dispatchBrowserEvent('hide-bulkBillPaymentsModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => "{$result['count']} bill payment(s) recorded, {$symbol}" . number_format($result['total'], 2)
                . " from {$account->name}. Float left: {$symbol}" . number_format($result['float_left'], 2) . '.',
        ]);
        $this->emit('billsPaid');
    }

    public function render()
    {
        $account = $this->account();
        $bills = $this->bills();
        $planned = $this->plannedAmounts();
        $total = round(array_sum($planned), 2);
        $float = $account ? round((float) $account->balance, 2) : null;

        // Per-line problems shown inline (the service re-checks on save).
        $lineErrors = [];
        foreach ($planned as $id => $amount) {
            $bill = $bills->firstWhere('id', $id);
            if ($bill && $amount - round((float) $bill->balance, 2) > 0.005) {
                $lineErrors[$id] = 'More than the balance';
            }
        }

        return view('livewire.bills.bulk-payments', [
            'accounts' => Account::active()->where('account_type_id', 1)->with('currency')->orderBy('name')->get(),
            'vendors' => Vendor::orderBy('name')->get(['id', 'name']),
            'account' => $account,
            'bills' => $bills,
            'billsCapped' => $account && $bills->count() >= self::MAX_BILLS_LISTED,
            'planned' => $planned,
            'total' => $total,
            'float' => $float,
            'overFloat' => $float !== null && $total - $float > 0.005,
            'lineErrors' => $lineErrors,
            'needsRate' => $account && !BaseCurrencyRate::isBase($account->currency_id),
        ]);
    }
}
