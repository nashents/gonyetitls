<?php

namespace App\Http\Livewire\Borders;

use App\Models\Border;
use App\Models\Country;
use Livewire\Component;
use Livewire\WithPagination;
use App\Http\Livewire\Concerns\HandlesMapLocation;
use Maatwebsite\Excel\Excel;
use App\Exports\BordersExport;
use App\Models\Destination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Index extends Component
{
    use WithPagination;
    use HandlesMapLocation;

    // Location + coordinates: trucks on active trips crossing this border raise a
    // Trip Location Alert (TripGeofenceService). place_search only feeds the
    // Places box, so a picked place never overwrites the border name.
    protected $listeners = ["setLocationData"];
    public $location;
    public $lat;
    public $long;
    public $radius_m;
    public $place_search;

    protected function mapNameField(): string
    {
        return "place_search";
    }

    protected $paginationTheme = 'bootstrap';

    public $search;
    protected $queryString = ['search'];

    public $countries;
    public $country_a;
    public $country_b;
    public $name;
    public $description;

    public $border_id;
    public $user_id;

    public function mount(){
        $this->resetPage();
        $this->countries = Country::all();
    }

    public function exportBordersCSV(Excel $excel){

        return $excel->download(new BordersExport, 'borders.csv', Excel::CSV);
    }
    public function exportBordersPDF(Excel $excel){

        return $excel->download(new BordersExport, 'borders.pdf', Excel::DOMPDF);
    }
    public function exportBordersExcel(Excel $excel){

        return $excel->download(new BordersExport, 'borders.xlsx');
    }

    public function updatingSearch(){
        $this->resetPage();
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'country_a' => 'required',
        'country_b' => 'required',
        'name' => 'required|unique:borders,name,NULL,id,deleted_at,NULL|string|min:2',
    ];

    private function resetInputFields(){
        $this->country_a = '';
        $this->country_b = '';
        $this->name = '';
        $this->location = null;
        $this->lat = null;
        $this->long = null;
        $this->radius_m = null;
        $this->place_search = null;
    }

    private function validateCoordinates(): void
    {
        $this->validate($this->mapCoordinateRules() + ['radius_m' => 'nullable|integer|min:100|max:50000']);
    }

    private function coordinateValues(): array
    {
        return [
            'location' => $this->location ?: null,
            'lat' => is_numeric($this->lat) ? $this->lat : null,
            'long' => is_numeric($this->long) ? $this->long : null,
            'radius_m' => $this->radius_m ?: null,
        ];
    }

    public function store(){
        $this->validateCoordinates();
        try{
        $border = new Border;
        $border->user_id = Auth::user()->id;
        $border->name = $this->name;
        $border->country_a = $this->country_a;
        $border->country_b = $this->country_b;
        $border->fill($this->coordinateValues());
        $border->save();

        $this->dispatchBrowserEvent('hide-borderModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Border Created Successfully!!")
        ]);


        }
        catch(\Exception $e){
        // Set Flash Message
        $this->dispatchBrowserEvent('alert',[
            'type'=>'error',
            'message'=>\App\Support\Localization::msg("Something went wrong while creating border!!")
        ]);
    }
    }

    public function edit($id){
    $border = Border::find($id);
    $this->user_id = $border->user_id;
    $this->name = $border->name;
    $this->country_a = $border->country_a;
    $this->country_b = $border->country_b;
    $this->border_id = $border->id;
    $this->location = $border->location;
    $this->lat = $border->lat;
    $this->long = $border->long;
    $this->radius_m = $border->radius_m;
    $this->place_search = null;
    $this->resetErrorBag();
    $this->dispatchBrowserEvent('show-borderEditModal');

    }


    public function update()
    {
        if ($this->border_id) {
            $this->validateCoordinates();
            try{
            $border = Border::find($this->border_id);
            $border->update([
                'user_id' => Auth::user()->id,
                'name' => $this->name,
                'country_a' => $this->country_a,
                'country_b' => $this->country_b,
            ] + $this->coordinateValues());

            $this->dispatchBrowserEvent('hide-borderEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Border Updated Successfully!!")
            ]);


            // return redirect()->border('border.index');
            }
            catch(\Exception $e){
            $this->dispatchBrowserEvent('hide-borderEditModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Something went wrong while creating border!!")
            ]);
          }
        }
    }


    public function render()
    {
        $borders = Border::query()
            ->when(filled($this->search), function ($query) {
                $countryIds = Country::where('name', 'like', '%' . $this->search . '%')->pluck('id');
                $query->where(function ($q) use ($countryIds) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhereIn('country_a', $countryIds)
                        ->orWhereIn('country_b', $countryIds);
                });
            })
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('livewire.borders.index', [
            'borders' => $borders,
        ]);
    }
}
