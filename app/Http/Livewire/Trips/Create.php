<?php

namespace App\Http\Livewire\Trips;


use App\Http\Livewire\Concerns\CalculatesTripDistance;
use App\Mail\PendingNotificationEmails;
use App\Models\Account;
use App\Models\Agent;
use App\Models\Allowance;
use App\Models\AllowanceDriver;
use App\Models\Assignment;
use App\Models\Border;
use App\Models\Broker;
use App\Models\Cargo;
use App\Models\ClearingAgent;
use App\Models\Commission;
use App\Models\Company;
use App\Models\Consignee;
use App\Models\Consignor;
use App\Models\Container;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\DeliveryNote;
use App\Models\Destination;
use App\Models\Driver;
use App\Models\EmptyRun;
use App\Models\ExchangeRate;
use App\Models\Expense;
use App\Models\Fuel;
use App\Models\Horse;
use App\Models\Hour;
use App\Models\LoadingPoint;
use App\Models\Mileage;
use App\Models\Notification;
use App\Models\OffloadingPoint;
use App\Models\PaymentMethod;
use App\Models\Quotation;
use App\Models\Rate;
use App\Models\Route;
use App\Models\RouteExpense;
use App\Models\TopUp;
use App\Models\Trailer;
use App\Models\TrailerLink;
use App\Models\Transporter;
use App\Models\TransportOrder;
use App\Models\Trip;
use App\Models\TripCmrDetail;
use App\Models\TripDocument;
use App\Models\TripDestination;
use App\Models\TripExpense;
use App\Models\TripGroup;
use App\Models\TripOrigin;
use App\Models\TripTransportOrder;
use App\Models\TripType;
use App\Models\TruckStop;
use App\Models\UnitsOfMeasure;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\Vendor;
use App\Services\Cartrack\CartrackSyncService;
use App\Services\FanTracker\FanTrackerSyncService;
use App\Services\Pinpoint\PinpointSyncService;
use App\Services\EzyTrack\EzyTrackSyncService;
use App\Services\Sage\Concerns\ResolvesSageIntegration;
use App\Services\TripCompletionCascadeService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use App\Http\Livewire\Concerns\HandlesTripTrailerLinks;
use App\Http\Livewire\Concerns\HandlesMissingTripRoute;
use App\Http\Livewire\Concerns\ValidatesUniqueReference;
use Livewire\WithFileUploads;
// use Illuminate\Support\Facades\Session;


class Create extends Component
{
    use CalculatesTripDistance;
    use WithFileUploads;
    use ResolvesSageIntegration;
    use HandlesTripTrailerLinks;
    use HandlesMissingTripRoute;
    use ValidatesUniqueReference;
    use \App\Http\Livewire\Concerns\CompanyFleetCategories;
    public $trip_id;
    public $with_quotation = False;
    public $selectedQuotation;
    public $quotations;
    public $haulage_type;
    public $trip_types;
    public $selectedTripType;
    public $trip_type_name;
    public $trip_ref;
    public $trip_groups;
    public $trip_group_id;
    public $volume;
    public $temparature;
    public $net_weight;
    public $seal_number;

    public $trip_fuel_locked = false;

    //searching existing trips
    public $searchTrip;
    public $trips;
    public $selectedTrip;

    public $attach_transport_order = False;
    public $allocated_currency_id = [];
    public $allocated_exchange_rate = [];
    public $allocated_exchange_amount = [];
    public $allocated_rate = [];
    public $boe = [];
    public $allocated_freight = [];
    public $allocated_weight = [];
    public $allocated_quantity = [];
    public $allocated_litreage = [];
    public $allocated_units_of_measure_id = [];
    public $selectedTransportOrder = [];
    public $transport_orders;
    
    public $to_inputs = [];
    public $to = 1;
    public $o = 1;

    public function toAdd($to)
    {
        $to = $to + 1;
        $this->to = $to;
        array_push($this->to_inputs ,$to);
    }

    public function toRemove($to)
    {
        unset($this->to_inputs[$to]);
        unset($this->selectedTranportOrder[$to]);
        unset($this->allocated_units_of_measure_id[$to]);
        unset($this->allocated_weight[$to]);
        unset($this->allocated_freight[$to]);
        unset($this->allocated_rate[$to]);
        unset($this->boe[$to]);
        unset($this->allocated_exchange_rate[$to]);
        unset($this->allocated_exchange_amount[$to]);
        unset($this->allocated_currency_id[$to]);
        unset($this->allocated_litreage[$to]);
        unset($this->allocated_quantity[$to]);
    }

    public $borders;
    public $selectedBorder;
    public $border_inputs = [];
    public $b = 1;
    public $c = 1;
    public $multiple_destinations = False;

    public function borderAdd($b)
    {
        $b = $b + 1;
        $this->b = $b;
        array_push($this->border_inputs ,$b);
    }

    public function borderRemove($b)
    {
        $value = $this->border_inputs[$b] ?? null;
        unset($this->border_inputs[$b]);
        // Drop the removed row's selection too, otherwise it is still saved.
        if ($value !== null && is_array($this->selectedBorder)) {
            unset($this->selectedBorder[$value]);
        }
    }

    // Clearing agents are a list of their own, independent of the borders crossed
    // (e.g. a port agent and a border agent on a single-border trip).
    public $clearing_agent_inputs = [];
    public $ca = 1;

    public function clearingAgentAdd($ca)
    {
        $ca = $ca + 1;
        $this->ca = $ca;
        array_push($this->clearing_agent_inputs, $ca);
    }

    public function clearingAgentRemove($key)
    {
        $value = $this->clearing_agent_inputs[$key] ?? null;
        unset($this->clearing_agent_inputs[$key]);
        if ($value !== null && is_array($this->clearing_agent_id)) {
            unset($this->clearing_agent_id[$value]);
        }
    }
    public $clearing_agents;
    public $clearing_agent_id;
    public $cd3_number;
    public $manifest_number;
    public $sage_integration_active = false;
    public $cd1_number;
    public $container_number;
    public $bill_of_entry;
    public $bill_of_lading;
    // Freight invoice #(s) for a trip with no attached order; saved on its auto-created transport order.
    public $invoice_numbers;
    public $selectedStatus;
    public $transporters;
    public $selectedTransporter;
    public $brokers;
    public $selectedBroker;
    public $mode_of_transport;
    //horse vars
    public $all_horses = False;
    public $horses;
    public $selectedHorse;
    public $searchHorse;
    //vehicle vars
    public $all_vehicles = False;
    public $vehicles;
    public $searchVehicle;
    public $selectedVehicle;
    //trailers vars
    public $with_trailer;
    public $all_trailers = False;
    public $searchTrailer;
    public $trailers;
    public $trailer_id;
    public $trailer_inputs = [];
    public $t = 1;
    public $s = 1;
    // trailerAdd/trailerRemove/setTrailerRows/updatedTrailerId: HandlesTripTrailerLinks
    // driver vars
    public $all_drivers = False;
    public $searchDriver;
    public $drivers;
    public $driver_id;
    public $notes;
    //driver allowance vars
    public $allowance_inputs = [];
    public $x = 1;
    public $z = 1;
    public function addAllowance($x)
    {
        $x = $x + 1;
        $this->x = $x;
        array_push($this->allowance_inputs ,$x);
    }
    public function removeAllowance($x)
    {
        unset($this->allowance_inputs[$x]);
    }
    public $allowances;
    public $allowance_id;
    public $allowance_category;
    public $allowance_vendor_id;
    public $selectedAllowanceCurrency;
    public $allowance_currency_id;
    public $allowance_amount;
    public $allowance_exchange_rate;
    public $allowance_exchange_amount;

    public $allowance;
    public $allowance_title;
    public $allowance_description;

    public $customers;
    public $customer_id;
    public $consignees;
    public $consignee_id;
    public $consignors;
    public $consignor_id;
    // Agent Vars
    public $agents;
    public $agent_id;
    public $commission;
    public $commission_amount;

 
    public $emptyrun_origin;
    public $emptyrun_origin_starting_mileage;
    public $emptyrun_origin_ending_mileage;
    public $emptyrun_origin_distance;
    public $emptyrun_origin_fuel_quantity;
    public $emptyrun_origin_fuel_amount;
    public $emptyrun_origin_currency_id;
    public $emptyrun_destination;
    public $emptyrun_destination_starting_mileage;
    public $emptyrun_destination_ending_mileage;
    public $emptyrun_destination_distance;
    public $emptyrun_destination_fuel_quantity;
    public $emptyrun_destination_currency_id;
    public $emptyrun_destination_fuel_amount;

    // location vars
    public $from_destinations;
    public $to_destinations;
    public $destination_id;
    public $selectedFrom;
    public $loading_points;
    public $loading_point_id;
    public $selectedTo;
    public $offloading_points;
    public $offloading_point_id;
    public $routes;
    public $selectedRoute;
    public $searchFrom;
    public $searchTo;
    public $searchLoadingPoint;
    public $searchOffloadingPoint;

    //truck stop vars
    public $truck_stops;
    public $truck_stop_id;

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
 
    public $destinations_inputs = [];
    public $d = 1;
    public $e = 1;

    public function addDestination($d)
    {
        $d = $d + 1;
        $this->d = $d;
        array_push($this->destinations_inputs ,$d);
    }
    public function removeDestination($d)
    {
        unset($this->destinations_inputs[$d]);
    }
    
    
    public $origins_inputs = [];
    public $or = 1;
    public $r = 1;

    public function addOrigin($or)
    {
        $or = $or + 1;
        $this->or = $or;
        array_push($this->origins_inputs ,$or);
    }
    public function removeOrigin($or)
    {
        unset($this->origins_inputs[$or]);
    }

    
    public $destinations_selectedTo = [];
    public $destinations_offloading_point_id = [];
    public $offloaded_weight = [];
    public $offloading_date = [];
    public $offloaded_rate = [];
    public $offloaded_freight = [];
    public $offloaded_quantity = [];
    public $offloaded_litreage = [];
    public $offloaded_litreage_at_20 = [];
    public $offloaded_dip_litreage = [];
    public $offloaded_dip_litreage_at_20 = [];
    public $offloaded_shoretank_litreage = [];
    public $offloaded_shoretank_litreage_at_20 = [];
 
    public $destinations_selectedFrom = [];
    public $destinations_loading_point_id = [];
    public $loaded_weight = [];
    public $loading_date = [];
    public $loaded_rate = [];
    public $loaded_freight = [];
    public $loaded_quantity = [];
    public $loaded_litreage = [];
    public $loaded_litreage_at_20 = [];
    public $loaded_dip_litreage = [];
    public $loaded_dip_litreage_at_20 = [];

    public $trip_destinations;
    public $trip_origins;

    public $start_date;
    public $end_date;
    public $starting_mileage;
    public $ending_mileage;
    public $starting_hours;
    public $hours;
    public $ending_hours;
    public $distance;
    public $trip_fuel;

    

    //cargo vars
    public $with_cargos = True;
    public $selectedCargo;
    public $cargos;
    public $cargo;
    public $cargo_type;
    public $trip_type;
    public $cargo_details;
    public $weight;
    public $quantity;
    public $units_of_measures;
    public $units_of_measure_id;
    public $litreage;
    public $litreage_at_20;

    //freight vars
    public $freight_calculation;
    public $calculation_measurement;
    public $currencies;
    public $selectedCurrency;
    public $selected_currency;
    public $exchange_rate;
    public $exchange_customer_freight;
    public $exchange_transporter_freight;

    public $deals;
    public $selectedDeal;
    public $with_deal;
    
    //rates
    public $with_customer_rates;
    public $defined_customer_rates;
    public $defined_transporter_rates;
    public $selectedDefinedCustomerRate;
    public $rate;
    public $transporter_rate;
    public $freight;
    public $transporter_freight;
    public $transporter_agreement = False;
    public $with_transporter_rates;
    public $selectedDefinedTransporterRate;
    public $comments;

    // CMR / international waybill details
    public $insurer_name;
    public $insurance_policy_number;
    public $has_insurance = false;
    public $insurance_cover_amount;

    //trip expenses
    public $trip_expenses = False;
    public $expenses;
    public $expense_id;
    public $payment_methods;
    public $payment_method_id;
    public $category;
    public $expense_currency_id = [];
    public $expense_vendor_id = [];
    public $vendors;
    public $amount = [];
    public $expense_exchange_rate;
    public $expense_exchange_amount;
    public $fuel_order = False;
    // Fuel Order Details: 'new' raises a fuel order with the trip, 'attach'
    // allocates litres of fuel orders captured before the trip existed - an
    // unattached order, or the unallocated balance of one already split.
    public $fuel_order_mode = 'new';
    public $attach_fuel_ids = [];
    // Litres of each ticked order going to this trip, keyed by fuel id.
    public $attach_fuel_quantities = [];
    public $exchange_rates;

    //trip timelines
    public $arrive_lp;
    public $depart_lp;
    public $arrive_op;
    public $depart_op;
    public $timelines = False;

    //fuel vars
    public $selectedContainer;
    public $containers;
    public $selected_container;
    public $fuel_category;

    // Fuel "Funded By": '0' = company, '1' = customer (part-payment of this
    // trip) - see CustomerFuelSupplyService.
    public $fuel_supplied_by_customer = '0';
    public $fuel_customer_id;
    // Funded By per expense line (keyed by expense id): '0' company, '1' the trip customer.
    public $expense_funded_by = [];
    public $date;
    public $selectedFuelCurrency;
    public $selected_fuel_currency;
    public $selected_allowance_currency;
    public $fuel_exchange_rate;
    public $fuel_exchange_amount;
    public $fuel_quantity;
    public $horse_selected;
    public $vehicle_selected;
    public $fuel_tank_capacity;
    public $fuel_balance;
    public $horse_fuel_total;
    public $vehicle_fuel_total;
    public $container_balance;
    public $account_balance;
    public $unit_price = 0;
    public $fuel_amount;
    public $fuel_type;
    public $fuel_type_locked = false;
    public $is_full_tank;
    public $deduct_from = "quantity";
    public $fuel_source = "station";
    public $selectedSourceHorse;
    public $source_horse_balance;
    public $quickBalanceHorseId;
    public $quickBalanceValue;

    public $odometer;
    public $odometer_is_live_from_cartrack = false;
    public $odometer_is_live_from_fantracker = false;
    public $odometer_is_live_from_pinpoint = false;
    public $odometer_is_live_from_ezytrack = false;
    public $fuel_comments;
    public $customer_updates = False;
    public $fuel_consumption_loaded_standard;
    public $fuel_consumption_empty_standard;
  


    //Google Maps Api
    public $duration;
  
    public $cost_of_sales = 0;
    public $turnover = 0;
    public $net_profit;
    public $total_transporter_expenses = 0;
    public $total_customer_expenses = 0;
    public $total_expenses = 0;

    public $rank_names;
    public $role_names;
    public $department_names;
    public $company;
    public $employee;
    public $user;
 
    
 

    public function updatedSelectedContainer($id)
    {
        if (!is_null($id) ) {
            $container = Container::find($id);
            $this->selected_container = Container::find($id);
            $top_ups = TopUp::where('container_id',$id)->where('rate','!=', NULL)->where('rate','!=',"")->where('currency_id',$container->currency_id)->get();
            
            $topups_price_total = TopUp::where('container_id',$container->id)->where('rate','!=', NULL)->where('rate','!=',"")->where('rate', 'REGEXP', '^[0-9]+$')->where('currency_id',$container->currency_id)->get()->sum('rate');
            $topups_count = $top_ups->count();
            if ((is_numeric($topups_count) && $topups_count > 0) && (is_numeric($topups_price_total) && $topups_price_total > 0)) {
                $this->unit_price = number_format($topups_price_total/$topups_count,2);
            }
            
            $this->container_balance = $container->balance;
            $this->account_balance = $container->account_balance;
            $this->selectedFuelCurrency = $container->currency_id;
            $containerFuelType = $container->fuel_type;
            $containerFuelType = $containerFuelType ? ucfirst(strtolower($containerFuelType)) : null;
            $this->fuel_type_locked = (bool) $containerFuelType;
            $this->fuel_type = $containerFuelType ?: 'Diesel';
        }
    }

    public function updatedFuelSource($value)
    {
        if ($value == 'truck') {
            $this->selectedContainer = Null;
            $this->selected_container = Null;
            $this->container_balance = Null;
            $this->account_balance = Null;
        } else {
            $this->selectedSourceHorse = Null;
            $this->source_horse_balance = Null;
        }
        $this->fuel_type = Null;
        $this->fuel_type_locked = false;
    }

    public function updatedSelectedSourceHorse($id)
    {
        if (!is_null($id)) {
            $sourceHorse = Horse::find($id);
            $sourceFuelType = $sourceHorse?->fuel_type;
            $sourceFuelType = $sourceFuelType ? ucfirst(strtolower($sourceFuelType)) : null;
            $this->fuel_type_locked = (bool) $sourceFuelType;
            $this->fuel_type = $sourceFuelType ?: 'Diesel';
            $this->source_horse_balance = $sourceHorse?->fuel_balance;
        } else {
            $this->source_horse_balance = Null;
        }
    }

    /** Quick popup to set a truck's fuel_balance directly from the fuel order section, when it hasn't been set yet. */
    public function openSourceHorseBalanceModal($horseId)
    {
        $this->quickBalanceHorseId = $horseId;
        $this->quickBalanceValue = Horse::find($horseId)?->fuel_balance;
        $this->dispatchBrowserEvent('show-quickFuelBalanceModal');
    }

    public function updateSourceHorseBalance()
    {
        $this->validate([
            'quickBalanceValue' => 'required|numeric|min:0',
        ]);

        $horse = Horse::find($this->quickBalanceHorseId);
        if ($horse) {
            $horse->fuel_balance = $this->quickBalanceValue;
            $horse->update();

            if ($this->selectedSourceHorse == $horse->id) {
                $this->source_horse_balance = $horse->fuel_balance;
            }
        }

        $this->dispatchBrowserEvent('hide-quickFuelBalanceModal');
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Truck Fuel Balance Updated Successfully!!'),
        ]);
    }

    public function updatedSelectedCurrency($id){
        if(!is_null($id)){
            $this->selected_currency = Currency::find($id);
            if($id != $this->company->currency_id){
                $predefined_exchange_rate = ExchangeRate::where('currency_id', $id)
                    ->where('status', 1)
                    ->where('expiry', '>', Carbon::today())
                    ->first();
                
                if ($predefined_exchange_rate) {   
                    $this->exchange_rate = $predefined_exchange_rate->exchange_rate;
                }
            }
        }
    }
    public function updatedSelectedFuelCurrency($id){
        if(!is_null($id)){
            $this->selected_fuel_currency = Currency::find($id);
            if($id != $this->company->currency_id){
                $predefined_exchange_rate = ExchangeRate::where('currency_id', $id)
                    ->where('status', 1)
                    ->where('expiry', '>', Carbon::today())
                    ->first();
                
                if ($predefined_exchange_rate) {   
                    $this->fuel_exchange_rate = $predefined_exchange_rate->exchange_rate;
                }
            }
           
            
        }
    }

    public function updatedFuelOrder(){
        $this->fuel_quantity = $this->trip_fuel;
    }
    
    public function updatedAllHorses($status){
        if(!is_null($status)){
            if($status == True){
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
              
            }else{
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')->where('transporter_id',$this->selectedTransporter)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
               
            }

        }
       
    }
    public function updatedAllVehicles($status){
        if(!is_null($status)){
            if($status == True){
             
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
               
            }else{
                
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')->where('transporter_id',$this->selectedTransporter)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
               
            }

        }
       
    }
    public function updatedAllTrailers($status){
        if(!is_null($status)){
            if($status == True){
               
                $this->trailers = Trailer::selectable()->where('archive',0)
                ->orderByIdentifier('asc')->get();
               
            }else{
              
                $this->trailers = Trailer::selectable()->where('transporter_id',$this->selectedTransporter)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
              
            }

        }
       
    }

    public function updatedAllDrivers($status){

        if(!is_null($status)){
            if($status == True){
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')
                ->withAggregate('employee','name')
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();
            }else{
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')->where('transporter_id',$this->selectedTransporter)
                ->withAggregate('employee','name')
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();
            }

        }
       
    }

    public function updatedTripRef(){
        $this->checkUniqueReference('trip_ref', Trip::class, 'trip_ref', null, 'trip reference');
    }

    public function updatedSelectedTrip($id){
        if(!is_null($id)){
            $initial_trip = Trip::find($id);
            if(isset($initial_trip)){
                $this->selectedTransporter = $initial_trip->transporter_id;
                $transporter = Transporter::find($initial_trip->transporter_id);
                $this->cargos = Cargo::selectable($this->selectedCargo)->orderBy('name','asc')->get();
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')->where('transporter_id',$initial_trip->transporter_id)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')->where('transporter_id',$initial_trip->transporter_id)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->trailers = Trailer::selectable()->where('transporter_id',$initial_trip->transporter_id)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')->where('transporter_id',$initial_trip->transporter_id)
                ->withAggregate('employee','name')
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();

                if( $initial_trip->horse_id){
                    $this->mode_of_transport = "Horse";
                    $this->selectedHorse = $initial_trip->horse_id;
                }elseif($initial_trip->vehicle_id){
                    $this->mode_of_transport = "Vehicle";
                    $this->selectedVehicle = $initial_trip->vehicle_id;
                }
              
              
                $initial_trip_trailers = $initial_trip->trailers;
                if($initial_trip_trailers && $initial_trip_trailers->count() > 0){
                    $this->with_trailer = True;
                    $this->setTrailerRows($initial_trip_trailers->pluck('id')->all());
                }
                $this->driver_id = $initial_trip->driver_id;
            }
        }
    }



    public function updatedSelectedRoute($id)
    {
        if (!is_null($id)) {
            $this->truck_stops = TruckStop::where('route_id', $id)->orderBy('name', 'asc')->get();
            $this->prefillClearingAgentsFromRoute($id);

            $route_expenses = RouteExpense::where('route_id', $id)->get();

            // Reset existing data
            $this->expense_id = [];
            $this->category = [];
            $this->expense_currency_id = [];
            $this->payment_method_id = [];
            $this->amount = [];
            $this->expense_exchange_rate = [];
            $this->expense_exchange_amount = [];

            if($route_expenses){
                $this->trip_expenses = True;
                foreach ($route_expenses as $route_expense) {
                    $id = $route_expense->expense_id;

                    $lastTripExpense = TripExpense::where('expense_id', $id)->latest('id')->first();

                    $this->expense_id[$id] = $id;
                    $this->category[$id] = $this->companyFleetCategory($route_expense->category);
                    $this->expense_currency_id[$id] = $route_expense->currency_id;
                    $this->payment_method_id[$id] = $route_expense->payment_method_id;
                    $this->amount[$id] = $route_expense->amount;
                    // Route's preset vendor wins; else fall back to the last vendor used for this expense.
                    $this->expense_vendor_id[$id] = $route_expense->vendor_id ?: ($lastTripExpense->vendor_id ?? null);

                    // Optional: handle exchange rate & converted amount if relevant
                    if ($route_expense->currency_id != ($this->company->currency_id ?? null)) {
                        $this->expense_exchange_rate[$id] = $route_expense->exchange_rate;
                        $this->expense_exchange_amount[$id] = $route_expense->exchange_amount;
                    }
                }
            }
           
        }
    }


    public function updatedSelectedCargo($id)
    {
            if (!is_null($id)) {
                $this->cargo = Cargo::find($id);
                $this->cargo_type = $this->cargo->type;
                if(isset($this->cargo_type)){
                    if($this->cargo_type == "Solid"){
                        $this->calculation_measurement = "weight";
                    }elseif($this->cargo_type == "Liquid"){
                        $this->calculation_measurement = "litreage_at_20";
                        if (!($this->with_deal && $this->selectedDeal)) {
                            $this->units_of_measure_id = UnitsOfMeasure::litreId();
                        }
                    }
                }
            }
            $this->autoMatchCustomerRate();
            $this->autoMatchTransporterRate();
    }

    public function updatedCustomerId($id)
    {
        if (!is_null($id) && $id !== '') {
            $this->autoMatchCustomerRate();
        }
    }
    public function updatedSelectedTripType($id)
    {
            if (!is_null($id)) {
                $this->trip_type_name = TripType::find($id)->name;
               
                if(isset($this->trip_type_name) && $this->trip_type_name === "Return"){

                    $this->trips = Trip::select('id', 'trip_number', 'trip_ref', 'customer_id', 'horse_id', 'from', 'to', 'loading_point_id', 'offloading_point_id')
                    ->with([
                        'customer:id,name',
                        'horse:id,registration_number',
                        'loading_point:id,name',
                        'offloading_point:id,name'
                    ])
                    ->orderBy('start_date', 'desc')
                    ->get();
                }
            }
    }


    public function updatedSelectedHorse($id)
    {
        if (!is_null($id) ) {
            $horse = Horse::find($id);
            $this->horse_selected = Horse::find($id);
           
            $assignment = Assignment::where('horse_id',$id)
                                    ->where('status', 1)->first();

            if($horse){
                 $trailer_assignments = $horse->trailer_assignments->where('status',1);
                $this->odometer = $horse->mileage;
                $this->odometer_is_live_from_cartrack = false;
                $this->odometer_is_live_from_fantracker = false;
                $this->odometer_is_live_from_pinpoint = false;
                $this->odometer_is_live_from_ezytrack = false;

                $cartrackSnapshot = app(CartrackSyncService::class)->currentSnapshot($horse);
                if (! empty($cartrackSnapshot['mileage'])) {
                    $this->odometer = $cartrackSnapshot['mileage'];
                    $this->odometer_is_live_from_cartrack = true;
                } else {
                    $fanTrackerSnapshot = app(FanTrackerSyncService::class)->currentSnapshot($horse);
                    if (! empty($fanTrackerSnapshot['mileage'])) {
                        $this->odometer = $fanTrackerSnapshot['mileage'];
                        $this->odometer_is_live_from_fantracker = true;
                    } else {
                        $pinpointSnapshot = app(PinpointSyncService::class)->currentSnapshot($horse);
                        if (! empty($pinpointSnapshot['mileage'])) {
                            $this->odometer = $pinpointSnapshot['mileage'];
                            $this->odometer_is_live_from_pinpoint = true;
                        } else {
                            $ezyTrackSnapshot = app(EzyTrackSyncService::class)->currentSnapshot($horse);
                            if (! empty($ezyTrackSnapshot['mileage'])) {
                                $this->odometer = $ezyTrackSnapshot['mileage'];
                                $this->odometer_is_live_from_ezytrack = true;
                            }
                        }
                    }
                }

                $this->fuel_tank_capacity = $horse->fuel_tank_capacity;
                $this->starting_mileage = $this->odometer;
                $this->starting_hours = $horse->hours;
                $this->fuel_consumption_loaded_standard = $horse->fuel_consumption_loaded_standard;
                $this->fuel_consumption_empty_standard = $horse->fuel_consumption_empty_standard;
                $this->fuel_balance = $horse->fuel_balance;
                
                if ($assignment instanceof Assignment) {
                    $driver = $assignment->driver;
                    $this->driver_id = $driver?->id;
                } 
                                
                if (isset( $trailer_assignments) && $trailer_assignments->count()> 0) {
                    $this->with_trailer = True;
                    $this->setTrailerRows($trailer_assignments->pluck('trailer_id')->all());
                    
                }   
            }
           
                                    
                          
           
        }
    }

    
    public function updatedSelectedVehicle($id)
    {
        if (!is_null($id) ) {
            $vehicle = Vehicle::find($id);
            $this->vehicle_selected = Vehicle::find($id);
            $this->selectedVehicle= $id;
           
            $assignment = VehicleAssignment::where('vehicle_id',$id)
                                    ->where('status', 1)->first();
                                    
            if($vehicle){
                $this->odometer = $vehicle->mileage;
                $this->odometer_is_live_from_cartrack = false;
                $this->odometer_is_live_from_fantracker = false;
                $this->odometer_is_live_from_pinpoint = false;
                $this->odometer_is_live_from_ezytrack = false;

                $cartrackSnapshot = app(CartrackSyncService::class)->currentSnapshot($vehicle);
                if (! empty($cartrackSnapshot['mileage'])) {
                    $this->odometer = $cartrackSnapshot['mileage'];
                    $this->odometer_is_live_from_cartrack = true;
                } else {
                    $fanTrackerSnapshot = app(FanTrackerSyncService::class)->currentSnapshot($vehicle);
                    if (! empty($fanTrackerSnapshot['mileage'])) {
                        $this->odometer = $fanTrackerSnapshot['mileage'];
                        $this->odometer_is_live_from_fantracker = true;
                    } else {
                        $pinpointSnapshot = app(PinpointSyncService::class)->currentSnapshot($vehicle);
                        if (! empty($pinpointSnapshot['mileage'])) {
                            $this->odometer = $pinpointSnapshot['mileage'];
                            $this->odometer_is_live_from_pinpoint = true;
                        } else {
                            $ezyTrackSnapshot = app(EzyTrackSyncService::class)->currentSnapshot($vehicle);
                            if (! empty($ezyTrackSnapshot['mileage'])) {
                                $this->odometer = $ezyTrackSnapshot['mileage'];
                                $this->odometer_is_live_from_ezytrack = true;
                            }
                        }
                    }
                }

                $this->fuel_tank_capacity = $vehicle->fuel_tank_capacity;
                $this->starting_mileage = $this->odometer;
                $this->starting_hours = $vehicle->hours;
                $this->fuel_consumption_loaded_standard = $vehicle->fuel_consumption_loaded_standard;
                $this->fuel_consumption_empty_standard = $vehicle->fuel_consumption_empty_standard;
                $this->fuel_balance = $vehicle->fuel_balance;
                
                if ($assignment instanceof Assignment) {
                    $employee = $assignment->employee;
                    $driver = $employee?->driver;
                    $this->driver_id = $driver?->id;
                } 
            }                       
           
        }
    }

    public function updatedSelectedQuotation($id){
            if (!is_null($id)) {
              $quotation = Quotation::find($id);
              if (isset($quotation)) {
                $this->customer_id = $quotation->customer ? $quotation->customer->id : "";
                $this->selectedCurrency = $quotation->currency_id;
              }
              
            }
    }

    public function updatedAttachTransportOrder($value){
       
        if(!is_null($value)){
            if($value == True){
                $this->transport_orders = TransportOrder::where('authorization','approved')
                    ->where(function ($q) {
                        $q->whereNotIn('status', ['Completed', 'Cancelled'])
                          ->orWhereNull('status');
                    })
                    ->latest()->get();
                $this->cargo_type = [];
                $this->trip_type = [];
            }
        }
    }

    public function updatedSelectedTransportOrder($id, $key){
       
        if(is_null($id) && is_null($key) ){
           return ;
        }

        $transport_order = TransportOrder::find($id);
        $cargo = Cargo::find($transport_order->cargo_id);
        $this->cargo_type[$key] = $cargo->type;
        $this->trip_type[$key] = $transport_order->trip_type?->name;
        if ($transport_order->consignor_id) {
            $this->consignor_id = $transport_order->consignor_id;
        }
        $this->allocated_freight[$key] = $transport_order->freight;
        $this->allocated_rate[$key] = $transport_order->rate;
        $this->allocated_exchange_rate[$key] = $transport_order->exchange_rate;
        $this->allocated_exchange_amount[$key] = $transport_order->exchange_customer_freight;
        $this->allocated_currency_id[$key] = $transport_order->currency_id;
        $this->allocated_weight[$key] = $transport_order->weight;
        $this->allocated_litreage[$key] = $transport_order->litreage;
        $this->allocated_quantity[$key] = $transport_order->quantity;
        $this->allocated_units_of_measure_id[$key] = $transport_order->units_of_measure_id ?: Null;

        $this->trip_destinations = TripDestination::where('transport_order_id', $transport_order->id)->get();

        if($this->trip_destinations){
            
            foreach($this->trip_destinations as $trip_destination){
                $this->offloaded_weight[] = $trip_destination->weight;
                $this->offloading_date[] = $trip_destination->offloading_date;
                $this->offloaded_quantity[] = $trip_destination->quantity;
                $this->offloaded_litreage[] = $trip_destination->litreage;
                $this->offloaded_litreage_at_20[] = $trip_destination->litreage_at_20;
                $this->offloaded_dip_litreage[] = $trip_destination->dip_litreage;
                $this->offloaded_dip_litreage_at_20[] = $trip_destination->dip_litreage_at_20;
                $this->offloaded_shoretank_litreage[] = $trip_destination->shoretank_litreage;
                $this->offloaded_shoretank_litreage_at_20[] = $trip_destination->shoretank_litreage_at_20;
                $this->destinations_selectedTo[] = $trip_destination->destination_id;
                $this->destinations_offloading_point_id[] = $trip_destination->offloading_point_id;
                $this->offloaded_rate[] = $trip_destination->rate;
                $this->offloaded_freight[] = $trip_destination->freight;
            }
        }
        
    
        $this->trip_origins = TripOrigin::where('transport_order_id', $transport_order->id)->get();
    
        if($this->trip_origins){
            foreach($this->trip_origins as $trip_origin){
                $this->loaded_weight[] = $trip_origin->weight;
                $this->loading_date[] = $trip_origin->loading_date;
                $this->loaded_quantity[] = $trip_origin->quantity;
                $this->loaded_litreage[] = $trip_origin->litreage;
                $this->loaded_litreage_at_20[] = $trip_origin->litreage_at_20;
                $this->loaded_dip_litreage[] = $trip_origin->dip_litreage;
                $this->loaded_dip_litreage_at_20[] = $trip_origin->dip_litreage_at_20;
                $this->destinations_selectedFrom[] = $trip_origin->destination_id;
                $this->destinations_loading_point_id[] = $trip_origin->loading_point_id;
                $this->loaded_rate[] = $trip_origin->rate;
                $this->loaded_freight[] = $trip_origin->freight;
            }
        }
    }
    

    public function updatedSelectedTransporter($id)
    {
        if (!is_null($id) ) {
            $this->selectedTransporter = $id;
            $this->normaliseCompanyFleetCategories();
         

            if (isset($this->selectedStatus) && ($this->selectedStatus == "Scheduled" || $this->selectedStatus == "Offloaded" || $this->selectedStatus == "Cancelled") ) {
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')->where('transporter_id',$id)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')->where('transporter_id',$id)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->trailers = Trailer::selectable()->where('transporter_id',$id)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')->where('transporter_id',$id)
                ->withAggregate('employee','name')
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();
            }else{
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')->where('transporter_id',$id)
                ->where('status', 1)
                ->where('service',0)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')->where('transporter_id',$id)
                ->where('status', 1)
                ->where('service',0)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->trailers = Trailer::selectable()->where('transporter_id',$id)
                ->where('status', 1)
                ->where('service',0)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')->where('transporter_id',$id)
                ->withAggregate('employee','name')
                ->where('status', 1)
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();
            }

            $this->autoMatchTransporterRate();
        }
    }



    public function updatedSelectedBroker($id)
    {
        if (!isset($this->selectedTransporter)) {
            if (!is_null($id) ) {
                $broker = Broker::find($id);
                if(isset($broker)){
                    if (isset($this->selectedStatus) && ($this->selectedStatus == "Scheduled" || $this->selectedStatus == "Offloaded" || $this->selectedStatus == "Cancelled") ) {
                        $this->horses = $broker->horses()->selectable()->get();
                        $this->trailers = $broker->trailers()->selectable()->get();
                        $this->drivers = $broker->drivers()->selectable()->get();
                    }else{
                        $this->horses = $broker->horses()->selectable()->where('horses.status', 1)->where('horses.service', 0)->get();
                        $this->trailers = $broker->trailers()->selectable()->where('trailers.status', 1)->where('trailers.service', 0)->get();
                        $this->drivers = $broker->drivers()->selectable()->where('drivers.status', 1)->get();
                    }
                }
               
               
            }
        }

    }

   

    public function updatedExpenseExchangeRate($value, $key){
        if ((isset($this->expense_exchange_rate[$key]) && $this->expense_exchange_rate[$key] > 0) && (isset($this->amount[$key]) && $this->amount[$key] > 0) ) {
            $this->expense_exchange_amount[$key] = $this->expense_exchange_rate[$key] * $this->amount[$key];
        }
    }
    public function updatedAmount($value, $key){
        if ((isset($this->expense_exchange_rate[$key]) && $this->expense_exchange_rate[$key] > 0) && (isset($this->amount[$key]) && $this->amount[$key] > 0) ) {
            $this->expense_exchange_amount[$key] = $this->expense_exchange_rate[$key] * $this->amount[$key];
        }
    }
    public function updatedExpenseExchangeAmount($value, $key){
        if ((isset($this->expense_exchange_rate[$key]) && $this->expense_exchange_rate[$key] > 0) && (isset($this->amount[$key]) && $this->amount[$key] > 0) ) {
            $this->expense_exchange_amount[$key] = $this->expense_exchange_rate[$key] * $this->amount[$key];
        }
    }
    
    

    public function updatedAllowanceAmount($value, $key){
        if ((isset($this->allowance_exchange_rate[$key]) && $this->allowance_exchange_rate[$key] > 0) && (isset($this->allowance_amount[$key]) && $this->allowance_amount[$key] > 0) ) {
            $this->allowance_exchange_amount[$key] = $this->allowance_exchange_rate[$key] * $this->allowance_amount[$key];
        }
    }
    public function updatedAllowanceExchangeRate($value, $key){
        if ((isset($this->allowance_exchange_rate[$key]) && $this->allowance_exchange_rate[$key] > 0) && (isset($this->allowance_amount[$key]) && $this->allowance_amount[$key] > 0) ) {
            $this->allowance_exchange_amount[$key] = $this->allowance_exchange_rate[$key] * $this->allowance_amount[$key];
        }
    }
    public function updatedAllowanceExchangeAmount($value, $key){
        if ((isset($this->allowance_exchange_rate[$key]) && $this->allowance_exchange_rate[$key] > 0) && (isset($this->allowance_amount[$key]) && $this->allowance_amount[$key] > 0) ) {
            $this->allowance_exchange_amount[$key] = $this->allowance_exchange_rate[$key] * $this->allowance_amount[$key];
        }
    }

    public function orderNumber(){

      if (isset($this->company)) {
            $str = $this->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }

        $fuel = Fuel::orderBy('id','desc')->first();

        if (!$fuel) {
            $fuel_number =  $initials .'FO'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $fuel->id + 1;
            $fuel_number =  $initials .'FO'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $fuel_number;
    }
    public function tripNumber(){

     if (isset($this->company)) {
            $str = $this->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }
 
        $trip = Trip::orderBy('id','desc')->first();

        if (!$trip) {
            $trip_number =  $initials .'T'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $trip->id + 1;
            $trip_number =  $initials .'T'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $trip_number;

    }

    public function manifestNumber(){

        $trip = Trip::orderBy('id','desc')->first();

        if (!$trip) {
            $manifest_number =  'MAN'. str_pad(1, 5, "0", STR_PAD_LEFT)."/".Carbon::now()->format('dmY');
        }else {
            $number = $trip->id + 1;
            $manifest_number =  'MAN'. str_pad($number, 5, "0", STR_PAD_LEFT)."/".Carbon::now()->format('dmY');
        }

        return  $manifest_number;

    }


    private function resetInputFields(){
        $this->allowance_title = '';
        $this->allowance_currency_id = '';
    }

    public function calculateFuelConsumption($id)
    {
        $trip = Trip::find($id);
        if (!$trip) return;

        $fuels = $trip->fuels;

        $distance = null;
        if (is_numeric($this->starting_mileage) && is_numeric($this->ending_mileage)) {
            $distance = (float) $this->ending_mileage - (float) $this->starting_mileage;
        } else {
            $distance = (float) ($this->distance ?? 0);
        }

        // Protect against negative mileage
        if ($distance < 0) {
            $distance = 0;
        }

        $hours_distance = null;
        if (is_numeric($this->starting_hours) && is_numeric($this->ending_hours)) {
            $hours_distance = (float) $this->ending_hours - (float) $this->starting_hours;
            if ($hours_distance < 0) {
                $hours_distance = 0;
            }
        }

       // 3) Total fuel used (L)
        $total_fuel = $fuels && $fuels->count() > 0
            ? (float) $fuels->sum(fn($fuel) => (float) $fuel->quantity)
            : (float) ($this->trip_fuel ?? 0);

        // 4) km per litre
        if ($distance > 0 && $total_fuel > 0) {
            $trip->fuel_consumption_mileage = $distance / $total_fuel;   // km/L
        }

        // 5) hours per litre (if that’s what you want)
        if (!is_null($hours_distance) && $hours_distance > 0 && $total_fuel > 0) {
            $trip->fuel_consumption_hours = $hours_distance / $total_fuel; // h/L
        }

        $trip->save();
    }
   
    
   
    public function storeAllowance(){

        $allowance = new Allowance;
        $allowance->user_id =  $this->user->id;
        $allowance->name = $this->allowance_title;
        $allowance->currency_id = $this->allowance_currency_id;
        $allowance->amount = $this->allowance_amount;
        $allowance->description = $this->allowance_description;
        $allowance->save();

        $this->allowance_title = $allowance->name;

        $this->dispatchBrowserEvent('hide-allowanceModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Allowance Created Successfully Successfully!!")
        ]);
        
    }


    public function updatedSelectedDeal($id){
        if(is_null($id)){
            return;
        }
        $deal = Deal::find($id);
        $this->customer_id = $deal->customer_id ?: Null;
        $this->selectedCargo = $deal->cargo_id ?: Null;
        $cargo = Cargo::find($deal->cargo_id);
        $this->cargo_type = $cargo?->type;
        $this->selectedCurrency = $deal->currency_id ?: Null;
        $this->units_of_measure_id = $deal->units_of_measure_id ?: Null;
    }

    public function updatedWithDeal($value){
        if($value == True){
              $this->deals = Deal::where('end_date', '>=', now())
                        ->where('status', 1)
                        ->where('is_closed', 0)
                        ->get();
        }
        elseif($value == False){
            $this->selectedDeal = Null;
            $this->customer_id = Null;
            $this->selectedCargo = Null;
            $this->cargo_type = Null;
            $this->weight = Null;
            $this->litreage = Null;
            $this->quantity = Null;
            $this->units_of_measure_id =Null;
            $this->selectedCurrency =Null;
            $this->rate =Null;
            $this->freight =Null;
        }
    }



    public function mount(){

        $this->freight_calculation = 'flat_rate';
        $this->user = Auth::user();
        $this->employee =  $this->user->employee;
        $this->manifest_number =  $this->manifestNumber();
        $this->company = Company::with('currency')->find($this->employee->company_id);
        $this->sage_integration_active = (bool) $this->activeSageIntegration($this->company?->id);
        $this->quotations = Quotation::with('customer')
                                    ->whereYear('date', date('Y'))
                                    ->whereMonth('date', date('m'))
                                    ->where('status', true)
                                    ->whereDate('expiry', '>=', now())
                                    ->latest()
                                    ->get();
        $this->deals = collect();
        $this->exchange_rates = ExchangeRate::all();
        $this->emptyrun_destination = False;
        $this->emptyrun_origin = False;
        $this->transporters = Transporter::where('authorization','approved')->orderBy('name','asc')->get();
        $this->containers = Container::orderBy('name','asc')->latest()->get();
        $this->offloading_points = OffloadingPoint::orderBy('name','asc')->get();
        $this->loading_points = LoadingPoint::orderBy('name','asc')->get();
        $this->trip_groups = TripGroup::where('status',1)->latest()->get();
        $this->defined_customer_rates = Rate::where('category','Customer')->latest()->get();
        $this->defined_transporter_rates = Rate::where('category','Transporter')->latest()->get();
        $this->allowances = Allowance::orderBy('name','asc')->get();
        $this->routes = Route::where('status',1)->orderBy('name','asc')->get();
        $this->units_of_measures = UnitsOfMeasure::orderBy('name','asc')->get();
        $this->truck_stops = collect();
        $this->transport_orders = collect();
        $this->with_customer_rates = "custom";
        $this->with_transporter_rates = "custom";
        $this->horses =  collect();
        $this->vehicles =  collect();
        $this->borders = Border::orderBy('name','asc')->get();
        $this->clearing_agents = ClearingAgent::orderBy('name','asc')->get();
        $this->trailers = collect();
        $this->drivers = collect();
        $this->rate = 0;
        $this->freight = 0;
        $this->transporter_rate = 0;
        $this->transporter_freight = 0;
        $this->payment_methods = PaymentMethod::orderBy('name','asc')->get();
        $this->agents = Agent::orderBy('name','asc')->get();
        $this->trip_types = TripType::orderBy('name','asc')->get();
        $this->expenses = Expense::orderBy('name','asc')->get();

        

        // Latest TripExpense per expense in one query (was one query per expense).
        $lastTripExpenses = TripExpense::whereIn('id', TripExpense::selectRaw('MAX(id)')->whereNotNull('expense_id')->groupBy('expense_id'))
                ->get(['id', 'expense_id', 'category', 'vendor_id'])
                ->keyBy('expense_id');

        foreach($this->expenses as $expense){
                $id = $expense->id;
                $lastTripExpense = $lastTripExpenses->get($id);
                $this->category[$id] = $this->companyFleetCategory($lastTripExpense->category ?? $expense->category);
                $this->expense_currency_id[$id] = $expense->currency_id;
                $this->amount[$id] = $expense->amount;
                $this->payment_method_id[$id] = $expense->payment_method_id;
                $this->expense_vendor_id[$id] = $lastTripExpense->vendor_id ?? null;
                // Optional: handle exchange rate & converted amount if relevant
                if ($expense->currency_id != ($this->company->currency_id ?? null)) {
                    $this->expense_exchange_rate[$id] = $expense->exchange_rate;
                    $this->expense_exchange_amount[$id] = $expense->exchange_amount;
                }
         }

       

         $departments = $this->employee->departments;
         foreach($departments as $department){
             $this->department_names[] = $department->name;
         }
         $roles = Auth::user()->roles;
         foreach($roles as $role){
             $this->role_names[] = $role->name;
         }
         $ranks = $this->employee->ranks;
         foreach($ranks as $rank){
             $this->rank_names[] = $rank->name;
         }

        $this->consignees = Consignee::orderBy('name','asc')->get();
        $this->consignors = Consignor::orderBy('name','asc')->get();
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->brokers = Broker::orderBy('name','asc')->latest()->get();
        $this->cargos = Cargo::selectable($this->selectedCargo)->orderBy('name','asc')->get();
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->vendors = Vendor::orderBy('name','asc')->get();
        $this->from_destinations = Destination::with('country')->get()->sortBy('city')->sortBy('country.name');
        $this->to_destinations = Destination::with('country')->get()->sortBy('city')->sortBy('country.name');

        if ($captureId = request()->query('capture')) {
            $this->prefillFromDriverCapture((int) $captureId);
        }
      }

    /** Pending driver trip capture this trip is being created from (Trips > Driver Captures). */
    public $driver_capture_id;
    public $driver_capture_ref;

    /**
     * Fill the form from a driver's capture: assets, driver, client, cargo,
     * route, dates and quantities. Money fields (rates, freight, currency,
     * expenses) are left for the reviewer, which is the point of the review.
     */
    private function prefillFromDriverCapture(int $id): void
    {
        $capture = \App\Models\DriverTripCapture::find($id);
        if (! $capture || ! $capture->isPending()) {
            session()->flash('error', \App\Support\Localization::msg('That driver capture was not found or was already reviewed.'));
            return;
        }

        $this->driver_capture_id = $capture->id;
        $this->driver_capture_ref = $capture->reference;

        // Each handler below also loads dependent lists; none may break the page.
        $safely = function (callable $fn) {
            try {
                $fn();
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Driver capture prefill step failed: ' . $e->getMessage());
            }
        };

        $this->selectedStatus = $capture->offloaded ? 'Offloaded' : 'Loaded';
        $this->start_date = optional($capture->start_date)->toDateString();
        $this->end_date = $capture->offloaded ? optional($capture->end_date)->toDateString() : null;

        $horse = $capture->horse_id ? Horse::find($capture->horse_id) : null;
        if ($horse) {
            $this->mode_of_transport = 'Horse';
            if ($horse->transporter_id) {
                $this->selectedTransporter = $horse->transporter_id;
                $safely(fn () => $this->updatedSelectedTransporter($horse->transporter_id));
            }
            $this->selectedHorse = $horse->id;
            $safely(fn () => $this->updatedSelectedHorse($horse->id));
        }

        // The driver who captured it, and the trailers they named, win over the horse's assignment.
        $this->driver_id = $capture->driver_id;
        if (! empty($capture->trailer_ids)) {
            $this->with_trailer = true;
            $safely(fn () => $this->setTrailerRows($capture->trailer_ids));
        }

        if ($capture->customer_id) {
            $this->customer_id = $capture->customer_id;
        }
        if ($capture->cargo_id) {
            $this->selectedCargo = $capture->cargo_id;
            $this->cargos = Cargo::selectable($this->selectedCargo)->orderBy('name', 'asc')->get();
            $safely(fn () => $this->updatedSelectedCargo($capture->cargo_id));
        }

        $this->loading_point_id = $capture->loading_point_id;
        $this->offloading_point_id = $capture->offloading_point_id;
        if ($capture->from_destination_id) {
            $this->selectedFrom = $capture->from_destination_id;
        }
        if ($capture->to_destination_id) {
            $this->selectedTo = $capture->to_destination_id;
            $safely(fn () => $this->updatedSelectedTo($capture->to_destination_id));
        }
        if ($capture->customer_id) {
            $safely(fn () => $this->updatedCustomerId($capture->customer_id));
        }

        // Solid / liquid measures. A listed cargo set cargo_type above
        // (updatedSelectedCargo); otherwise use the type the driver chose so
        // the right fields show.
        if (! in_array($this->cargo_type, ['Solid', 'Liquid'], true) && in_array($capture->cargo_type, ['Solid', 'Liquid'], true)) {
            $this->cargo_type = $capture->cargo_type;
            $this->calculation_measurement = $capture->cargo_type === 'Liquid' ? 'litreage_at_20' : 'weight';
        }
        $this->quantity = $capture->quantity;
        $this->weight = $capture->weight;
        $this->net_weight = $capture->net_weight;
        $this->litreage = $capture->litreage;
        $this->litreage_at_20 = $capture->litreage_at_20;
        $this->temparature = $capture->temperature;

        // Anything without a field of its own goes into the notes for the reviewer.
        $offloadedRows = collect($capture->measureRows())
            ->filter(fn ($v, $label) => $v !== null && str_contains(strtolower($label), 'offloaded'))
            ->map(fn ($v, $label) => "{$label}: {$v}")->values()->all();
        $this->notes = trim(implode("\n", array_filter(array_merge([
            "Captured by driver ({$capture->reference}).",
            ! $capture->customer_id && $capture->customer_name ? "Client (not in list): {$capture->customer_name}" : null,
            $capture->cargo_description ? "Cargo: {$capture->cargo_description}" : null,
            $capture->cargo_type === 'Liquid' && $capture->litreage_at_20 !== null ? "Litres loaded at 20°C: {$capture->litreage_at_20}" : null,
            $capture->loading_place ? "Loaded at: {$capture->loading_place}" : null,
            $capture->offloading_place ? "Offloaded at: {$capture->offloading_place}" : null,
        ], $offloadedRows, [
            $capture->pod_numbers ? "POD#: {$capture->pod_numbers}" : null,
            $capture->notes ? "Driver notes: {$capture->notes}" : null,
        ]))));
    }

    /**
     * After the trip is saved: link the capture and attach the driver's POD
     * files as trip documents. Runs inside store()'s transaction; locks the
     * capture so two reviewers cannot turn it into two trips.
     */
    private function linkDriverCapture(Trip $trip): void
    {
        if (! $this->driver_capture_id) {
            return;
        }

        $capture = \App\Models\DriverTripCapture::whereKey($this->driver_capture_id)->lockForUpdate()->first();
        if (! $capture || ! $capture->isPending()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'driver_capture_id' => 'This driver capture was already turned into a trip or rejected. Reload the page.',
            ]);
        }

        $podNumbers = array_values(array_filter(array_map('trim', explode(',', (string) $capture->pod_numbers))));
        foreach (array_values($capture->attachments ?? []) as $i => $filename) {
            $document = new TripDocument;
            $document->user_id = $capture->user_id;
            $document->trip_id = $trip->id;
            $document->title = 'POD';
            $document->document_number = $podNumbers[$i] ?? ($podNumbers[0] ?? null);
            $document->date = optional($capture->end_date ?? $capture->created_at)->toDateString();
            $document->filename = $filename;
            $document->save();
        }

        $capture->update([
            'status' => \App\Models\DriverTripCapture::CONVERTED,
            'trip_id' => $trip->id,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);
    }


      public function updated($value){
          $this->validateOnly($value);
      }

      protected $messages =[
        'customer_id.required' => 'Please select a customer',
        'selectedHorse.required' => 'Please select a horse',
        'selectedVehicle.required' => 'Please select a vehicle',
        'selectedTransporter.required' => 'Please select a transporter',
        'driver_id.required' => 'Please select a driver',
        'trailer_id.0.required' => 'Please select a driver',
        'trailer_id.*.required' => 'Please select a driver',
        'selectedCargo.required' => 'Please select your cargo',
        'selectedTo.required' => 'Please select a starting point ',
        'selectedFrom.required' => 'Please select your destination ',

    ];
      protected $rules = [
          'customer_id' => 'required',
          'selectedHorse' => 'nullable',
          'selectedVehicle' => 'nullable',
          'selectedTransporter' => 'required',
          'driver_id' => 'required',
          'selectedTripType' => 'required',
          'selectedCargo' => 'required',
          'selectedCurrency' => 'required',
          'selectedFrom' => 'required',
          'selectedTo' => 'required',
          'litreage_at_20' => 'nullable',
          'weight' => 'nullable',
          'freight' => 'required',
          'start_date' => 'required',
          'manifest_number' => 'nullable|unique:trips,manifest_number,NULL,id,deleted_at,NULL|string',
          'cd3_number' => 'nullable|unique:trips,cd3_number,NULL,id,deleted_at,NULL|string',
          'cd1_number' => 'nullable|unique:trips,cd1_number,NULL,id,deleted_at,NULL|string',
          'bill_of_entry' => 'nullable|unique:trips,bill_of_entry,NULL,id,deleted_at,NULL|string',
          'bill_of_lading' => 'nullable|string|max:255',
          'selectedStatus' => 'required',
          'selectedContainer' => 'required',
          'expense_id.*' => 'nullable|exists:expenses,id',
          'start_date' => 'required',

      ];

    public function validateTripExpenses(): void
    {
        if (! $this->trip_expenses) {
            return;
        }

        $rowIds = collect((array) $this->expense_id)
            ->filter(fn ($value) => $value !== null && $value !== '')
            ->keys();

        if ($rowIds->isEmpty()) {
            return;
        }

        $rules = [];
        $attributes = [];

        foreach ($rowIds as $id) {
            $rules["expense_id.$id"] = 'required|exists:expenses,id';
            $rules["category.$id"] = 'required';
            $rules["expense_currency_id.$id"] = 'required|exists:currencies,id';
            $rules["expense_vendor_id.$id"] = 'required|exists:vendors,id';
            $rules["amount.$id"] = 'required|numeric|min:0.01';

            $expenseName = optional($this->expenses)->firstWhere('id', $id)?->name ?? "expense #$id";
            $attributes["expense_id.$id"] = "Expense ($expenseName)";
            $attributes["category.$id"] = "Category ($expenseName)";
            $attributes["expense_currency_id.$id"] = "Currency ($expenseName)";
            $attributes["expense_vendor_id.$id"] = "Vendor ($expenseName)";
            $attributes["amount.$id"] = "Amount ($expenseName)";
        }

        $this->validate($rules, [], $attributes);
    }



    public function updatedSelectedDefinedCustomerRate($id){
            if(!is_null($id)){
                $defined_customer_rate = Rate::find($id);
                $this->rate = $defined_customer_rate->rate;
                $this->freight = $defined_customer_rate->freight;
                $this->customer_id = $defined_customer_rate->customer_id ?: $this->customer_id;
                $this->weight = $defined_customer_rate->weight;
                $this->litreage = $defined_customer_rate->litreage;
                $this->distance = $defined_customer_rate->distance;
                $this->selectedFrom = $defined_customer_rate->from;
                $this->selectedTo = $defined_customer_rate->to;
                $this->loading_point_id = $defined_customer_rate->loading_point_id;
                $this->offloading_point_id = $defined_customer_rate->offloading_point_id;
                $this->selectedCurrency = $defined_customer_rate->currency_id;
            }
      }
      public function updatedSelectedDefinedTransporterRate($id){
        if(!is_null($id)){
            $defined_transporter_rate = Rate::find($id);
            $this->selectedTransporter = $defined_transporter_rate->transporter_id;
            $this->transporter_rate = $defined_transporter_rate->rate;
            $this->transporter_freight = $defined_transporter_rate->freight;
        }
      }

    /**
     * Find a saved Rate whose defining columns match the trip's currently
     * selected inputs. Used to auto-attach a rate/freight when the rate
     * fields themselves are hidden from the current user (see
     * company->rates_managed_by_finance) so operations staff can still
     * create trips without needing to know or see the agreed rate.
     */
    private function findMatchingRate(string $category)
    {
        if (empty($this->selectedCargo) || empty($this->selectedFrom) || empty($this->selectedTo)) {
            return null;
        }

        $query = Rate::where('category', $category)
            ->where('cargo_id', $this->selectedCargo)
            ->where('from', $this->selectedFrom)
            ->where('to', $this->selectedTo);

        if ($category === 'Customer') {
            if (empty($this->customer_id)) {
                return null;
            }
            $query->where('customer_id', $this->customer_id);
        } else {
            if (empty($this->selectedTransporter)) {
                return null;
            }
            $query->where('transporter_id', $this->selectedTransporter);
        }

        foreach (['loading_point_id', 'offloading_point_id'] as $field) {
            if (!empty($this->$field)) {
                $query->where($field, $this->$field);
            } else {
                $query->whereNull($field);
            }
        }

        if (!empty($this->selectedCurrency)) {
            $query->where('currency_id', $this->selectedCurrency);
        }

        return $query->latest()->first();
    }

    public function autoMatchCustomerRate()
    {
        if (!empty($this->rate) && is_numeric($this->rate) && (float) $this->rate > 0) {
            return;
        }

        $matched_rate = $this->findMatchingRate('Customer');

        if ($matched_rate) {
            $this->selectedDefinedCustomerRate = $matched_rate->id;
            $this->with_customer_rates = 'rates';
            $this->rate = $matched_rate->rate;
            $this->customer_id = $matched_rate->customer_id ?: $this->customer_id;
            if (!empty($matched_rate->freight_calculation)) {
                $this->freight_calculation = $matched_rate->freight_calculation;
            }
            if (empty($this->selectedCurrency) && !empty($matched_rate->currency_id)) {
                $this->selectedCurrency = $matched_rate->currency_id;
            }
            $this->calculateFreight();
        }
    }

    public function autoMatchTransporterRate()
    {
        if (!empty($this->transporter_rate) && is_numeric($this->transporter_rate) && (float) $this->transporter_rate > 0) {
            return;
        }

        $matched_rate = $this->findMatchingRate('Transporter');

        if ($matched_rate) {
            $this->selectedDefinedTransporterRate = $matched_rate->id;
            $this->with_transporter_rates = 'rates';
            $this->transporter_agreement = true;
            $this->transporter_rate = $matched_rate->rate;
            $this->calculateFreight();
        }
    }


    private function addToCategoryTotal($category, $amount)
    {
        if (is_numeric($amount)) {
            switch ($category) {
                case 'Transporter':
                    $this->total_transporter_expenses += $amount;
                    break;
                case 'Customer':
                    $this->total_customer_expenses += $amount;
                    break;
                case 'Self':
                    $this->total_expenses += $amount;
                    break;
            }
        }
    }

    private function getBaseAmount($amount, $exchangeAmount, $currency)
    {
        return ($currency == $this->company->currency_id) ? $amount : $exchangeAmount;
    }

    /**
     * Litres of a fuel order already allocated to trips. A legacy allocation
     * with no quantity carries the whole order, as does an order on a trip
     * with no allocation rows at all (its trip expense was deleted).
     */
    protected function allocatedFuelLitresSql(): string
    {
        return 'COALESCE((SELECT SUM(COALESCE(te.quantity, fuels.quantity)) FROM trip_expenses te'
            . ' WHERE te.fuel_id = fuels.id AND te.trip_id IS NOT NULL AND te.deleted_at IS NULL),'
            . ' CASE WHEN fuels.trip_id IS NULL THEN 0 ELSE fuels.quantity END)';
    }

    /**
     * Fuel orders that can go to the trip being created: not rejected, for
     * the selected horse/vehicle when one is picked (fuel captured at the
     * pump before the trip was entered), and either on no trip yet or with
     * litres still unallocated. Customer-supplied fuel can only go to one
     * trip, so it is offered only while unattached.
     */
    protected function attachableFuelsQuery()
    {
        $allocated = $this->allocatedFuelLitresSql();

        return Fuel::query()
            ->select('fuels.*')
            ->selectRaw("{$allocated} as allocated_litres")
            ->where(fn ($q) => $q->whereNull('authorization')->orWhere('authorization', '!=', 'rejected'))
            ->where(fn ($q) => $q->whereNull('trip_id')
                ->orWhere(fn ($q) => $q->where(fn ($q) => $q->whereNull('supplied_by_customer')->orWhere('supplied_by_customer', false))
                    ->whereRaw("fuels.quantity - {$allocated} > 0.005")))
            ->when($this->mode_of_transport === 'Horse' && $this->selectedHorse, fn ($q) => $q->where('horse_id', $this->selectedHorse))
            ->when($this->mode_of_transport === 'Vehicle' && $this->selectedVehicle, fn ($q) => $q->where('vehicle_id', $this->selectedVehicle));
    }

    /** Litres of $fuel (loaded by attachableFuelsQuery) not yet on any trip. */
    protected function availableFuelLitres(Fuel $fuel): float
    {
        return max(0, round((float) $fuel->quantity - (float) $fuel->allocated_litres, 2));
    }

    public function updatedFuelOrderMode($value)
    {
        $this->attach_fuel_ids = [];
        $this->attach_fuel_quantities = [];
        if ($value == 'attach' && !$this->fuel_category) {
            $this->fuel_category = 'Self';
        }
    }

    /** A newly ticked order defaults to all of its unallocated litres. */
    public function updatedAttachFuelIds()
    {
        $ids = array_map('intval', array_filter((array) $this->attach_fuel_ids));
        $quantities = array_intersect_key((array) $this->attach_fuel_quantities, array_flip($ids));

        $missing = array_diff($ids, array_keys(array_filter($quantities, fn ($qty) => is_numeric($qty))));
        if ($missing) {
            foreach ($this->attachableFuelsQuery()->whereIn('fuels.id', $missing)->get() as $fuel) {
                $quantities[$fuel->id] = $this->availableFuelLitres($fuel);
            }
        }
        $this->attach_fuel_quantities = $quantities;
    }

    public function getAttachableFuelsProperty()
    {
        if (!$this->fuel_order || $this->fuel_order_mode != 'attach') {
            return collect();
        }

        return $this->attachableFuelsQuery()
            ->with(['container', 'currency', 'horse', 'vehicle', 'source_horse', 'trip'])
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(100)
            ->get()
            ->each(fn (Fuel $fuel) => $fuel->available_litres = $this->availableFuelLitres($fuel));
    }

    /**
     * Why the ticked orders/litres can't go to this trip, keyed by field, or
     * null. $fuels: the ticked orders loaded by attachableFuelsQuery.
     */
    protected function attachFuelAllocationErrors($fuels): ?array
    {
        $ids = array_values(array_filter((array) $this->attach_fuel_ids));
        if ($fuels->count() != count($ids)) {
            return ['attach_fuel_ids' => 'One or more of the selected fuel orders is no longer available - it may have just been fully allocated to another trip, or belongs to a different horse/vehicle. Re-select and try again.'];
        }

        foreach ($fuels as $fuel) {
            $qty = $this->attach_fuel_quantities[$fuel->id] ?? null;
            $available = $this->availableFuelLitres($fuel);
            if (!is_numeric($qty) || (float) $qty <= 0) {
                return ["attach_fuel_quantities.{$fuel->id}" => "Enter the litres of order {$fuel->order_number} going to this trip."];
            }
            if ((float) $qty - $available > 0.005) {
                return ["attach_fuel_quantities.{$fuel->id}" => "Only {$available} L of order {$fuel->order_number} is unallocated."];
            }
        }

        return null;
    }

    /**
     * Allocates the entered litres of each ticked fuel order to the new trip
     * through FuelTripAllocationService (the same split as Fuels\Edit). An
     * unattached order takes the form's category and this trip as its first
     * trip; one already split keeps its category (one category per order).
     * An approved order is re-posted so the allocated cost moves from
     * Fuel - Ops to the trip (Fuel - COGS / transporter recoverable).
     */
    protected function attachExistingFuels(Trip $trip): void
    {
        $ids = array_values(array_filter((array) $this->attach_fuel_ids));
        $fuels = $this->attachableFuelsQuery()
            ->whereIn('fuels.id', $ids)
            ->orderBy('date')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($errors = $this->attachFuelAllocationErrors($fuels)) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }

        $allocations = app(\App\Services\Fuel\FuelTripAllocationService::class);
        $firstFill = true;

        foreach ($fuels as $listed) {
            // A plain model - the listed one carries the allocated_litres select.
            $fuel = Fuel::find($listed->id);
            $unattached = !$fuel->trip_id;

            $rows = $allocations->rowsFor($fuel);
            $rows[] = ['trip_id' => $trip->id, 'quantity' => (float) $this->attach_fuel_quantities[$fuel->id]];
            if ($error = $allocations->validationError($rows, $fuel->quantity, (bool) $fuel->supplied_by_customer, $fuel->horse_id, $fuel->vehicle_id)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "attach_fuel_quantities.{$fuel->id}" => "Order {$fuel->order_number}: {$error}",
                ]);
            }

            if ($unattached) {
                $fuel->driver_id = $trip->driver_id ?: $fuel->driver_id;
                // Earliest fill is the trip's initial fill, the rest are top-ups (as BulkCreate).
                $fuel->fillup = $firstFill ? 1 : 0;
                $firstFill = false;
            }

            $allocations->sync($fuel, $rows, $unattached ? $this->fuel_category : ($fuel->category ?: 'Self'));

            TripExpense::where('fuel_id', $fuel->id)->where('trip_id', $trip->id)
                ->update(['user_id' => $this->user->id, 'date' => $trip->start_date ?? $fuel->date]);

            if ($fuel->authorization == 'approved') {
                app(\App\Services\Accounting\FuelJournalService::class)->postConsumptionSafely($fuel->fresh());
            }
        }
    }

    private function recalculateExpenses($trip_id){

        $trip = Trip::find($trip_id);
        $trip_expenses = TripExpense::where('trip_id', $trip_id)->get();
        
        $this->total_transporter_expenses = 0;
        $this->total_customer_expenses = 0;
        $this->total_expenses = 0;
        
        if ($trip_expenses->isNotEmpty()) {

            foreach ($trip_expenses as $expense) {
                
                $use_amount = ($expense->currency_id == Auth::user()->employee->company->currency_id) 
                    ? $expense->amount 
                    : $expense->exchange_amount;
        
                if (is_numeric($use_amount)) {
                    switch ($expense->category) {
                        case 'Transporter':
                            $this->total_transporter_expenses += $use_amount;
                            break;
                        case 'Customer':
                            $this->total_customer_expenses += $use_amount;
                            break;
                        case 'Self':
                            $this->total_expenses += $use_amount;
                            break;
                    }
                }
            }
        }
        
        $this->cost_of_sales = $this->total_expenses;
        $trip->cost_of_sales = $this->cost_of_sales;
        $this->turnover = $trip->turnover;
        
        if ($this->cost_of_sales > 0 && $this->turnover > 0) {
            $this->net_profit = $this->turnover - $this->cost_of_sales;
            $trip->net_profit = $this->net_profit;
        
            if ($this->net_profit > 0) {
                $trip->markup_percentage = ($this->net_profit / $this->cost_of_sales) * 100;
                $trip->net_profit_percentage = ($this->net_profit / $this->turnover) * 100;
            } else {
                $trip->markup_percentage = 0;
                $trip->net_profit_percentage = 0;
            }
        } else {
            $trip->net_profit_percentage = 100;
            $trip->markup_percentage = 100;
        }
        
        $trip->update();

      
    }

    private function saveEmptyRun($trip, $isOrigin = true)
    {
        $emptyrun = new EmptyRun;
        $emptyrun->trip_id = $trip->id;

        if ($isOrigin) {
            $emptyrun->emptyrun_origin = true;
            $emptyrun->distance = $this->emptyrun_origin_distance;
            $emptyrun->starting_mileage = $this->emptyrun_origin_starting_mileage;
            $emptyrun->ending_mileage = $this->emptyrun_origin_ending_mileage;
            $emptyrun->currency_id = $this->emptyrun_origin_currency_id;
            $emptyrun->fuel_quantity = $this->emptyrun_origin_fuel_quantity;
            $emptyrun->fuel_amount = $this->emptyrun_origin_fuel_amount;
        } else {
            $emptyrun->emptyrun_destination = true;
            $emptyrun->distance = $this->emptyrun_destination_distance;
            $emptyrun->starting_mileage = $this->emptyrun_destination_starting_mileage;
            $emptyrun->ending_mileage = $this->emptyrun_destination_ending_mileage;
            $emptyrun->currency_id = $this->emptyrun_destination_currency_id;
            $emptyrun->fuel_quantity = $this->emptyrun_destination_fuel_quantity;
            $emptyrun->fuel_amount = $this->emptyrun_destination_fuel_amount;
        }

        $emptyrun->save();
    }


   


    private function syncRelations($trip)
    {
        $this->saveHorseAssignmentsIfRequested($trip);
        if ($this->with_trailer && !empty($this->trailer_id)) {

                $ids = is_array($this->trailer_id)
                ? $this->trailer_id
                : [$this->trailer_id];

                // Keep only valid IDs that exist in DB
                $validTrailerIds = Trailer::whereIn('id', $ids)->pluck('id')->toArray();

                if (!empty($validTrailerIds)) {
                    $trip->trailers()->sync($validTrailerIds);
                }
                $this->saveTrailerLinkIfRequested();
        }
        if (!empty($this->selectedBorder)) {
             $ids = is_array($this->selectedBorder)
                ? $this->selectedBorder
                : [$this->selectedBorder];

                // Keep only valid IDs that exist in DB
                $validBorderIds = Border::whereIn('id', $ids)->pluck('id')->toArray();

                if (!empty($validBorderIds)) {
                    $trip->borders()->sync($validBorderIds);
                }

        }
        if (!empty($this->clearing_agent_id)) {
             $ids = is_array($this->clearing_agent_id)
                ? $this->clearing_agent_id
                : [$this->clearing_agent_id];

                // Keep only valid IDs that exist in DB
                $validCAsIds = ClearingAgent::whereIn('id', $ids)->pluck('id')->toArray();

                if (!empty($validCAsIds)) {
                    $trip->clearing_agents()->sync($validCAsIds);
                }
        }
        if (!empty($this->truck_stop_id)) {
            
                $ids = is_array($this->truck_stop_id)
                ? $this->truck_stop_id
                : [$this->truck_stop_id];

                // Keep only valid IDs that exist in DB
                $validTSsIds = TruckStop::whereIn('id', $ids)->pluck('id')->toArray();

                if (!empty($validTSsIds)) {
                    $trip->truck_stops()->sync($validTSsIds);
                }
        }
    }


    private function resetAssetStatus($horse_id = null, $vehicle_id = null, $driver_id = null, $trailer_ids = [])
    {
        if (isset($horse_id) && !empty($horse_id)) {
            Horse::withTrashed()->where('id', $horse_id)->update(['status' => 1]);
        }

        if (isset($vehicle_id) && !empty($vehicle_id)) {
            Vehicle::withTrashed()->where('id', $vehicle_id)->update(['status' => 1]);
        }

        if (isset($driver_id) && !empty($driver_id)) {
            Driver::withTrashed()->where('id', $driver_id)->update(['status' => 1]);
        }

        if (!empty($trailer_ids)) {
            foreach ($trailer_ids as $trailer_id) {
                if (isset($trailer_id) && !empty($trailer_id)) {
                    Trailer::withTrashed()->where('id', $trailer_id)->update(['status' => 1]);
                }
            }
        }
    }
   
  private function calculateTimeDifference($start, $end)
    {
        if ($start && $end) {
            $start = $start instanceof Carbon ? $start : Carbon::parse($start);
            $end = $end instanceof Carbon ? $end : Carbon::parse($end);
            $diff = $end->diffInMinutes($start);
            return sprintf('%02d:%02d', floor($diff / 60), $diff % 60);
        }
        return null;
    }

    public function updateDestinations($trip_transport_order){
     
       
        $trip_destinations = TripDestination::where('transport_order_id', $trip_transport_order->transport_order_id)->get();

      
        if(isset($trip_destinations) && $trip_destinations->count() > 0){
           
            foreach($trip_destinations as $trip_destination){
                $trip_destination->trip_id = $trip_transport_order->trip_id;
                $trip_destination->trip_transport_order_id = $trip_transport_order->id;
                $trip_destination->update();
            }

        }
       
    }
    public function updateOrigins($trip_transport_order){
        
         $trip_origins = TripOrigin::where('transport_order_id', $trip_transport_order->transport_order_id)->get();
      
        if(isset($trip_origins) && $trip_origins->count() > 0){
            
            foreach($trip_origins as $trip_origin){
                $trip_origin->trip_id = $trip_transport_order->trip_id;
                $trip_origin->trip_transport_order_id = $trip_transport_order->id;
                $trip_origin->update();
            }

        }
    }

    /**
     * Guards against stale/orphaned units_of_measure_id values (e.g. a unit that has
     * since been deleted, or a value left over from before the FK constraint existed)
     * being written to columns that reference units_of_measures, which would otherwise
     * crash with a foreign key constraint violation.
     */
    private function validUnitsOfMeasureId($id)
    {
        if (empty($id)) {
            return null;
        }

        return UnitsOfMeasure::whereKey($id)->exists() ? $id : null;
    }

    public function addDestinations($transport_order)
    {

        TripDestination::where('transport_order_id', $transport_order->id)->delete();

        $userId = Auth::id();

        if ($this->multiple_destinations === true) {

             
            if (!empty($this->destinations_selectedTo)) {

                    
                foreach ($this->destinations_selectedTo as $key => $destinationId) {

                    if (empty($destinationId)) {
                        continue; // blank extra leg - nothing to record
                    }

                    $offloadingPointId = ($this->destinations_offloading_point_id[$key] ?? null) ?: null;

                    TripDestination::updateOrCreate(
                        [
                            'transport_order_id'  => $transport_order->id,
                            'destination_id'      => $destinationId,
                            'offloading_point_id' => $offloadingPointId,
                        ],
                        [
                            'user_id'             => $userId,
                            'weight'              => $this->offloaded_weight[$key] ?? null,
                            'offloading_date'     => $this->offloading_date[$key] ?? null,
                            'quantity'            => $this->offloaded_quantity[$key] ?? null,
                            'units_of_measure_id' => $this->validUnitsOfMeasureId($this->units_of_measure_id ?? null),
                            'litreage'            => $this->offloaded_litreage[$key] ?? null,
                            'litreage_at_20'      => $this->offloaded_litreage_at_20[$key] ?? null,
                            'dip_litreage'        => $this->offloaded_dip_litreage[$key] ?? null,
                            'dip_litreage_at_20'  => $this->offloaded_dip_litreage_at_20[$key] ?? null,
                            'shoretank_litreage'  => $this->offloaded_shoretank_litreage[$key] ?? null,
                            'shoretank_litreage_at_20' => $this->offloaded_shoretank_litreage_at_20[$key] ?? null,
                            'rate'                => $this->offloaded_rate[$key] ?? null,
                            'freight'             => $this->offloaded_freight[$key] ?? null,
                        ]
                    );

                }
            }

        } else {

            TripDestination::updateOrCreate(
                [
                    'transport_order_id'  => $transport_order->id,
                    'destination_id'      => $this->selectedTo,
                    'offloading_point_id' => $this->offloading_point_id ?: null,
                ],
                [
                    'user_id'             => $userId,
                    'weight'              => $this->weight,
                    'quantity'            => $this->quantity,
                    'units_of_measure_id' => $this->validUnitsOfMeasureId($this->units_of_measure_id ?? null),
                    'litreage'            => $this->litreage,
                    'rate'                => $this->rate,
                    'freight'             => $this->freight,
                ]
            );
        }
    }

    public function addOrigins($transport_order)
    {

        TripOrigin::where('transport_order_id', $transport_order->id)->delete();

        $userId = Auth::id();

        if ($this->multiple_destinations === true) {

            if (!empty($this->destinations_selectedFrom)) {

                foreach ($this->destinations_selectedFrom as $key => $destinationId) {

                    if (empty($destinationId)) {
                        continue; // blank extra leg - nothing to record
                    }

                    $loadingPointId = ($this->destinations_loading_point_id[$key] ?? null) ?: null;

                    TripOrigin::updateOrCreate(
                        [
                            'transport_order_id'  => $transport_order->id,
                            'destination_id'      => $destinationId,
                            'loading_point_id' => $loadingPointId,
                        ],
                        [
                            'user_id'             => $userId,
                            'weight'              => $this->loaded_weight[$key] ?? null,
                            'loading_date'        => $this->loading_date[$key] ?? null,
                            'quantity'            => $this->loaded_quantity[$key] ?? null,
                            'units_of_measure_id' => $this->validUnitsOfMeasureId($this->units_of_measure_id ?? null),
                            'litreage'            => $this->loaded_litreage[$key] ?? null,
                            'litreage_at_20'      => $this->loaded_litreage_at_20[$key] ?? null,
                            'dip_litreage'        => $this->loaded_dip_litreage[$key] ?? null,
                            'dip_litreage_at_20'  => $this->loaded_dip_litreage_at_20[$key] ?? null,
                            'rate'                => $this->loaded_rate[$key] ?? null,
                            'freight'             => $this->loaded_freight[$key] ?? null,
                        ]
                    );

                }
            }

        } else {

            TripOrigin::updateOrCreate(
                [
                    'transport_order_id'  => $transport_order->id,
                    'destination_id'      => $this->selectedFrom,
                    'loading_point_id' => $this->loading_point_id ?: null,
                ],
                [
                    'user_id'             => $userId,
                    'weight'              => $this->weight,
                    'quantity'            => $this->quantity,
                    'units_of_measure_id' => $this->validUnitsOfMeasureId($this->units_of_measure_id ?? null),
                    'litreage'            => $this->litreage,
                    'rate'                => $this->rate,
                    'freight'             => $this->freight,
                ]
            );
        }
    }


    public function ttoNumber(){

        if (isset($this->company)) {
            $str = $this->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }

        $transport_order = TripTransportOrder::orderBy('id','desc')->first();

        if (!$transport_order) {
            $transport_order_number =  $initials .'TO'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $transport_order->id + 1;
            $transport_order_number =  $initials .'TO'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $transport_order_number;

    }

    public function transportOrderNumber(){

        if (isset($this->company)) {
            $str = $this->company->name;
            $words = explode(' ', $str);
            if (isset($words[1][0])) {
                $initials = $words[0][0].$words[1][0];
            }else {
                $initials = $words[0][0];
            }
        }

        $transport_order = TransportOrder::orderBy('id','desc')->first();

        if (!$transport_order) {
            $transport_order_number =  $initials .'TO'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $transport_order->id + 1;
            $transport_order_number =  $initials .'TO'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $transport_order_number;

    }

    public function createTransportOrder(){

                $transport_order = new TransportOrder;
                $transport_order->transport_order_number = $this->transportOrderNumber();
                $transport_order->custom_ref = $this->trip_ref;
                $transport_order->bill_of_entry = $this->bill_of_entry;
                $transport_order->invoice_numbers = $this->invoice_numbers ?: null;
                $transport_order->user_id =  $this->user->id ?: null;
                $transport_order->deal_id =  $this->selectedDeal ?: null;
                $transport_order->company_id = $this->company->id ?: null;
                $transport_order->quotation_id = $this->selectedQuotation ?: null;
                $transport_order->with_customer_rates = $this->with_customer_rates;
                $transport_order->with_transporter_rates = $this->with_transporter_rates;
                $transport_order->customer_id = $this->customer_id ?: null;
                $transport_order->consignee_id = $this->consignee_id ?: null;
                $transport_order->consignor_id = $this->consignor_id ?: null;
                $transport_order->freight_calculation = $this->freight_calculation;
                $transport_order->calculation_measurement = $this->calculation_measurement;
                $transport_order->currency_id = $this->selectedCurrency ?: null;
                $transport_order->cargo_id = $this->selectedCargo;
                $transport_order->trip_type_id = $this->selectedTripType;
                $transport_order->defined_customer_rate_id = $this->selectedDefinedCustomerRate;
                $transport_order->defined_transporter_rate_id = $this->selectedDefinedTransporterRate;
                $transport_order->from = $this->selectedFrom;
                $transport_order->to = $this->selectedTo;
                $transport_order->offloading_point_id = $this->offloading_point_id;
                $transport_order->loading_point_id = $this->loading_point_id;
                $transport_order->start_date = $this->start_date;
                $transport_order->cargo_details = $this->cargo_details;
                $transport_order->end_date = $this->end_date;
                $transport_order->multiple_destinations = $this->multiple_destinations;
                $transport_order->quantity = $this->quantity;
                $transport_order->litreage = $this->litreage;
                $transport_order->units_of_measure_id = $this->units_of_measure_id ?: Null;
                $transport_order->weight = $this->weight;
                $transport_order->status = "Pending";
                $transport_order->rate = $this->rate;
                $transport_order->freight = $this->freight;
                $transport_order->transporter_rate = $this->transporter_rate;
                $transport_order->transporter_freight = $this->transporter_freight;
                $transport_order->exchange_rate = $this->exchange_rate;
                $transport_order->exchange_customer_freight = $this->exchange_customer_freight;
                $transport_order->distance = $this->distance;
                $transport_order->save();

                $this->addDestinations($transport_order);
                $this->addOrigins($transport_order);

                $this->selectedTransportOrder[] = $transport_order?->id;
    }

    public function createDeliveryNotes($trip_transport_order){
        
            $trip = $trip_transport_order->trip;

            $delivery_note = new DeliveryNote;
            $delivery_note->user_id =  $trip_transport_order->created_by;
            $delivery_note->trip_id = $trip_transport_order->trip_id;
            $delivery_note->transport_order_id = $trip_transport_order->transport_order_id;
            $delivery_note->trip_transport_order_id = $trip_transport_order->id;
            $delivery_note->units_of_measure_id = $trip_transport_order->units_of_measure_id ?: Null;
            $delivery_note->distance = $trip_transport_order->distance;
            
            if (isset($trip->cargo)) {
                if ($trip->cargo->type == "Liquid") {
                    $delivery_note->loaded_litreage = $trip->litreage;
                    $delivery_note->loaded_litreage_at_20 = $trip->litreage_at_20;
                }elseif($trip->cargo->type == "Solid") {
                    $delivery_note->loaded_quantity = $trip->quantity;
                }
            }

            $delivery_note->loaded_weight = $trip_transport_order->allocated_weight;
            $delivery_note->loaded_rate = $trip_transport_order->rate;
            $delivery_note->loaded_freight = $trip_transport_order->freight;
            $delivery_note->transporter_loaded_rate = $trip_transport_order->transporter_rate;
            $delivery_note->transporter_loaded_freight = $trip_transport_order->transporter_freight;
            $delivery_note->save();

    }


   


    /**
     * Customer funding only applies to Once Off Buy station fuel - a Bulk
     * Buy tank is our own stock (the customer's fuel is recorded on the
     * top-up) and a truck-to-truck transfer isn't a supply.
     */
    public function getFuelFundingSelectableProperty()
    {
        return !($this->selectedHorse && $this->fuel_source == 'truck')
            && optional(Container::find($this->selectedContainer))->purchase_type !== 'Bulk Buy';
    }

    public function getFuelCustomerFundedProperty()
    {
        return (string) $this->fuel_supplied_by_customer === '1' && $this->fuelFundingSelectable;
    }

    public function updatedFuelSuppliedByCustomer($value)
    {
        if ($value === '1') {
            $this->fuel_customer_id = $this->fuel_customer_id ?: $this->customer_id;
            if ($this->fuel_category == 'Customer') {
                $this->fuel_category = 'Self';
            }
        }
    }

    /** Funded By: Transporter only makes sense for a Transporter-category line - set it for the user. */
    public function updatedExpenseFundedBy($value, $key)
    {
        if ((string) $value === '2') {
            $this->category = (array) $this->category;
            $this->category[$key] = 'Transporter';
        }
    }

    protected function validateFuelFunding(): void
    {
        // Customer funded expense lines can't also be recharged to the customer.
        foreach ((array) $this->expense_id as $key => $value) {
            if ($value && (string) ($this->expense_funded_by[$key] ?? '0') === '2' && ($this->category[$key] ?? null) !== 'Transporter') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "expense_funded_by.{$key}" => 'Only Transporter-category expenses can be funded by the transporter.',
                ]);
            }
            if ($value && (string) ($this->expense_funded_by[$key] ?? '0') === '1' && ($this->category[$key] ?? null) === 'Customer') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "category.{$key}" => 'Customer funded expenses can\'t also be recharged to the customer - use Self or Transporter.',
                ]);
            }
        }

        if ($this->fuel_order && $this->fuel_order_mode == 'attach') {
            $this->validate([
                'attach_fuel_ids' => 'required|array|min:1',
                'fuel_category' => 'required|in:Self,Customer,Transporter',
            ], [
                'attach_fuel_ids.required' => 'Select at least one fuel order to attach.',
            ]);

            $attachFuels = $this->attachableFuelsQuery()->whereIn('fuels.id', (array) $this->attach_fuel_ids)->get();
            if ($errors = $this->attachFuelAllocationErrors($attachFuels)) {
                throw \Illuminate\Validation\ValidationException::withMessages($errors);
            }

            // Customer-supplied orders are always unattached, so they take the form's category.
            if ($attachFuels->contains(fn ($fuel) => $fuel->supplied_by_customer) && $this->fuel_category == 'Customer') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'fuel_category' => 'Customer funded fuel can\'t also be recharged to the customer - use Self or Transporter.',
                ]);
            }
            return;
        }

        if ($this->fuel_order && $this->fuelCustomerFunded) {
            $this->validate([
                'fuel_customer_id' => 'required|exists:customers,id',
                // "Customer" recharges the fuel onto the invoice - the opposite
                // of the customer having supplied it.
                'fuel_category' => 'required|in:Self,Transporter',
            ], [
                'fuel_customer_id.required' => 'Select the customer who funded this fuel.',
                'fuel_category.in' => 'Customer funded fuel can\'t also be recharged to the customer - use Self or Transporter.',
            ]);
        }
    }

    /**
     * From/To are only guarded by the HTML `required` attribute (the full
     * $rules validate() is disabled), so a blank selection - e.g. the chosen
     * option filtered out by the search box - reached addOrigins() and
     * crashed on the trip_origins.destination_id foreign key. Only checked
     * when this form creates the transport order; attached orders bring
     * their own origins/destinations.
     */
    protected function validateRouteEnds(): void
    {
        if (!empty($this->selectedTransportOrder)) {
            return;
        }

        if ($this->multiple_destinations === true) {
            $this->validate([
                'destinations_selectedFrom.0' => 'required|exists:destinations,id',
                'destinations_selectedTo.0'   => 'required|exists:destinations,id',
            ], [
                'destinations_selectedFrom.0.required' => 'Please select the From location.',
                'destinations_selectedFrom.0.exists'   => 'The selected From location no longer exists - please pick it again.',
                'destinations_selectedTo.0.required'   => 'Please select the To location.',
                'destinations_selectedTo.0.exists'     => 'The selected To location no longer exists - please pick it again.',
            ]);
            return;
        }

        $this->validate([
            'selectedFrom' => 'required|exists:destinations,id',
            'selectedTo'   => 'required|exists:destinations,id',
        ], [
            'selectedFrom.required' => 'Please select the From location.',
            'selectedFrom.exists'   => 'The selected From location no longer exists - please pick it again.',
            'selectedTo.required'   => 'Please select the To location.',
            'selectedTo.exists'     => 'The selected To location no longer exists - please pick it again.',
        ]);
    }

    public function store(){

        $this->assertNoTransporterCategoryOnCompanyFleet();
        // $this->validate();
        $this->assertUniqueReference('trip_ref', Trip::class, 'trip_ref', $this->trip_ref, null, 'trip reference');
        if (empty($this->selectedTransportOrder)) {
            // the auto-created transport order carries the trip reference
            $this->assertUniqueReference('trip_ref', TransportOrder::class, 'custom_ref', $this->trip_ref, null, 'trip reference');
        }
        $this->validateTripExpenses();
        $this->validateFuelFunding();
        $this->validateRouteEnds();
        //start trip creation logic
        // try{

        DB::transaction(function () {

                if($this->with_deal && $this->selectedDeal){
                    $deal = Deal::find($this->selectedDeal);
                    if($deal){
                        $this->selectedCargo = $deal->cargo_id;
                        $this->units_of_measure_id = $deal->units_of_measure_id;
                    }
                }

                if(empty($this->selectedTransportOrder)){
                    $this->createTransportOrder();
                }

                $trip = new Trip;
                $trip->trip_number = $this->tripNumber();
                $trip->trip_ref = $this->trip_ref;
                $trip->user_id =  $this->user->id ?: null;
                $trip->company_id = $this->company->id ?: null;
                $trip->horse_id = $this->mode_of_transport === "Horse" ? $this->selectedHorse : null;
                $trip->vehicle_id = $this->mode_of_transport === "Vehicle" ? $this->selectedVehicle : null;
                $trip->transporter_id = $this->selectedTransporter;
                $trip->trip_group_id = $this->trip_group_id ?: null;
                $trip->transporter_agreement = $this->transporter_agreement;
                $trip->temparature = $this->temparature;
                $trip->net_weight = $this->net_weight;
                $trip->seal_number = $this->seal_number;
                $trip->customer_updates = $this->customer_updates;
                $trip->fuel_order = $this->fuel_order;
                $trip->driver_id = $this->driver_id ?: null;
                $trip->initial_trip_id = $this->trip_type_name === "Return" ? $this->selectedTrip : null;
                $trip->cd3_number = $this->cd3_number;
                $trip->notes = $this->notes;
                $trip->arrive_loading_point = $this->arrive_lp;
                $trip->depart_loading_point = $this->depart_lp;
                $trip->loading_time = $this->calculateTimeDifference($this->arrive_lp, $this->depart_lp);
                $trip->arrive_offloading_point = $this->arrive_op;
                $trip->depart_offloading_point = $this->depart_op;
                $trip->offloading_time = $this->calculateTimeDifference($this->arrive_op, $this->depart_op);
                $trip->cd1_number = $this->cd1_number;
                $trip->bill_of_entry = $this->bill_of_entry;
                $trip->container_number = $this->container_number;
                $trip->manifest_number = $this->manifest_number;
                $trip->starting_mileage = $this->starting_mileage;
                $trip->starting_hours = $this->starting_hours;
                $trip->ending_mileage = $this->ending_mileage;
                $trip->ending_hours = $this->ending_hours;
                $trip->trip_fuel = $this->trip_fuel;
                $trip->trip_status = $this->selectedStatus;
                $trip->trip_status_date = $this->start_date;
                $trip->route_id = $this->selectedRoute;
                $trip->volume = $this->volume;
                $trip->comments = $this->comments;
                $trip->emptyrun_origin = $this->emptyrun_origin;
                $trip->emptyrun_destination = $this->emptyrun_destination;
                $trip->attach_transport_order = $this->attach_transport_order;
                $trip->start_date = $this->start_date;
                $trip->end_date = $this->end_date;
                $trip->currency_id = $this->selectedCurrency ?: $this->company->currency_id;

                if($this->attach_transport_order == False){
                    
                    $trip->deal_id = $this->selectedDeal ?: Null;
                    $trip->agent_id = $this->agent_id ?: null;
                    $trip->quotation_id = $this->selectedQuotation ?: null;
                    $trip->with_customer_rates = $this->with_customer_rates;
                    $trip->with_transporter_rates = $this->with_transporter_rates;
                    $trip->broker_id = $this->selectedBroker ?: null;
                    $trip->customer_id = $this->customer_id ?: null;
                    $trip->consignee_id = $this->consignee_id ?: null;
                    $trip->consignor_id = $this->consignor_id ?: null;
                    $trip->freight_calculation = $this->freight_calculation;
                    $trip->calculation_measurement = $this->calculation_measurement;
                    $trip->cargo_id = $this->selectedCargo;
                    $trip->trip_type_id = $this->selectedTripType;
                    $trip->haulage_type = $this->haulage_type;
                    $trip->defined_customer_rate_id = $this->selectedDefinedCustomerRate;
                    $trip->defined_transporter_rate_id = $this->selectedDefinedTransporterRate;
                    $trip->from = $this->selectedFrom;
                    $trip->to = $this->selectedTo;
                    $trip->offloading_point_id = $this->offloading_point_id;
                    $trip->loading_point_id = $this->loading_point_id;
                 
                    $trip->cargo_details = $this->cargo_details;
                    $trip->with_cargos = $this->with_cargos;
                        
                    $trip->rate = $this->rate;
                    $trip->multiple_destinations = $this->multiple_destinations;
                    $trip->transporter_rate = $this->transporter_rate;
                    $trip->quantity = $this->quantity;
                    
                    $trip->units_of_measure_id = $this->validUnitsOfMeasureId($this->units_of_measure_id);
                  
                    $trip->litreage = $this->litreage;
                    $trip->litreage_at_20 = $this->litreage_at_20;
                    $trip->weight = $this->weight;
                    $trip->freight = $this->freight;
                    $trip->transporter_freight = $this->transporter_freight;

                    // Safety net: ensure the FX amounts reflect the final freight/rate values
                    // regardless of which field-update order the user triggered them in.
                    $this->calculateForeignExchange();

                    $trip->exchange_rate = $this->exchange_rate;
                    $trip->exchange_customer_freight = $this->exchange_customer_freight;
                    $trip->exchange_transporter_freight = $this->exchange_transporter_freight;
                    $this->turnover = $this->company->currency_id ==  $this->selectedCurrency ? $this->freight : $this->exchange_customer_freight;
                    $trip->turnover = $this->turnover;
                    $trip->distance = $this->distance;

                } elseif (count($this->selectedTransportOrder) === 1) {

                    // Attaching to a single existing transport order: the trip has no form data
                    // of its own for these fields, so pull them from that transport order. When
                    // multiple transport orders are attached, leave these fields alone since a
                    // single value can't represent them all.
                    // (weight/litreage/freight/turnover are set later from the per-order totals.)
                    $primaryTransportOrder = TransportOrder::find(reset($this->selectedTransportOrder));

                    if ($primaryTransportOrder) {
                        $trip->deal_id = $primaryTransportOrder->deal_id;
                        $trip->quotation_id = $primaryTransportOrder->quotation_id;
                        $trip->with_customer_rates = $primaryTransportOrder->with_customer_rates;
                        $trip->with_transporter_rates = $primaryTransportOrder->with_transporter_rates;
                        $trip->customer_id = $primaryTransportOrder->customer_id;
                        $trip->consignee_id = $primaryTransportOrder->consignee_id;
                        $trip->consignor_id = $primaryTransportOrder->consignor_id ?: ($this->consignor_id ?: null);
                        $trip->freight_calculation = $primaryTransportOrder->freight_calculation;
                        $trip->calculation_measurement = $primaryTransportOrder->calculation_measurement;
                        $trip->measurement = $primaryTransportOrder->measurement;
                        $trip->currency_id = $primaryTransportOrder->currency_id;
                        $trip->cargo_id = $primaryTransportOrder->cargo_id;
                        $trip->cargo_details = $primaryTransportOrder->cargo_details;
                        $trip->trip_type_id = $primaryTransportOrder->trip_type_id;
                        $trip->defined_customer_rate_id = $primaryTransportOrder->defined_customer_rate_id;
                        $trip->defined_transporter_rate_id = $primaryTransportOrder->defined_transporter_rate_id;
                        $trip->from = $primaryTransportOrder->from;
                        $trip->to = $primaryTransportOrder->to;
                        $trip->offloading_point_id = $primaryTransportOrder->offloading_point_id;
                        $trip->loading_point_id = $primaryTransportOrder->loading_point_id;
                        $trip->multiple_destinations = $primaryTransportOrder->multiple_destinations;
                        $trip->rate = $primaryTransportOrder->rate;
                        $trip->transporter_rate = $primaryTransportOrder->transporter_rate;
                        $trip->quantity = $primaryTransportOrder->quantity;
                        $trip->litreage_at_20 = $primaryTransportOrder->litreage_at_20;
                        $trip->units_of_measure_id = $this->validUnitsOfMeasureId($primaryTransportOrder->units_of_measure_id);
                        $trip->exchange_rate = $primaryTransportOrder->exchange_rate;
                        $trip->exchange_customer_freight = $primaryTransportOrder->exchange_customer_freight;
                        $trip->exchange_transporter_freight = $primaryTransportOrder->exchange_transporter_freight;
                        $trip->distance = $primaryTransportOrder->distance;
                    }

                }

                $trip->save();

                // Created from a driver capture: link it and attach the driver's PODs.
                $this->linkDriverCapture($trip);

                // Insurance fields only count when "Insurance Details" is ticked.
                if (! $this->has_insurance) {
                    $this->insurer_name = $this->insurance_policy_number = $this->insurance_cover_amount = null;
                }

                if (
                    $this->insurer_name || $this->insurance_policy_number || $this->insurance_cover_amount
                ) {
                    TripCmrDetail::updateOrCreate(
                        ['trip_id' => $trip->id],
                        [
                            'insurer_name'             => $this->insurer_name,
                            'insurance_policy_number'  => $this->insurance_policy_number,
                            'insurance_cover_amount'   => $this->insurance_cover_amount,
                        ]
                    );
                }


                if (!empty($this->selectedTransportOrder)) {
                 

                    $totalFreight = 0;
                    $totalWeight = 0;
                    $totalLitreage = 0;

                    foreach ($this->selectedTransportOrder as $key => $id) {

                        $transport_order = TransportOrder::find($id);
            
                        $trip_transport_order = TripTransportOrder::firstOrNew([
                            'trip_id' => $trip->id,
                            'transport_order_id' => $id,
                        ]);

                        if($this->attach_transport_order == True){

                            $quantity = $this->allocated_quantity[$key] ?? null;
                            $weight = $this->allocated_weight[$key] ?? null;
                            $litreage = $this->allocated_litreage[$key] ?? null;
                            $rate = $this->allocated_rate[$key] ?? null;
                            $freight = $this->allocated_freight[$key] ?? null;
                            $units_of_measure_id = $this->validUnitsOfMeasureId($this->allocated_units_of_measure_id[$key] ?? null);
                            $currency_id = $this->allocated_currency_id[$key] ?? null;
                            $exchange_rate = $this->allocated_exchange_rate[$key] ?? null;
                            $exchange_amount = $this->allocated_exchange_amount[$key] ?? null;
                            $boe = $this->boe[$key] ?? null;
                         
                            if(is_numeric($freight) && is_numeric($weight) && is_numeric($transport_order->weight)){
                                $freight = $freight * $weight / $transport_order->weight;
                            }
                            

                            if(is_numeric($exchange_amount) && is_numeric($weight) && is_numeric($transport_order->weight)){
                                $exchange_amount = $exchange_amount *   $weight / $transport_order->weight;
                            } 
                            
                            $trip_transport_order->tto_number  = $this->ttoNumber();
                            $trip_transport_order->allocated_quantity  = $quantity;
                            $trip_transport_order->allocated_weight    = $weight;
                            $trip_transport_order->allocated_litreage  = $litreage;
                            $trip_transport_order->allocated_freight  = $freight;
                            $trip_transport_order->deal_id  = $transport_order->deal_id;
                            $trip_transport_order->allocated_rate  = $rate;
                            $trip_transport_order->units_of_measure_id = $units_of_measure_id;
                            $trip_transport_order->exchange_rate = $exchange_rate;
                            $trip_transport_order->exchange_amount = $exchange_amount;
                            $trip_transport_order->bill_of_entry = $boe;
                            $trip_transport_order->bill_of_lading = $this->bill_of_lading ?: null;
                            $trip_transport_order->currency_id = $currency_id;
                           

                        }else{
                        
                            if ($transport_order) {
                            
                                $trip_transport_order->tto_number  = $this->ttoNumber();
                                $trip_transport_order->allocated_quantity  = $transport_order->quantity;
                                $trip_transport_order->allocated_weight    = $transport_order->weight;
                                $trip_transport_order->allocated_litreage  = $transport_order->litreage;
                                $trip_transport_order->allocated_freight  = $transport_order->freight;
                                $trip_transport_order->deal_id  = $transport_order->deal_id;
                                $trip_transport_order->allocated_rate  = $transport_order->rate;
                                $trip_transport_order->units_of_measure_id = $this->validUnitsOfMeasureId($transport_order->units_of_measure_id);
                                $trip_transport_order->currency_id = $transport_order->currency_id;
                                $trip_transport_order->exchange_rate = $transport_order->exchange_rate;
                                $trip_transport_order->exchange_amount = $transport_order->exchange_customer_freight;
                                $trip_transport_order->bill_of_entry = $this->bill_of_entry;
                                $trip_transport_order->bill_of_lading = $this->bill_of_lading ?: null;

                            }

                        }

                        $trip_transport_order->save();

                        $allSameCurrency = $trip->trip_transport_orders
                            ->pluck('currency_id')
                            ->unique()
                            ->count() === 1;

                        $useExchange = $trip->trip_transport_orders && $trip->trip_transport_orders->count() > 1 && !$allSameCurrency;

                        $freight = $useExchange
                            ? (float) ($trip_transport_order->exchange_amount ?? 0)
                            : (float) ($trip_transport_order->allocated_freight ?? 0);

                        $freight = is_numeric($freight) ? (float) $freight : 0;

                        $allocatedWeight = is_numeric($trip_transport_order->allocated_weight)
                            ? (float) $trip_transport_order->allocated_weight
                            : 0;

                        $allocatedLitreage = is_numeric($trip_transport_order->allocated_litreage)
                            ? (float) $trip_transport_order->allocated_litreage
                            : 0;

                        $totalFreight += $freight;
                        $totalWeight += $allocatedWeight;
                        $totalLitreage += $allocatedLitreage;
                    

                        $this->createDeliveryNotes($trip_transport_order);
                        $this->updateDestinations($trip_transport_order);
                        $this->updateOrigins($trip_transport_order);
                        
                       
                        
                    }

                        

                    $trip->litreage = $totalLitreage;
                    $trip->weight = $totalWeight;
                    $trip->freight = $totalFreight;
                    $this->turnover = $totalFreight;
                    $trip->turnover = $this->turnover;
                    $trip->update();




                }

                if (!empty($this->selectedTransportOrder)) {
                    app(TripCompletionCascadeService::class)->syncForTrip($trip);
                }

                $this->calculateFuelConsumption($trip->id);
                $this->syncRelations($trip);

                if($this->emptyrun_origin) $this->saveEmptyRun($trip, true);
                if($this->emptyrun_destination) $this->saveEmptyRun($trip, false);

     
                $last_mileage = Mileage::where('horse_id',$this->selectedHorse)->orWhere('vehicle_id',$this->selectedVehicle)->whereYear('created_at',date('Y'))->orderBy('created_at','desc')->first();
      
                if(isset($this->starting_mileage)){
                    if(isset($last_mileage)){
                        if($last_mileage->mileage < $this->ending_mileage){
                            $mileage = new Mileage;
                            $mileage->user_id = $this->user->id;
                            $mileage->trip_id = $trip->id;
                            $mileage->horse_id = $this->selectedHorse ?:  Null;
                            $mileage->vehicle_id = $this->selectedVehicle ?: Null;
                            $mileage->mileage = $this->starting_mileage;
                            $mileage->date = $this->start_date;
                            $mileage->category = "Trip";
                            $mileage->position = "starting";
                            $mileage->save();
                        }
                    }else{
                        $mileage = new Mileage;
                        $mileage->user_id = $this->user->id;
                        $mileage->trip_id = $trip->id;
                        $mileage->horse_id = $this->selectedHorse ?:  Null;
                        $mileage->vehicle_id = $this->selectedVehicle ?: Null;
                        $mileage->mileage = $this->starting_mileage;
                        $mileage->date = $this->start_date;
                        $mileage->category = "Trip";
                        $mileage->position = "starting";
                        $mileage->save();
                    }          
                }
             
                $last_hours = Hour::where('horse_id',$this->selectedHorse)->orWhere('vehicle_id',$this->selectedVehicle)->whereYear('created_at',date('Y'))->orderBy('created_at','desc')->first();
      
                if(isset($this->starting_hours)){
                    if(isset($last_hours)){
                        if($last_hours->hour < $this->ending_hours){
                            $hours = new Hour;
                            $hours->user_id = $this->user->id;
                            $hours->trip_id = $trip->id;
                            $hours->horse_id = $this->selectedHorse ?:  Null;
                            $hours->vehicle_id = $this->selectedVehicle ?: Null;
                            $hours->hours = $this->starting_hours;
                            $hours->date = $this->start_date;
                            $hours->category = "Trip";
                            $hours->position = "starting";
                            $hours->save();
                        }
                    }else{
                        $hours = new Hour;
                        $hours->user_id = $this->user->id;
                        $hours->trip_id = $trip->id;
                        $hours->horse_id = $this->selectedHorse ?:  Null;
                        $hours->vehicle_id = $this->selectedVehicle ?: Null;
                        $hours->hours = $this->starting_hours;
                        $hours->date = $this->start_date;
                        $hours->category = "Trip";
                        $hours->position = "starting";
                        $hours->save();
                    }          
                }
             
          

                $last_mileage = Mileage::where('horse_id',$this->selectedHorse)->orWhere('vehicle_id',$this->selectedVehicle)->whereYear('created_at',date('Y'))->orderBy('created_at','desc')->first();
                if(isset($this->ending_mileage)){
                    if(isset($last_mileage)){
                        if($last_mileage->mileage < $this->ending_mileage){
                            $mileage = new Mileage;
                            $mileage->user_id = $this->user->id;
                            $mileage->trip_id = $trip->id;
                            $mileage->horse_id = $this->selectedHorse ?:  Null;
                            $mileage->vehicle_id = $this->selectedVehicle ?: Null;
                            $mileage->mileage = $this->ending_mileage;
                            $mileage->date = $this->end_date;
                            $mileage->category = "Trip";
                            $mileage->position = "ending";
                            $mileage->save();
                        }
                    }else{
                        $mileage = new Mileage;
                        $mileage->user_id = $this->user->id;
                        $mileage->trip_id = $trip->id;
                        $mileage->horse_id = $this->selectedHorse ?:  Null;
                        $mileage->vehicle_id = $this->selectedVehicle ?: Null;
                        $mileage->mileage = $this->ending_mileage;
                        $mileage->date = $this->end_date;
                        $mileage->category = "Trip";
                        $mileage->position = "ending";
                        $mileage->save();
                    }
                }
            
                $last_hours = Hour::where('horse_id',$this->selectedHorse)->orWhere('vehicle_id',$this->selectedVehicle)->whereYear('created_at',date('Y'))->orderBy('created_at','desc')->first();
                if(isset($this->ending_hours)){
                    if(isset($last_hours)){
                        if($last_hours->hours < $this->ending_hours){
                            $hours = new Hour;
                            $hours->user_id = $this->user->id;
                            $hours->trip_id = $trip->id;
                            $hours->horse_id = $this->selectedHorse ?:  Null;
                            $hours->vehicle_id = $this->selectedVehicle ?: Null;
                            $hours->hours = $this->ending_hours;
                            $hours->date = $this->end_date;
                            $hours->category = "Trip";
                            $hours->position = "ending";
                            $hours->save();
                        }
                    }else{
                        $hours = new Hour;
                        $hours->user_id = $this->user->id;
                        $hours->trip_id = $trip->id;
                        $hours->horse_id = $this->selectedHorse ?:  Null;
                        $hours->vehicle_id = $this->selectedVehicle ?: Null;
                        $hours->hours = $this->ending_hours;
                        $hours->date = $this->end_date;
                        $hours->category = "Trip";
                        $hours->position = "ending";
                        $hours->save();
                    }
                }

   

                if (in_array($this->selectedStatus, ["Offloaded", "Cancelled", "Scheduled"])) {

                $this->resetAssetStatus($trip->horse_id, $trip->vehicle_id, $trip->driver_id,  $trip->trailers->pluck('id')->toArray());
                    
                    $breakdown_assignments = $trip->breakdown_assignments;
                    if ($breakdown_assignments->count()>0) {
                    
                        foreach ($trip->breakdown_assignments as $breakdown_assignment) {
                            $this->resetAssetStatus(
                                $breakdown_assignment->horse_id,
                                $breakdown_assignment->vehicle_id,
                                $breakdown_assignment->driver_id,
                                $breakdown_assignment->trailers->pluck('id')->toArray()
                            );
                        }
                        # code...
                    }
                }

            
                if (isset($this->agent_id) && !empty($this->agent_id)) {
                    $commission = new Commission;
                    $commission->user_id =   $this->user->id ;
                    $commission->trip_id =  $trip->id ;
                    $commission->agent_id =  $this->agent_id ;
                    $commission->commission =  $this->commission ;
                    $commission->amount =  $this->commission_amount ;
                    $commission->date =  $this->start_date ;
                    $commission->status =  1 ;
                    $commission->save();
                }
     

                if(isset($this->driver_id) && !empty($this->driver_id)){
                    if (isset($this->allowance_id) && !empty($this->allowance_id)) {

                        foreach ($this->allowance_id as $key => $value) {

                            $allowance_driver = new AllowanceDriver;
                            $allowance_driver->driver_id = $this->driver_id ? $this->driver_id : Null;
                            $allowance_driver->trip_id = $trip->id ? $trip->id : Null;
                            if (isset($this->allowance_id[$key])) {
                            $allowance_driver->allowance_id = $this->allowance_id[$key] ? $this->allowance_id[$key] : Null;                    
                            }
                            if (isset($this->selectedAllowanceCurrency[$key])) {
                            $allowance_driver->currency_id = $this->selectedAllowanceCurrency[$key] ? $this->selectedAllowanceCurrency[$key] : Null;                    
                            }
                            if (isset($this->allowance_amount[$key])) {
                            $allowance_driver->amount = $this->allowance_amount[$key] ? $this->allowance_amount[$key] : Null;                    
                            }
                            $allowance_driver->save();

                            
                            $trip_expense = new TripExpense();
                            $trip_expense->user_id = $this->user->id;
                            $trip_expense->trip_id = $trip->id;
                            $trip_expense->allowance_id = $this->allowance_id[$key] ?? null;
                            $trip_expense->vendor_id = $this->allowance_vendor_id[$key] ?? null;
                            $trip_expense->currency_id = $this->selectedAllowanceCurrency[$key] ?? null;
                            $trip_expense->category = $this->allowance_category[$key] ?? null;
                            $trip_expense->amount = $this->allowance_amount[$key] ?? null;
                            $trip_expense->date = $this->start_date;
                            $trip_expense->exchange_rate = $this->allowance_exchange_rate[$key] ?? null;
                            $trip_expense->exchange_amount = $this->allowance_exchange_amount[$key] ?? null;
                            
                            // Handle totals
                            $category = $this->allowance_category[$key] ?? null;
                            $currency_id = $this->selectedAllowanceCurrency[$key] ?? null;
                            $amount = $this->allowance_amount[$key] ?? 0;
                            $exchange_amount = $this->allowance_exchange_amount[$key] ?? 0;
                            

                            $this->addToCategoryTotal(
                                $category,
                                $amount = ($currency_id == $this->company->currency_id) ? $amount : $exchange_amount
                            );
        
                            $trip_expense->save();
                        
                        }
                        
                    }
                }
  
             

                    if ($this->fuel_order && $this->fuel_order_mode == 'attach') {
                        $this->attachExistingFuels($trip);
                    } elseif ($this->fuel_order) {
                        $fuel_fillup = $trip->fuels->where('fillup', 1)->first();
                        
                        $container = Container::find($this->selectedContainer);
                    
                        $fuel = new Fuel;
                        $fuel->user_id = $this->user->id;
                        $fuel->order_number = $this->orderNumber();
                        $fuel->horse_id = Horse::where('id', $this->selectedHorse)->exists() ? $this->selectedHorse : null;
                        $fuel->vehicle_id = Horse::where('id', $this->selectedVehicle)->exists() ? $this->selectedVehicle : null;
                        $fuel->currency_id = Currency::where('id', $this->selectedFuelCurrency)->exists() ? $this->selectedFuelCurrency : null;
                        $fuel->trip_id = $trip->id;
                        $fuel->type = isset($this->selectedVehicle) ? "Vehicle" : (isset($this->selectedHorse) ? "Horse" : null);
                        $fuel->driver_id = Driver::where('id', $this->driver_id)->exists() ? $this->driver_id : null;
                        if ($this->selectedHorse && $this->fuel_source == "truck" && $this->selectedSourceHorse) {
                            $fuel->source_horse_id = $this->selectedSourceHorse;
                            $fuel->container_id = null;
                        } else {
                            $fuel->container_id = Container::where('id', $this->selectedContainer)->exists() ? $this->selectedContainer : null;
                            $fuel->source_horse_id = null;
                        }
                        $fuel->fuel_type = $this->fuel_type;
                        $fuel->is_full_tank = $this->is_full_tank;
                        $fuel->deduct_from = $this->deduct_from;
                        $fuel->date = $this->date;
                        $fuel->unit_price = $this->unit_price;
                        $fuel->quantity = $this->fuel_quantity;
                        $fuel->amount = $this->fuel_amount;


                        $fuel->odometer = $this->odometer;
                        $fuel->hours = $this->hours;
                        $fuel->category = $this->fuel_category;
                        $fuel->exchange_amount = $this->fuel_exchange_amount;
                        $fuel->exchange_rate = $this->fuel_exchange_rate;
                        $fuel->fillup = 1;
                        $fuel->status = 1;
                        $fuel->comments = $this->fuel_comments;
                        $fuel->supplied_by_customer = $this->fuelCustomerFunded;
                        $fuel->customer_id = $this->fuelCustomerFunded ? ($this->fuel_customer_id ?: $trip->customer_id) : null;
                        $fuel->save();
                    
                        $fuel_expense = Expense::where('name', Expense::FUEL_TOPUP)->first();
                    
                        $trip_expense = new TripExpense;
                        $trip_expense->user_id = $this->user->id;
                        $trip_expense->trip_id = $trip->id;
                        $trip_expense->fuel_id = $fuel->id;
                        $trip_expense->quantity = $fuel->quantity;
                        $trip_expense->expense_id = $fuel_expense->id ?? null;
                        $trip_expense->currency_id = $this->selectedFuelCurrency;
                        $trip_expense->category = $this->fuel_category;
                        $trip_expense->amount = $this->fuel_amount;
                        $trip_expense->exchange_rate = $this->fuel_exchange_rate;
                        $trip_expense->exchange_amount = $this->fuel_exchange_amount;

                        $category = $this->fuel_category ?? null;
                        $currency_id = $this->selectedFuelCurrency ?? null;
                        $amount =  $this->fuel_amount ?? 0;
                        $exchange_amount = $this->fuel_exchange_amount ?? 0;
                    
                        // Add fuel to totals
                        $this->addToCategoryTotal(
                            $category,
                            $amount = ($currency_id == $this->company->currency_id) ? $amount : $exchange_amount
                        );
                    
                        $trip_expense->save();
                    }
              
                

                if ($this->trip_expenses && $this->expense_id) {

                    foreach ($this->expense_id as $key => $value) {
                
                        $trip_expense = new TripExpense;
                        $trip_expense->user_id = $this->user->id;
                        $trip_expense->trip_id = $trip->id;
                        $expenseId = $this->expense_id[$key] ?? null;
                        $trip_expense->expense_id = (is_null($expenseId) || Expense::where('id', $expenseId)->exists()) ? $expenseId : null;
                        $trip_expense->currency_id = $this->expense_currency_id[$key] ?? null;
                        $trip_expense->vendor_id = $this->expense_vendor_id[$key] ?? null;
                        $trip_expense->payment_method_id = $this->payment_method_id[$key] ?? null;
                        $trip_expense->category = (string) ($this->expense_funded_by[$key] ?? '0') === '2' ? 'Transporter' : ($this->category[$key] ?? null);
                        if ((string) ($this->expense_funded_by[$key] ?? '0') === '1') {
                            // Settles against the trip's customer (DR Trip Expense / CR AR) at approval.
                            if (!$trip->customer_id) {
                                throw \Illuminate\Validation\ValidationException::withMessages([
                                    "expense_funded_by.{$key}" => 'Set the trip customer before marking an expense as customer funded.',
                                ]);
                            }
                            $trip_expense->supplied_by_customer = true;
                            $trip_expense->customer_id = $trip->customer_id;
                        }
                        // 2 = the transporter's own driver paid: record only
                        $trip_expense->funded_by_transporter = (string) ($this->expense_funded_by[$key] ?? '0') === '2';
                        $trip_expense->amount = $this->amount[$key] ?? 0;
                        $trip_expense->exchange_rate = $this->expense_exchange_rate[$key] ?? null;
                        $trip_expense->exchange_amount = $this->expense_exchange_amount[$key] ?? 0;
                
                        // Add to totals

                        $category = $this->category[$key] ?? null;
                        $currency_id = $this->expense_currency_id[$key] ?? null;
                        $amount = $this->amount[$key] ?? 0;
                        $exchange_amount = $this->expense_exchange_amount[$key] ?? 0;
                        

                        $this->addToCategoryTotal(
                            $category,
                            $amount = ($currency_id == $this->company->currency_id) ? $amount : $exchange_amount
                        );

                    
                
                        $trip_expense->save();
                    }
                }
                

                if ($this->transporter_agreement) {

                    $expense = Expense::where('name', 'Transporter Payment')->first();
                
                    $trip_expense = new TripExpense;
                    $trip_expense->user_id = $this->user->id;
                    $trip_expense->trip_id = $trip->id;
                    $trip_expense->transporter_id = $trip->transporter->id ?? null;
                    $trip_expense->expense_id = $expense->id ?? null;
                    $trip_expense->currency_id = $trip->currency_id;
                    $trip_expense->category = 'Self';
                    $trip_expense->amount = $this->transporter_freight ?? 0;
                    $trip_expense->exchange_rate = $this->exchange_rate ?? 1;
                    $trip_expense->exchange_amount = $this->exchange_transporter_freight ?? 0;
                
                    // Update total expenses
                

                    $freight_amount = $this->getBaseAmount($this->transporter_freight, $this->exchange_transporter_freight, $this->selectedCurrency);
                
                    if (is_numeric($freight_amount) && is_numeric($this->total_transporter_expenses)) {
                        $this->total_expenses += ($freight_amount - $this->total_transporter_expenses);
                    }
                
                    $trip_expense->save();
                }

                $this->recalculateExpenses($trip->id);


                $notifications = Notification::where('when','before')->where('category','Trip Authorization')->where('status',1)->get();
                
                if ($notifications->isNotEmpty()) {
                    foreach ($notifications as $notification) {
                        if($notification && isset($notification->category)){
                        $email = $notification->email ?? $notification->employee->email ?? null;
                        if($email){
                            Mail::to($email)->send(new PendingNotificationEmails($this->company, $notification, $trip));
                        }
                        }
                    }
                }

    
   

                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Trip Created Successfully!!")
                ]);
                return redirect()->route('trips.index');

        });
            // end trip creation logic
    }

    
    public function updatedSelectedAllowanceCurrency($id, $key)
    {
        if (!is_null($id) && $this->company->currency_id != $id) {
            $predefined_exchange_rate = ExchangeRate::where('currency_id', $id)
                ->where('status', 1)
                ->where('expiry', '>', Carbon::today())
                ->first();
            
            if ($predefined_exchange_rate) {   
                $this->allowance_exchange_rate[$key] = $predefined_exchange_rate->exchange_rate;
            }
        }
    }

    public function updatedExpenseCurrencyId($id, $key)
    {
        if (!is_null($id) && $this->company->currency_id != $id) {
            $predefined_exchange_rate = ExchangeRate::where('currency_id', $id)
                ->where('status', 1)
                ->where('expiry', '>', Carbon::today())
                ->first();
            
            if ($predefined_exchange_rate) {   
                $this->expense_exchange_rate[$key] = $predefined_exchange_rate->exchange_rate;
            }
        }
    }

      public function updatedRate(){
       
            $this->calculateFreight();
      }
     
      public function updatedTransporterRate(){
            $this->calculateFreight();
      }
      public function updatedWeight($value){

        $this->net_weight = $value;
        $this->calculateFreight();
         
      }
      public function updatedFreightCalculation(){
          $this->calculateFreight();
      }
      public function updatedCalculationMeasurement(){
          $this->calculateFreight();
      }
      public function updatedQuantity(){
          $this->calculateFreight();
      }
      public function updatedLitreage(){
          $this->calculateFreight();
      }

    /**
     * Litres used for the scheduled freight estimate. Trips are scheduled on a
     * single Litreage figure; litreage_at_20 is only a fallback for older trips.
     */
    public function scheduledLitreage()
    {
        if (is_numeric($this->litreage)) {
            return $this->litreage;
        }

        return is_numeric($this->litreage_at_20) ? $this->litreage_at_20 : 0;
    }

    public function calculateFreight()
    {
       

        if ($this->freight_calculation == "rate_weight") {
            if ((isset($this->rate) && is_numeric($this->rate))  && ((isset($this->weight) && is_numeric($this->weight)) || (isset($this->litreage_at_20) && is_numeric($this->litreage_at_20)) || (isset($this->litreage) && is_numeric($this->litreage)))) {
                if ($this->cargo_type == "Solid") {
                    $this->freight = $this->rate * $this->weight;
                }elseif($this->cargo_type == "Liquid"){
                    $this->freight = $this->rate * $this->scheduledLitreage();
                }
            }
        }
        elseif ($this->freight_calculation == "rate_distance") {
            if ((isset($this->rate)  && is_numeric($this->rate))  && ((isset($this->distance) && is_numeric($this->distance)) )) {
                $this->freight = $this->rate * $this->distance;
            }
        }
        elseif ($this->freight_calculation == "rate_weight_distance") {
          
            if ((isset($this->rate) && is_numeric($this->rate)) && ((isset($this->weight) && is_numeric($this->weight)) || (isset($this->litreage_at_20) && is_numeric($this->litreage_at_20)) || (isset($this->litreage) && is_numeric($this->litreage))) && (isset($this->distance) && is_numeric($this->distance))) {
                if ($this->cargo_type == "Solid") {
                    $this->freight = $this->rate * $this->weight * $this->distance;
                }elseif($this->cargo_type == "Liquid"){
                    $this->freight = $this->rate * $this->scheduledLitreage() * $this->distance;
                   
                }
            }
            
        }
        elseif ($this->freight_calculation == "flat_rate") {
            if ((isset($this->rate)  && is_numeric($this->rate))) {
                if ($this->cargo_type == "Solid") {
                    $this->freight = $this->rate;
                }elseif($this->cargo_type == "Liquid"){
                    $this->freight = $this->rate ;
                }
            }
            
        }

        if ($this->freight_calculation == "rate_weight") {
            if ((isset($this->transporter_rate) && is_numeric($this->transporter_rate)) && ((isset($this->weight) && is_numeric($this->weight)) || (isset($this->litreage_at_20)  && is_numeric($this->litreage_at_20)) || (isset($this->litreage)  && is_numeric($this->litreage)))) {
                if ($this->cargo_type == "Solid") {
                    $this->transporter_freight = $this->transporter_rate * $this->weight;
                }elseif($this->cargo_type == "Liquid"){
                    $this->transporter_freight = $this->transporter_rate * $this->scheduledLitreage();
                 
                } 
            }
        }
        elseif ($this->freight_calculation == "rate_distance") {
            if ((isset($this->transporter_rate) && is_numeric($this->transporter_rate))  && ((isset($this->distance) && is_numeric($this->distance)) )) {
                $this->transporter_freight = $this->transporter_rate * $this->distance;
            }
        }
        elseif ($this->freight_calculation == "rate_weight_distance") {
            if ((isset($this->transporter_rate) && is_numeric($this->transporter_rate)) && ((isset($this->weight) && is_numeric($this->weight)) || (isset($this->litreage_at_20) && is_numeric($this->litreage_at_20)) || (isset($this->litreage) && is_numeric($this->litreage))) && (isset($this->distance) && is_numeric($this->distance))) {
                if ($this->cargo_type == "Solid") {
                    $this->transporter_freight = $this->transporter_rate * $this->weight * $this->distance;
                }elseif($this->cargo_type == "Liquid"){
                    $this->transporter_freight = $this->transporter_rate * $this->scheduledLitreage() * $this->distance;
                   
                } 
            }
            
        }
        elseif ($this->freight_calculation == "flat_rate") {
            if ((isset($this->transporter_rate) && is_numeric($this->transporter_rate))) {
                if ($this->cargo_type == "Solid") {
                    $this->transporter_freight = $this->transporter_rate ;
                }elseif($this->cargo_type == "Liquid"){
                    $this->transporter_freight = $this->transporter_rate;
                }
            }

        }

        $this->calculateForeignExchange();
    }




    
   
    public function updatedSelectedStatus($status){
        
        $query = Horse::selectable()
            ->with('horse_make:id,name', 'horse_model:id,name')
            ->where('archive', 0);

            // Optional transporter filter
            if (!empty($this->selectedTransporter)) {
                $query->where('transporter_id', $this->selectedTransporter);
            }

        // Only enforce active/service filters when not in the special statuses
        $specialStatuses = ['Scheduled', 'Offloaded', 'Cancelled'];
        if (!in_array($status, $specialStatuses, true)) {
            $query->where('status', 1)
                ->where('service', 0);
        }

        // Order by registration number
        $this->horses = $query
            ->orderByIdentifier('asc')
            ->get();
        
        $query = Vehicle::selectable()
            ->with('vehicle_make:id,name', 'vehicle_model:id,name')
            ->where('archive', 0);

            // Optional transporter filter
            if (!empty($this->selectedTransporter)) {
                $query->where('transporter_id', $this->selectedTransporter);
            }

        // Only enforce active/service filters when not in the special statuses
        $specialStatuses = ['Scheduled', 'Offloaded', 'Cancelled'];
        if (!in_array($status, $specialStatuses, true)) {
            $query->where('status', 1)
                ->where('service', 0);
        }

        // Order by registration number
        $this->vehicles = $query
            ->orderByIdentifier('asc')
            ->get();

    }

    public function updatedSearchHorse()
    {
        $term = trim((string) $this->searchHorse);

        $query = Horse::selectable()
            ->with('horse_make:id,name', 'horse_model:id,name')
            ->where('registration_number', 'like', "%{$term}%")
            ->where('archive', 0);

        // Optional transporter filter
        if (!empty($this->selectedTransporter)) {
            $query->where('transporter_id', $this->selectedTransporter);
        }

        // Only enforce active/service filters when not in the special statuses
        $specialStatuses = ['Scheduled', 'Offloaded', 'Cancelled'];
        if (!in_array($this->selectedStatus, $specialStatuses, true)) {
            $query->where('status', 1)
                ->where('service', 0);
        }

        // Order by registration number
        $this->horses = $query
            ->orderByIdentifier('asc')
            ->get();
    }

    public function updatedSearchVehicle()
    {
        $term = trim((string) $this->searchVehicle);

        $query = Vehicle::selectable()
            ->with('vehicle_make:id,name', 'vehicle_model:id,name')
            ->where('registration_number', 'like', "%{$term}%")
            ->where('archive', 0);

        // Optional transporter filter
        if (!empty($this->selectedTransporter)) {
            $query->where('transporter_id', $this->selectedTransporter);
        }

        // Apply status and service filters only if not in special statuses
        $specialStatuses = ['Scheduled', 'Offloaded', 'Cancelled'];
        if (!in_array($this->selectedStatus, $specialStatuses, true)) {
            $query->where('status', 1)
                ->where('service', 0);
        }

        // Order by registration number (ascending)
        $this->vehicles = $query
            ->orderByIdentifier('asc')
            ->get();
    }
        public function updatedSearchDriver()
        {
            $term = trim((string) $this->searchDriver);

            $query = Driver::selectable()
                ->with('employee:id,name,surname')
                ->join('employees', 'drivers.employee_id', '=', 'employees.id')  // for sorting
                ->select('drivers.*')                                            // avoid column conflicts
                ->where('drivers.archive', 0);

            // Optional transporter filter
            if (!empty($this->selectedTransporter)) {
                $query->where('drivers.transporter_id', $this->selectedTransporter);
            }

            // Flexible search: name, surname, or "name surname"
            if ($term !== '') {
                $query->whereHas('employee', function ($q) use ($term) {
                    $q->where(function ($qq) use ($term) {
                        $qq->where('name', 'like', "%{$term}%")
                        ->orWhere('surname', 'like', "%{$term}%")
                        ->orWhereRaw("CONCAT(name, ' ', surname) LIKE ?", ["%{$term}%"]);
                    });
                });
            }

            // Status gating: only apply drivers.status = 1 if NOT in special statuses
            $specialStatuses = ['Scheduled', 'Offloaded', 'Cancelled'];
            if (!in_array($this->selectedStatus, $specialStatuses, true)) {
                $query->where('drivers.status', 1); // qualify to avoid ambiguity
            }

            $this->drivers = $query
                ->orderBy('employees.name', 'asc')
                ->orderBy('employees.surname', 'asc')
                ->get();
        }
            public function updatedSearchTrailer()
        {
            $term = trim((string) $this->searchTrailer);

            $query = Trailer::selectable()
                ->where('registration_number', 'like', "%{$term}%")
                ->where('archive', 0);

            // Optional transporter filter
            if (!empty($this->selectedTransporter)) {
                $query->where('transporter_id', $this->selectedTransporter);
            }

            // Status & service conditions
            $specialStatuses = ['Scheduled', 'Offloaded', 'Cancelled'];
            if (!in_array($this->selectedStatus, $specialStatuses, true)) {
                $query->where('status', 1)
                    ->where('service', 0);
            }

            // Sort by registration number
            $this->trailers = $query
                ->orderByIdentifier('asc')
                ->get();
            $this->ensureSelectedTrailersListed();
        }

        public function updatedSearchTrip(){
                $this->trips = Trip::query()->with([ 'customer:id,name',
                'horse:id,registration_number',
                'loading_point:id,name',
                'offloading_point:id,name'])
                ->where('trip_number', 'like', '%'.$this->searchTrip.'%')
                ->orWhere('trip_ref', 'like', '%'.$this->searchTrip.'%')
                ->orWhereHas('horse', function ($query) {
                    return $query->where('registration_number', 'like', '%'.$this->searchTrip.'%');
                })
                ->orderBy('start_date','desc')->get();
        

        }
    public function updatedSearchFrom(){
            $this->from_destinations = Destination::query()->with('country')
            ->where('city', 'like', '%'.$this->searchFrom.'%')
            ->orWhereHas('country', function ($query) {
                return $query->where('name', 'like', '%'.$this->searchFrom.'%');
            })
            ->get()->sortBy('city')->sortBy('country.name');
    }
    public function updatedSearchTo(){
            $this->to_destinations = Destination::query()->with('country')
            ->where('city', 'like', '%'.$this->searchTo.'%')
            ->orWhereHas('country', function ($query) {
                return $query->where('name', 'like', '%'.$this->searchTo.'%');
            })
            ->get()->sortBy('city')->sortBy('country.name');
    }
    public function updatedSearchLoadingPoint(){
            $this->loading_points = LoadingPoint::query()
            ->where('name', 'like', '%'.$this->searchLoadingPoint.'%')->get();
    }
    public function updatedSearchOffloadingPoint(){
            $this->offloading_points = OffloadingPoint::query()
            ->where('name', 'like', '%'.$this->searchOffloadingPoint.'%')->get();
    }

    


    public function updatedFuelBalance(){
            $this->calculateFuelTotal();
        }
    public function updatedFuelQuantity(){
        $this->calculateFuelTotal();
        $this->calculateFuelAmount();
    }
   

    public function calculateFuelTotal(){

        if(is_numeric($this->fuel_balance) && is_numeric($this->fuel_quantity)){
            if (!is_null($this->selectedHorse)) {
                $this->horse_fuel_total = $this->fuel_balance + $this->fuel_quantity;    
            }elseif(!is_null($this->selectedVehicle)){
                $this->vehicle_fuel_total = $this->fuel_balance + $this->fuel_quantity;    
            }    
        }  
    }

    public function updatedUnitPrice(){
        $this->calculateFuelAmount();
    }
  

    public function calculateFuelAmount(){
        if((isset($this->unit_price) && $this->unit_price != null && is_numeric($this->unit_price)) && (isset($this->fuel_quantity) && $this->fuel_quantity != null && is_numeric($this->fuel_quantity) )){
            $this->fuel_amount = $this->unit_price * $this->fuel_quantity;
        }
       
      
    }
     
    public function updatedFuelExchangeRate(){
        $this->calculateForeignExchange();
    }
    public function updatedExchangeRate(){
        $this->calculateForeignExchange();
    }
    public function updatedFuelAmount(){
        $this->calculateForeignExchange();
    }
    public function updatedFreight(){
        $this->calculateForeignExchange();
    }
    public function updatedTransporterFreight(){
        $this->calculateForeignExchange();
    }
    
    public function calculateForeignExchange(){
        if ((isset($this->fuel_exchange_rate) && $this->fuel_exchange_rate > 0 && is_numeric($this->fuel_exchange_rate)) && (isset($this->fuel_amount) && $this->fuel_amount > 0 && is_numeric($this->fuel_amount)) ) {
            $this->fuel_exchange_amount = $this->fuel_exchange_rate * $this->fuel_amount;
        }
        if ((isset($this->exchange_rate) && $this->exchange_rate > 0 && is_numeric($this->exchange_rate)) && (isset($this->freight) && $this->freight > 0 && is_numeric($this->freight)) ) {
            $this->exchange_customer_freight = $this->exchange_rate * $this->freight;
        }
        if ((isset($this->exchange_rate) && $this->exchange_rate > 0 && is_numeric($this->exchange_rate)) && (isset($this->transporter_freight) && $this->transporter_freight > 0 && is_numeric($this->transporter_freight))) {
            $this->exchange_transporter_freight = $this->exchange_rate * $this->transporter_freight; 
        }
    }


    public function updatedSelectedTo($id)
    {
        if (!is_null($this->selectedFrom) ) {
            if (!is_null($id)) {
                $this->routes = Route::where('status',1)->where('from',$this->selectedFrom)
                                    ->where('to',$id)->orderBy('name','asc')->get();
            
            }

            if (isset($this->loading_point_id) && isset($this->offloading_point_id)) {
                $this->calculateDistance($this->loading_point_id, $this->offloading_point_id,"loading_points");
            }else{
              
                if(isset($this->selectedFrom) && isset($this->selectedTo)){
                    $this->calculateDistance($this->selectedFrom, $this->selectedTo,"destinations");
                }
            }

        }

        $this->autoMatchCustomerRate();
        $this->autoMatchTransporterRate();
    }


    public function updatedSelectedFrom($id)
    {
        if (!is_null($id) && !is_null($this->selectedTo)) {
            $this->routes = Route::where('status',1)->where('from',$id)
                                ->where('to',$this->selectedTo)->orderBy('name','asc')->get();
        }

        if (!is_null($id) ) {
            if (isset($this->loading_point_id) && isset($this->offloading_point_id)) {
                $this->calculateDistance($this->loading_point_id, $this->offloading_point_id,"loading_points");
            }else{
                if(isset($this->selectedFrom) && isset($this->selectedTo)){
                    $this->calculateDistance($this->selectedFrom, $this->selectedTo,"destinations");
                }
            }

        }

        $this->autoMatchCustomerRate();
        $this->autoMatchTransporterRate();
    }


    public function updatedLoadingPointId(){
        if (isset($this->loading_point_id) && isset($this->offloading_point_id)) {
            $this->calculateDistance($this->loading_point_id, $this->offloading_point_id,"loading_points");
        }else{
            if(isset($this->selectedFrom) && isset($this->selectedTo)){
                $this->calculateDistance($this->selectedFrom, $this->selectedTo,"destinations");
            }
        }

        $this->autoMatchCustomerRate();
        $this->autoMatchTransporterRate();
    }



    public function updatedOffloadingPointId(){
        if (isset($this->loading_point_id) && isset($this->offloading_point_id)) {
            $this->calculateDistance($this->loading_point_id, $this->offloading_point_id,"loading_points");
        }else{
            if(isset($this->selectedFrom) && isset($this->selectedTo)){
                $this->calculateDistance($this->selectedFrom, $this->selectedTo,"destinations");
            }
        }

        $this->autoMatchCustomerRate();
        $this->autoMatchTransporterRate();
    }


    public function refresh($category){

        if($category == "tracking_groups"){
            $this->trip_groups = TripGroup::where('status',1)->latest()->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Trip Tracking Groups Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'deals'){
            $this->deals = Deal::where('end_date', '>=', now())
                            ->where('status', 1)
                            ->where('is_closed', 0)
                            ->get();
                $this->dispatchBrowserEvent('alert',[
                    'type'=>'success',
                    'message'=>\App\Support\Localization::msg("Deals Refreshed Successfully!!.")
                ]);
            }
        elseif($category == "transport_orders"){
            $this->transport_orders = TransportOrder::where('authorization','approved')
                    ->where(function ($q) {
                        $q->whereNotIn('status', ['Completed', 'Cancelled'])
                          ->orWhereNull('status');
                    })
                    ->latest()->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Transport Orders Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "borders"){
            $this->borders = Border::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Borders Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'clearing_agents'){
            $this->clearing_agents = ClearingAgent::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Clearing Agents Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'transporters'){
            $this->transporters = Transporter::where('authorization','approved')->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Transporters Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'horses'){
            if (isset($this->selectedStatus) && ($this->selectedStatus == "Scheduled" || $this->selectedStatus == "Offloaded" || $this->selectedStatus == "Cancelled") ) {
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')->where('transporter_id',$this->selectedTransporter)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
            }else{
                $this->horses = Horse::selectable()->with('horse_make:id,name','horse_model:id,name')->where('transporter_id',$this->selectedTransporter)
                ->where('status', 1)
                ->where('service',0)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
            }
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Horses Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'vehicles'){
            if (isset($this->selectedStatus) && ($this->selectedStatus == "Scheduled" || $this->selectedStatus == "Offloaded" || $this->selectedStatus == "Cancelled") ) {
              
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')->where('transporter_id',$this->selectedTransporter)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
       
            }else{
              
                $this->vehicles = Vehicle::selectable()->with('vehicle_make:id,name','vehicle_model:id,name')->where('transporter_id',$this->selectedTransporter)
                ->where('status', 1)
                ->where('service',0)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
             
            }
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Vehicles Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'trailers'){
            if (isset($this->selectedStatus) && ($this->selectedStatus == "Scheduled" || $this->selectedStatus == "Offloaded" || $this->selectedStatus == "Cancelled") ) {
               
                $this->trailers = Trailer::selectable()->where('transporter_id',$this->selectedTransporter)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
               
            }else{
               
                $this->trailers = Trailer::selectable()->where('transporter_id',$this->selectedTransporter)
                ->where('status', 1)
                ->where('service',0)
                ->where('archive',0)
                ->orderByIdentifier('asc')->get();
                
            }
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Trailers Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'drivers'){
            if (isset($this->selectedStatus) && ($this->selectedStatus == "Scheduled" || $this->selectedStatus == "Offloaded" || $this->selectedStatus == "Cancelled") ) {
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')->where('transporter_id',$this->selectedTransporter)
                ->withAggregate('employee','name')
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();
            }else{
                $this->drivers = Driver::selectable()->with('employee:id,name,surname')->where('transporter_id',$this->selectedTransporter)
                ->withAggregate('employee','name')
                ->where('status', 1)
                ->where('archive',0)
                ->orderBy('employee_name','asc')->get();
            }
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Drivers Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'brokers'){
            $this->brokers = Broker::orderBy('name','asc')->latest()->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Brokers Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'allowances'){
            $this->allowances = Allowance::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Allowances Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'customers'){
            $this->customers = Customer::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Customers Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'consignees'){
            $this->consignees = Consignee::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Consignees Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'consignors'){
            $this->consignors = Consignor::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Consignors Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'agents'){
            $this->agents = Agent::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Agents Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'currencies'){
            $this->currencies = Currency::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Currencies Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'destinations'){
            $this->from_destinations = Destination::with('country')->get()->sortBy('city')->sortBy('country.name');
            $this->to_destinations = Destination::with('country')->get()->sortBy('city')->sortBy('country.name');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Destinations Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'loading_points'){
            $this->loading_points = LoadingPoint::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Loading Points Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'offloading_points'){
            $this->offloading_points = OffloadingPoint::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Offloading Points Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'routes'){
            if (isset($this->selectedFrom) && isset($this->selectedTo)) {
                $this->routes = Route::where('status',1)->where('from',$this->selectedFrom)
                ->where('to',$this->selectedTo)->orderBy('name','asc')->get();
            }else{
                $this->routes = Route::where('status',1)->orderBy('name','asc')->get();
            }
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Routes Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'truck_stops'){
            if(isset($this->selectedRoute)){
                $this->truck_stops = TruckStop::where('route_id',$this->selectedRoute)->orderBy('name','asc')->get();
            }else{
                $this->truck_stops = TruckStop::orderBy('name','asc')->get();
            }
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Truck Stops Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'cargos'){
            $this->cargos = Cargo::selectable($this->selectedCargo)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Cargos Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'units_of_measures'){
            $this->units_of_measures = UnitsOfMeasure::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Units Of Measures Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'rates'){
            $this->defined_customer_rates = Rate::where('category','Customer')->with('loading_point:id,name','offloading_point:id,name')->latest()->get();
            $this->defined_transporter_rates = Rate::where('category','Transporter')->with('loading_point:id,name','offloading_point:id,name')->latest()->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Rates Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'expenses'){
            $this->expenses = Expense::orderBy('name','asc')->get();
             $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Expenses Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'vendors'){
            $this->vendors = Vendor::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Vendors Refreshed Successfully!!.")
            ]);
        }
        elseif($category == 'stations'){
            $this->containers = Container::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Fueling Stations Refreshed Successfully!!.")
            ]);
        }
        
    }

    public function getDestination($id){
        $destination = Destination::find($id);
        return $destination;
    }

    public function updatedDistance($distance){
        if (!is_null($distance)) {
            if (is_numeric($distance)) {
                $consumption = $this->with_cargos 
                    ? $this->fuel_consumption_loaded_standard 
                    : $this->fuel_consumption_empty_standard;

                if ($consumption && is_numeric($consumption)) {
                    $this->trip_fuel = $distance / $consumption;
                }
            }
            $this->calculateFreight();
        }
    }

     public function updatedTripFuel($value){
        $this->calculateFuelTotal();
         // If the user touches this field, stop auto-calculation
        if ($value !== null && $value !== '') {
            $this->trip_fuel_locked = true;
        } else {
            // Optional: if they clear it, go back to auto mode
            $this->trip_fuel_locked = false;
        }
    }

   

    public function render()
    {
        if (!$this->trip_fuel_locked) { // only when NOT manually overridden

            if ($this->distance && is_numeric($this->distance)) {
                $consumption = $this->with_cargos
                    ? $this->fuel_consumption_loaded_standard   // km/L
                    : $this->fuel_consumption_empty_standard;   // km/L

                if ($consumption && is_numeric($consumption) && $consumption > 0) {
                    // km / (km per litre) = litres
                    $this->trip_fuel = $this->distance / $consumption;
                }
            }
        }

        return view('livewire.trips.create');
    }
}
