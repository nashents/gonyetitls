<?php

namespace App\Http\Livewire\Portal;

use App\Models\Receipt;
use App\Support\CustomerPortal;
use Livewire\Component;
use Livewire\WithPagination;

/** Customer Portal > Payments received from the customer. */
class Payments extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $currency = '';
    public $from = '';
    public $to = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'currency' => ['except' => ''],
        'from' => ['except' => ''],
        'to' => ['except' => ''],
    ];

    public function updating($name)
    {
        if (in_array($name, ['search', 'currency', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters()
    {
        $this->reset(['search', 'currency', 'from', 'to']);
        $this->resetPage();
    }

    public function render()
    {
        $currencies = CustomerPortal::currencies();

        // Received this year, per currency (header cards)
        $totals = CustomerPortal::payments()
            ->where('date', '>=', now()->startOfYear()->format('Y-m-d'))
            ->selectRaw('currency_id, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('currency_id')->get();

        $query = CustomerPortal::payments()->with([
            'currency:id,name,symbol',
            'invoice' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'invoice_number'),
        ]);

        if ($this->currency !== '') {
            $query->where('currency_id', (int) $this->currency);
        }
        if ($this->from) {
            $query->where('date', '>=', $this->from);
        }
        if ($this->to) {
            $query->where('date', '<=', $this->to);
        }
        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(fn ($q) => $q->where('payment_number', 'like', $term)
                ->orWhere('reference_code', 'like', $term)
                ->orWhereHas('invoice', fn ($i) => $i->withoutGlobalScopes()->where('invoice_number', 'like', $term)));
        }

        $payments = $query->orderByDesc('date')->orderByDesc('id')->paginate(15);

        $receiptFor = Receipt::withoutGlobalScopes()
            ->whereIn('payment_id', $payments->pluck('id'))
            ->whereNull('deleted_at')
            ->pluck('payment_id')->flip();

        return view('livewire.portal.payments', [
            'payments' => $payments,
            'currencies' => $currencies,
            'totals' => $totals,
            'receiptFor' => $receiptFor,
        ]);
    }
}
