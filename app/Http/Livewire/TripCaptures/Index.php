<?php

namespace App\Http\Livewire\TripCaptures;

use App\Models\Assignment;
use App\Models\Cargo;
use App\Models\Customer;
use App\Models\Destination;
use App\Models\DriverTripCapture;
use App\Models\Horse;
use App\Models\LoadingPoint;
use App\Models\OffloadingPoint;
use App\Models\Trailer;
use App\Support\DriverRestrictions;
use App\Support\MenuContext;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * Trips > Capture Trip (drivers) and Trips > Driver Captures (reviewers).
 * Drivers record a trip with driver-safe fields only and see their own
 * captures. Reviewers (same people who manage trip authorization) see all
 * captures, open one in Create Trip prefilled, or reject it.
 */
class Index extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    // Access is worked out from the signed-in user on every request (see
    // access()): public Livewire properties can be changed by the browser.
    private $accessCache;

    public $statusFilter = DriverTripCapture::PENDING;
    public $search = '';

    // Capture form (driver-safe fields only)
    public $horse_id;
    public $trailer_ids = [];
    public $customer_id;
    public $customer_name;
    public $cargo_id;
    public $cargo_description;
    public $from_destination_id;
    public $to_destination_id;
    public $loading_point_id;
    public $offloading_point_id;
    public $loading_place;
    public $offloading_place;
    public $start_date;
    public $offloaded = false;
    public $end_date;
    public $quantity;
    public $weight;
    public $offloaded_quantity;
    // Solid / Liquid measures (cargo_type follows the picked cargo's type)
    public $cargo_type;
    public $net_weight;
    public $offloaded_weight;
    public $litreage;
    public $litreage_at_20;
    public $temperature;
    public $offloaded_litreage;
    public $offloaded_litreage_at_20;
    public $pod_numbers;
    public $notes;
    public $pods = [];

    // View / reject
    public $viewing_id;
    public $rejecting_id;
    public $rejection_reason;

    protected $queryString = [
        'statusFilter' => ['except' => DriverTripCapture::PENDING],
        'search' => ['except' => ''],
    ];

    /** @return array{driver: bool, driverId: ?int, review: bool} */
    private function access(): array
    {
        if ($this->accessCache === null) {
            $user = Auth::user();
            $isDriver = DriverRestrictions::isRestrictedDriver($user);
            $ctx = $user ? MenuContext::build($user) : [];

            // Same people who see Pending/Approved Trips in the menu.
            $this->accessCache = [
                'driver' => $isDriver,
                'driverId' => DriverRestrictions::ownDriverId($user),
                'review' => ! $isDriver && (
                    ($ctx['isAdmin'] ?? false) || ($ctx['isSuperAdmin'] ?? false)
                    || ($ctx['isSystemAdmin'] ?? false) || ($ctx['hasTLDeptHead'] ?? false)
                ),
            ];
        }
        return $this->accessCache;
    }

    private function isDriver(): bool
    {
        return $this->access()['driver'];
    }

    private function driverId(): ?int
    {
        return $this->access()['driverId'];
    }

    private function canReview(): bool
    {
        return $this->access()['review'];
    }

    public function mount()
    {
        if (! $this->isDriver() && ! $this->canReview()) {
            abort(403, 'Only drivers and trip approvers can open driver trip captures.');
        }

        // Drivers see all their own captures by default.
        if ($this->isDriver() && ! request()->has('statusFilter')) {
            $this->statusFilter = '';
        }

        $this->resetForm();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    private function resetForm(): void
    {
        $this->reset([
            'trailer_ids', 'customer_id', 'customer_name', 'cargo_id', 'cargo_description',
            'from_destination_id', 'to_destination_id', 'loading_point_id', 'offloading_point_id',
            'loading_place', 'offloading_place', 'end_date', 'quantity', 'weight',
            'offloaded_quantity', 'pod_numbers', 'notes', 'pods',
            'cargo_type', 'net_weight', 'offloaded_weight', 'litreage', 'litreage_at_20', 'temperature',
            'offloaded_litreage', 'offloaded_litreage_at_20',
        ]);
        $this->offloaded = false;
        $this->start_date = now()->toDateString();
        $this->resetErrorBag();

        // Prefill the driver's current horse and its trailers.
        $this->horse_id = null;
        if ($this->driverId()) {
            $assignment = Assignment::where('driver_id', $this->driverId())->where('status', 1)
                ->whereNotNull('horse_id')->latest()->first();
            if ($assignment) {
                $this->horse_id = $assignment->horse_id;
                $this->prefillTrailers($assignment->horse_id);
            }
        }
    }

    public function openCapture()
    {
        $this->resetForm();
        $this->dispatchBrowserEvent('show-captureModal');
    }

    /** The cargo's own type decides which measures the driver fills in. */
    public function updatedCargoId($id)
    {
        $type = $id ? Cargo::whereKey($id)->value('type') : null;
        if (in_array($type, ['Solid', 'Liquid'], true)) {
            $this->cargo_type = $type;
        }
    }

    public function updatedHorseId($id)
    {
        $this->trailer_ids = [];
        if ($id) {
            $this->prefillTrailers($id);
        }
    }

    private function prefillTrailers($horseId): void
    {
        $horse = Horse::find($horseId);
        if ($horse && method_exists($horse, 'trailer_assignments')) {
            $this->trailer_ids = $horse->trailer_assignments->where('status', 1)
                ->pluck('trailer_id')->filter()->map(fn ($v) => (string) $v)->values()->all();
        }
    }

    protected function rules()
    {
        return [
            'horse_id' => 'required|exists:horses,id',
            'trailer_ids' => 'array',
            'trailer_ids.*' => 'exists:trailers,id',
            'customer_id' => 'nullable|exists:customers,id',
            'customer_name' => 'nullable|string|max:255|required_without:customer_id',
            'cargo_id' => 'nullable|exists:cargos,id',
            'cargo_description' => 'nullable|string|max:255|required_without:cargo_id',
            'from_destination_id' => 'nullable|exists:destinations,id',
            'to_destination_id' => 'nullable|exists:destinations,id',
            'loading_point_id' => 'nullable|exists:loading_points,id',
            'offloading_point_id' => 'nullable|exists:offloading_points,id',
            'loading_place' => 'nullable|string|max:255',
            'offloading_place' => 'nullable|string|max:255',
            'start_date' => 'required|date|before_or_equal:today',
            'offloaded' => 'boolean',
            'end_date' => 'nullable|date|after_or_equal:start_date|before_or_equal:today|required_if:offloaded,true',
            'quantity' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'offloaded_quantity' => 'nullable|numeric|min:0',
            'cargo_type' => 'required|in:Solid,Liquid',
            'net_weight' => 'nullable|numeric|min:0',
            'offloaded_weight' => 'nullable|numeric|min:0',
            'litreage' => 'nullable|numeric|min:0',
            'litreage_at_20' => 'nullable|numeric|min:0',
            'temperature' => 'nullable|numeric|between:-50,150',
            'offloaded_litreage' => 'nullable|numeric|min:0',
            'offloaded_litreage_at_20' => 'nullable|numeric|min:0',
            'pod_numbers' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'pods' => 'array|max:10',
            'pods.*' => 'file|mimes:jpg,jpeg,png,webp,heic,pdf|max:10240',
        ];
    }

    protected $messages = [
        'customer_name.required_without' => 'Pick the client or type their name.',
        'cargo_description.required_without' => 'Pick the cargo or describe it.',
        'end_date.required_if' => 'Enter the date you offloaded.',
        'horse_id.required' => 'Pick the horse you used.',
        'cargo_type.required' => 'Say whether the cargo is solid or liquid.',
    ];

    public function store()
    {
        abort_unless($this->isDriver() && $this->driverId(), 403);

        // A listed cargo's own type always wins over what was picked on screen.
        $this->updatedCargoId($this->cargo_id);

        $this->validate();

        if (! $this->from_destination_id && ! $this->loading_point_id && blank($this->loading_place)) {
            $this->addError('loading_place', 'Say where you loaded (town, loading point or place).');
            return;
        }
        if (! $this->to_destination_id && ! $this->offloading_point_id && blank($this->offloading_place)) {
            $this->addError('offloading_place', 'Say where you offloaded or are going.');
            return;
        }

        $files = [];
        foreach ((array) $this->pods as $file) {
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'pod';
            $name = $base . '_' . time() . '_' . Str::random(5) . '.' . strtolower($file->getClientOriginalExtension());
            $file->storeAs('/documents', $name, 'my_files');
            $files[] = $name;
        }

        $solid = $this->cargo_type !== 'Liquid';
        $val = fn ($v) => $v === '' ? null : $v;

        $user = Auth::user();
        $capture = DriverTripCapture::create([
            'company_id' => $user->employee->company_id ?? null,
            'user_id' => $user->id,
            'driver_id' => $this->driverId(),
            'horse_id' => $this->horse_id,
            'trailer_ids' => array_values(array_map('intval', array_filter((array) $this->trailer_ids))),
            'customer_id' => $this->customer_id ?: null,
            'customer_name' => $this->customer_id ? null : $this->customer_name,
            'cargo_id' => $this->cargo_id ?: null,
            'cargo_description' => $this->cargo_description ?: null,
            'from_destination_id' => $this->from_destination_id ?: null,
            'to_destination_id' => $this->to_destination_id ?: null,
            'loading_point_id' => $this->loading_point_id ?: null,
            'offloading_point_id' => $this->offloading_point_id ?: null,
            'loading_place' => $this->loading_place ?: null,
            'offloading_place' => $this->offloading_place ?: null,
            'start_date' => $this->start_date,
            'offloaded' => (bool) $this->offloaded,
            'end_date' => $this->offloaded ? $this->end_date : null,
            // Only the measures for the cargo's type are kept.
            'cargo_type' => $this->cargo_type,
            'quantity' => $solid ? $val($this->quantity) : null,
            'weight' => $solid ? $val($this->weight) : null,
            'net_weight' => $solid ? $val($this->net_weight) : null,
            'offloaded_quantity' => $solid && $this->offloaded ? $val($this->offloaded_quantity) : null,
            'offloaded_weight' => $solid && $this->offloaded ? $val($this->offloaded_weight) : null,
            'litreage' => $solid ? null : $val($this->litreage),
            'litreage_at_20' => $solid ? null : $val($this->litreage_at_20),
            'temperature' => $solid ? null : $val($this->temperature),
            'offloaded_litreage' => ! $solid && $this->offloaded ? $val($this->offloaded_litreage) : null,
            'offloaded_litreage_at_20' => ! $solid && $this->offloaded ? $val($this->offloaded_litreage_at_20) : null,
            'pod_numbers' => $this->pod_numbers ?: null,
            'attachments' => $files,
            'notes' => $this->notes ?: null,
            'status' => DriverTripCapture::PENDING,
        ]);
        // From the row's own id, so two drivers saving at once never share a reference.
        $capture->update(['reference' => DriverTripCapture::referenceFor($capture->id)]);

        // Email the reviewers after the driver gets the response (SMTP is slow);
        // a mail failure never loses the capture.
        try {
            \App\Services\Trips\DriverTripCaptureNotifier::queueAfterResponse($capture->id);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Driver trip capture email failed: ' . $e->getMessage());
        }

        $this->resetForm();
        $this->dispatchBrowserEvent('hide-captureModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Trip captured. An admin will review it and create the trip.'),
        ]);
    }

    /** Drivers may withdraw their own capture while it is still pending. */
    public function withdraw($id)
    {
        $capture = DriverTripCapture::findOrFail($id);
        abort_unless($this->isDriver() && (int) $capture->driver_id === (int) $this->driverId() && $capture->isPending(), 403);

        $capture->delete();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Capture withdrawn.')]);
    }

    public function view($id)
    {
        $capture = $this->findVisible($id);
        $this->viewing_id = $capture->id;
        $this->dispatchBrowserEvent('show-captureViewModal');
    }

    public function showReject($id)
    {
        abort_unless($this->canReview(), 403);
        $this->rejecting_id = $id;
        $this->rejection_reason = null;
        $this->resetErrorBag();
        $this->dispatchBrowserEvent('show-captureRejectModal');
    }

    public function reject()
    {
        abort_unless($this->canReview(), 403);
        $this->validate(['rejection_reason' => 'required|string|max:1000']);

        $capture = DriverTripCapture::findOrFail($this->rejecting_id);
        if (! $capture->isPending()) {
            $this->dispatchBrowserEvent('hide-captureRejectModal');
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('This capture was already reviewed.')]);
            return;
        }

        $capture->update([
            'status' => DriverTripCapture::REJECTED,
            'rejection_reason' => $this->rejection_reason,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        $this->rejecting_id = null;
        $this->dispatchBrowserEvent('hide-captureRejectModal');
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Capture rejected.')]);
    }

    private function findVisible($id): DriverTripCapture
    {
        $capture = DriverTripCapture::findOrFail($id);
        if (! $this->canReview() && (int) $capture->driver_id !== (int) $this->driverId()) {
            abort(403);
        }
        return $capture;
    }

    private function listQuery()
    {
        $term = trim((string) $this->search);

        return DriverTripCapture::query()
            ->with(['driver.employee:id,name,surname', 'horse', 'customer:id,name', 'cargo:id,name',
                'fromDestination.country', 'toDestination.country', 'loadingPoint:id,name', 'offloadingPoint:id,name', 'trip:id,trip_number'])
            ->when(! $this->canReview(), fn ($q) => $q->where('driver_id', $this->driverId() ?: 0))
            ->when(filled($this->statusFilter), fn ($q) => $q->where('status', $this->statusFilter))
            ->when(filled($term), function ($q) use ($term) {
                $q->where(function ($w) use ($term) {
                    $w->where('reference', 'like', "%{$term}%")
                        ->orWhere('customer_name', 'like', "%{$term}%")
                        ->orWhere('pod_numbers', 'like', "%{$term}%")
                        ->orWhere('loading_place', 'like', "%{$term}%")
                        ->orWhere('offloading_place', 'like', "%{$term}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('horse', fn ($h) => $h->where('registration_number', 'like', "%{$term}%")
                            ->orWhere('fleet_number', 'like', "%{$term}%"))
                        ->orWhereHas('driver.employee', fn ($e) => $e->whereRaw("concat_ws(' ', name, surname) like ?", ["%{$term}%"]));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function render()
    {
        $formLists = [];
        if ($this->isDriver()) {
            $driver = \App\Models\Driver::find($this->driverId());
            $transporterId = $driver->transporter_id ?? null;

            $formLists = [
                'horses' => Horse::selectable($this->horse_id ? [$this->horse_id] : [])
                    ->where('archive', 0)
                    ->when($transporterId, fn ($q) => $q->where('transporter_id', $transporterId))
                    ->orderByIdentifier('asc')->get(),
                'trailers' => Trailer::selectable((array) $this->trailer_ids)
                    ->where('archive', 0)
                    ->when($transporterId, fn ($q) => $q->where('transporter_id', $transporterId))
                    ->orderByIdentifier('asc')->get(),
                'customers' => Customer::orderBy('name')->get(['id', 'name']),
                'cargos' => Cargo::selectable($this->cargo_id)->orderBy('name')->get(['id', 'name', 'type']),
                'destinations' => Destination::with('country')->get()->sortBy('city')->sortBy('country.name'),
                'loadingPoints' => LoadingPoint::orderBy('name')->get(['id', 'name']),
                'offloadingPoints' => OffloadingPoint::orderBy('name')->get(['id', 'name']),
            ];
        }

        return view('livewire.trip-captures.index', $formLists + [
            'captures' => $this->listQuery()->paginate(10),
            // viewing_id is browser-editable: re-apply the driver's own-records rule.
            'viewing' => $this->viewing_id ? DriverTripCapture::with(['driver.employee', 'horse', 'customer', 'cargo',
                'fromDestination.country', 'toDestination.country', 'loadingPoint', 'offloadingPoint', 'trip', 'reviewer'])
                ->when(! $this->canReview(), fn ($q) => $q->where('driver_id', $this->driverId() ?: 0))
                ->find($this->viewing_id) : null,
            'statuses' => DriverTripCapture::STATUSES,
            'isDriver' => $this->isDriver(),
            'canReview' => $this->canReview(),
        ]);
    }
}
