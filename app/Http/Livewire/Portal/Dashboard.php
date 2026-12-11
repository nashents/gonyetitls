<?php

namespace App\Http\Livewire\Portal;

use App\Support\CustomerPortal;
use Livewire\Component;
use Livewire\WithPagination;

/** Customer Portal > Freight Jobs list. */
class Dashboard extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $status = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = CustomerPortal::jobs()->with('shipments:id,freight_job_id,eta,etd');

        match ($this->status) {
            'open' => $query->whereNotIn('status', ['delivered', 'invoiced', 'closed', 'cancelled']),
            'customs' => $query->whereIn('status', ['customs_clearance', 'port_storage']),
            'delivered' => $query->whereIn('status', ['delivered', 'invoiced', 'closed']),
            'cancelled' => $query->where('status', 'cancelled'),
            default => null,
        };

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(fn ($q) => $q->where('job_number', 'like', $term)
                ->orWhere('customer_reference', 'like', $term)
                ->orWhere('origin', 'like', $term)
                ->orWhere('destination', 'like', $term));
        }

        $jobs = $query->orderByDesc('opened_at')->orderByDesc('id')->paginate(10);

        return view('livewire.portal.dashboard', ['jobs' => $jobs]);
    }
}
