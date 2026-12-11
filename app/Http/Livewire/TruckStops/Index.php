<?php

namespace App\Http\Livewire\TruckStops;

use App\Models\Route;
use Livewire\Component;
use App\Models\TruckStop;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Index extends Component
{



    public $truck_stops;
    public $routes;
    public $route_id;
    public $status;
    public $name;
    public $rating;
    public $expiry_date;
    public $description;

    // Table grouped by route: filter + "only routes missing stops" toggle.
    public $search = '';
    public $onlyMissing = false;

    // Quick add contact (Contacts column "+"). Same contacts as the stop's Contacts tab.
    public $contact_truck_stop_id;
    public $contact_truck_stop_name;
    public $contact_name;
    public $contact_surname;
    public $contact_phonenumber;
    public $contact_email;
    public $contact_department;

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


    public $truck_stop_id;
    public $user_id;

    public function mount(){
        $this->truck_stops = TruckStop::orderBy('name','asc')->get();
        $this->routes = Route::orderBy('name','asc')->get();
    }
    private function resetInputFields(){
        $this->name = '';
        $this->route_id = '';
    }
    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'route_id' => 'required',
        'name' => 'required|unique:truck_stops,name,NULL,id,deleted_at,NULL|string|min:2',
    ];

    public function store(){
        try{
            if(isset($this->name)){
                foreach ($this->name as $key => $model) {
                    $truck_stop = new TruckStop;
                    $truck_stop->user_id = Auth::user()->id;
                    $truck_stop->route_id = $this->route_id;
                    if (isset($this->name[$key])) {
                        $truck_stop->name = $this->name[$key];
                    }
                    if (isset($this->rating[$key])) {
                        $truck_stop->rating = $this->rating[$key];
                    }
                    if (isset($this->expiry_date[$key])) {
                        $truck_stop->expiry_date = $this->expiry_date[$key];
                    }
                    if (isset($this->description[$key])) {
                        $truck_stop->description = $this->description[$key];
                    }
                    $truck_stop->status = 1;
                    $truck_stop->save();
                }
            }
       
        $this->dispatchBrowserEvent('hide-truck_stopModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Truck Stop(s) Created Successfully!!")
        ]);
        }
        catch(\Exception $e){
        $this->dispatchBrowserEvent('hide-truck_stopModal');
        $this->dispatchBrowserEvent('alert',[
            'type'=>'error',
            'message'=>\App\Support\Localization::msg("Something goes wrong while creating truck stops!!")
        ]);
    }

    }

    public function edit($id){
    $truck_stop = TruckStop::find($id);
    $this->user_id = $truck_stop->user_id;
    $this->name = $truck_stop->name;
    $this->rating = $truck_stop->rating;
    $this->expiry_date = $truck_stop->expiry_date;
    $this->description = $truck_stop->description;
    $this->status = $truck_stop->status;
    $this->route_id = $truck_stop->route_id;
    $this->truck_stop_id = $truck_stop->id;
    $this->dispatchBrowserEvent('show-truck_stopEditModal');

    }

    public function update()
    {
        if ($this->truck_stop_id) {
            try{
            $truck_stop = TruckStop::find($this->truck_stop_id);
            $truck_stop->user_id = Auth::user()->id;
            $truck_stop->name = $this->name;
            $truck_stop->rating = $this->rating;
            $truck_stop->expiry_date = $this->expiry_date;
            $truck_stop->description = $this->description;
            $truck_stop->route_id = $this->route_id;
            $truck_stop->status = $this->status;
            $truck_stop->update();

            $this->dispatchBrowserEvent('hide-truck_stopEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Truck Stop Updated Successfully!!")
            ]);
            }
            catch(\Exception $e){
            $this->dispatchBrowserEvent('hide-truck_stopEditModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Something goes wrong while updating truck stop!!")
            ]);
        }
        }
    }


    public function addContactFor($truckStopId)
    {
        $stop = TruckStop::find($truckStopId);
        if (!$stop) {
            return;
        }
        $this->resetErrorBag();
        $this->contact_truck_stop_id = $stop->id;
        $this->contact_truck_stop_name = $stop->name;
        $this->contact_name = $this->contact_surname = $this->contact_phonenumber = $this->contact_email = $this->contact_department = null;
        $this->dispatchBrowserEvent('show-stopContactModal');
    }

    public function storeContact()
    {
        $this->validate([
            'contact_truck_stop_id' => 'required|exists:truck_stops,id',
            'contact_name' => 'required|string|max:255',
            'contact_surname' => 'nullable|string|max:255',
            'contact_phonenumber' => 'required_without:contact_email|nullable|string|max:50',
            'contact_email' => 'required_without:contact_phonenumber|nullable|email|max:255',
            'contact_department' => 'nullable|string|max:255',
        ], [], [
            'contact_name' => 'name',
            'contact_surname' => 'surname',
            'contact_phonenumber' => 'phone number',
            'contact_email' => 'email',
        ]);

        $contact = new Contact;
        $contact->category = 'truck_stop';
        $contact->truck_stop_id = $this->contact_truck_stop_id;
        $contact->name = $this->contact_name;
        $contact->surname = $this->contact_surname;
        $contact->phonenumber = $this->contact_phonenumber;
        $contact->email = $this->contact_email;
        $contact->department = $this->contact_department;
        $contact->save();

        $this->dispatchBrowserEvent('hide-stopContactModal');
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => 'Contact Added to '.$this->contact_truck_stop_name.' Successfully!!']);
        $this->contact_truck_stop_id = null;
    }

    public function removeContact($contactId)
    {
        $contact = Contact::where('category', 'truck_stop')->find($contactId);
        if ($contact) {
            $contact->delete();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Contact Removed Successfully!!')]);
        }
    }

    /** "+ Stop" on a route group: open the add modal with that route pre-selected. */
    public function addStopFor($routeId)
    {
        $this->resetInputFields();
        $this->route_id = $routeId;
        $this->dispatchBrowserEvent('show-truck_stopModal');
    }

    public function render()
    {
        // Every route is listed (even with no stops) so gaps are visible.
        $routeGroups = Route::with(['truck_stops' => fn ($q) => $q->orderBy('name'), 'truck_stops.contacts'])
            ->orderBy('name')
            ->get();

        // Stops whose route is missing/deleted.
        $unassigned = TruckStop::with('contacts')->whereNotIn('route_id', $routeGroups->pluck('id'))
            ->orWhereNull('route_id')
            ->orderBy('name')
            ->get();

        $term = mb_strtolower(trim((string) $this->search));
        if ($term !== '') {
            $routeGroups = $routeGroups->filter(function ($route) use ($term) {
                return str_contains(mb_strtolower($route->name), $term)
                    || $route->truck_stops->contains(fn ($s) => str_contains(mb_strtolower($s->name), $term));
            })->values();
            $unassigned = $unassigned->filter(fn ($s) => str_contains(mb_strtolower($s->name), $term))->values();
        }

        $missingCount = $routeGroups->filter(fn ($r) => $r->truck_stops->isEmpty())->count();

        if ($this->onlyMissing) {
            $routeGroups = $routeGroups->filter(fn ($r) => $r->truck_stops->isEmpty())->values();
        }

        $this->truck_stops = TruckStop::orderBy('name')->get();

        return view('livewire.truck-stops.index',[
            'truck_stops' => $this->truck_stops,
            'routeGroups' => $routeGroups,
            'unassignedStops' => $this->onlyMissing ? collect() : $unassigned,
            'missingCount' => $missingCount,
        ]);
    }
}
