<?php

namespace App\Http\Livewire\Fuels;

use App\Models\Fuel;
use App\Models\Trip;
use App\Models\Asset;
use App\Models\Horse;
use App\Models\Driver;
use App\Models\Expense;
use App\Models\Vehicle;
use Livewire\Component;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Employee;
use App\Models\Container;
use App\Models\Customer;
use App\Models\TripExpense;
use App\Http\Livewire\Concerns\HandlesFuelTripAllocations;
use App\Services\Fuel\FuelTripAllocationService;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    use WithFileUploads;
    use HandlesFuelTripAllocations;
    use \App\Http\Livewire\Concerns\ConfirmsFuelFundingReversal;

    public $fuels;
    public $fuel_id;
    public $assets;
    public $categories;
    public $category_values;
    public $asset_id;
    public $trips;
    public $vehicle;
    public $currencies;
    public $fuel_tank_capacity;
    public $currency_id;
    public $selectedVehicle;
    public $vehicles;
    public $selected_horse;
    public $employees;
    public $employee;
    public $employee_id;
    public $horse;
    public $horses;
    public $selectedHorse;
    public $drivers;
    public $driver;
    public $driver_id;
    public $containers;
    public $container;
    public $type;
    public $horse_id;
    public $unit_price = 0;
    public $amount = 0;
    public $quantity = 0 ;
    public $mileage;
    public $date;
    public $fillup;
    public $invoice_number;
    public $reference;
    public $fuel_consumption;
    public $distance;
    public $file;
    public $comments;

    public $user_id;
    public $selectedContainer;
    public $container_balance;
    public $selectedCategory;
    public $selectedCategoryValue;
    public $selectedTrip;

    // Funded by: '0' = company, '1' = customer (trip fuel only) - see CustomerFuelSupplyService.
    public $supplied_by_customer = '0';
    public $fuel_customer_id;
    public $customers;


    public function mount($id){

        $departments = Auth::user()->employee->departments;
        foreach($departments as $department){
            $department_names[] = $department->name;
        }
        $roles = Auth::user()->roles;
        foreach($roles as $role){
            $role_names[] = $role->name;
        }
        $ranks = Auth::user()->employee->ranks;
        foreach($ranks as $rank){
            $rank_names[] = $rank->name;
        }
        if (in_array('Admin', $role_names) || in_array('Super Admin', $role_names)) {
            $period = Auth::user()->employee->company->period;
            if (isset( $period)) {
                if ($period != "all") {
                    $this->fuels = Fuel::whereYear('created_at',$period)->latest()->get();
                }else {
                    $this->fuels = Fuel::latest()->get();
                }
            }
        } else {
            $period = Auth::user()->employee->company->period;
            if (isset( $period)) {
                if ($period != "all") {
                    $this->fuels = Fuel::where('user_id', Auth::user()->id)->whereYear('created_at',$period)->latest()->get();
                }else {
                    $this->fuels = Fuel::where('user_id', Auth::user()->id)->latest()->get();
                }
            }

        }

        $this->horses = Horse::selectable($this->selectedHorse)->where('service',0)->orderByIdentifier('asc')->get();
        $this->vehicles = Vehicle::selectable($this->selectedVehicle)->where('service',0)->orderByIdentifier('asc')->get();
        $this->assets = Asset::latest()->get();
        $this->categories = Category::latest()->get();
        $this->category_values = collect();
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->employees = Employee::orderBy('name','asc')->get();
        $this->trips = collect();
        $this->containers = Container::where('balance','>',0)->orderBy('name','asc')->latest()->get();
        $this->drivers = Driver::selectable($this->driver_id)->latest()->get();
        $this->customers = Customer::orderBy('name','asc')->get(['id','name']);

        
        $fuel = Fuel::find($id);
        $this->user_id = $fuel->user_id;
        $this->selectedHorse = $fuel->horse_id;
        $this->selectedVehicle = $fuel->vehicle_id;
        $this->selectedTrip = $fuel->trip_id;
        $this->loadTripAllocations($fuel);
        $this->loadUnitTrips();
        $this->asset_id = $fuel->asset_id;
        $this->selectedContainer = $fuel->container_id;
        $this->driver_id = $fuel->driver_id;
        $this->date = $fuel->date;
        $this->fillup = $fuel->fillup;
        $this->container = Container::find($this->selectedContainer);
        $this->container_balance = $this->container->balance;
        $this->type = $fuel->type;
        $this->mileage = $fuel->odometer;
        $this->comments = $fuel->comments;
        $this->reference = $fuel->reference;
        $this->amount = $fuel->amount;
        $this->unit_price = $fuel->unit_price;
        $this->currency_id = $fuel->currency_id;
        $this->quantity = $fuel->quantity;
        $this->fuel_id = $fuel->id;
        $this->supplied_by_customer = $fuel->supplied_by_customer ? '1' : '0';
        $this->fuel_customer_id = $fuel->customer_id;
        if ($fuel->asset_id) {
            $this->selectedCategory = Asset::find($fuel->asset_id)->category_id;
        }
    }

    public function updatedSelectedHorse($horse)
    {
        if (!is_null($horse) ) {
            $this->horse = Horse::find($horse);
            $this->selected_horse = Horse::find($horse);
            $this->horse_id =$horse;
            $this->mileage = $this->horse->mileage;
            $this->fuel_tank_capacity = $this->horse->fuel_tank_capacity;
            }
        $this->loadUnitTrips();
        $this->dropOtherUnitTripAllocations();
    }

    /** Fuel goes into one truck: only that horse's (or vehicle's) trips can be picked. */
    private function loadUnitTrips(): void
    {
        $this->trips = Trip::where('authorization','approved')
            ->when($this->selectedHorse, fn ($q) => $q->where('horse_id', $this->selectedHorse))
            ->when(!$this->selectedHorse && $this->selectedVehicle, fn ($q) => $q->where('vehicle_id', $this->selectedVehicle))
            ->when(!$this->selectedHorse && !$this->selectedVehicle, fn ($q) => $q->whereRaw('0 = 1'))
            ->orderBy('trip_number','desc')->get();
    }
    public function updatedSelectedContainer($container)
    {
        if (!is_null($container) ) {
            $this->container = Container::find($container);
            $top_ups = TopUp::where('container_id',$this->container->id)->where('rate','!=', NULL)->where('currency_id',$this->container->currency_id)->get();
            $topups_price_total = TopUp::where('container_id',$this->container->id)->where('rate','!=', NULL)->where('currency_id',$this->container->currency_id)->get()->sum('rate');
            $topups_count = $top_ups->count();
            if ((isset($topups_count) && $topups_count > 0) && (isset($topups_price_total) && $topups_price_total > 0)) {
                $this->unit_price = number_format($topups_price_total/$topups_count,2);
            }
        
            $this->container_balance = $this->container->balance;
            $this->currency_id = $this->container->currency_id;
            }
    }

    public function updatedSuppliedByCustomer($value)
    {
        if ($value === '1' && !$this->fuel_customer_id && $this->selectedTrip) {
            $this->fuel_customer_id = Trip::find($this->selectedTrip)?->customer_id;
        }
    }

    public function getIsBulkBuyProperty()
    {
        return optional(Container::find($this->selectedContainer))->purchase_type === 'Bulk Buy';
    }

    public function getIsCustomerSuppliedProperty()
    {
        return (string) $this->supplied_by_customer === '1' && $this->selectedTrip && !$this->isBulkBuy;
    }

    public function updatedSelectedVehicle($vehicle)
    {
        if (!is_null($vehicle) ) {
        $this->vehicle = Vehicle::find($vehicle);
        $this->mileage = $this->vehicle->mileage;
        }
        $this->loadUnitTrips();
        $this->dropOtherUnitTripAllocations();
    }
 
    public function updatedSelectedCategory($category)
    {
        if (!is_null($category) ) {
        $this->category_values = CategoryValue::where('category_id', $category)->get();
        }
    }
    public function updatedSelectedCategoryValue($category_value)
    {
        if (!is_null($category_value) ) {
        $this->assets = Asset::where('category_value_id', $category_value)->get();
        }
    }

    public function updated($value){
        if ($value === 'reference') {
            $this->validateOnly('reference', $this->referenceRules());
            return;
        }
        $this->validateOnly($value);
    }

    protected function referenceRules()
    {
        return ['reference' => ['nullable', 'string', 'max:255', Rule::unique('fuels', 'reference')->ignore($this->fuel_id)]];
    }

    protected $rules = [
        'selectedVehicle' => 'required',
        'selectedHorse' => 'required',
        // 'driver_id' => 'required',
        'selectedContainer' => 'required',
        // 'selectedTrip' => 'required',
        'selectedCategory' => 'required',
        'asset_id' => 'required',
        'date' => 'required',
        'mileage' => 'required',
        'quantity' => 'required',
        'amount' => 'required',
        'fillup' => 'required',
        'type' => 'required',
        'invoice_number' => 'nullable',
        'file' => 'nullable|file|mimes:docx,doc,pdf,xls,xlsx,pptx|max:10000',
        'comments' => 'nullable',
    ];


    public function update()
    {
        // try{
 
        if ($this->fuel_id) {

            $this->reference = trim((string) $this->reference) ?: Null;
            $this->validate($this->referenceRules());

            if ($this->isCustomerSupplied) {
                $this->validate(['fuel_customer_id' => 'required|exists:customers,id']);
            }

            if ($error = $this->tripAllocationError($this->isCustomerSupplied)) {
                $this->addError('trip_allocations', $error);
                return;
            }

            $trip = Trip::find($this->selectedTrip);

            $fuel = Fuel::find($this->fuel_id);

            // Supplier bill already settled and the fuel is becoming customer
            // funded - nothing is saved until the reversal is confirmed.
            if ($this->fundingReversalNeedsConfirmation($fuel, (bool) $this->isCustomerSupplied)) {
                return;
            }

            // One transaction: a refused re-post must not leave the order
            // saved as customer funded while the ledger still says company.
            try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($fuel, $trip) {

            $fuel->vehicle_id = $this->selectedVehicle;
            $fuel->employee_id = $this->employee_id;
            $fuel->horse_id = $this->selectedHorse;
            $fuel->asset_id = $this->asset_id;
            // Was never persisted before — selecting a trip here had no effect at all.
            $fuel->trip_id = $this->selectedTrip ?: null;
            if (isset($trip)) {
                $fuel->driver_id = $trip->driver_id;
            }
            $fuel->container_id = $this->selectedContainer;
            $fuel->date = $this->date;
            $fuel->unit_price = $this->unit_price;
            $fuel->quantity = $this->quantity;
            $fuel->currency_id = $this->currency_id;
            $fuel->amount = $this->amount;
            $fuel->odometer = $this->mileage;
            $fuel->fillup = $this->fillup;
            $fuel->type = $this->type;
            $fuel->comments = $this->comments;
            $fuel->reference = $this->reference;
            $fuel->supplied_by_customer = $this->isCustomerSupplied;
            $fuel->customer_id = $this->isCustomerSupplied ? $this->fuel_customer_id : null;

            $fuel->update();

            // One trip expense per allocated trip; trips taken off the order lose theirs.
            app(FuelTripAllocationService::class)->sync($fuel, $this->allocationRows(), $fuel->category ?: 'Self');

            // Approved already - re-post so a change of funding (company <-> customer)
            // or amount reaches the ledger, same as Fuels\Index::update().
            if ($fuel->authorization == 'approved') {
                $this->applyFundingReversal($fuel, (bool) $this->isCustomerSupplied);
                app(\App\Services\Accounting\FuelJournalService::class)->postConsumption($fuel->fresh());
            }

            });
            } catch (\RuntimeException $e) {
                $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
                return;
            }

            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Fuel Order Updated Successfully!!")
            ]);
            // 'fuels.manage' isn't a registered route (only fuels.index/edit/etc
            // exist from the resource route) — redirecting to it 500'd after every
            // save, right after the update above had already gone through.
            return redirect()->route('fuels.index');

        }
    // }
    //     catch(\Exception $e){
    //     return redirect()->back();
    //     $this->dispatchBrowserEvent('alert',[
    //         'type'=>'error',
    //         'message'=>"Something went wrong while updating fuel order!!"
    //     ]);
    // }
    }

    
    public function render()
    {
        $container = Container::find($this->selectedContainer);
        $this->containers = Container::where('balance','>',0)->orderBy('name','asc')->latest()->get();
      
        if(($this->unit_price != null) && ($this->quantity != null)){
            $this->amount = $this->unit_price * $this->quantity;
        }
        $this->selected_horse = Horse::find($this->horse_id);
        if ( $this->selected_horse) {
            $this->fuel_tank_capacity = $this->selected_horse->fuel_tank_capacity;
            // $this->mileage = $this->selected_horse->mileage;
        }
        return view('livewire.fuels.edit',[
            'amount' => $this->amount,
            'fuels' => $this->fuels,
            'unit_price' => $this->unit_price,
            'type' => $this->type,
            'containers' => $this->containers,
            'fuel_tank_capacity'=>$this->fuel_tank_capacity,
            'mileage'=>$this->mileage,
            'selected_horse'=>$this->selected_horse,
        ]);
    }
}
