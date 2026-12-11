<?php

namespace App\Http\Livewire\FuelRequests;

use App\Mail\PendingNotificationEmails;
use App\Models\Allocation;
use App\Models\Asset;
use App\Models\Employee;
use App\Models\FuelRequest;
use App\Models\Horse;
use App\Models\Notification;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{

     use WithFileUploads;

    use WithPagination;

    use \App\Http\Livewire\Concerns\FiltersAuthStatus;
    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    public $allocations;
    public $selectedAllocation;
    protected $fuel_requests;
    public $fuel_request_id;
    public $request_type;
    public $request_number;
    public $status;
    public $employee_number;
    public $employee_id;
    public $employees;
    public $selectedEmployee;
    public $horses;
    public $selectedHorse;
    public $vehicles;
    public $selectedVehicle;
    public $assets;
    public $selectedAsset;
    public $quantity;
    public $fuel_type;
    public $category = "Horse";
    public $from_allocation = False;
    public $date;
    public $reason;
    public $fuel_balance = 0;
    public $user_id;
    public $company;
      public $from;
    public $to;
    public $fuel_request_filter;


    public function updatedSelectedAllocation($id){
        if (!is_null($id)) {
            $allocation = Allocation::find($id);
            if (isset($allocation)) {
                $this->fuel_type = $allocation->fuel_type;
            }
            
        }
    }
    public function resetInputFields(){
        $this->reason = Null;
        $this->category = Null;
        $this->selectedHorse = Null;
        $this->selectedAsset = Null;
        $this->selectedVehicle = Null;
        $this->fuel_type = Null;
        $this->quantity = Null;
        $this->selectedAllocation = Null;
        $this->request_type = Null;
        $this->from_allocation = False;
    }

  

    public function mount(){
         $this->fuel_request_filter = "created_at";
        $this->fuel_balance = Auth::user()->employee->allocations->where('status',1)->sum('balance');
        $this->allocations = Allocation::where('employee_id',Auth::user()->employee->id)->get();
        $this->company = Auth::user()->employee->company;
        $this->horses = Horse::selectable()->where('archive',0)->orderByIdentifier('asc')->get();
        $this->vehicles = Vehicle::selectable()->where('archive',0)->orderByIdentifier('asc')->get();
        $this->employees = Employee::where('archive',0)->orderBy('name','asc')->orderBy('surname','asc')->get();
        $this->assets = Asset::where('disposed',0)->latest()->get();
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'selectedAllocation' => 'required',
        'fuel_type' => 'required',
        'request_type' => 'required',
        'date' => 'required',
        'quantity' => 'required',
    ];
    public function requestNumber(){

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

        $last_request_id = FuelRequest::where('employee_id',Auth::user()->employee->id)->latest()->pluck('id')->first();

        if (!$last_request_id) {
            $request_number =  $initials .'FR'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $request_number = $last_request_id + 1;
            $request_number =  $initials .'FR'. str_pad($request_number, 5, "0", STR_PAD_LEFT);
        }

        return  $request_number;


    }
    public function store(){
      
            $fuel_request = new FuelRequest;
            $fuel_request->user_id = Auth::user()->id;
            $fuel_request->request_number = $this->requestNumber();
            $fuel_request->employee_id = $this->selectedEmployee ?: Null;
            $fuel_request->horse_id = $this->selectedHorse ?: Null;
            $fuel_request->vehicle_id = $this->selectedVehicle ?: Null;
            $fuel_request->asset_id = $this->selectedAsset ?: Null;
            $fuel_request->allocation_id = $this->selectedAllocation;
            $fuel_request->request_type = $this->request_type;
            $fuel_request->fuel_type = $this->fuel_type;
            $fuel_request->from_allocation = $this->from_allocation;
            $fuel_request->quantity = $this->quantity;
            $fuel_request->reason = $this->reason;
            $fuel_request->category = $this->category;
            $fuel_request->date = $this->date;
            $fuel_request->status = "pending";
            $fuel_request->save();


            $notifications = Notification::where('when','before')->where('category','Bill Authorization')->where('status',1)->get();
            if ($notifications->isNotEmpty()) {
                foreach ($notifications as $notification) {
                    if($notification && isset($notification->category)){
                    $email = $notification->email ?? $notification->employee->email ?? null;
                    if($email){
                        Mail::to($email)->send(new PendingNotificationEmails($this->company, $notification, $fuel_request));
                    }
                    }
                }
            }


            $this->dispatchBrowserEvent('hide-fuel_requestModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Fuel Request Submitted Successfully!!")
            ]);
       


    }

    public function edit($id){

        $fuel_request = FuelRequest::find($id);
        $this->user_id = $fuel_request->user_id;
        $this->employee_id = $fuel_request->employee_id;
        $this->selectedAllocation = $fuel_request->allocation_id;
        $this->request_type = $fuel_request->request_type;
        $this->fuel_type = $fuel_request->fuel_type;
        $this->reason = $fuel_request->reason;
        $this->category = $fuel_request->category;
        $this->selectedEmployee = $fuel_request->employee_id;
        $this->from_allocation = $fuel_request->from_allocation;
        $this->selectedHorse = $fuel_request->horse_id;
        $this->selectedVehicle = $fuel_request->vehicle_id;
        $this->selectedAsset = $fuel_request->asset_id;
        $this->quantity = $fuel_request->quantity;
        $this->date = $fuel_request->date;
        $this->fuel_request_id = $fuel_request->id;
        $this->dispatchBrowserEvent('show-fuel_requestEditModal');

    }


    public function update()
    {
        if ($this->fuel_request_id) {
            $fuel_request = FuelRequest::find($this->fuel_request_id);
            $fuel_request->horse_id = $this->selectedHorse ?: Null;
            $fuel_request->vehicle_id = $this->selectedVehicle ?: Null;
            $fuel_request->asset_id = $this->selectedAsset ?: Null;
            $fuel_request->allocation_id = $this->selectedAllocation;
            $fuel_request->request_type = $this->request_type;
            $fuel_request->fuel_type = $this->fuel_type;
            $fuel_request->quantity = $this->quantity;
            $fuel_request->from_allocation = $this->from_allocation;
            $fuel_request->reason = $this->reason;
            $fuel_request->category = $this->category;
            $fuel_request->date = $this->date;
            $fuel_request->status = "pending";
            $fuel_request->update();

            $this->dispatchBrowserEvent('hide-fuel_requestEditModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Fuel Request Updated Successfully!!")
            ]);

        }
    }

    public function delete($id){
        $this->fuel_request_id = $id;
        $this->dispatchBrowserEvent('show-deleteModal');
    }
    
    public function destroy(){
        $request = FuelRequest::find($this->fuel_request_id);
        $request->delete();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Fuel Request Deleted Successfully!!")
        ]);

        $this->dispatchBrowserEvent('hide-deleteModal');
    }

    public function render()
    {
     $query = FuelRequest::query()
            ->with([
                'employee',
                'horse',
                'vehicle',
                'asset',
            ])
           

            // Date Filtering
            ->when(
                isset($this->from_date) && isset($this->to_date)
                    && $this->from_date && $this->to_date,

                function ($q) {

                    $q->whereBetween('created_at', [
                        Carbon::parse($this->from_date)->startOfDay(),
                        Carbon::parse($this->to_date)->endOfDay(),
                    ]);
                },

                function ($q) {

                    // Default: Current Month — skipped while searching so matches
                    // outside the current period aren't hidden.
                    if (! filled($this->search)) {
                        $q->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                    }
                }
            )

            // Search
            ->when($this->search, function ($q) {

                $search = '%' . $this->search . '%';

                $q->where(function ($subQuery) use ($search) {

                    $subQuery->where('reason', 'like', $search)
                        ->orWhere('fuel_type', 'like', $search)

                        // Quantity numeric-safe
                        ->orWhereRaw('CAST(quantity AS CHAR) LIKE ?', [$search])

                        // Employee
                        ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                            $employeeQuery->where('name', 'like', $search)
                                ->orWhere('employee_number', 'like', $search);
                        })

                        // Horse
                        ->orWhereHas('horse', function ($horseQuery) use ($search) {
                            $horseQuery->where('registration_number', 'like', $search)
                                ->orWhere('fleet_number', 'like', $search)
                                ->orWhere('make', 'like', $search)
                                ->orWhere('model', 'like', $search);
                        })

                        // Vehicle
                        ->orWhereHas('vehicle', function ($vehicleQuery) use ($search) {
                            $vehicleQuery->where('registration_number', 'like', $search)
                                ->orWhere('fleet_number', 'like', $search)
                                ->orWhere('make', 'like', $search)
                                ->orWhere('model', 'like', $search);
                        })

                        // Asset
                        ->orWhereHas('asset', function ($assetQuery) use ($search) {
                            $assetQuery->where('name', 'like', $search)
                                ->orWhere('serial_number', 'like', $search)
                                ->orWhere('asset_number', 'like', $search);
                        });
                });
            })

            ->tap(fn ($q) => $this->applyAuthStatus($q))
            ->latest()
            ->paginate(10);
        return view('livewire.fuel-requests.index',[
            'fuel_requests' => $query
        ]);
    }
}
