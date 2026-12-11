<?php

namespace App\Http\Livewire\Portal;

use App\Support\CustomerPortal;
use Livewire\Component;
use Livewire\WithPagination;

/** Customer Portal > Trips list. */
class Trips extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $status = '';
    public $from = '';
    public $to = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'from' => ['except' => ''],
        'to' => ['except' => ''],
    ];

    public function updating($name)
    {
        if (in_array($name, ['search', 'status', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters()
    {
        $this->reset(['search', 'status', 'from', 'to']);
        $this->resetPage();
    }

    public function render()
    {
        $query = CustomerPortal::trips()->with([
            'fromDestination.country',
            'toDestination.country',
            'loading_point:id,name',
            'offloading_point:id,name',
            'horse:id,registration_number',
            'cargo:id,name',
            'units_of_measure:id,name,abbreviation',
        ]);

        if ($this->status === 'active') {
            $query->whereIn('trip_status', ['Loading Point', 'Loaded', 'InTransit', 'Offloading Point', 'OnHold']);
        } elseif ($this->status === 'Scheduled') {
            $query->where(fn ($q) => $q->where('trip_status', 'Scheduled')->orWhereNull('trip_status'));
        } elseif ($this->status !== '') {
            $query->where('trip_status', $this->status);
        }

        if ($this->from) {
            $query->where('start_date', '>=', $this->from);
        }
        if ($this->to) {
            $query->where('start_date', '<=', $this->to . ' 23:59:59');
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(fn ($q) => $q->where('trip_number', 'like', $term)
                ->orWhere('trip_ref', 'like', $term)
                ->orWhere('manifest_number', 'like', $term)
                ->orWhere('container_number', 'like', $term)
                ->orWhereHas('horse', fn ($h) => $h->withoutGlobalScopes()->where('registration_number', 'like', $term))
                ->orWhereHas('fromDestination', fn ($d) => $d->withoutGlobalScopes()->where('city', 'like', $term))
                ->orWhereHas('toDestination', fn ($d) => $d->withoutGlobalScopes()->where('city', 'like', $term)));
        }

        $trips = $query->orderByDesc('start_date')->orderByDesc('id')->paginate(15);

        return view('livewire.portal.trips', ['trips' => $trips]);
    }
}
