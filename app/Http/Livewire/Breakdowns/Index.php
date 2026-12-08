<?php

namespace App\Http\Livewire\Breakdowns;

use App\Exports\BreakdownsExport;
use App\Models\Breakdown;
use App\Models\Driver;
use App\Models\Horse;
use App\Models\ProblemCategory;
use App\Models\Trailer;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Fleet Management > Incident/Defect Reports: every report (driver, trip,
 * fleet manager) in one list. Fleet managers report here; the workshop books
 * reports in (Create Booking prefilled via ?report=ID). Status follows the
 * booking (BookingObserver), or is closed/cancelled here.
 */
class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;
    use \App\Http\Livewire\Concerns\HandlesReportAttachments;

    protected $listeners = ['reportAttachmentsChanged' => '$refresh'];

    protected $paginationTheme = 'bootstrap';

    // Filters
    public $search;
    public $statusFilter = 'active'; // active = open + booked
    public $categoryFilter = '';
    public $unitFilter = '';
    protected $queryString = ['search' => ['except' => ''], 'unitFilter' => ['except' => '']];

    // Form
    public $report_id;
    public $category = 'Defect';
    public $unit_type = 'Horse';
    public $horse_id;
    public $trailer_id;
    public $vehicle_id;
    public $searchUnit;
    public $driver_id;
    public $searchDriver;
    public $problem_category_id;
    public $date;
    public $location;
    public $mileage;
    public $description;

    // Close / cancel
    public $close_id;
    public $close_status = Breakdown::RESOLVED;
    public $close_comment;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingUnitFilter()
    {
        $this->resetPage();
    }

    protected function rules()
    {
        return [
            'category' => 'required|in:' . implode(',', Breakdown::CATEGORIES),
            'unit_type' => 'required|in:Horse,Trailer,Vehicle',
            'horse_id' => 'required_if:unit_type,Horse|nullable|integer',
            'trailer_id' => 'required_if:unit_type,Trailer|nullable|integer',
            'vehicle_id' => 'required_if:unit_type,Vehicle|nullable|integer',
            'driver_id' => 'nullable|integer',
            'problem_category_id' => 'nullable|integer',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'mileage' => 'nullable|numeric|min:0',
            'description' => 'required|string|max:5000',
        ];
    }

    protected $messages = [
        'horse_id.required_if' => 'Select the horse.',
        'trailer_id.required_if' => 'Select the trailer.',
        'vehicle_id.required_if' => 'Select the vehicle.',
        'description.required' => 'Describe what happened or what is wrong.',
    ];

    public function updatedUnitType()
    {
        $this->horse_id = $this->trailer_id = $this->vehicle_id = null;
        $this->searchUnit = null;
        $this->mileage = null;
    }

    public function updatedHorseId($id)
    {
        $this->mileage = $id ? Horse::find($id)?->mileage : null;
    }

    public function updatedTrailerId($id)
    {
        $this->mileage = $id ? Trailer::find($id)?->mileage : null;
    }

    public function updatedVehicleId($id)
    {
        $this->mileage = $id ? Vehicle::find($id)?->mileage : null;
    }

    public function openAdd()
    {
        $this->resetForm();
        $this->date = now()->format('Y-m-d\TH:i');
        $this->dispatchBrowserEvent('show-reportModal');
    }

    public function edit($id)
    {
        $report = Breakdown::findOrFail($id);
        if (! $this->canChange($report)) {
            return $this->alert('error', 'Only the reporter or an admin can edit an open report.');
        }

        $this->resetForm();
        $this->report_id = $report->id;
        $this->category = $report->category ?: 'Breakdown';
        $this->unit_type = $report->unit_type ?: 'Horse';
        $this->horse_id = $report->horse_id;
        $this->trailer_id = $report->trailer_id;
        $this->vehicle_id = $report->vehicle_id;
        $this->driver_id = $report->driver_id;
        $this->problem_category_id = $report->problem_category_id;
        $this->date = $report->date ? \Carbon\Carbon::parse($report->date)->format('Y-m-d\TH:i') : null;
        $this->location = $report->location;
        $this->mileage = $report->mileage;
        $this->description = $report->description;
        $this->dispatchBrowserEvent('show-reportModal');
    }

    public function save()
    {
        $this->validate();
        $this->validateAttachments();
        $editing = (bool) $this->report_id;

        $saved = DB::transaction(function () {
            $report = $this->report_id ? Breakdown::lockForUpdate()->findOrFail($this->report_id) : new Breakdown();

            if ($report->exists && ! $this->canChange($report)) {
                return null;
            }

            if (! $report->exists) {
                $report->user_id = Auth::id();
                $report->breakdown_number = Breakdown::nextNumber();
                $report->report_status = Breakdown::OPEN;
            }

            $unit = match ($this->unit_type) {
                'Trailer' => Trailer::find($this->trailer_id),
                'Vehicle' => Vehicle::find($this->vehicle_id),
                default => Horse::find($this->horse_id),
            };

            $report->category = $this->category;
            $report->unit_type = $this->unit_type;
            $report->horse_id = $this->unit_type === 'Horse' ? $this->horse_id : null;
            $report->trailer_id = $this->unit_type === 'Trailer' ? $this->trailer_id : null;
            $report->vehicle_id = $this->unit_type === 'Vehicle' ? $this->vehicle_id : null;
            $report->transporter_id = $unit?->transporter_id;
            $report->driver_id = $this->driver_id ?: null;
            $report->problem_category_id = $this->problem_category_id ?: null;
            $report->date = $this->date;
            $report->location = $this->location;
            $report->mileage = $this->mileage === '' ? null : $this->mileage;
            $report->description = $this->description;
            $report->save();

            return $report;
        });

        $files = $saved ? $this->storeReportAttachments($saved) : 0;

        $this->dispatchBrowserEvent('hide-reportModal');
        $this->alert('success', ($editing ? 'Report updated.' : 'Report saved. The workshop can now book it in.') . ($files ? ' ' . $files . ' file(s) attached.' : ''));
        $this->resetForm();
    }

    /** Close (resolved without a booking) or cancel (reported in error). */
    public function confirmClose($id, $status = Breakdown::RESOLVED)
    {
        $report = Breakdown::findOrFail($id);
        if (! $this->canChange($report)) {
            return $this->alert('error', 'Only the reporter or an admin can close an open report.');
        }
        $this->close_id = $id;
        $this->close_status = $status === Breakdown::CANCELLED ? Breakdown::CANCELLED : Breakdown::RESOLVED;
        $this->close_comment = null;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('show-closeReportModal');
    }

    public function close()
    {
        $this->validate(['close_comment' => 'required|string|max:1000'], ['close_comment.required' => 'Add a comment.']);

        $report = Breakdown::findOrFail($this->close_id);
        if ($this->canChange($report)) {
            $report->close($this->close_status, $this->close_comment);
            $this->alert('success', 'Report ' . $report->breakdown_number . ' ' . strtolower($report->status_label) . '.');
        }

        $this->dispatchBrowserEvent('hide-closeReportModal');
        $this->close_id = $this->close_comment = null;
    }

    public function bookIn($id)
    {
        $report = Breakdown::findOrFail($id);
        if ($report->report_status !== Breakdown::OPEN) {
            return $this->alert('error', 'This report is already ' . strtolower($report->status_label) . '.');
        }
        if (! $report->equipment()) {
            return $this->alert('error', 'Edit the report and pick the horse, trailer or vehicle before booking it in.');
        }

        return redirect()->route('bookings.create', ['report' => $report->id]);
    }

    public function exportExcel()
    {
        return Excel::download(
            new BreakdownsExport($this->statusFilter, $this->categoryFilter, $this->unitFilter, $this->search),
            'incident_defect_reports_' . now()->format('Y_m_d') . '.xlsx'
        );
    }

    /** Open reports can be edited/closed by the reporter or an admin. */
    public function canChange(Breakdown $report): bool
    {
        if ($report->report_status !== Breakdown::OPEN) {
            return false;
        }
        $user = Auth::user();

        return $report->user_id == $user->id
            || $user->is_admin
            || $user->roles->pluck('name')->contains('Super Admin');
    }

    protected function resetForm()
    {
        $this->reset(['report_id', 'horse_id', 'trailer_id', 'vehicle_id', 'searchUnit', 'driver_id', 'searchDriver',
            'problem_category_id', 'date', 'location', 'mileage', 'description', 'attachments']);
        $this->category = 'Defect';
        $this->unit_type = 'Horse';
        $this->resetErrorBag();
    }

    protected function alert(string $type, string $message)
    {
        $this->dispatchBrowserEvent('alert', ['type' => $type, 'message' => $message]);
    }

    protected function units()
    {
        $keep = array_filter([$this->horse_id, $this->trailer_id, $this->vehicle_id]);

        $query = match ($this->unit_type) {
            'Trailer' => Trailer::selectable($keep)->operational(),
            'Vehicle' => Vehicle::selectable($keep)->operational(),
            default => Horse::selectable($keep)->operational(),
        };

        if (filled($this->searchUnit)) {
            $query->where(fn ($q) => $q->where('registration_number', 'like', '%' . $this->searchUnit . '%')
                ->orWhere('fleet_number', 'like', '%' . $this->searchUnit . '%'));
        }

        return $query->orderByIdentifier('asc')->get();
    }

    protected function drivers()
    {
        return Driver::selectable(array_filter([$this->driver_id]))
            ->with('employee:id,name,surname')
            ->when(filled($this->searchDriver), fn ($q) => $q->whereHas('employee', fn ($e) => $e
                ->where('name', 'like', '%' . $this->searchDriver . '%')
                ->orWhere('surname', 'like', '%' . $this->searchDriver . '%')))
            ->get()
            ->sortBy(fn ($d) => $d->employee?->name . ' ' . $d->employee?->surname);
    }

    public function render()
    {
        $reports = Breakdown::with(['horse', 'trailer', 'vehicle', 'user', 'driver.employee', 'problem_category', 'booking', 'trip'])
            ->withCount('attachments')
            // A dashboard drill-down shows the metric rows whatever the status/category/unit filters say
            ->when($this->dashboardMetricActive(Breakdown::class),
                fn ($q) => $this->applyDashboardMetric($q)->listFilter('all', null, null, $this->search),
                fn ($q) => $q->listFilter($this->statusFilter, $this->categoryFilter, $this->unitFilter, $this->search))
            ->paginate(10);

        return view('livewire.breakdowns.index', [
            'reports' => $reports,
            'openCount' => Breakdown::open()->count(),
            'units' => $this->units(),
            'drivers' => $this->drivers(),
            'problem_categories' => ProblemCategory::orderBy('name')->get(),
        ]);
    }
}
