<?php

namespace App\Http\Livewire\Routes;

use App\Models\Route;
use App\Models\Border;
use App\Models\Account;
use App\Models\Expense;
use App\Models\Currency;
use Livewire\Component;
use App\Models\Destination;
use App\Models\RouteExpense;
use App\Models\TruckStop;
use App\Models\ClearingAgent;
use App\Models\LoadingPoint;
use App\Models\OffloadingPoint;
use App\Models\RoutePoint;
use App\Models\Location;
use App\Services\Trips\TripGeofenceService;
use App\Http\Livewire\Concerns\HandlesMapLocation;
use App\Models\Vendor;
use App\Models\PaymentMethod;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Support\BaseCurrencyRate;
use Illuminate\Validation\Rule;

class Index extends Component
{
    use WithPagination;
    use HandlesMapLocation;

    protected $paginationTheme = 'bootstrap';

    public function paginationView()
    {
        return 'vendor.pagination.bootstrap-custom';
    }

    public $perPage = 10;

    public $search;
    protected $queryString = ['search'];

    public $destinations;
    public $currencies;
    public $from;
    public $to;
    public $rank;
    public $distance;
    public $status;
    public $tollgates;
    public $expiry_date;
    public $borders;
    public $border_id;
    public $name;
    public $description;
    public $fuel_quantity;
    public $fuel_cost;
    public $fuel_currency_id;
    public $fuel_exchange_rate;
    public $baseCurrencyId;

    public $route_id;
    public $user_id;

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

    // Quick add / remove route expenses from the list's Expenses column.
    public $expenses;
    public $payment_methods;
    public $expense_route_id;
    public $expense_route_name;
    public $route_expense_expense_id;
    public $route_expense_category;
    public $route_expense_payment_method_id;
    public $route_expense_vendor_id;
    public $vendors;
    public $route_expense_currency_id;
    public $route_expense_exchange_rate;
    public $route_expense_amount;
    public $remove_route_expense_ids = [];

    public function mount(){
        $this->borders = Border::latest()->get();
        $this->destinations = Destination::all();
        $this->currencies = Currency::orderBy('name', 'asc')->get();
        $this->expenses = Expense::whereHas('account', function ($q) {
            $q->where('name', 'Trip Expense');
        })->orderBy('name')->get();
        $this->payment_methods = PaymentMethod::orderBy('name', 'asc')->get();
        $this->vendors = Vendor::orderBy('name', 'asc')->get(['id', 'name']);
        $this->baseCurrencyId = BaseCurrencyRate::baseId();
    }

    // ---- Conversion rates (foreign currency -> base) ----

    public function isForeign($currencyId): bool
    {
        return $currencyId && $this->baseCurrencyId && (int) $currencyId !== (int) $this->baseCurrencyId;
    }

    /** Rate to store: 1 for base currency, the entered rate for foreign, null when no currency. */
    private function rateFor($currencyId, $rate)
    {
        if (!$currencyId) {
            return null;
        }
        if (!$this->isForeign($currencyId)) {
            return 1;
        }

        return is_numeric($rate) && (float) $rate > 0 ? $rate : null;
    }

    /** Picking a currency pre-fills the predefined rate (never carries the old one over). */
    public function updatedFuelCurrencyId($id)
    {
        $this->fuel_exchange_rate = $this->isForeign($id) ? BaseCurrencyRate::predefinedRate($id) : null;
    }

    public function updatedRouteExpenseCurrencyId($id)
    {
        $this->route_expense_exchange_rate = $this->isForeign($id) ? BaseCurrencyRate::predefinedRate($id) : null;
    }

    private function validateFuelRate()
    {
        $this->validate([
            'fuel_exchange_rate' => [
                Rule::requiredIf(fn () => $this->isForeign($this->fuel_currency_id) && is_numeric($this->fuel_cost)),
                'nullable', 'numeric', 'gt:0',
            ],
        ], [], ['fuel_exchange_rate' => 'fuel conversion rate']);
    }

    private function resetRouteExpenseFields(){
        $this->expense_route_id = null;
        $this->expense_route_name = null;
        $this->route_expense_expense_id = null;
        $this->route_expense_category = null;
        $this->route_expense_payment_method_id = null;
        $this->route_expense_vendor_id = null;
        $this->route_expense_currency_id = null;
        $this->route_expense_exchange_rate = null;
        $this->route_expense_amount = null;
        $this->remove_route_expense_ids = [];
        $this->resetErrorBag();
    }

    public function addRouteExpense($routeId){
        $route = Route::find($routeId);
        if (!$route) {
            return;
        }
        $this->resetRouteExpenseFields();
        $this->expense_route_id = $route->id;
        $this->expense_route_name = $route->name;
        $this->dispatchBrowserEvent('show-routeExpenseAddModal');
    }

    public function storeRouteExpense(){
        $this->validate([
            'expense_route_id' => 'required|exists:routes,id',
            'route_expense_expense_id' => 'required|exists:expenses,id',
            'route_expense_category' => 'required|in:Customer,Self,Transporter',
            'route_expense_payment_method_id' => 'nullable|exists:payment_methods,id',
            'route_expense_vendor_id' => 'nullable|exists:vendors,id',
            'route_expense_currency_id' => 'nullable|exists:currencies,id',
            'route_expense_amount' => 'nullable|numeric|min:0',
            'route_expense_exchange_rate' => [
                Rule::requiredIf(fn () => $this->isForeign($this->route_expense_currency_id)),
                'nullable', 'numeric', 'gt:0',
            ],
        ], [], [
            'route_expense_expense_id' => 'expense',
            'route_expense_category' => 'category',
            'route_expense_vendor_id' => 'vendor',
            'route_expense_amount' => 'amount',
            'route_expense_exchange_rate' => 'conversion rate',
        ]);

        $route_expense = new RouteExpense;
        $route_expense->route_id = $this->expense_route_id;
        $route_expense->user_id = Auth::id();
        $route_expense->expense_id = $this->route_expense_expense_id;
        $route_expense->category = $this->route_expense_category;
        $route_expense->payment_method_id = $this->route_expense_payment_method_id ?: null;
        $route_expense->vendor_id = $this->route_expense_vendor_id ?: null;
        $route_expense->currency_id = $this->route_expense_currency_id ?: null;
        $route_expense->amount = $this->route_expense_amount !== '' ? $this->route_expense_amount : null;
        $route_expense->exchange_rate = $this->rateFor($route_expense->currency_id, $this->route_expense_exchange_rate);
        $route_expense->exchange_amount = $route_expense->exchange_rate && is_numeric($route_expense->amount)
            ? round((float) $route_expense->amount * (float) $route_expense->exchange_rate, 2)
            : null;
        $route_expense->status = 1;
        $route_expense->save();

        $this->dispatchBrowserEvent('hide-routeExpenseAddModal');
        $this->resetRouteExpenseFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Expense Added to Route Successfully!!")
        ]);
    }

    public function removeRouteExpense($routeId){
        $route = Route::find($routeId);
        if (!$route) {
            return;
        }
        $this->resetRouteExpenseFields();
        $this->expense_route_id = $route->id;
        $this->expense_route_name = $route->name;
        $this->dispatchBrowserEvent('show-routeExpenseRemoveModal');
    }

    public function destroyRouteExpenses(){
        $ids = array_filter((array) $this->remove_route_expense_ids);
        if (empty($ids)) {
            $this->addError('remove_route_expense_ids', 'Select at least one expense to remove.');
            return;
        }

        // The auto-generated fuel estimate is managed by the route's fuel fields.
        $removed = RouteExpense::where('route_id', $this->expense_route_id)
            ->whereIn('id', $ids)
            ->where(function ($q) {
                $q->whereNull('source')->orWhere('source', '!=', 'fuel');
            })
            ->get()
            ->each->delete()
            ->count();

        $this->dispatchBrowserEvent('hide-routeExpenseRemoveModal');
        $this->resetRouteExpenseFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>$removed." Expense(s) Removed from Route Successfully!!"
        ]);
    }

    // ── Truck Stops column: add / edit / delete a route's stops in one modal ──
    public $stop_route_id;
    public $stop_route_name;
    public $stop_id;            // null = adding, set = editing that stop
    public $stop_name;
    public $stop_rating;
    public $stop_expiry_date;
    public $stop_description;
    public $stop_status = 1;

    public const STOP_RATINGS = ['Quick Stop', 'Short Park', 'Overnight Stop'];

    private function resetStopForm(): void
    {
        $this->stop_id = null;
        $this->stop_name = null;
        $this->stop_rating = null;
        $this->stop_expiry_date = null;
        $this->stop_description = null;
        $this->stop_status = 1;
        $this->resetErrorBag();
    }

    public function manageTruckStops($routeId){
        $route = Route::find($routeId);
        if (!$route) {
            return;
        }
        $this->resetStopForm();
        $this->stop_route_id = $route->id;
        $this->stop_route_name = $route->name;
        $this->dispatchBrowserEvent('show-routeTruckStopsModal');
    }

    public function editTruckStop($stopId){
        $stop = TruckStop::where('route_id', $this->stop_route_id)->find($stopId);
        if (!$stop) {
            return;
        }
        $this->resetErrorBag();
        $this->stop_id = $stop->id;
        $this->stop_name = $stop->name;
        $this->stop_rating = $stop->rating;
        $this->stop_expiry_date = $stop->expiry_date;
        $this->stop_description = $stop->description;
        $this->stop_status = (int) $stop->status;
    }

    public function cancelTruckStopEdit(){
        $this->resetStopForm();
    }

    public function saveTruckStop(){
        // Truck stop names are unique across all routes (as on Truck Stops).
        $unique = 'unique:truck_stops,name,' . ($this->stop_id ?: 'NULL') . ',id,deleted_at,NULL';

        $this->validate([
            'stop_route_id'    => 'required|exists:routes,id',
            'stop_name'        => 'required|string|min:2|' . $unique,
            'stop_rating'      => 'nullable|in:' . implode(',', self::STOP_RATINGS),
            'stop_expiry_date' => 'nullable|date',
            'stop_description' => 'nullable|string',
            'stop_status'      => 'required|in:0,1',
        ], [
            'stop_name.unique' => 'A truck stop with this name already exists.',
        ], [
            'stop_name' => 'name',
            'stop_rating' => 'rating',
            'stop_expiry_date' => 'expiry date',
        ]);

        $stop = $this->stop_id
            ? TruckStop::where('route_id', $this->stop_route_id)->findOrFail($this->stop_id)
            : new TruckStop;

        if (!$stop->exists) {
            $stop->route_id = $this->stop_route_id;
        }
        $stop->user_id = Auth::id();
        $stop->name = trim($this->stop_name);
        $stop->rating = $this->stop_rating ?: null;
        $stop->expiry_date = $this->stop_expiry_date ?: null;
        $stop->description = $this->stop_description ?: null;
        $stop->status = (int) $this->stop_status;
        $stop->save();

        $message = $this->stop_id ? 'Truck Stop Updated Successfully!!' : 'Truck Stop Added to Route Successfully!!';
        $this->resetStopForm();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => $message]);
    }

    public function deleteTruckStop($stopId){
        $stop = TruckStop::where('route_id', $this->stop_route_id)->find($stopId);
        if (!$stop) {
            return;
        }
        // Soft delete - trips that already used the stop keep their link.
        $stop->delete();
        if ((int) $this->stop_id === (int) $stopId) {
            $this->resetStopForm();
        }
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Truck Stop :p1 Deleted Successfully!!', ['p1' => $stop->name])]);
    }

    // ── Clearing Agents column: tick the agents used on a route ──
    public $agent_route_id;
    public $agent_route_name;
    public $route_clearing_agent_ids = [];
    public $agent_search;

    public function manageClearingAgents($routeId){
        $route = Route::with('clearing_agents:id')->find($routeId);
        if (!$route) {
            return;
        }
        $this->resetErrorBag();
        $this->agent_search = null;
        $this->agent_route_id = $route->id;
        $this->agent_route_name = $route->name;
        $this->route_clearing_agent_ids = $route->clearing_agents->pluck('id')->map(fn ($id) => (string) $id)->all();
        $this->dispatchBrowserEvent('show-routeClearingAgentsModal');
    }

    public function saveRouteClearingAgents(){
        $route = Route::find($this->agent_route_id);
        if (!$route) {
            return;
        }
        $ids = ClearingAgent::whereIn('id', array_filter((array) $this->route_clearing_agent_ids))->pluck('id')->all();
        $route->clearing_agents()->sync($ids);

        $this->dispatchBrowserEvent('hide-routeClearingAgentsModal');
        $this->agent_route_id = null;
        $this->agent_route_name = null;
        $this->route_clearing_agent_ids = [];
        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => count($ids) . ' Clearing Agent(s) Saved on Route ' . $route->name . '!!',
        ]);
    }

    // ── Route Points column: loading/offloading points + milestones that raise
    //    Trip Location Alerts on active trips (TripGeofenceService) ──
    protected $listeners = ['setLocationData'];
    public $point_route_id;
    public $point_route_name;
    public $point_id;                 // null = adding
    public $point_type = RoutePoint::TYPE_LOADING;
    public $point_loading_point_id;
    public $point_offloading_point_id;
    public $point_location_id;        // milestone: picked from Locations
    public $point_new_location = false; // milestone: adding a new Location from here
    public $point_name;               // new milestone location's name
    public $point_notify = true;
    public $point_border_id;          // border: saved on the route's borders (border_route)
    // HandlesMapLocation (milestone coordinates)
    public $location;
    public $lat;
    public $long;
    public $radius_m;
    public $place_search;

    protected function mapNameField(): string
    {
        // A picked place fills the milestone name only while it is blank.
        return blank($this->point_name) ? 'point_name' : 'place_search';
    }

    private function resetPointForm(): void
    {
        $this->point_id = null;
        $this->point_type = RoutePoint::TYPE_LOADING;
        $this->point_loading_point_id = null;
        $this->point_offloading_point_id = null;
        $this->point_location_id = null;
        $this->point_new_location = false;
        $this->point_name = null;
        $this->point_notify = true;
        $this->point_border_id = null;
        $this->location = null;
        $this->lat = null;
        $this->long = null;
        $this->radius_m = null;
        $this->place_search = null;
        $this->resetErrorBag();
    }

    public function manageRoutePoints($routeId, $type = null){
        $route = Route::find($routeId);
        if (!$route) {
            return;
        }
        $this->resetPointForm();
        $this->point_route_id = $route->id;
        $this->point_route_name = $route->name;
        if ($type === 'border') {
            $this->point_type = 'border';
        }
        $this->dispatchBrowserEvent('show-routePointsModal');
    }

    /** Borders column "+ Add": the Route Points window, ready to add a border. */
    public function manageRouteBorders($routeId){
        $this->manageRoutePoints($routeId, 'border');
    }

    /**
     * Borders live on the route itself (border_route - the same list as the
     * Add/Edit Route form), not in route_points; they alert from the border's
     * own coordinates (Borders page).
     */
    private function saveRouteBorder(): void
    {
        $this->validate([
            'point_route_id' => 'required|exists:routes,id',
            'point_border_id' => 'required|exists:borders,id',
        ], [], ['point_border_id' => 'border']);

        $route = Route::findOrFail($this->point_route_id);
        if ($route->borders()->where('borders.id', $this->point_border_id)->exists()) {
            $this->addError('point_border_id', 'This border is already on the route.');
            return;
        }
        $route->borders()->attach($this->point_border_id);

        $this->resetPointForm();
        $this->point_type = 'border';
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Border Added to Route Successfully!!')]);
    }

    public function removeRouteBorder($borderId){
        $route = Route::find($this->point_route_id);
        if (!$route) {
            return;
        }
        $route->borders()->detach($borderId);
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Border Removed from Route Successfully!!')]);
    }

    public function editRoutePoint($pointId){
        $point = RoutePoint::where('route_id', $this->point_route_id)->find($pointId);
        if (!$point) {
            return;
        }
        $this->resetPointForm();
        $this->point_id = $point->id;
        $this->point_type = $point->type;
        $this->point_loading_point_id = $point->loading_point_id;
        $this->point_offloading_point_id = $point->offloading_point_id;
        $this->point_location_id = $point->location_id;
        $this->point_notify = (bool) $point->notify;
        $this->radius_m = $point->radius_m;
        // An older typed milestone with no location: offer it as a new Location, prefilled.
        if ($point->type === RoutePoint::TYPE_MILESTONE && !$point->location_id) {
            $this->point_new_location = true;
            $this->point_name = $point->name;
            $this->location = $point->location;
            $this->lat = $point->lat;
            $this->long = $point->long;
        }
    }

    /** Milestone: switch between picking a saved Location and adding a new one. */
    public function toggleNewMilestoneLocation(){
        $this->point_new_location = !$this->point_new_location;
        $this->point_name = null;
        $this->location = null;
        $this->lat = null;
        $this->long = null;
        $this->place_search = null;
        $this->resetErrorBag(['point_location_id', 'point_name', 'location', 'lat', 'long']);
    }

    public function cancelRoutePointEdit(){
        $this->resetPointForm();
    }

    public function saveRoutePoint(){
        if ($this->point_type === 'border') {
            $this->saveRouteBorder();
            return;
        }
        $type = $this->point_type;
        $isMilestone = $type === RoutePoint::TYPE_MILESTONE;
        $newLocation = $isMilestone && $this->point_new_location;
        $this->point_name = trim((string) $this->point_name);

        $this->validate([
            'point_route_id' => 'required|exists:routes,id',
            'point_type' => 'required|in:' . implode(',', array_keys(RoutePoint::TYPES)),
            'point_loading_point_id' => ($type === RoutePoint::TYPE_LOADING ? 'required' : 'nullable') . '|exists:loading_points,id',
            'point_offloading_point_id' => ($type === RoutePoint::TYPE_OFFLOADING ? 'required' : 'nullable') . '|exists:offloading_points,id',
            'point_location_id' => ($isMilestone && !$newLocation ? 'required' : 'nullable') . '|exists:locations,id',
            // A new milestone is saved to Locations once, then picked on any route
            'point_name' => $newLocation ? 'required|string|min:2|max:250|unique:locations,name,NULL,id,deleted_at,NULL' : 'nullable',
            'lat' => ($newLocation ? 'required' : 'nullable') . '|numeric|between:-90,90',
            'long' => ($newLocation ? 'required' : 'nullable') . '|numeric|between:-180,180',
            'radius_m' => 'nullable|integer|min:100|max:50000',
        ], [
            'lat.required' => 'A milestone needs coordinates - search the place, paste a pin link or type them.',
            'long.required' => 'A milestone needs coordinates.',
            'point_name.unique' => 'This location already exists - pick it from the list instead.',
        ], [
            'point_loading_point_id' => 'loading point',
            'point_offloading_point_id' => 'offloading point',
            'point_location_id' => 'milestone',
            'point_name' => 'location name',
        ]);

        if ($newLocation) {
            $saved = new Location;
            $saved->user_id = Auth::id();
            $saved->name = $this->point_name;
            $saved->lat = $this->lat;
            $saved->long = $this->long;
            $saved->location_pin = $this->location ?: null;
            $saved->status = 1;
            $saved->save();
            $this->point_location_id = $saved->id;
            $this->point_new_location = false;
        }
        $milestoneLocation = $isMilestone ? Location::find($this->point_location_id) : null;

        // The same loading/offloading point or milestone only once per route.
        $duplicate = RoutePoint::where('route_id', $this->point_route_id)->where('type', $type)
            ->when($this->point_id, fn ($q) => $q->where('id', '!=', $this->point_id))
            ->when($type === RoutePoint::TYPE_LOADING, fn ($q) => $q->where('loading_point_id', $this->point_loading_point_id))
            ->when($type === RoutePoint::TYPE_OFFLOADING, fn ($q) => $q->where('offloading_point_id', $this->point_offloading_point_id))
            ->when($isMilestone, fn ($q) => $q->where(fn ($w) => $w->where('location_id', $this->point_location_id)
                ->orWhere(fn ($legacy) => $legacy->whereNull('location_id')->where('name', $milestoneLocation->name ?? ''))))
            ->exists();
        if ($duplicate) {
            $field = $isMilestone ? 'point_location_id' : ($type === RoutePoint::TYPE_LOADING ? 'point_loading_point_id' : 'point_offloading_point_id');
            $this->addError($field, 'This point is already on the route.');
            return;
        }

        $point = $this->point_id
            ? RoutePoint::where('route_id', $this->point_route_id)->findOrFail($this->point_id)
            : new RoutePoint([
                'route_id' => $this->point_route_id,
                'sort_order' => (int) RoutePoint::where('route_id', $this->point_route_id)->max('sort_order') + 10,
            ]);

        $point->fill([
            'user_id' => Auth::id(),
            'type' => $type,
            'loading_point_id' => $type === RoutePoint::TYPE_LOADING ? $this->point_loading_point_id : null,
            'offloading_point_id' => $type === RoutePoint::TYPE_OFFLOADING ? $this->point_offloading_point_id : null,
            // Milestone name/coordinates come from the Location; the name is kept only as a label fallback
            'location_id' => $isMilestone ? $this->point_location_id : null,
            'name' => $milestoneLocation->name ?? null,
            'location' => null,
            'lat' => null,
            'long' => null,
            'radius_m' => $this->radius_m ?: null,
            'notify' => (bool) $this->point_notify,
        ])->save();

        $message = $this->point_id ? 'Route Point Updated Successfully!!' : RoutePoint::TYPES[$type] . ' Added to Route Successfully!!';
        $this->resetPointForm();
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => $message]);
    }

    public function deleteRoutePoint($pointId){
        $point = RoutePoint::where('route_id', $this->point_route_id)->find($pointId);
        if (!$point) {
            return;
        }
        $point->delete();
        if ((int) $this->point_id === (int) $pointId) {
            $this->resetPointForm();
        }
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Route Point Removed Successfully!!')]);
    }

    /** Reorder within the route (the order the truck meets the points). */
    public function moveRoutePoint($pointId, $direction){
        $points = RoutePoint::where('route_id', $this->point_route_id)->orderBy('sort_order')->orderBy('id')->get()->values();
        $index = $points->search(fn ($p) => $p->id === (int) $pointId);
        if ($index === false) {
            return;
        }
        $swap = $direction === 'up' ? $index - 1 : $index + 1;
        if (!$points->has($swap)) {
            return;
        }
        $ordered = $points->all();
        [$ordered[$index], $ordered[$swap]] = [$ordered[$swap], $ordered[$index]];
        foreach (array_values($ordered) as $i => $p) {
            $p->update(['sort_order' => ($i + 1) * 10]);
        }
    }

    public function updated($value){
        // The truck stop / clearing agent / route point modals validate on
        // save; the route form's $rules don't cover their fields.
        if (\Illuminate\Support\Str::startsWith($value, ['stop_', 'agent_', 'route_clearing_agent_ids', 'point_', 'location', 'lat', 'long', 'radius_m', 'place_search'])) {
            return;
        }
        $this->validateOnly($value);
    }
    protected $rules = [
        'to' => 'required',
        'from' => 'required',
        'rank' => 'required',
        'description' => 'required',
        'name' => 'required|unique:routes,name,NULL,id,deleted_at,NULL|string|min:2',
        'fuel_quantity' => 'nullable|numeric|min:0',
        'fuel_cost' => 'nullable|numeric|min:0',
    ];

    private function resetInputFields(){
        $this->to = '';
        $this->from = '';
        $this->name = '';
        $this->rank = '';
        $this->description = '';
        $this->expiry_date = '';
        $this->tollgates = '';
        $this->distance = '';
        $this->status = '';
        $this->border_id = Null;
        $this->fuel_quantity = '';
        $this->fuel_cost = '';
        $this->fuel_currency_id = '';
        $this->fuel_exchange_rate = '';
    }

    private function getFuelExpenseCatalogItem()
    {
        $account = Account::where('name', 'Trip Expense')->first();

        if (!$account) {
            return null;
        }

        return Expense::firstOrCreate(
            ['name' => 'Fuel', 'account_id' => $account->id],
            ['user_id' => Auth::id(), 'status' => 1]
        );
    }

    private function syncFuelExpense(Route $route){
        $existing = RouteExpense::where('route_id', $route->id)->where('source', 'fuel')->first();

        // Fuel preset expense = the route's flat Fuel Cost (no consumption-rate formula).
        $hasFuelInputs = (float) $route->fuel_cost > 0;

        if (!$hasFuelInputs) {
            if ($existing) {
                $existing->delete();
            }
            return;
        }

        $fuelExpense = $this->getFuelExpenseCatalogItem();

        if (!$fuelExpense) {
            return;
        }

        $amount = round((float) $route->fuel_cost, 2);

        $route_expense = $existing ?: new RouteExpense;
        $route_expense->route_id = $route->id;
        $route_expense->user_id = Auth::id();
        $route_expense->expense_id = $fuelExpense->id;
        $route_expense->category = 'Self';
        $route_expense->currency_id = $route->fuel_currency_id ?: null;
        $route_expense->amount = $amount;
        $route_expense->exchange_rate = $route->fuel_exchange_rate;
        $route_expense->exchange_amount = $route->fuel_exchange_rate ? round($amount * (float) $route->fuel_exchange_rate, 2) : null;
        $route_expense->source = 'fuel';
        $route_expense->status = 1;
        $route_expense->save();
    }

    public function store(){
        $this->validateFuelRate();
        try{
        $route = new Route;
        $route->user_id = Auth::user()->id;
        $route->name = $this->name;
        $route->distance = $this->distance;
        $route->tollgates = $this->tollgates;
        $route->description = $this->description;
        $route->from = $this->from;
        $route->expiry_date = $this->expiry_date;
        $route->to = $this->to;
        $route->rank = $this->rank;
        $route->fuel_quantity = $this->fuel_quantity !== '' && !is_null($this->fuel_quantity) ? $this->fuel_quantity : null;
        $route->fuel_cost = $this->fuel_cost !== '' && !is_null($this->fuel_cost) ? $this->fuel_cost : null;
        $route->fuel_currency_id = $this->fuel_currency_id ?: null;
        $route->fuel_exchange_rate = $this->rateFor($this->fuel_currency_id, $this->fuel_exchange_rate);
        $route->status = 1;
        $route->save();
        $route->borders()->sync($this->border_id);
        $this->syncFuelExpense($route);

        $this->dispatchBrowserEvent('hide-routeModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Route Created Successfully!!")
        ]);

        // return redirect()->route('routes.index');

        }
        catch(\Exception $e){
        // Set Flash Message
        $this->dispatchBrowserEvent('alert',[
            'type'=>'error',
            'message'=>\App\Support\Localization::msg("Something went wrong while creating route!!")
        ]);
    }
    }

    public function edit($id){
    $route = Route::find($id);
    $this->user_id = $route->user_id;
    $this->name = $route->name;
    $this->description = $route->description;
    $this->tollgates = $route->tollgates;
    $this->distance = $route->distance;
    $this->status = $route->status;
    foreach ($route->borders as $border) {
        $this->border_id[] = $border->id;
    }
    $this->expiry_date = $route->expiry_date;
    $this->from = $route->from;
    $this->to = $route->to;
    $this->rank = $route->rank;
    $this->fuel_quantity = $route->fuel_quantity;
    $this->fuel_cost = $route->fuel_cost;
    $this->fuel_currency_id = $route->fuel_currency_id;
    $this->fuel_exchange_rate = $route->fuel_exchange_rate;
    $this->route_id = $route->id;
    $this->dispatchBrowserEvent('show-routeEditModal');

    }

       public function refresh($category){

        if($category == "destinations"){
            $this->destinations = Destination::with('country')->get()->sortBy('city')->sortBy('country.name');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Destinations Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "borders"){
            $this->borders = Border::with('clearing_agents:id,name')->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Borders Refreshed Successfully!!.")
            ]);
        }
    }


    public function update()
    {
        $this->validateFuelRate();
        if ($this->route_id) {
            try{
            $route = Route::find($this->route_id);
            $route->user_id = Auth::user()->id;
            $route->name = $this->name;
            $route->description = $this->description;
            $route->tollgates = $this->tollgates;
            $route->distance = $this->distance;
            $route->status = $this->status;
            $route->expiry_date = $this->expiry_date;
            $route->from = $this->from;
            $route->to = $this->to;
            $route->rank = $this->rank;
            $route->fuel_quantity = $this->fuel_quantity !== '' && !is_null($this->fuel_quantity) ? $this->fuel_quantity : null;
            $route->fuel_cost = $this->fuel_cost !== '' && !is_null($this->fuel_cost) ? $this->fuel_cost : null;
            $route->fuel_currency_id = $this->fuel_currency_id ?: null;
            $route->fuel_exchange_rate = $this->rateFor($this->fuel_currency_id, $this->fuel_exchange_rate);
            $route->update();
            $route->borders()->detach();
            $route->borders()->sync($this->border_id);
            $this->syncFuelExpense($route);

            $this->dispatchBrowserEvent('hide-routeEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Route Updated Successfully!!")
            ]);


            // return redirect()->route('routes.index');
            }
            catch(\Exception $e){
            $this->dispatchBrowserEvent('hide-routeEditModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Something went wrong while creating route!!")
            ]);
          }
        }
    }


    public function updatingSearch(){
        $this->resetPage();
    }

    public function render()
    {
        $query = Route::with([
            'route_expenses.expense', 'borders', 'fuel_currency',
            'truck_stops' => fn ($q) => $q->orderBy('name'),
            'clearing_agents' => fn ($q) => $q->orderBy('name'),
            'points.loading_point:id,name,lat,long',
            'points.offloading_point:id,name,lat,long',
            'points.milestone_location:id,name,lat,long',
        ])->latest();

        if (filled($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('rank', 'like', '%'.$this->search.'%');
            });
        }

        $routes = $query->paginate($this->perPage);

        $destinations = Destination::with('country')->get()->keyBy('id');

        $expenseRoute = $this->expense_route_id
            ? Route::with('route_expenses.expense', 'route_expenses.currency')->find($this->expense_route_id)
            : null;

        $stopRouteStops = $this->stop_route_id
            ? TruckStop::where('route_id', $this->stop_route_id)->orderBy('name')->get()
            : collect();

        // Route Points window: the route's points (+ its borders, which alert too).
        $pointRoute = null;
        $pointLoadingPoints = collect();
        $pointOffloadingPoints = collect();
        $pointLocations = collect();
        $pointBorders = collect();
        if ($this->point_route_id) {
            $pointRoute = Route::with(['points.loading_point', 'points.offloading_point', 'points.milestone_location', 'borders'])->find($this->point_route_id);
            if ($this->point_type === RoutePoint::TYPE_MILESTONE) {
                // Active locations (+ the one being edited, even if since deactivated)
                $pointLocations = Location::where(fn ($q) => $q->where('status', 1)->orWhere('id', $this->point_location_id))
                    ->orderBy('name')->get(['id', 'name', 'lat', 'long']);
            }
            if ($this->point_type === 'border') {
                $pointBorders = Border::orderBy('name')->get(['id', 'name', 'lat', 'long']);
            }
            if ($this->point_type === RoutePoint::TYPE_LOADING) {
                $pointLoadingPoints = LoadingPoint::orderBy('name')->get(['id', 'name', 'lat', 'long']);
            } elseif ($this->point_type === RoutePoint::TYPE_OFFLOADING) {
                $pointOffloadingPoints = OffloadingPoint::orderBy('name')->get(['id', 'name', 'lat', 'long']);
            }
        }

        // Clearing agent picker: agents serving this route's borders first.
        $agentOptions = collect();
        $agentBorderIds = [];
        if ($this->agent_route_id) {
            $agentBorderIds = Border::whereHas('routes', fn ($q) => $q->where('routes.id', $this->agent_route_id))->pluck('id')->all();
            $agentOptions = ClearingAgent::with('borders:id,name')
                ->when(filled($this->agent_search), fn ($q) => $q->where('name', 'like', '%' . $this->agent_search . '%'))
                ->orderBy('name')->get()
                ->sortBy(fn ($a) => $a->borders->pluck('id')->intersect($agentBorderIds)->isEmpty() ? 1 : 0, SORT_REGULAR, false)
                ->values();
        }

        return view('livewire.routes.index',[
            'agentOptions'=> $agentOptions,
            'pointRoute'=> $pointRoute,
            'pointLoadingPoints'=> $pointLoadingPoints,
            'pointOffloadingPoints'=> $pointOffloadingPoints,
            'pointLocations'=> $pointLocations,
            // Border is offered in the window too, but saves to border_route.
            'pointTypes'=> array_slice(RoutePoint::TYPES, 0, 2, true) + ['border' => 'Border'] + array_slice(RoutePoint::TYPES, 2, null, true),
            'pointBorders'=> $pointBorders,
            'defaultRadius'=> TripGeofenceService::DEFAULT_RADIUS,
            'agentBorderIds'=> $agentBorderIds,
            'stopRouteStops'=> $stopRouteStops,
            'stopRatings'=> self::STOP_RATINGS,
            'expenseRoute'=> $expenseRoute,
            'routes'=> $routes,
            'destinationsById'=> $destinations,
            'baseCurrencyName'=> optional($this->currencies->firstWhere('id', $this->baseCurrencyId))->name ?? '',
        ]);
    }
}
