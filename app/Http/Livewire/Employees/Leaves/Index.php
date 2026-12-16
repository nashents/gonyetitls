<?php

namespace App\Http\Livewire\Employees\Leaves;

use App\Exports\EmployeesLeaveExport;
use App\Support\HrAccess;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use App\Models\Leave;
use App\Models\LeaveType;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Excel;


class Index extends Component
{
    use WithPagination;
    use \App\Http\Livewire\Concerns\FiltersStaff;
    protected $paginationTheme = 'bootstrap';
    public $search;
    // 'all' (default), 'drivers' or 'admin' — applies to the list and every export.
    public $staff_type = 'all';
    protected $queryString = ['search', 'staff_type' => ['except' => 'all']];

    private $employees;
    public $employee;
    public $employee_id;
    public $leave_days;
    public $accrual_rate;
    public $maximum_leave_days;
    public $leave_count;
    public $leave_type_id;
    public $leave_types ;

    public $enforce_accrual_rate = true;
    public $enforce_maximum_leave_days = true;
    // Available leave days are a balance, not a default, so enforcing never copies the
    // entitlement into them. Instead: 'none' (untouched), 'zero' (start afresh at 0) or
    // 'remove_entitlement' (undo an earlier enforce that set the balance to the entitlement:
    // subtract it, e.g. 31.83 - 30 = 1.83; records holding less than that are skipped).
    public $enforce_available_days_action = 'none';
    // Enforce scope: 'all', 'admin' or 'drivers' (Employee::scopeOfStaffType), and one leave type or all.
    public $enforce_staff_type = 'all';
    // Optional branch, combinable with the staff type (e.g. admin employees of one branch).
    public $enforce_branch_id;
    public $enforce_leave_type_id;
    // Optional: only the employees / drivers ticked in the picker (still within staff type + branch).
    public $enforce_selected_only = false;
    public $enforce_employee_ids = [];
    public $enforce_employee_search;
    // Optional overrides (one leave type only); blank = use the leave type's default.
    public $enforce_accrual_rate_value;
    // Days to subtract for 'remove_entitlement'; blank = the leave type's entitlement.
    public $enforce_leave_days_value;
    public $enforce_maximum_leave_days_value;

    // Leave setup check: lists active employees whose record for one leave type is missing or incomplete.
    public $diag_leave_type_id;
    public $diag_staff_type = 'all';
    public $diag_branch_id;
    public $diag_zero_as_missing = true;
    public $diag_ran = false;
    // Set when the edit modal was opened from the check, so saving returns to it.
    public $from_diagnostics = false;

    public function mount(){
        $this->leave_types = LeaveType::where('active',True)->orderBy('name','asc')->get();
        if (HrAccess::driversOnly()) {
            // Drivers-only HR users: every list, check and enforce run on drivers
            $this->staff_type = $this->enforce_staff_type = $this->diag_staff_type = 'drivers';
        }
        $this->resetPage();
    }

    /**
     * Base query of employees the enforce run can touch: not archived, within the
     * chosen staff type (drivers only for drivers-only HR users) and branch.
     */
    private function enforceEmployeeQuery()
    {
        return Employee::where('employees.archive', 0)
            ->ofStaffType(HrAccess::staffType($this->enforce_staff_type))
            ->filterBy(['branch_id' => $this->enforce_branch_id]);
    }

    /**
     * Picker rows: the ticked employees first, then up to 50 matches for the search.
     */
    public function getEnforceEmployeeOptionsProperty()
    {
        if (!$this->enforce_selected_only) {
            return collect();
        }

        $columns = ['employees.id', 'name', 'surname', 'employee_number', 'post'];
        $selectedIds = array_map('intval', (array) $this->enforce_employee_ids);

        $selected = $selectedIds
            ? $this->enforceEmployeeQuery()->whereIn('employees.id', $selectedIds)->orderBy('name')->orderBy('surname')->get($columns)
            : collect();

        $matches = $this->enforceEmployeeQuery()
            ->whereNotIn('employees.id', $selectedIds)
            ->when(filled($this->enforce_employee_search), function ($q) {
                $term = '%'.trim($this->enforce_employee_search).'%';
                $q->where(function ($q) use ($term) {
                    $q->where('employee_number', 'like', $term)
                      ->orWhere(DB::raw("concat(name, ' ', surname)"), 'like', $term);
                });
            })
            ->orderBy('name')->orderBy('surname')->orderBy('employees.id')
            ->limit(50)
            ->get($columns);

        return $selected->concat($matches);
    }

    public function selectAllEnforceEmployees()
    {
        $ids = $this->enforceEmployeeOptions->pluck('id')->map(fn ($id) => (string) $id)->all();
        $this->enforce_employee_ids = array_values(array_unique(array_merge(array_map('strval', (array) $this->enforce_employee_ids), $ids)));
    }

    public function clearEnforceEmployees()
    {
        $this->enforce_employee_ids = [];
    }

    public function enforceLeaveTypeDefaults()
    {
        if (!in_array($this->enforce_available_days_action, ['none', 'zero', 'remove_entitlement'], true)) {
            $this->enforce_available_days_action = 'none';
        }
        $availableAction = $this->enforce_available_days_action;

        if (!$this->enforce_accrual_rate && !$this->enforce_maximum_leave_days && $availableAction === 'none') {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'danger',
                'message' => \App\Support\Localization::msg('Select at least one field to enforce.')
            ]);
            return;
        }

        if (!in_array($this->enforce_staff_type, ['all', 'admin', 'drivers'], true)) {
            $this->enforce_staff_type = 'all';
        }

        $selectedIds = array_values(array_filter(array_map('intval', (array) $this->enforce_employee_ids)));
        if ($this->enforce_selected_only && empty($selectedIds)) {
            $this->dispatchBrowserEvent('alert', [
                'type' => 'danger',
                'message' => \App\Support\Localization::msg('Select at least one employee or driver.')
            ]);
            return;
        }

        // Overrides only make sense for a single leave type.
        $overrides = [];
        $removeOverride = null;
        if (filled($this->enforce_leave_type_id)) {
            $this->validate([
                'enforce_accrual_rate_value' => 'nullable|numeric|min:0',
                'enforce_leave_days_value' => 'nullable|numeric|min:0',
                'enforce_maximum_leave_days_value' => 'nullable|numeric|min:0',
            ]);
            $overrides = array_filter([
                'acrual_rate' => $this->enforce_accrual_rate_value,
                'maximum_leave_days' => $this->enforce_maximum_leave_days_value,
            ], 'filled');
            $removeOverride = filled($this->enforce_leave_days_value) ? (float) $this->enforce_leave_days_value : null;
        }

        $enforceAccrualRate = (bool) $this->enforce_accrual_rate;
        $enforceMaximumLeaveDays = (bool) $this->enforce_maximum_leave_days;
        $staffType = HrAccess::staffType($this->enforce_staff_type);
        $branch = filled($this->enforce_branch_id) ? \App\Models\Branch::find($this->enforce_branch_id) : null;

        $leaveTypes = LeaveType::where('active', true)
            ->when(filled($this->enforce_leave_type_id), fn ($q) => $q->where('id', $this->enforce_leave_type_id))
            ->get();

        $employeeQuery = $this->enforceEmployeeQuery()
            ->when($this->enforce_selected_only, fn ($q) => $q->whereIn('employees.id', $selectedIds))
            ->select('employees.id');

        $enforced = 0;
        $skipped = 0;

        DB::transaction(function () use ($employeeQuery, $leaveTypes, &$enforced, &$skipped, $enforceAccrualRate, $enforceMaximumLeaveDays, $availableAction, $overrides, $removeOverride) {
            $employeeQuery->chunkById(200, function ($employees) use ($leaveTypes, &$enforced, &$skipped, $enforceAccrualRate, $enforceMaximumLeaveDays, $availableAction, $overrides, $removeOverride) {
                foreach ($employees as $employee) {
                    foreach ($leaveTypes as $leaveType) {
                        $defaults = array_merge([
                            'acrual_rate' => $leaveType->monthly_accrual_rate ?? 0,
                            'maximum_leave_days' => $leaveType->maximum_leave_days ?? 0,
                        ], $overrides);

                        $values = array_intersect_key($defaults, array_filter([
                            'acrual_rate' => $enforceAccrualRate,
                            'maximum_leave_days' => $enforceMaximumLeaveDays,
                        ]));

                        $employeeLeave = EmployeeLeave::where('employee_id', $employee->id)
                            ->where('leave_type_id', $leaveType->id)
                            ->first();

                        if ($employeeLeave) {
                            $current = (float) ($employeeLeave->available_leave_days ?? 0);

                            if ($availableAction === 'zero') {
                                $values['available_leave_days'] = 0;
                            } elseif ($availableAction === 'remove_entitlement') {
                                $remove = $removeOverride ?? (float) ($leaveType->entitlement ?? 0);
                                // Only balances that still carry the enforced entitlement; anything
                                // lower was never inflated (or was already corrected), so leave it.
                                if ($remove > 0 && $current >= $remove) {
                                    $values['available_leave_days'] = round($current - $remove, 2);
                                } elseif ($remove > 0) {
                                    $skipped++;
                                }
                            }

                            if (empty($values)) {
                                continue;
                            }

                            $employeeLeave->update($values);
                        } else {
                            // New record: seeded like employee creation, except accruable types
                            // start at 0 and build up through monthly accrual.
                            $available = ($availableAction === 'zero' || $leaveType->is_accruable)
                                ? 0
                                : (float) ($leaveType->entitlement ?? 0);

                            $values = array_merge($defaults, ['available_leave_days' => $available]);

                            EmployeeLeave::create(array_merge($values, [
                                'employee_id' => $employee->id,
                                'leave_type_id' => $leaveType->id,
                            ]));
                        }

                        $enforced++;

                        // Backward compatibility: keep the Employee table in sync, Annual Leave only
                        if (strtolower($leaveType->name) === 'annual') {
                            $employeeValues = array_filter([
                                'accrual_rate' => $values['acrual_rate'] ?? null,
                                'leave_days' => $values['available_leave_days'] ?? null,
                                'maximum_leave_days' => $values['maximum_leave_days'] ?? null,
                            ], fn ($v) => !is_null($v));

                            if (!empty($employeeValues)) {
                                Employee::where('id', $employee->id)->update($employeeValues);
                            }
                        }
                    }
                }
            });
        });

        $this->dispatchBrowserEvent('hide-enforceLeaveTypeDefaultsModal');

        $scopeLabel = $this->enforce_selected_only
            ? count($selectedIds).' selected employee(s)'
            : ['all' => 'all employees', 'admin' => 'admin employees', 'drivers' => 'drivers'][$staffType]
                .($branch ? " in {$branch->name}" : '');

        $message = \App\Support\Localization::msg('Leave Type Defaults Enforced for :p1!! (:p2 record(s) updated)', ['p1' => $scopeLabel, 'p2' => $enforced]);
        if ($skipped > 0) {
            $message .= ' '.\App\Support\Localization::msg(':p1 record(s) had fewer available days than the amount to remove and were left unchanged.', ['p1' => $skipped]);
        }

        if ($this->enforce_selected_only) {
            $this->enforce_employee_ids = [];
        }

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => $message,
        ]);
    }

    public function runLeaveDiagnostics()
    {
        $this->validate(['diag_leave_type_id' => 'required|exists:leave_types,id'], [], ['diag_leave_type_id' => 'leave type']);

        if (!in_array($this->diag_staff_type, ['all', 'admin', 'drivers'], true)) {
            $this->diag_staff_type = 'all';
        }

        $this->diag_ran = true;
    }

    public function updatedDiagLeaveTypeId()
    {
        $this->diag_ran = false;
    }

    /**
     * Rows for the leave setup check: [employee, missing field labels, has_record].
     * Missing = no employee_leaves row, or a null (or, optionally, zero/negative) value.
     * Accrual rate is only checked on accruable leave types.
     */
    public function getDiagnosticResultsProperty()
    {
        $leaveType = LeaveType::find($this->diag_leave_type_id);
        if (!$this->diag_ran || !$leaveType) {
            return collect();
        }

        $fields = array_filter([
            'acrual_rate' => $leaveType->is_accruable ? 'Accrual Rate' : null,
            'available_leave_days' => 'Leave Days',
            'maximum_leave_days' => 'Maximum Leave Days',
        ]);

        $employees = Employee::query()
            ->activeStaff()
            ->ofStaffType(HrAccess::staffType($this->diag_staff_type))
            ->filterBy(['branch_id' => $this->diag_branch_id])
            ->with('branch:id,name')
            ->orderBy('name')->orderBy('surname')->orderBy('id')
            ->get(['id', 'name', 'surname', 'employee_number', 'post', 'branch_id']);

        $records = EmployeeLeave::where('leave_type_id', $leaveType->id)
            ->whereIn('employee_id', $employees->pluck('id'))
            ->get()
            ->keyBy('employee_id');

        $isMissing = fn ($value) => is_null($value) || ($this->diag_zero_as_missing && (float) $value <= 0);

        return $employees->map(function ($employee) use ($records, $fields, $isMissing) {
            $record = $records->get($employee->id);
            $missing = $record
                ? array_values(array_filter($fields, fn ($label, $column) => $isMissing($record->$column), ARRAY_FILTER_USE_BOTH))
                : array_values($fields);

            return ['employee' => $employee, 'missing' => $missing, 'has_record' => (bool) $record];
        })->filter(fn ($row) => !empty($row['missing']))->values();
    }

    public function fixFromDiagnostics($employeeId)
    {
        $this->showLeave($employeeId);
        $this->from_diagnostics = true;
        $this->leave_type_id = $this->diag_leave_type_id;
        $this->updatedLeaveTypeId($this->leave_type_id);

        $this->dispatchBrowserEvent('hide-leaveDiagnosticsModal');
    }

    public function exportEmployeesLeaveCSV(Excel $excel){

        return $excel->download(new EmployeesLeaveExport(HrAccess::staffType($this->staff_type), $this->staffFilters()), $this->exportFileName('csv'), Excel::CSV);
    }
    public function exportEmployeesLeavePDF(Excel $excel){

        return $excel->download(new EmployeesLeaveExport(HrAccess::staffType($this->staff_type), $this->staffFilters()), $this->exportFileName('pdf'), Excel::DOMPDF);
    }
    public function exportEmployeesLeaveExcel(Excel $excel){
        return $excel->download(new EmployeesLeaveExport(HrAccess::staffType($this->staff_type), $this->staffFilters()), $this->exportFileName('xlsx'));
    }

    private function exportFileName(string $extension): string
    {
        $suffix = (['drivers' => '_drivers', 'admin' => '_admin'][$this->staff_type] ?? '').$this->staffFilterFileSuffix();
        return "employees_leave_data{$suffix}.{$extension}";
    }

    public function updated($value){
        $this->validateOnly($value);
    }
    protected $rules = [
        'leave_days' => 'required',
        'accrual_rate' => 'required',
        'maximum_leave_days' => 'required',
    ];

    private function resetInputFields()
    {
        $this->employee_id = null;
        $this->employee = null;
        $this->leave_type_id = null;
        $this->accrual_rate = null;
        $this->leave_days = null;
        $this->maximum_leave_days = null;
        $this->from_diagnostics = false;
    }

    public function showLeave($id)
    {
        $this->resetInputFields();

        $this->employee_id = $id;
        $this->employee = Employee::find($id);
        HrAccess::authorizeEmployee($this->employee);

        $this->dispatchBrowserEvent('show-leaveDaysModal');
    }

    public function updatedLeaveTypeId($id)
    {
        $this->accrual_rate = 0;
        $this->leave_days = 0;
        $this->maximum_leave_days = 0;

        if (is_null($this->employee_id) || is_null($id)) {
            return;
        }

        $leaveType = LeaveType::find($id);

        if (!$leaveType) {
            return;
        }

        $employeeLeave = EmployeeLeave::where('employee_id', $this->employee_id)
            ->where('leave_type_id', $id)
            ->first();

        if ($employeeLeave) {
            $this->accrual_rate = $employeeLeave->acrual_rate;
            $this->leave_days = $employeeLeave->available_leave_days;
            $this->maximum_leave_days = $employeeLeave->maximum_leave_days;
            return;
        }

        // Backward compatibility for Annual Leave
        if (strtolower($leaveType->name) === 'annual') {
            $employee = Employee::find($this->employee_id);

            $this->accrual_rate = $employee->accrual_rate ?? 0;
            $this->leave_days = $employee->leave_days ?? 0;
            $this->maximum_leave_days = $employee->maximum_leave_days ?? 0;
        }
    }


    public function update()
    {
        $this->validate([
            'employee_id' => 'required',
            'leave_type_id' => 'required',
            'accrual_rate' => 'required|numeric|min:0',
            'leave_days' => 'required|numeric|min:0',
            'maximum_leave_days' => 'required|numeric|min:0',
        ]);

        HrAccess::authorizeEmployee($this->employee_id);
        $leaveType = LeaveType::find($this->leave_type_id);

        EmployeeLeave::updateOrCreate(
            [
                'employee_id' => $this->employee_id,
                'leave_type_id' => $this->leave_type_id,
            ],
            [
                'acrual_rate' => $this->accrual_rate,
                'available_leave_days' => $this->leave_days,
                'maximum_leave_days' => $this->maximum_leave_days,
            ]
        );

        // Backward compatibility: keep employee table updated for Annual Leave
        if ($leaveType && strtolower($leaveType->name) === 'annual') {
            Employee::where('id', $this->employee_id)->update([
                'accrual_rate' => $this->accrual_rate,
                'leave_days' => $this->leave_days,
                'maximum_leave_days' => $this->maximum_leave_days,
            ]);
        }

        $this->dispatchBrowserEvent('hide-leaveDaysModal');

        // Back to the (re-run) check so the next record can be fixed.
        if ($this->from_diagnostics) {
            $this->dispatchBrowserEvent('show-leaveDiagnosticsModal');
        }

        $this->resetInputFields();

        $this->dispatchBrowserEvent('alert', [
            'type' => 'success',
            'message' => \App\Support\Localization::msg('Leave Details Updated Successfully!!')
        ]);
    }

    public function getLeavesTaken($employeeId)
    {
        return Leave::query()
            ->with('leave_type:id,name')
            ->where('employee_id', $employeeId)
            ->whereYear('from', date('Y'))
            ->where('hod_decision', 'approved')
            ->where('management_decision', 'approved')
            ->selectRaw('leave_type_id, SUM(days) as total_days')
            ->groupBy('leave_type_id')
            ->havingRaw('SUM(days) > 0')
            ->get()
            ->map(function ($leave) {
                return [
                    'leave_type_id' => $leave->leave_type_id,
                    'leave_type'    => $leave->leave_type?->name,
                    'days_taken'    => (float) $leave->total_days,
                ];
            });
    }

    public function getEmployeeLeaves($employeeId)
    {
        return EmployeeLeave::query()
            ->with('leave_type:id,name,active')
            ->where('employee_id', $employeeId)
            ->whereHas('leave_type', function ($query) {
                $query->where('active', true);
            })
            ->get()
            ->map(function ($leave) {
                return [
                    'leave_type_id'         => $leave->leave_type_id,
                    'leave_type'            => $leave->leave_type?->name ?? 'N/A',
                    'acrual_rate'           => (float) ($leave->acrual_rate ?? 0),
                    'available_leave_days'  => (float) ($leave->available_leave_days ?? 0),
                    'maximum_leave_days'    => (float) ($leave->maximum_leave_days ?? 0),
                ];
            });
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStaffType()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Suspended and archived employees are excluded, searching included.
        $query = Employee::query()->activeStaff()->ofStaffType(HrAccess::staffType($this->staff_type))->filterBy($this->staffFilters(), true);

        if (filled($this->search)) {
            // Grouped so the staff-type filter still applies to both search terms.
            $query->where(function ($q) {
                $q->where('employee_number','like', '%'.$this->search.'%')
                  ->orWhere(DB::raw("concat(name, ' ', surname)"),'like', '%'.$this->search.'%');
            });
        }

        return view('livewire.employees.leaves.index',[
            'employees' => $query->orderBy('name','asc')->paginate(10),
        ]);
     
    }
}
