<?php

namespace App\Http\Livewire\Portal;

use App\Support\CustomerPortal;
use Livewire\Component;
use Livewire\WithPagination;

/** Customer Portal > Invoices. Approved invoices only. */
class Invoices extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $status = '';
    public $currency = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'currency' => ['except' => ''],
    ];

    public function updating($name)
    {
        if (in_array($name, ['search', 'status', 'currency'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $today = now()->format('Y-m-d');

        // Amount due / overdue per currency (header cards)
        $summary = CustomerPortal::openInvoices()
            ->selectRaw('currency_id, COUNT(*) as open_count, SUM(balance) as due,
                SUM(CASE WHEN expiry IS NOT NULL AND expiry < ? THEN balance ELSE 0 END) as overdue,
                SUM(CASE WHEN expiry IS NOT NULL AND expiry < ? THEN 1 ELSE 0 END) as overdue_count', [$today, $today])
            ->groupBy('currency_id')
            ->get();
        $currencies = CustomerPortal::currencies();

        $query = CustomerPortal::invoices()->with('currency:id,name,symbol');

        match ($this->status) {
            'open' => $query->whereIn('status', ['Unpaid', 'Partial'])->where('balance', '>', 0),
            'overdue' => $query->whereIn('status', ['Unpaid', 'Partial'])->where('balance', '>', 0)
                ->whereNotNull('expiry')->where('expiry', '<', $today),
            'Unpaid', 'Partial', 'Paid' => $query->where('status', $this->status),
            default => null,
        };

        if ($this->currency !== '') {
            $query->where('currency_id', (int) $this->currency);
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(fn ($q) => $q->where('invoice_number', 'like', $term)
                ->orWhere('purchase_order_number', 'like', $term)
                ->orWhere('custom_ref', 'like', $term));
        }

        $invoices = $query->orderByDesc('date')->orderByDesc('id')->paginate(15);

        return view('livewire.portal.invoices', [
            'invoices' => $invoices,
            'summary' => $summary,
            'currencies' => $currencies,
        ]);
    }
}
