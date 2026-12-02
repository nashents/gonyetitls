<?php

namespace App\Http\Livewire\Invoices;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\Accounting\BulkInvoicePaymentService;
use App\Support\BaseCurrencyRate;
use Livewire\Component;

/**
 * Bulk Invoice Payments window on the Invoices page: pick the receiving
 * account, tick approved unpaid invoices in its currency; each ticked invoice's
 * amount is prefilled with its balance and can be changed. Every invoice is
 * recorded on its own, exactly like a single Record Payment
 * (BulkInvoicePaymentService).
 */
class BulkPayments extends Component
{
    public $date;
    public $mode_of_payment;
    public $account_id;
    public $reference_code;
    public $notes;
    public $exchange_rate;

    public $customer_id;        // optional filter
    public $search;

    /** invoice_id => true for ticked invoices */
    public $selected = [];
    /** invoice_id => amount received (prefilled with the balance on tick) */
    public $amounts = [];

    public const MAX_INVOICES_LISTED = 300;

    public function mount()
    {
        $this->date = now()->toDateString();
    }

    public function updatedAccountId()
    {
        // Invoices are listed per currency: a new account may mean a new currency.
        $this->selected = [];
        $this->amounts = [];
        $account = $this->account();
        $this->exchange_rate = $account && !BaseCurrencyRate::isBase($account->currency_id)
            ? BaseCurrencyRate::predefinedRate($account->currency_id)
            : null;
        $this->resetErrorBag();
    }

    /** Ticking prefills the amount with the balance; unticking clears it. */
    public function updatedSelected($value, $invoiceId)
    {
        if ($value) {
            if (blank($this->amounts[$invoiceId] ?? null)) {
                $this->amounts[$invoiceId] = $this->balanceText(Invoice::whereKey($invoiceId)->value('balance'));
            }
        } else {
            unset($this->amounts[$invoiceId], $this->selected[$invoiceId]);
        }
    }

    /** Typing an amount ticks the invoice. */
    public function updatedAmounts($value, $invoiceId)
    {
        if ($value !== '' && $value !== null) {
            $this->selected[$invoiceId] = true;
        }
    }

    public function selectAllShown()
    {
        foreach ($this->invoices() as $invoice) {
            $this->selected[$invoice->id] = true;
            if (blank($this->amounts[$invoice->id] ?? null)) {
                $this->amounts[$invoice->id] = $this->balanceText($invoice->balance);
            }
        }
    }

    public function clearSelection()
    {
        $this->selected = [];
        $this->amounts = [];
    }

    protected function balanceText($balance): string
    {
        return number_format(round((float) $balance, 2), 2, '.', '');
    }

    protected function account(): ?Account
    {
        return $this->account_id ? Account::with('currency')->find($this->account_id) : null;
    }

    protected function invoicesQuery()
    {
        $account = $this->account();

        return Invoice::with(['customer:id,name'])
            ->where('authorization', 'approved')
            ->where('balance', '>', 0)
            ->when($account, fn ($q) => $q->where('currency_id', $account->currency_id))
            ->when($this->customer_id, fn ($q) => $q->where('customer_id', $this->customer_id))
            ->when(filled($this->search), function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($w) => $w->where('invoice_number', 'like', $term)
                    ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term)));
            })
            ->orderBy('date')
            ->orderBy('id');
    }

    protected function invoices()
    {
        return $this->account_id ? $this->invoicesQuery()->limit(self::MAX_INVOICES_LISTED)->get() : collect();
    }

    /** invoice_id => amount, for ticked invoices (blank = full balance). */
    protected function plannedAmounts(): array
    {
        $ids = array_keys(array_filter($this->selected));
        if (!$ids) {
            return [];
        }

        $balances = Invoice::whereIn('id', $ids)->pluck('balance', 'id');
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

    public function pay(BulkInvoicePaymentService $service)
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
            'account_id' => 'receiving account',
        ]);

        $lines = collect($this->plannedAmounts())
            ->map(fn ($amount, $invoiceId) => ['invoice_id' => $invoiceId, 'amount' => $amount])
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

        $this->dispatchBrowserEvent('hide-bulkInvoicePaymentsModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => "{$result['count']} invoice payment(s) recorded, {$symbol}" . number_format($result['total'], 2)
                . " into {$account->name}. Balance now: {$symbol}" . number_format($result['balance_after'], 2) . '.',
        ]);
        $this->emit('invoicesPaid');
    }

    public function render()
    {
        $account = $this->account();
        $invoices = $this->invoices();
        $planned = $this->plannedAmounts();
        $total = round(array_sum($planned), 2);
        $balance = $account ? round((float) $account->balance, 2) : null;

        $lineErrors = [];
        foreach ($planned as $id => $amount) {
            $invoice = $invoices->firstWhere('id', $id);
            if ($invoice && $amount - round((float) $invoice->balance, 2) > 0.005) {
                $lineErrors[$id] = 'More than the balance';
            }
        }

        return view('livewire.invoices.bulk-payments', [
            'accounts' => Account::active()->where('account_type_id', 1)->with('currency')->orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
            'account' => $account,
            'invoices' => $invoices,
            'invoicesCapped' => $account && $invoices->count() >= self::MAX_INVOICES_LISTED,
            'planned' => $planned,
            'total' => $total,
            'accountBalance' => $balance,
            'lineErrors' => $lineErrors,
            'needsRate' => $account && !BaseCurrencyRate::isBase($account->currency_id),
        ]);
    }
}
