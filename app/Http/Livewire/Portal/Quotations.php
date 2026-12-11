<?php

namespace App\Http\Livewire\Portal;

use App\Support\CustomerPortal;
use Livewire\Component;
use Livewire\WithPagination;

/** Customer Portal > Quotations (and sales orders converted from them). */
class Quotations extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $status = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function updating($name)
    {
        if (in_array($name, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $today = now()->format('Y-m-d');
        $query = CustomerPortal::quotations()->with('currency:id,name,symbol');

        match ($this->status) {
            'valid' => $query->where('status', true)->where(fn ($q) => $q->whereNull('expiry')->orWhere('expiry', '>=', $today)),
            'expired' => $query->where('status', true)->whereNotNull('expiry')->where('expiry', '<', $today),
            'closed' => $query->where('status', false),
            'sales_order' => $query->whereNotNull('sales_order_number')->where('sales_order_number', '!=', ''),
            default => null,
        };

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(fn ($q) => $q->where('quotation_number', 'like', $term)
                ->orWhere('sales_order_number', 'like', $term)
                ->orWhere('subheading', 'like', $term)
                ->orWhere('custom_ref', 'like', $term));
        }

        $quotations = $query->orderByDesc('date')->orderByDesc('id')->paginate(15);

        return view('livewire.portal.quotations', ['quotations' => $quotations]);
    }
}
