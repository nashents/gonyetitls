<?php

namespace App\Http\Livewire\Leaves;

use App\Exports\LeavesExport;
use App\Models\DepartmentHead;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;

class Manage extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\DashboardDrillDown;
    protected $paginationTheme = 'bootstrap';
    public $search;
    protected $queryString = ['search'];
    public $range_from;
    public $range_to;
    
    public $employees;
    public $selectedEmployee;
    public $is_backdated = False;
    public $ignore_public_holidays = False;
    public $employee_departments;
    public $department_id;
    public $selected_employee;
    private $leaves;
    public $leave_id;
    public $user_id;
    public $leave_types;
    public $leave_type_id;
    public $name;
    public $hod_decision;
    public $management_decision;
    public $surname;
    public $email;
    public $to;
    public $from;
    public $reason;
    public $available_leave_days;
    public $days;
    public $days_calculation;
    public $leave_filter = 'all';
    public $holidays_in_range = [];


    public function updated($value){
        $this->validateOnly($value);
    }

    protected $rules = [
        'available_leave_days' => 'required',
        'to' => 'required',
        'from' => 'required',
        'reason' => 'required',
        'leave_type_id' => 'required',
    ];

    private function resetInputFields(){
       
        $this->selectedEmployee = Null;
        $this->available_leave_days = 0;
        $this->to = Null;
        $this->from = Null;
        $this->reason = Null;
        $this->leave_type_id = Null;
        $this->is_backdated = False;
        $this->ignore_public_holidays = False;
        $this->holidays_in_range = [];
    }

     public function exportLeavesCSV(Excel $excel){
        return $excel->download(new LeavesExport($this->range_from, $this->range_to, $this->leave_filter,  $this->search), 'leaves_' .time().'.csv', Excel::CSV);
    }
    public function exportLeavesPDF(Excel $excel){
        return $excel->download(new LeavesExport($this->range_from, $this->range_to, $this->leave_filter,  $this->search), 'leaves_' .time().'.pdf', Excel::DOMPDF);
    }
    public function exportLeavesExcel(Excel $excel){
        return $excel->download(new LeavesExport($this->range_from, $this->range_to, $this->leave_filter,  $this->search), 'leaves_' .time().'.xlsx');
    }

    public function mount(){
        // Archived employees can't apply for leave; suspended ones still can
        $this->employees = Employee::with('user')
        ->visibleTo()
        ->where('archive', false)
        ->whereHas('user', function ($query) {
            $query->where('category', '!=', 'admin');
        })
        ->orderBy('name', 'asc')
        ->orderBy('surname', 'asc')
        ->get();
        $this->leave_types = LeaveType::where('active',True)->orderBy('name','asc')->get();
        $this->employee_departments = collect();

        $user = Auth::user();
        $employee = $user->employee;
        $company = $employee->company;
        $this->days_calculation = $company?->days_calculation;
       
    }

    public function updatedLeaveTypeId($id)
    {
        $this->available_leave_days = 0;

        if (is_null($id) || is_null($this->selected_employee?->id)) {
            return;
        }

        $leaveType = LeaveType::find($id);

        if (!$leaveType) {
            return;
        }

        // Backward compatibility: Annual leave still comes from employees.leave_days
        if (strtolower($leaveType->name) === 'annual') {
            $this->available_leave_days = (float) ($this->selected_employee->leave_days ?? 0);
            return;
        }

        // Other leave types come from employee_leaves.available_leave_days
        $employeeLeave = EmployeeLeave::where('employee_id', $this->selected_employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->first();

        $this->available_leave_days = (float) ($employeeLeave->available_leave_days ?? 0);
    }

    public function updatedSelectedEmployee($id)
    {
        $this->available_leave_days = 0;

        if (!is_null($id)) {
            $this->selected_employee = Employee::with('departments')->visibleTo()->where('archive', false)->find($id);

            if (!$this->selected_employee) {
                return;
            }

            $this->employee_departments = $this->selected_employee->default_departments;
            $this->department_id = $this->employee_departments->first()?->id;

            // Refresh leave balance based on currently selected leave type
            if (!is_null($this->leave_type_id)) {
                $this->updatedLeaveTypeId($this->leave_type_id);
            }
        }
    }


    public function store(){

        // Leave is always booked against the employee's default department.
        $this->department_id = $this->selected_employee?->defaultDepartment()?->id;

        if (isset($this->department_id)) {

            $now = Carbon::now();
            $start = Carbon::parse($this->from);
            $end = Carbon::parse($this->to);

            $isBackdated = $start->lt($now->startOfDay()); // Before today
            $isEmergency = !$isBackdated && $start->lt($now->addHours(24)); // Less than 24hrs ahead

            \App\Support\HrAccess::authorizeEmployee($this->selected_employee);
            $leave = new Leave;
            $leave->user_id = Auth::user()->id;
            $leave->employee_id = $this->selected_employee->id;
            $leave->to = $this->to;
            $leave->from = $this->from;
            $leave->is_backdated = $this->is_backdated;
            $leave->ignore_public_holidays = $this->ignore_public_holidays ?? False;
            $leave->is_emergency = $isEmergency;
            $leave->leave_type_id = $this->leave_type_id;
            $leave->department_id = $this->department_id;
            $leave->days = $this->days;
            $leave->reason = $this->reason;

            //checking if employee is a department head or a manager
            $hod = DepartmentHead::where('employee_id', $this->selected_employee->id)->first();
            $ranks = $this->selected_employee->ranks;

            foreach($ranks as $rank){
                $rank_names[] = $rank->name;
            }

            if (in_array('Management', $rank_names) || isset($hod)) {
                $leave->hod_decision = 'approved';
                $leave->management_decision = 'pending';
            }else {
                $department_heads = DepartmentHead::all();
                $employee_department = $this->employee_departments->first();
                $department_with_department_head = DepartmentHead::where('department_id', $employee_department?->id)->first();
             
                if ($department_heads->count()>0) {
                    
                    if (isset($department_with_department_head)) {
                        $leave->hod_decision = 'pending';
                        $leave->management_decision = 'pending';
                    }else {
                        $leave->hod_decision = 'approved';
                        $leave->management_decision = 'pending';
                    }
                }else {
                  
                    $leave->hod_decision = 'approved';
                    $leave->management_decision = 'pending';
                }
            }

            $leave->save();

            $this->dispatchBrowserEvent('hide-leaveModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Application Submitted Successfully!!")
            ]);
        }else {
            $this->dispatchBrowserEvent('hide-leaveModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Assign employee to a department before leave application!!")
            ]);
        }


    }





    public function edit($id){
        $leave = Leave::find($id);
        \App\Support\HrAccess::authorizeEmployee($leave?->employee_id);

        $this->leave_id = $leave->id;
        $this->user_id = $leave->user_id;
      
        $this->hod_decision = $leave->hod_decision;
        $this->management_decision = $leave->management_decision;
        $this->selectedEmployee = $leave->employee_id;
        $this->selected_employee = Employee::with('departments')->find($leave->employee_id);
        $this->available_leave_days =  $this->selected_employee->leave_days;
        $this->employee_departments = $this->selected_employee->default_departments;
        $this->department_id = $this->employee_departments->first()?->id;
        $this->leave_type_id = $leave->leave_type_id;
        $this->ignore_public_holidays = $leave->ignore_public_holidays ?? False;
        $this->to = $leave->to;
        $this->from = $leave->from;
        $this->days = $leave->days;
        $this->reason = $leave->reason;
        $this->holidays_in_range = $this->holidaysBetween($this->from, $this->to);
        $this->dispatchBrowserEvent('show-leaveEditModal');

        }

        public function update()
        {
        // Leave is always booked against the employee's default department.
        $this->department_id = $this->selected_employee?->defaultDepartment()?->id;

        if (isset($this->department_id)) {

            $now = Carbon::now();
            $start = Carbon::parse($this->from);
            $end = Carbon::parse($this->to);

            $isBackdated = $start->lt($now->startOfDay()); // Before today
            $isEmergency = !$isBackdated && $start->lt($now->addHours(24)); // Less than 24hrs ahead

            $leave =  Leave::find($this->leave_id);
            \App\Support\HrAccess::authorizeEmployee($leave?->employee_id);
            \App\Support\HrAccess::authorizeEmployee($this->selected_employee);
            $leave->user_id = Auth::user()->id;
            $leave->employee_id = $this->selected_employee->id;
            $leave->to = $this->to;
            $leave->from = $this->from;
            $leave->is_backdated = $this->is_backdated;
            $leave->ignore_public_holidays = $this->ignore_public_holidays ?? False;
            $leave->is_emergency = $isEmergency;
            $leave->leave_type_id = $this->leave_type_id;
            $leave->department_id = $this->department_id;
            $leave->days = $this->days;
            $leave->reason = $this->reason;

            //checking if employee is a department head or a manager
            $hod = DepartmentHead::where('employee_id', $this->selected_employee->id)->first();
            $ranks = $this->selected_employee->ranks;
            foreach($ranks as $rank){
                $rank_names[] = $rank->name;
            }

            if (in_array('Management', $rank_names) || isset($hod)) {
                $leave->hod_decision = 'approved';
                $leave->management_decision = 'pending';
            }else {

                $department_heads = DepartmentHead::all();
                $employee_department = $this->employee_departments->first();
                $department_with_department_head = DepartmentHead::where('department_id', $employee_department?->id)->first();
             
                if ($department_heads->count()>0) {
                    
                    if (isset($department_with_department_head)) {
                        $leave->hod_decision = 'pending';
                        $leave->management_decision = 'pending';
                    }else {
                        $leave->hod_decision = 'approved';
                        $leave->management_decision = 'pending';
                    }
                }else {
                  
                    $leave->hod_decision = 'approved';
                    $leave->management_decision = 'pending';
                }


            }

            $leave->update();

            $this->dispatchBrowserEvent('hide-leaveModal');
            $this->resetInputFields();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Application Submitted Successfully!!")
            ]);
        }else {
            $this->dispatchBrowserEvent('hide-leaveModal');
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=>\App\Support\Localization::msg("Assign employee to a department before leave application!!")
            ]);
        }
          
        }

    public function updatedLeaveFilter($filter){
       
    }

    public function refresh($category){

        if($category == "leave_types"){
            $this->leave_types = LeaveType::where('active',True)->orderBy('name','asc')->get();
            $this->dispatchBrowserEvent('alert',[
                'type'=>'success',
                'message'=>\App\Support\Localization::msg("Leave Types Refreshed Successfully!!.")
            ]);
        }
    }


    public function updatedFrom()
    {
        $this->recalculateDays();
    }

    public function updatedTo()
    {
        $this->recalculateDays();
    }

    public function updatedDaysCalculation()
    {
        $this->recalculateDays();
    }

    public function updatedIgnorePublicHolidays()
    {
        $this->recalculateDays();
    }
    

    public function recalculateDays()
    {
        if (blank($this->from) || blank($this->to)) {
            $this->days = 0;
            $this->holidays_in_range = [];
            return;
        }

        $this->holidays_in_range = $this->holidaysBetween($this->from, $this->to);

        $this->days = $this->calculateLeaveDays(
            $this->from,
            $this->to,
            $this->days_calculation ?? 'include_weekends',
            $this->ignore_public_holidays
        );

    }

    public function holidaysBetween($from, $to)
    {
        $startDate = Carbon::parse($from)->startOfDay();
        $endDate   = Carbon::parse($to)->startOfDay();

        if ($startDate->gt($endDate)) {
            return [];
        }

        return PublicHoliday::whereBetween('date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
        ->orderBy('date')
        ->get(['name', 'date'])
        ->map(fn ($holiday) => [
            'name' => $holiday->name,
            'date' => Carbon::parse($holiday->date)->format('d F Y'),
        ])
        ->all();
    }

    public function calculateLeaveDays($from, $to, $daysCalculation = 'include_weekends', $ignore_public_holidays = false)
    {
        $startDate = Carbon::parse($from)->startOfDay();
        $endDate   = Carbon::parse($to)->startOfDay();

        if ($startDate->gt($endDate)) {
            return 0;
        }

        $ignore_public_holidays = filter_var($ignore_public_holidays, FILTER_VALIDATE_BOOLEAN);

        $publicHolidays = collect();

        if (! $ignore_public_holidays) {
            $publicHolidays = PublicHoliday::whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->pluck('date')
            ->mapWithKeys(fn ($date) => [Carbon::parse($date)->toDateString() => true]);
        }

        $days = 0;
        $weekendCountByWeek = [];

        foreach (CarbonPeriod::create($startDate, $endDate) as $date) {
            $currentDate = $date->toDateString();

            if (! $ignore_public_holidays && isset($publicHolidays[$currentDate])) {
                continue;
            }

            if ($daysCalculation === 'exclude_weekends') {
                if (! $date->isWeekend()) {
                    $days++;
                }
            } elseif ($daysCalculation === 'one_weekend_day') {
                if (! $date->isWeekend()) {
                    $days++;
                } else {
                    $weekKey = $date->format('o-W');

                    if (($weekendCountByWeek[$weekKey] ?? 0) < 1) {
                        $days++;
                        $weekendCountByWeek[$weekKey] = 1;
                    }
                }
            } else {
                $days++;
            }
        }

        return $days;
    }

        
    public function render()
    {
            

           $drillDown = $this->dashboardMetricActive(Leave::class);

           $leaves = Leave::with('employee','user','department','leave_type')
            ->visibleTo()
            // Dashboard drill-down: exactly the metric's leave rows, any date (search still narrows)
            ->when($drillDown, fn ($q) => $this->applyDashboardMetric($q)->filterLeaves('all', '1900-01-01', '2999-12-31', $this->search))
            ->when(!$drillDown, fn ($q) => $q->filterLeaves($this->leave_filter, $this->range_from, $this->range_to, $this->search))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

            return view('livewire.leaves.manage', [
                'leaves' =>  $leaves
            ]);
    }
}
