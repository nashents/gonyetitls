<?php

namespace App\Http\Livewire\Drivers;

use App\Models\Assignment;
use App\Models\Breakdown;
use App\Models\Horse;
use App\Models\ProblemCategory;
use App\Models\Trailer;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * A driver's Incident/Defect Reports (driver.breakdowns): the driver reports
 * from the driver dashboard, staff from the driver's record. Same records as
 * Fleet Management > Incident/Defect Reports (Breakdown); the workshop books
 * them in from there.
 */
class Breakdowns extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\HandlesReportAttachments;

    protected $listeners = ['reportAttachmentsChanged' => '$refresh'];

    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search' => ['except' => '']];

    public $driver;
    public $report_id;
    public $category = 'Breakdown';
    public $unit_type = 'Horse';
    public $selectedHorse;
    public $selectedTrailer;
    public $selectedVehicle;
    public $trip_id;
    public $problem_category_id;
    public $date;
    public $location;
    public $mileage;
    public $description;

    public $cancel_id;
    public $cancel_comment;

    public function mount($driver)
    {
        $this->driver = $driver;
    }

    protected function rules()
    {
        return [
            'category' => 'required|in:' . implode(',', Breakdown::CATEGORIES),
            'unit_type' => 'required|in:Horse,Trailer,Vehicle',
            'selectedHorse' => 'required_if:unit_type,Horse|nullable|integer',
            'selectedTrailer' => 'required_if:unit_type,Trailer|nullable|integer',
            'selectedVehicle' => 'required_if:unit_type,Vehicle|nullable|integer',
            'trip_id' => 'nullable|integer',
            'problem_category_id' => 'nullable|integer',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'mileage' => 'nullable|numeric|min:0',
            'description' => 'required|string|max:5000',
        ];
    }

    protected $messages = [
        'selectedHorse.required_if' => 'Select the horse.',
        'selectedTrailer.required_if' => 'Select the trailer.',
        'selectedVehicle.required_if' => 'Select the vehicle.',
    ];

    public function updatedUnitType()
    {
        $this->selectedHorse = $this->selectedTrailer = $this->selectedVehicle = null;
        $this->trip_id = null;
        $this->mileage = null;
    }

    public function updatedSelectedHorse($id)
    {
        $this->mileage = $id ? Horse::find($id)?->mileage : null;
    }

    public function updatedSelectedVehicle($id)
    {
        $this->mileage = $id ? Vehicle::find($id)?->mileage : null;
    }

    public function updatedSelectedTrailer($id)
    {
        $this->mileage = $id ? Trailer::find($id)?->mileage : null;
    }

    public function openAdd()
    {
        $this->resetForm();
        $this->date = now()->format('Y-m-d\TH:i');
        // The driver's current truck, so most reports need no unit picking
        $horseId = Assignment::where('driver_id', $this->driver->id)->where('status', 1)->latest('id')->value('horse_id');
        if ($horseId) {
            $this->selectedHorse = $horseId;
            $this->updatedSelectedHorse($horseId);
        }
        $this->dispatchBrowserEvent('show-breakdownModal');
    }

    public function edit($id)
    {
        $report = Breakdown::where('driver_id', $this->driver->id)->findOrFail($id);
        if (! $this->canChange($report)) {
            return $this->alert('error', 'Only open reports you reported can be edited.');
        }
        $this->resetForm();
        $this->report_id = $report->id;
        $this->category = $report->category ?: 'Breakdown';
        $this->unit_type = $report->unit_type ?: 'Horse';
        $this->selectedHorse = $report->horse_id;
        $this->selectedTrailer = $report->trailer_id;
        $this->selectedVehicle = $report->vehicle_id;
        $this->trip_id = $report->trip_id;
        $this->problem_category_id = $report->problem_category_id;
        $this->date = $report->date ? \Carbon\Carbon::parse($report->date)->format('Y-m-d\TH:i') : null;
        $this->location = $report->location;
        $this->mileage = $report->mileage;
        $this->description = $report->description;
        $this->dispatchBrowserEvent('show-breakdownModal');
    }

    public function save()
    {
        $this->validate();
        $this->validateAttachments();
        $editing = (bool) $this->report_id;

        $report = $editing ? Breakdown::where('driver_id', $this->driver->id)->findOrFail($this->report_id) : new Breakdown();
        if ($editing && ! $this->canChange($report)) {
            return;
        }
        if (! $editing) {
            $report->user_id = Auth::id();
            $report->breakdown_number = Breakdown::nextNumber();
            $report->report_status = Breakdown::OPEN;
        }

        $unit = match ($this->unit_type) {
            'Trailer' => Trailer::find($this->selectedTrailer),
            'Vehicle' => Vehicle::find($this->selectedVehicle),
            default => Horse::find($this->selectedHorse),
        };

        $report->category = $this->category;
        $report->unit_type = $this->unit_type;
        $report->horse_id = $this->unit_type === 'Horse' ? $this->selectedHorse : null;
        $report->trailer_id = $this->unit_type === 'Trailer' ? $this->selectedTrailer : null;
        $report->vehicle_id = $this->unit_type === 'Vehicle' ? $this->selectedVehicle : null;
        $report->transporter_id = $unit?->transporter_id;
        $report->driver_id = $this->driver->id;
        $report->trip_id = $this->trip_id ?: null;
        $report->problem_category_id = $this->problem_category_id ?: null;
        $report->date = $this->date;
        $report->location = $this->location;
        $report->mileage = $this->mileage === '' ? null : $this->mileage;
        $report->description = $this->description;
        $report->save();
        $files = $this->storeReportAttachments($report);

        $this->dispatchBrowserEvent('hide-breakdownModal');
        $this->alert('success', ($editing ? 'Report updated.' : 'Report sent. The workshop will book it in.') . ($files ? ' ' . $files . ' file(s) attached.' : ''));
        $this->resetForm();
    }

    public function confirmCancel($id)
    {
        $report = Breakdown::where('driver_id', $this->driver->id)->findOrFail($id);
        if (! $this->canChange($report)) {
            return $this->alert('error', 'Only open reports you reported can be cancelled.');
        }
        $this->cancel_id = $id;
        $this->cancel_comment = null;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('show-breakdownCancelModal');
    }

    public function cancel()
    {
        $this->validate(['cancel_comment' => 'required|string|max:1000'], ['cancel_comment.required' => 'Give a reason.']);
        $report = Breakdown::where('driver_id', $this->driver->id)->findOrFail($this->cancel_id);
        if ($this->canChange($report)) {
            $report->close(Breakdown::CANCELLED, $this->cancel_comment);
            $this->alert('success', 'Report ' . $report->breakdown_number . ' cancelled.');
        }
        $this->dispatchBrowserEvent('hide-breakdownCancelModal');
        $this->cancel_id = $this->cancel_comment = null;
    }

    /** Open reports: by the reporter or an admin. */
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
        $this->reset(['report_id', 'selectedHorse', 'selectedTrailer', 'selectedVehicle', 'trip_id', 'problem_category_id',
            'date', 'location', 'mileage', 'description', 'attachments']);
        $this->category = 'Breakdown';
        $this->unit_type = 'Horse';
        $this->resetErrorBag();
    }

    protected function alert(string $type, string $message)
    {
        $this->dispatchBrowserEvent('alert', ['type' => $type, 'message' => $message]);
    }

    /** This year's trips of the driver, narrowed to the picked unit. */
    protected function trips()
    {
        return Trip::select('id', 'trip_number', 'trip_ref', 'start_date', 'customer_id', 'loading_point_id', 'offloading_point_id', 'horse_id', 'vehicle_id')
            ->with(['customer:id,name', 'loading_point:id,name', 'offloading_point:id,name'])
            ->where('driver_id', $this->driver->id)
            ->where(fn ($q) => $q->whereYear('start_date', date('Y'))->when($this->trip_id, fn ($k) => $k->orWhere('id', $this->trip_id)))
            ->when($this->unit_type === 'Horse' && $this->selectedHorse, fn ($q) => $q->where('horse_id', $this->selectedHorse))
            ->when($this->unit_type === 'Vehicle' && $this->selectedVehicle, fn ($q) => $q->where('vehicle_id', $this->selectedVehicle))
            ->when($this->unit_type === 'Trailer' && $this->selectedTrailer, fn ($q) => $q->whereHas('trailers', fn ($t) => $t->where('trailers.id', $this->selectedTrailer)))
            ->orderByDesc('start_date')
            ->get();
    }

    public function render()
    {
        $keep = array_filter([$this->selectedHorse, $this->selectedTrailer, $this->selectedVehicle]);
        $units = match ($this->unit_type) {
            'Trailer' => Trailer::selectable($keep)->orderByIdentifier('asc')->get(),
            'Vehicle' => Vehicle::selectable($keep)->orderByIdentifier('asc')->get(),
            default => Horse::selectable($keep)->orderByIdentifier('asc')->get(),
        };

        $reports = Breakdown::with(['horse', 'trailer', 'vehicle', 'trip', 'booking', 'problem_category'])
            ->withCount('attachments')
            ->where('driver_id', $this->driver->id)
            ->when(filled($this->search), function ($q) {
                $term = '%' . $this->search . '%';
                $q->where(fn ($q) => $q->where('breakdown_number', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('category', 'like', $term));
            })
            ->orderByRaw("CASE report_status WHEN 'open' THEN 0 WHEN 'booked' THEN 1 ELSE 2 END")
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.drivers.breakdowns', [
            'breakdowns' => $reports,
            'units' => $units,
            'trips' => $this->trips(),
            'problem_categories' => ProblemCategory::orderBy('name')->get(),
        ]);
    }
}
