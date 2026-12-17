<?php

namespace App\Http\Livewire\Transporters;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Cargo;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Vendor;
use Livewire\Component;
use App\Models\Corridor;
use App\Models\Document;
use App\Models\Transporter;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;
use Livewire\WithFileUploads;
use App\Mail\AccountCreationMail;
use App\Models\TransporterContact;
use Illuminate\Support\Facades\DB;
use App\Exports\TransportersExport;
use App\Services\Sage\SageIntegration;
use App\Services\Fleet\TransporterFleetTypeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class Index extends Component
{
    use \App\Http\Livewire\Concerns\ValidatesUniqueReference;
    use WithFileUploads;

    use WithPagination;
    use \App\Http\Livewire\Concerns\FiltersAuthStatus;
    use \App\Http\Livewire\Concerns\PullsFromSage;
    public $search;
    public $fleetTypeFilter = '';
    protected $queryString = ['search', 'fleetTypeFilter' => ['except' => '']];
    protected $paginationTheme = 'bootstrap';

    public $cargos;
    public $cargo_id;
    public $corridors;
    public $corridor_id;
    public $customers;
    public $customer_id;
    public $vendors;
    public $vendor_id;
    protected $transporters;
    public $contact_name;
    public $contact_surname;
    public $contact_email;
    public $contact_phonenumber;
    public $department;
    public $name;
    public $phonenumber;
    public $email;
    public $country;
    public $city;
    public $suburb;
    public $street_address;
    public $worknumber;
    public $custom_ref;
    public $default = false;
    public $default_locked = false;
    public $fleet_type = Transporter::FLEET_ONCE_OFF;

    public $transporter_id;
    public $user_id;


    public $title;
    public $file;
    public $expires_at;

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

    public $contacts_inputs = [];
    public $o = 1;
    public $m = 1;

    public function contactsAdd($o)
    {
        $o = $o + 1;
        $this->o = $o;
        array_push($this->contacts_inputs ,$o);
    }

    public function contactsRemove($o)
    {
        unset($this->contacts_inputs[$o]);
    }

    public $corridors_inputs = [];
    public $l = 1;
    public $j = 1;

    public function corridorsAdd($l)
    {
        $l = $l + 1;
        $this->l = $l;
        array_push($this->corridors_inputs ,$l);
    }

    public function corridorsRemove($l)
    {
        unset($this->corridors_inputs[$l]);
    }

    public $cargos_inputs = [];
    public $s = 1;
    public $r = 1;

    public function cargosAdd($s)
    {
        $s = $s + 1;
        $this->s = $s;
        array_push($this->cargos_inputs ,$s);
    }

    public function cargosRemove($s)
    {
        unset($this->cargos_inputs[$s]);
    }


    public function exportTransportersCSV(Excel $excel){

        return $excel->download(new TransportersExport($this->auth_status), 'transporters.csv', Excel::CSV);
    }
    public function exportTransportersPDF(Excel $excel){

        return $excel->download(new TransportersExport($this->auth_status), 'transporters.pdf', Excel::DOMPDF);
    }
    public function exportTransportersExcel(Excel $excel){
        return $excel->download(new TransportersExport($this->auth_status), 'transporters.xlsx');
    }

    /** Whether the acting user's company has an active Sage integration. */
    public function getSageEnabledProperty()
    {
        return SageIntegration::enabledForUser();
    }

    /** Pull transporters from Sage into Gonyeti (queued, de-duped). */
    public function pullFromSage()
    {
        $this->dispatchSagePull('transporter', 'transporters');
    }

    public function mount(){

        $this->corridors = Corridor::orderBy('name','asc')->get();
        $this->cargos = Cargo::selectable($this->cargo_id)->orderBy('name','asc')->get();
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->vendors = Vendor::orderBy('name','asc')->get(['id','name']);

    }

    /** Refresh the customer picker list (e.g. after pulling/creating customers elsewhere). */
    public function refreshCustomers()
    {
        $this->customers = Customer::orderBy('name','asc')->get();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Customer list refreshed!")
        ]);
    }

    /**
     * Manually link a pre-existing transporter (created before this feature)
     * to a Sage customer of the same name, if one can be found unambiguously.
     */
    public function syncToCustomer($id)
    {
        $transporter = Transporter::find($id);

        if (! $transporter || $transporter->customer_id || ! $transporter->name) {
            return;
        }

        $customer = Customer::where('name', $transporter->name)->first();

        if (! $customer) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg('No customer named \':p1\' was found. Please link one manually.', ['p1' => $transporter->name])
            ]);
            return;
        }

        $transporter->customer_id = $customer->id;
        $transporter->save();

        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Transporter Linked to Customer Successfully!!")
        ]);
    }

    /** Refresh the vendor picker list. */
    public function refreshVendors()
    {
        $this->vendors = Vendor::orderBy('name','asc')->get(['id','name']);
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Vendor list refreshed!")
        ]);
    }

    /**
     * Link a transporter to the vendor it is paid as: a vendor of the same
     * name, or a new vendor made from the transporter's details (not when
     * Sage is on - vendors come from Sage there, so link one manually).
     * Saving the link backfills the transporter's existing bills, payments
     * and suppliers journals (Transporter::saved).
     */
    public function syncToVendor($id)
    {
        $transporter = Transporter::find($id);

        if (! $transporter || $transporter->vendor_id || ! $transporter->name) {
            return;
        }

        $service = app(\App\Services\Accounting\TransporterVendorLinkService::class);
        $existing = $service->findOrCreateVendor($transporter, false);

        if (! $existing && $this->sageEnabled) {
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg('No vendor named \':p1\' was found. Please link one manually.', ['p1' => $transporter->name])
            ]);
            return;
        }

        DB::transaction(function () use ($transporter, $service, $existing) {
            $vendor = $existing ?: $service->findOrCreateVendor($transporter, true);
            $transporter->vendor_id = $vendor->id;
            $transporter->save();
        });

        $this->vendors = Vendor::orderBy('name','asc')->get(['id','name']);
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=> $existing
                ? \App\Support\Localization::msg("Transporter Linked to Vendor Successfully!!")
                : \App\Support\Localization::msg("Vendor ':p1' created and linked to the transporter", ['p1' => $transporter->name])
        ]);
    }

    public function transporterNumber(){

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

            $transporter = Transporter::orderBy('id','desc')->first();

        if (!$transporter) {
            $transporter_number =  $initials .'T'. str_pad(1, 5, "0", STR_PAD_LEFT);
        }else {
            $number = $transporter->id + 1;
            $transporter_number =  $initials .'T'. str_pad($number, 5, "0", STR_PAD_LEFT);
        }

        return  $transporter_number;


    }

    private function resetInputFields(){
        $this->contact_name = [];
        $this->contact_surname = [];
        $this->contact_email = [];
        $this->contact_phonenumber = [];
        $this->department = [];
        $this->name = "";
        $this->phonenumber = "";
        $this->worknumber = "";
        $this->email = "";
        $this->custom_ref = "";
        $this->country = "";
        $this->city = "";
        $this->suburb = "";
        $this->street_address = "";
        $this->cargo_id = [];
        $this->corridor_id = [];
        $this->customer_id = "";
        $this->vendor_id = "";
        $this->title = [];
        $this->file = [];
        $this->expires_at = [];
        $this->default = false;
        $this->default_locked = false;
        $this->fleet_type = Transporter::FLEET_ONCE_OFF;
    }
    public function updatingFleetTypeFilter()
    {
        $this->resetPage();
    }
    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'name' => 'required|unique:transporters,name,NULL,id,deleted_at,NULL|string|min:2',
        'email' => 'nullable|email|unique:transporters,email,NULL,id,deleted_at,NULL',

    ];

    public function generatePIN($digits = 4){
        $i = 0; //counter
        $pin = ""; //our default pin is blank.
        while($i < $digits){
            //generate a random number between 0 and 9.
            $pin .= mt_rand(0, 9);
            $i++;
        }
        return $pin;
    }

    public function updatedCustomRef(){
        $this->checkUniqueReference('custom_ref', \App\Models\Transporter::class, 'custom_ref', $this->transporter_id, 'transporter reference');
    }


    public function store(){
        $this->assertUniqueReference('custom_ref', \App\Models\Transporter::class, 'custom_ref', $this->custom_ref, null, 'transporter reference');

        $this->validate();
        
        DB::transaction(function () {

        $pin = $this->generatePIN();

        $user = new User;
        $user->name = $this->name;
        $user->category = 'transporter';
        $user->email = $this->email;
        $user->password = Hash::make($pin);
        $user->save();

         $company = Auth::user()->employee->company;

        

        if ($this->default) {
            Transporter::where('default', true)->get()->each(fn ($t) => $t->update(['default' => false]));
        }

        $transporter = new Transporter;
        $transporter->creator_id = Auth::user()->id;
        $transporter->company_id = Auth::user()->employee->company->id;
        $transporter->user_id = $user->id;
        $transporter->name = $this->name;
        $transporter->transporter_number = $this->transporterNumber();
        $transporter->email = $this->email;
        $transporter->custom_ref = $this->custom_ref;
        $transporter->customer_id = $this->customer_id ?: null;
        $transporter->vendor_id = $this->vendor_id ?: null;
        $transporter->pin = $pin;
        $transporter->phonenumber = $this->phonenumber;
        $transporter->worknumber = $this->worknumber;
        $transporter->country = $this->country;
        $transporter->city = $this->city;
        $transporter->suburb = $this->suburb;
        $transporter->street_address = $this->street_address;
        $transporter->status = 1;
        $transporter->default = $this->default;
        $transporter->fleet_type = $this->default ? Transporter::FLEET_OWN
            : ($this->fleet_type === Transporter::FLEET_MANAGED ? Transporter::FLEET_MANAGED : Transporter::FLEET_ONCE_OFF);
        $transporter->save();
        if (isset($this->cargo_id) && !empty($this->cargo_id)) {
            foreach ($this->cargo_id as $key => $value) {
                if (isset($this->cargo_id[$key])) {
                    $transporter->cargos()->attach($this->cargo_id[$key]);
                }
             
            }
            
        }
        if (isset($this->corridor_id) && !empty($this->corridor_id)) {
            foreach ($this->corridor_id as $key => $value) {
                if (isset($this->corridor_id[$key])) {
                    $transporter->corridors()->attach($this->corridor_id[$key]);
                }
             
            }
            
        }
       
       
       

        if (isset($this->contact_name)) {
            foreach ($this->contact_name as $key => $value) {
               $contact = new Contact;
               $contact->transporter_id = $transporter->id;
               $contact->category = 'transporter';
               if (isset($this->contact_name[$key])) {
                $contact->name = $this->contact_name[$key];
               }
               if (isset($this->contact_surname[$key])) {
                $contact->surname = $this->contact_surname[$key];
               }
                if (isset($this->contact_phonenumber[$key])) {
                    $contact->phonenumber = $this->contact_phonenumber[$key];
                }
                if (isset($this->contact_email[$key])) {
                    $contact->email = $this->contact_email[$key];
                }
                if (isset($this->department[$key])) {
                    $contact->department = $this->department[$key];
                }
              
               $contact->save();
            }
        }

        if (isset($this->file) && isset($this->title) && $this->file != "") {
       
            foreach ($this->file as $key => $value) {
              if(isset($this->file[$key])){
                  $file = $this->file[$key];
                  // get file with ext
                  $fileNameWithExt = $file->getClientOriginalName();
                  //get filename
                  $filename = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
                  //get extention
                  $extention = $file->getClientOriginalExtension();
                  //file name to store
                  $fileNameToStore= $filename.'_'.time().'.'.$extention;
                  $file->storeAs('/documents', $fileNameToStore, 'my_files');

              }
              $document = new Document;
              $document->transporter_id = $transporter->id;
              $document->category = 'transporter';
              if(isset($this->title[$key])){
              $document->title = $this->title[$key];
              }
              if (isset($fileNameToStore)) {
                  $document->filename = $fileNameToStore;
              }
              if(isset($this->expires_at[$key])){
                  $document->expires_at = Carbon::create($this->expires_at[$key])->toDateTimeString();
                  $today = now()->toDateTimeString();
                  $expire = Carbon::create($this->expires_at[$key])->toDateTimeString();
                  if ($today <=  $expire) {
                      $document->status = 1;
                  }else{
                      $document->status = 0;
                  }
              }else {
                $document->status = 1;
              }
              $document->save();

            }


                   # code...
          }

        $this->dispatchBrowserEvent('hide-transporterModal');
        $this->resetInputFields();
        $this->dispatchBrowserEvent('alert',[
            'type'=>'success',
            'message'=>\App\Support\Localization::msg("Transporter Created Successfully!!")
        ]);

        // return redirect(request()->header('Referer'));

       
    } );
    }

    public function edit($id){

        $transporter = Transporter::find($id);
        $this->user_id = $transporter->user_id;
        $this->name = $transporter->name;
        $this->email = $transporter->email;
        $this->custom_ref = $transporter->custom_ref;
        $this->customer_id = $transporter->customer_id;
        $this->vendor_id = $transporter->vendor_id;
        $this->phonenumber = $transporter->phonenumber;
        $this->worknumber = $transporter->worknumber;
        $this->country = $transporter->country;
        $this->city = $transporter->city;
        $this->suburb = $transporter->suburb;
        $this->street_address = $transporter->street_address;
        $this->transporter_id = $transporter->id;
        $this->default = (bool) $transporter->default;
        $this->default_locked = (bool) $transporter->default;
        $this->fleet_type = $transporter->fleet_type ?: Transporter::FLEET_ONCE_OFF;
        $this->dispatchBrowserEvent('show-transporterEditModal');

    }

    public function update()
    {
        $this->assertUniqueReference('custom_ref', \App\Models\Transporter::class, 'custom_ref', $this->custom_ref, $this->transporter_id, 'transporter reference');

        DB::transaction(function () {

        if ($this->transporter_id) {

            $transporter = Transporter::find($this->transporter_id);
            $transporter->user_id = Auth::user()->id;
            $transporter->name = $this->name;
            $transporter->phonenumber = $this->phonenumber;
            $transporter->worknumber = $this->worknumber;
            $transporter->custom_ref = $this->custom_ref;
            $transporter->customer_id = $this->customer_id ?: null;
            $transporter->vendor_id = $this->vendor_id ?: null;
            $transporter->email = $this->email;
            $transporter->country = $this->country;
            $transporter->city = $this->city;
            $transporter->suburb = $this->suburb;
            $transporter->street_address = $this->street_address;
            // A transporter's default flag can only go from false to true, never back to false.
            if (!$transporter->default && $this->default) {
                Transporter::where('default', true)->get()->each(fn ($t) => $t->update(['default' => false]));
                $transporter->default = true;
            }
            $transporter->update();

            if (! $transporter->default) {
                app(TransporterFleetTypeService::class)->change($transporter, (string) $this->fleet_type);
            }

            $this->dispatchBrowserEvent('hide-transporterEditModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Transporter Updated Successfully!!")
            ]);
         
            // return redirect(request()->header('Referer'));

        }
    } );
    }
    /**
     * Admin-only: make this transporter the company's default (own fleet),
     * moving the flag off the current one. The create/edit checkbox can only
     * set a default once; this is the way to correct it, e.g. after a data
     * reset when MenuRegistrySeeder auto-picked the first pulled transporter.
     */
    public function setDefault($id)
    {
        abort_unless(Auth::user()->is_admin(), 403);

        $transporter = Transporter::findOrFail($id);

        DB::transaction(function () use ($transporter) {
            Transporter::where('default', true)->where('id', '<>', $transporter->id)
                ->get()->each(fn ($t) => $t->update(['default' => false]));
            $transporter->update(['default' => true]);
        });

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg(':p1 is now the default transporter.', ['p1' => $transporter->name]),
        ]);
    }

    /** Archive a transporter: hide from the list, show under Archived Transporters. */
    public function archive($id)
    {
        $transporter = Transporter::find($id);
        if ($transporter) {
            $transporter->archive = 1;
            $transporter->status  = 0;
            $transporter->save();
            $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => \App\Support\Localization::msg('Transporter archived.')]);
        }
    }

    public function render()
    {

            $query = Transporter::query()
            ->where('archive', 0)
            ->with('cargos','corridors','sageMapping','customer','vendor')
            ->withCount([
                'drivers as drivers_count',
                'horses as horses_count',
                'trailers as trailers_count',
                'vehicles as vehicles_count',
            ])
            ->orderBy('name', 'asc');

            if (filled($this->search)) {
                $search = $this->search;

                $query->where(function ($q) use ($search) {
                    $q->where('transporter_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if (array_key_exists($this->fleetTypeFilter, Transporter::FLEET_TYPES)) {
                $query->where('fleet_type', $this->fleetTypeFilter);
            }

            $this->transporters = $this->applyAuthStatus($query)->paginate(10);


        return view('livewire.transporters.index',[
            'transporters'=> $this->transporters
        ]);
    }
}
