<?php

namespace App\Http\Livewire\Bookings;

use App\Mail\PendingNotificationEmails;
use App\Models\Asset;
use App\Models\Assignment;
use App\Models\Booking;
use App\Models\Breakdown;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\Horse;
use App\Models\JobType;
use App\Models\Mileage;
use App\Models\Notification;
use App\Models\ProblemCategory;
use App\Models\ServiceType;
use App\Models\Station;
use App\Models\Trailer;
use App\Models\Vehicle;
use App\Models\Vendor;
use App\Services\Cartrack\CartrackSyncService;
use App\Services\FanTracker\FanTrackerSyncService;
use App\Services\Pinpoint\PinpointSyncService;
use App\Services\EzyTrack\EzyTrackSyncService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $trailers;
    public $selectedTrailer;
    public $type = "Horse";
    public $assigned_to = "Mechanic";
    public $horses;
    public $selectedAsset;
    public $transaction_type = "expense";
    public $assets;
    public $selectedHorse;
    public $selected_equipment;
    public $vehicles;
    public $selectedVehicle;
    public $vendors;
    public $vendor_id;
    public $mechanics;
    public $mechanic_id;
    public $employees;
    public $employee_id;
    public $customers;
    public $customer_id;
    public $existing_bookings;
    
    public $problem_categories;
    public $problem_category_id;
    public $breakdowns;
    public $breakdown_id;
    public $stations;
    public $station_id;
    public $is_safety_incident = false;
    /** Report being booked in (Incident/Defect Reports > Book In, ?report=ID): banner only. */
    public $incident_report;


    public $searchAsset;
    public $searchHorse;
    public $searchVehicle;
    public $searchTrailer;
    public $searchEmployee;
    public $searchMechanic;
    public $searchVendor;
    public $searchProblem;
    public $searchCustomer;



    public $in_date;
    public $company;
    public $in_time;
    public $out_date;
    public $out_time;
    public $estimated_out_date;
    public $estimated_out_time;
    public $odometer;
    public $mileage;
    public $hours;
    public $mileage_is_live_from_cartrack = false;
    public $mileage_is_live_from_fantracker = false;
    public $mileage_is_live_from_pinpoint = false;
    public $mileage_is_live_from_ezytrack = false;
    public $service_types;
    public $service_type_id;
    public $booking_number;
    public $description;

    public $inputs = [];
    public $i = 1;
    public $n = 1;
    
    public function add($i)
    {
        $i = $i + 1;
        $this->i = $i;
        array_push($this->inputs ,$i);
    }
    
    public function remove($i)
    {
        unset($this->inputs[$i]);
    }
    



    public function mount(){
        $this->company = Auth::user()->employee->company;
        if ($this->company && in_array($this->company->default_booking_transaction_type, ['expense', 'income'])) {
            $this->transaction_type = $this->company->default_booking_transaction_type;
        }
        $this->service_types = ServiceType::where('status',1)->withCount('inspection_services')->orderBy('name','asc')->get();
        $this->stations = Station::where('status',1)->orderBy('name','asc')->get();
      
        $this->breakdowns = collect();

        $this->prefillFromReport(request()->query('report'));
    }

    /** Book In from Incident/Defect Reports: prefill the unit, problem and description, and link the report. */
    protected function prefillFromReport($reportId): void
    {
        if (blank($reportId)) {
            return;
        }
        $report = Breakdown::find($reportId);
        if (! $report || $report->report_status !== Breakdown::OPEN) {
            return;
        }
        $this->incident_report = $report;
        $this->type = in_array($report->unit_type, ['Horse', 'Trailer', 'Vehicle']) ? $report->unit_type : 'Horse';
        if ($this->type === 'Horse' && $report->horse_id) {
            $this->selectedHorse = $report->horse_id;
            $this->updatedSelectedHorse($report->horse_id);
        } elseif ($this->type === 'Trailer' && $report->trailer_id) {
            $this->selectedTrailer = $report->trailer_id;
            $this->updatedSelectedTrailer($report->trailer_id);
        } elseif ($this->type === 'Vehicle' && $report->vehicle_id) {
            $this->selectedVehicle = $report->vehicle_id;
            $this->updatedSelectedVehicle($report->vehicle_id);
        }
        if ($report->driver?->employee_id) {
            $this->employee_id = $report->driver->employee_id;
        }
        $this->breakdown_id = $report->id;
        $this->updatedBreakdownId($report->id);
    }

    /** Open Incident/Defect Reports on the selected unit (any reporter: driver, trip or fleet manager). */
    protected function loadOpenReports(): void
    {
        $column = ['Horse' => 'horse_id', 'Vehicle' => 'vehicle_id', 'Trailer' => 'trailer_id'][$this->type] ?? null;
        $unitId = ['Horse' => $this->selectedHorse, 'Vehicle' => $this->selectedVehicle, 'Trailer' => $this->selectedTrailer][$this->type] ?? null;

        $this->breakdowns = ($column && $unitId)
            ? Breakdown::with(['horse', 'vehicle', 'trailer'])->open()->where($column, $unitId)->orderByDesc('id')->get()
            : collect();
    }

    public function refresh($category){

        if($category == "stations"){
            $this->stations = Station::where('status',1)->orderBy('name','asc')->get();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Work Stations Refreshed Successfully!!.")
                ]);
        }elseif($category == "service_types"){
                $this->service_types = ServiceType::where('status',1)->withCount('inspection_services')->orderBy('name','asc')->get();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Service Types Refreshed Successfully!!.")
                ]);
        }elseif($category == "customers"){
                $this->customers = Customer::orderBy('name','asc')->get();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Customers Refreshed Successfully!!.")
                ]);
        }
    }

    public function updatedSelectedHorse($id){
        if (!is_null($id)) {
           $horse = Horse::find($id);
           $this->selected_equipment = Horse::selectable()->with('bookings')->find($id);

           $this->mileage = $horse ? $horse->mileage : "";
           $this->hours = $horse ? $horse->hours : "";
           $this->applyLiveCartrackMileage($horse);
           $this->loadOpenReports();
        }
    }

    public function updatedSelectedAsset($id){
        if (!is_null($id)) {
            $this->selected_equipment = Asset::with('bookings')->find($id);
        }

    }
    public function updatedSelectedTrailer($id){
        if (!is_null($id)) {
           $trailer = Trailer::find($id);
            $this->selected_equipment = Trailer::selectable()->with('bookings')->find($id);
           $this->mileage = $trailer ? $trailer->mileage : "";
           $this->applyLiveCartrackMileage($trailer);
           $this->loadOpenReports();
        }

    }
    public function updatedSelectedVehicle($id){
        if (!is_null($id)) {
           $vehicle = Vehicle::find($id);
            $this->selected_equipment = Vehicle::selectable()->with('bookings')->find($id);
           $this->mileage = $vehicle ? $vehicle->mileage : "";
           $this->hours = $vehicle ? $vehicle->hours : "";
           $this->applyLiveCartrackMileage($vehicle);
           $this->loadOpenReports();
        }
    }

    /** Overwrite $this->mileage with a live Cartrack/FanTracker/Pinpoint/EzyTrack reading when the equipment is matched (Cartrack takes precedence, then FanTracker, then Pinpoint, then EzyTrack); otherwise keep the stored value. */
    protected function applyLiveCartrackMileage($equipment): void
    {
        $this->mileage_is_live_from_cartrack = false;
        $this->mileage_is_live_from_fantracker = false;
        $this->mileage_is_live_from_pinpoint = false;
        $this->mileage_is_live_from_ezytrack = false;

        if (! $equipment) {
            return;
        }

        $snapshot = app(CartrackSyncService::class)->currentSnapshot($equipment);

        if (! empty($snapshot['mileage'])) {
            $this->mileage = $snapshot['mileage'];
            $this->mileage_is_live_from_cartrack = true;
            return;
        }

        $fanTrackerSnapshot = app(FanTrackerSyncService::class)->currentSnapshot($equipment);

        if (! empty($fanTrackerSnapshot['mileage'])) {
            $this->mileage = $fanTrackerSnapshot['mileage'];
            $this->mileage_is_live_from_fantracker = true;
            return;
        }

        $pinpointSnapshot = app(PinpointSyncService::class)->currentSnapshot($equipment);

        if (! empty($pinpointSnapshot['mileage'])) {
            $this->mileage = $pinpointSnapshot['mileage'];
            $this->mileage_is_live_from_pinpoint = true;
            return;
        }

        $ezyTrackSnapshot = app(EzyTrackSyncService::class)->currentSnapshot($equipment);

        if (! empty($ezyTrackSnapshot['mileage'])) {
            $this->mileage = $ezyTrackSnapshot['mileage'];
            $this->mileage_is_live_from_ezytrack = true;
        }
    }

    public function updatedEmployeeId($id){
        $this->loadOpenReports();
    }

    public function updatedBreakdownId($id){
        if(!is_null($id) && $id !== ''){
            $breakdown = Breakdown::find($id);
            if ($breakdown) {
                $this->description = trim($breakdown->category . ' ' . $breakdown->breakdown_number . ': ' . $breakdown->description);
                $this->problem_category_id = $breakdown->problem_category_id ?: $this->problem_category_id;
            }
        }
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $messages =[
      'employee_id.required' => 'Select Employee',
      'service_type_id.required' => 'Select Service Type',
      'customer_id.required_if' => 'Select Customer',
  ];
    protected $rules = [
        'booking_number' => 'required',
        'in_time' => 'required',
        'in_date' => 'required',
        'station_id' => 'required',
        'mileage' => 'required',
        'description' => 'required',
        'service_type_id' => 'required',
        'customer_id' => 'required_if:transaction_type,income',

    ];

    public function bookingNumber(){
       
        if (isset(Auth::user()->company)) {
            $str = Auth::user()->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }elseif (isset(Auth::user()->employee->company)) {
            $str = Auth::user()->employee->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }

            $booking = Booking::orderBy('id', 'desc')->first();

        if (!$booking) {
            $booking_number =  $initials .'B'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $booking->id + 1;
            $booking_number =  $initials .'B'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $booking_number;


    }

    public function store(){

        DB::transaction(function () {

        $booking = new Booking;
        $booking->booking_number = $this->bookingNumber();
        $booking->user_id = Auth::user()->id;
        $booking->assigned_to = $this->assigned_to;
        $booking->breakdown_id = $this->breakdown_id ?: null;
        $booking->problem_category_id = $this->problem_category_id;
        $booking->transaction_type = $this->transaction_type;
        $booking->customer_id = $this->transaction_type === "income" ? ($this->customer_id ?: null) : null;

        $booking->vendor_id = $this->assigned_to === "Vendor" ? ($this->vendor_id ?: null) : null;

        // Reset all IDs
        $booking->horse_id = null;
        $booking->vehicle_id = null;
        $booking->trailer_id = null;
        $booking->asset_id = null;
        $booking->odometer = null;
        $booking->hours = null;
       

        switch ($this->type) {

        case "Horse":
            $model = Horse::find($this->selectedHorse);

            $booking->odometer       = $this->mileage;
            $booking->hours          = $this->hours;
            $booking->horse_id       = $model?->id;
            $booking->transporter_id = $model?->transporter_id;
            break;

        case "Trailer":
            $model = Trailer::find($this->selectedTrailer);

            $booking->odometer       = $this->mileage;
            $booking->trailer_id     = $model?->id;
            $booking->transporter_id = $model?->transporter_id;
            break;

        case "Vehicle":
            $model = Vehicle::find($this->selectedVehicle);

            $booking->odometer       = $this->mileage;
            $booking->hours          = $this->hours;
            $booking->vehicle_id     = $model?->id;
            $booking->transporter_id = $model?->transporter_id;
            break;

        case "Asset":
            $booking->asset_id = $this->selectedAsset ?: null;
            break;
            
    }
     
        $booking->employee_id = $this->employee_id ? $this->employee_id : Null;
      
        $booking->in_date = $this->in_date;
        $booking->in_time = $this->in_time;
        $booking->estimated_out_date = $this->estimated_out_date;
        $booking->estimated_out_time = $this->estimated_out_time;
        $booking->station_id = $this->station_id;
        $booking->is_safety_incident = $this->is_safety_incident;
        $booking->type = $this->type;
        
        $booking->description = $this->description;
        $booking->service_type_id = $this->service_type_id;
        $booking->status = 1;
        $booking->save();

        // BookingObserver::created books the linked report in (breakdown_id)

        if ($this->assigned_to == "Mechanic") {
            $booking->employees()->syncWithoutDetaching($this->mechanic_id);
        }else {
            $booking->employees()->detach();
        }
 
       
        $notifications = Notification::where('when','before')->where('category','Garage Booking Authorization')->where('status',1)->get();
        $company =  $this->company;
        
        if ($notifications->isNotEmpty()) {
            foreach ($notifications as $notification) {
                if($notification && isset($notification->category)){
                   $email = $notification->email ?? $notification->employee->email ?? null;
                if($email){
                    Mail::to($email)->send(new PendingNotificationEmails($company, $notification, $booking));
                }
                }
            }
        }

        Session::flash('success',\App\Support\Localization::msg('Booking Successfully Created'));
        return redirect()->route('bookings.index');

        });

    }
    public function render()
    {

        $this->existing_bookings = $this->selected_equipment?->bookings->where('status', 1)->take(5)->sortByDesc('in_date');

        if (filled($this->searchHorse)) {
            $this->horses = Horse::selectable()->operational()->with('horse_make:id,name','horse_model:id,name')->where('registration_number', 'like', '%'.$this->searchHorse.'%')->get();
        }else{
            $this->horses = Horse::selectable()->operational()->with('horse_make:id,name','horse_model:id,name')->orderByIdentifier('asc')->get();
        }

        if (filled($this->searchVendor)) {
            $this->vendors = Vendor::where('status',1)->where('name', 'LIKE', "%".$this->searchVendor."%")->get();
        }else{
            $this->vendors = Vendor::where('status',1)->orderBy('name','asc')->get();
        }

        if (filled($this->searchCustomer)) {
            $this->customers = Customer::where('name', 'LIKE', "%".$this->searchCustomer."%")->get();
        }else{
            $this->customers = Customer::orderBy('name','asc')->get();
        }

        if (filled($this->searchVehicle)) {
            $this->vehicles = Vehicle::selectable()->operational()->with('vehicle_make:id,name','vehicle_model:id,name')->where('registration_number', 'like', '%'.$this->searchVehicle.'%')->get();
        }else{
              $this->vehicles = Vehicle::selectable()->operational()->with('vehicle_make:id,name','vehicle_model:id,name')->orderByIdentifier('asc')->get();
        }

        if (filled($this->searchAsset)) {
            $this->assets = Asset::query()->with('product:id,name','product.brand')->where('disposed', 0)->where('status', 1)
            ->where('serial_number', 'like', '%'.$this->searchAsset.'%')
            ->orWhereHas('product', function ($query) {
                    return $query->where('name', 'like', '%'.$this->searchAsset.'%');
            })
             ->orWhereHas('product.brand', function ($query) {
                    return $query->where('name', 'like', '%'.$this->searchAsset.'%');
            })
            ->get();
            
        }else{
            $this->assets = Asset::with('product')->where('disposed', 0)->where('status', 1)->get()->sortBy('product.name');
        }

        if (filled($this->searchTrailer)) {
            $this->trailers = Trailer::selectable()->operational()->where('registration_number', 'like', '%'.$this->searchTrailer.'%')->get();
        }else{
            $this->trailers = Trailer::selectable()->operational()->orderByIdentifier('asc')->get();
        }

        if (filled($this->searchEmployee)) {
            $this->employees = Employee::where('archive',0)->where(DB::raw("concat(name, ' ', surname)"), 'LIKE', "%".$this->searchEmployee."%")
            ->get();
        }else{
            $this->employees = Employee::where('archive',0)->orderBy('name')->orderBy('surname')->get();
        }
        if (filled($this->searchProblem)) {
              $this->problem_categories = ProblemCategory::where('name', 'like', '%'.$this->searchProblem.'%')->get();
        }else{
              $this->problem_categories = ProblemCategory::orderBy('name','asc')->get();
        }
      
       if (filled($this->searchMechanic)) {
        $department = Department::where('name', 'like', '%Workshop%')->first();

            $this->mechanics = $department->employees()
                ->where(DB::raw("CONCAT(name, ' ', surname)"), 'like', '%' . $this->searchMechanic . '%')
                ->get();
        } else {
            $department = Department::where('name', 'like', '%Workshop%')->first();

            $this->mechanics = $department->employees()->get();
        }

        // Checklist item counts per job type, read fresh each render: the
        // withCount on the public $service_types is lost when Livewire
        // rehydrates the collection, which made every type look empty.
        $checklistCounts = \App\Models\InspectionService::query()
            ->whereNotNull('service_type_id')
            ->selectRaw('service_type_id, COUNT(*) as total')
            ->groupBy('service_type_id')
            ->pluck('total', 'service_type_id');

        return view('livewire.bookings.create', [
            'checklistCounts' => $checklistCounts,
        ]);
    }
}
