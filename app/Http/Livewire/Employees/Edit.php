<?php

namespace App\Http\Livewire\Employees;

use Carbon\Carbon;
use App\Models\Rank;
use App\Models\Role;
use App\Models\User;
use App\Models\Count;
use App\Models\Grade;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Country;
use Livewire\Component;
use App\Models\Currency;
use App\Models\Document;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\Province;
use App\Models\Commission;
use App\Models\Department;
use App\Models\BankAccount;
use Livewire\WithFileUploads;
use App\Models\DepartmentHead;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class Edit extends Component
{

    use WithFileUploads;
    use \App\Http\Livewire\Concerns\ValidatesUniqueReference;

    public $employee;
    public $employee_id;
    public $departments;
    public $countries;
    public $selectedCountry;
    public $provinces;
    public $province_id;
    public $branches;
    public $selected_departments;
    public $name;
    public $middle_name;
    public $surname;
    public $gender;
    public $ranks;
    public $rank_id ;
    public $dob;
    public $address;
    public $post;
    public $branch_id;
    public $role_id;
    public $roles;
    public $user_roles;
    public $personal_email;
    public $email;
    public $old_email;
    public $idnumber;
    public $customs_code;
    public $phonenumber;
    public $city;
    public $suburb;
    public $street_address;
    public $start_date;
    public $end_date;
    public $user;
    public $user_id;
    public $employee_number;
    public $custom_ref;
    public $leave_days ;
    public $accrual_rate ;
    public $duration;
    public $salary;
    public $currencies;
    public $currency_id;
    public $frequency;
    public $expiration;
    public $next_of_kin;
    public $relationship;
    public $contact;
    public $use_email_as_username;
    // "HR access: drivers only" (users.hr_drivers_only, App\Support\HrAccess) — set by is_admin / Super Admin only
    public $hr_drivers_only = false;
    public $can_set_hr_restriction = false;
    public $in_hr_department = false;
    public $grades;
    public $grade_id;
    
    //bank vars
    public $bank_name;
    public $bank_branch;
    public $account_name;
    public $account_number;
    public $bank_currency_id;
    public $branch_code;
    public $swift_code;
    public $pin;

    public $companies;
    public $company_id;

    public $title;
    public $file;
    public $selectedDepartment = [];
    public $job_title;
    public $job_titles;

    public $documents = [];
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

    public function mount($id){
        $this->employee_id = $id;
        $employee = Employee::find($id);
        \App\Support\HrAccess::authorizeEmployee($employee);
        $this->ranks = Rank::all();
        $this->documents = $employee->documents;
        foreach($this->documents as $key => $value){
            $this->title[$key] = $value->title;
        }
       foreach ($employee->departments as $department) {
        $this->selectedDepartment[] = $department->id;
       }

        foreach ($employee->user->roles as $role) {
            $this->role_id[] = $role->id;
        }
        foreach ($employee->ranks as $rank) {
            $this->rank_id[] = $rank->id;
        }
        $this->employee = $employee;
        $user = $employee->user;
        $this->user = $user;
        $this->user_id = $user->id;
        $this->hr_drivers_only = (bool) $user->hr_drivers_only;
        // Toggle only shown for Human Resources members; it has no effect elsewhere
        $this->in_hr_department = \App\Support\HrAccess::inHrDepartment($employee);
        $this->can_set_hr_restriction = Auth::user()->is_admin() || Auth::user()->isSuperAdmin();
        $this->currencies = Currency::orderBy('name','asc')->get();
        $this->departments = Department::orderBy('name','asc')->get();
        $this->branches = Branch::orderBy('name','asc')->get();
        $this->job_titles = JobTitle::orderBy('title','asc')->get();
        $this->countries = Country::orderBy('name','asc')->get();
        $this->grades = Grade::orderBy('grade_code','asc')->get();
        $this->roles = \App\Support\RoleAssignment::assignableRoles();
        $this->companies = Company::where('type','!=','admin')->orderBy('name','asc')->get();
        $this->provinces = Province::orderBy('name','asc')->get();
        $this->job_title = $employee->post;
        $this->user_id = $employee->user_id;
        $this->employee_number = $employee->employee_number;
        $this->custom_ref = $employee->custom_ref;
        $this->name = $employee->name ;

        if($employee->bank_account){
          $this->bank_name = $employee->bank_account->name;
          $this->bank_currency_id = $employee->bank_account->currency_id;
          $this->account_name = $employee->bank_account->account_name;
          $this->account_number = $employee->bank_account->account_number;
          $this->bank_branch = $employee->bank_account->branch;
          $this->branch_code = $employee->bank_account->branch_code;
          $this->swift_code = $employee->bank_account->swift_code;
        }
      
        

        $this->middle_name = $employee->middle_name ;
        $this->company_id = $employee->company_id ;
        $this->surname = $employee->surname;
        $this->use_email_as_username = $employee->user ? $employee->user->use_email_as_username : "1";
        $this->phonenumber = $employee->phonenumber ;
        $this->email =   $employee->email ;
        $this->personal_email =   $employee->personal_email ;
        $this->grade_id =   $employee->grade_id ;
        $this->old_email =   $employee->email ;
        $this->pin = $employee->pin;
        $this->gender = ucfirst($employee->gender);
        $this->frequency = $employee->frequency;
        $this->salary = $employee->salary;
        $this->currency_id = $employee->currency_id;
        $this->dob =  $employee->dob;

    
        $selected_country = $employee->country; 
        $country = Country::where('name',$selected_country)->first();
        if (isset($country)) {
            $this->selectedCountry = $country->id;
        }
        $selected_province =   $employee->province;
        $province = Province::where('name', $selected_province)->first();
        if (isset($province)) {
            $this->province_id = $province->id;
        }
        $this->city = $employee->city ;
       
        $this->suburb = $employee->suburb;
        $this->street_address = $employee->street_address;
        $this->idnumber = $employee->idnumber;
        $this->customs_code = $employee->customs_code;
        $this->post = $employee->post;
        $this->start_date = $employee->start_date;
        $this->end_date = $employee->end_date;
        $this->duration = $employee->duration;
        $this->expiration = $employee->expiration;
        $this->next_of_kin = $employee->next_of_kin;
        $this->relationship = $employee->relationship;
        $this->contact = $employee->contact;
        $this->leave_days= $employee->leave_days;
        $this->accrual_rate= $employee->accrual_rate;
        $this->branch_id = $employee->branch_id;
        $this->selected_departments = $employee->departments;
      }

      public function updated($value){
          $this->validateOnly($value);
      }
      protected $messages =[
        'selectedDepartment.required' => 'Select Department',
        'branch_id.nullable' => 'Select Branch',
        'role_id.required' => 'Select Role',
      ];

      public function rules()
      {
        return [
            'name' => [
                'required',
            ],
            'middle_name' => [
                'nullable',
            ],
            'surname' => [
                'required',
            ],
            'dob' => [
                'nullable',
            ],
           
            
        ];
      }

   

    public function updatedSelectedDepartment($department)
    {
        if (!is_null($department) ) {
        $this->job_titles = JobTitle::where('department_id', $department)->get();
        }
    }

    public function refresh($category){

        if($category == "job_titles"){
            $this->job_titles = JobTitle::orderBy('title','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Jop Titles Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "branches"){
            $this->branches = Branch::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Branches Refreshed Successfully!!.")
            ]);
        }
         elseif($category == "grades"){
            $this->grades = Grade::orderBy('grade_name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Grades Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "countries"){
            $this->countries = Country::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Countries Refreshed Successfully!!.")
            ]);
        }
        elseif($category == "provinces"){
            $this->provinces = Province::orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Provinces Refreshed Successfully!!.")
            ]);
        }
      }

  

      public function updatedCustomRef(){
        $this->checkUniqueReference('custom_ref', \App\Models\Employee::class, 'custom_ref', $this->employee_id, 'employee reference');
      }

      public function update(){

        $this->assertUniqueReference('custom_ref', \App\Models\Employee::class, 'custom_ref', $this->custom_ref, $this->employee_id, 'employee reference');
        $this->validate();
   
        DB::transaction(function () {
           
          $user = User::find($this->user_id);
          $user->name = $this->name;
          $user->surname = $this->surname;
          $user->category = 'employee';
          $user->email = $this->email;
          $user->phonenumber = $this->phonenumber;
          // Re-checked server-side: the public flag alone must not let anyone toggle it
          if (Auth::user()->is_admin() || Auth::user()->isSuperAdmin()) {
              // Outside Human Resources the flag is meaningless, so clear any stale value
              $user->hr_drivers_only = $this->in_hr_department && (bool) $this->hr_drivers_only;
          }
          $user->use_email_as_username = $this->use_email_as_username;
          if ($this->use_email_as_username == TRUE) {
            $user->username = $this->email;
          }else{
            $user->username = $this->phonenumber;
          }
          $user->update();
          // Non-admins can neither grant nor remove Admin / Super Admin (App\Support\RoleAssignment)
          $user->roles()->sync(\App\Support\RoleAssignment::resolve($this->role_id, $user));

          $employee = Employee::find($this->employee_id);
          $employee->company_id = $this->company_id;
          $employee->employee_number = $this->employee_number;
          $employee->custom_ref = $this->custom_ref;
          $employee->name = $this->name;
          $employee->middle_name = $this->middle_name;
          $employee->surname = $this->surname;
          $employee->phonenumber = $this->phonenumber;
          $employee->email = $this->email;
          $employee->personal_email = $this->personal_email;
          $employee->gender = $this->gender;
          $employee->dob = $this->dob;
          $employee->grade_id = $this->grade_id;

          $country = Country::find($this->selectedCountry);
          if (isset($country)) {
            $employee->country = $country->name;
          }
          $province = Province::find($this->province_id);
          if (isset($province)) {
            $employee->province = $province->name;
          }
          $employee->city = $this->city;
    
          $employee->suburb = $this->suburb;
          $employee->street_address = $this->street_address;
          $employee->idnumber = $this->idnumber;
          $employee->customs_code = trim((string) $this->customs_code) ?: null;
          $employee->post = $this->job_title;
          $employee->duration = $this->duration;
          $employee->salary = $this->salary;
          $employee->frequency = $this->frequency;
          $employee->currency_id = $this->currency_id;
          $employee->expiration = $this->expiration; 
          $employee->next_of_kin = $this->next_of_kin;
          $employee->relationship = $this->relationship;
          $employee->contact = $this->contact;
          $employee->start_date =  $this->start_date;
          $employee->end_date =  $this->end_date;
          $employee->leave_days = $this->leave_days;
          $employee->accrual_rate = $this->accrual_rate;
          $employee->branch_id = $this->branch_id;
          
          $employee->update();
          // sync() alone keeps existing pivot rows (and their is_default flag)
          $employee->departments()->sync($this->selectedDepartment);
          $employee->ensureDefaultDepartment();
          $employee->ranks()->detach();
          $employee->ranks()->sync($this->rank_id);

          $bank_account = $employee->bank_account;
          if(isset($bank_account)){
            $bank_account->name =  $this->bank_name;
            $bank_account->account_name =  $this->account_name;
            $bank_account->account_number = $this->account_number;
            $bank_account->branch = $this->bank_branch;
            $bank_account->currency_id = $this->bank_currency_id;
            $bank_account->branch_code = $this->branch_code;
            $bank_account->swift_code= $this->swift_code;
            $bank_account->update();
          }else{
              if ($this->account_number && $this->bank_name) {
                  $bank_account = new BankAccount;
                  $bank_account->user_id =  Auth::user()->id;
                  $bank_account->employee_id =  $employee->id;
                  $bank_account->name =  $this->bank_name;
                  $bank_account->account_name =  $this->account_name;
                  $bank_account->account_number = $this->account_number;
                  $bank_account->branch = $this->bank_branch;
                  $bank_account->currency_id = $this->bank_currency_id;
                  $bank_account->branch_code = $this->branch_code;
                  $bank_account->swift_code= $this->swift_code;
                  $bank_account->save();
              }
          }

          if (!empty($this->file) && isset($this->title)) {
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
              $document->employee_id = $employee->id;
              $document->category = 'employee';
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
        
          Session::flash('success',\App\Support\Localization::msg('Employee updated successfully'));
          return redirect()->route('employees.index');

          });
      }

    public function render()
    {
        $this->departments = Department::orderBy('name','asc')->get();
        $this->branches = Branch::orderBy('name','asc')->get();
        $this->job_titles = JobTitle::orderBy('title','asc')->get();
        $this->countries = Country::orderBy('name','asc')->get();
        $this->provinces = Province::orderBy('name','asc')->get();
        
        return view('livewire.employees.edit',[
            'departments' => $this->departments,
            'branches' => $this->branches,
            'job_titles' => $this->job_titles,
            'countries' => $this->countries,
            'provinces' => $this->provinces,
        ]);
    }
}
