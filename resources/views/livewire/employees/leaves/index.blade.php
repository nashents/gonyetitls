<div>
    <style>
        .modal-lg {
        max-width: 80%;
    }
    </style>
        <section class="section">
             <x-loading/>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                            <div class="panel-heading">
                                <div>
                                    @include('includes.messages')
                                    
                                </div>
                                <div class="panel-title">

                                    {{-- @if (Auth::user()->is_admin()) --}}
                                        <a href="#" data-toggle="modal" data-target="#enforceLeaveTypeDefaultsModal" class="btn btn-default border-danger btn-rounded btn-wide"><i class="fa fa-refresh"></i>{{ __('Enforce Leave Type Defaults') }}</a>
                                    {{-- @endif --}}
                                    <a href="#" data-toggle="modal" data-target="#leaveDiagnosticsModal" class="btn btn-default border-warning btn-rounded btn-wide"><i class="fa fa-stethoscope"></i>{{ __('Leave Setup Check') }}</a>
                                    <a href="" data-toggle="modal" data-target="#leavesImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                    <a href="#" wire:click="exportEmployeesLeaveExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                    <a href="#" wire:click="exportEmployeesLeaveCSV()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                    <a href="#" wire:click="exportEmployeesLeavePDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                </div>
                            </div>
                           
                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                                @include('includes.staff-filters', ['staffType' => true])
                                <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search employees...') }}">
                                    </div>
                                </div>
                                <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <th class="th-sm">{{ __('Employee') }}
                                        </th>
                                        <th class="th-sm">{{ __('Leave Taken') }}
                                        </th>
                                        <th class="th-sm">{{ __('Leave Day(s)') }}
                                        </th>
                                        <th class="th-sm">{{ __('Accrual Rate') }}
                                        </th>
                                        <th class="th-sm">{{ __('Maximum Leave Days') }}
                                        </th>   
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>
                                      </tr>
                                    </thead>
                                    @if (isset($employees))
                                    <tbody>
                                        @forelse ($employees as $employee)
                                      
                                        <tr wire:key="{{ '073354-54-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($employee->id ?? '') }}">
                                            <td>
                                                <strong>{{ucfirst($employee->name)}} {{ucfirst($employee->surname)}}</strong> <br>
                                                <small class="text-muted">
                                                    <strong>{{ __('Emp#:') }}</strong> {{ucfirst($employee->employee_number)}} <br>
                                                    <strong>{{ __('Post:') }} </strong>{{ucfirst($employee->post)}}
                                                </small>
                                            </td>
                                            @php
                                                $employeeLeaves = $this->getEmployeeLeaves($employee->id);
                                            @endphp
                                            <td>
                                                @foreach($this->getLeavesTaken($employee->id) as $leave)
                                                    <div>
                                                        <strong>{{ $leave['leave_type'] }}</strong>: {{ $leave['days_taken'] }}
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($employeeLeaves as $leave)
                                                    <div>
                                                        <strong>{{ $leave['leave_type'] }}</strong>: {{ $leave['available_leave_days'] }}
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($employeeLeaves as $leave)
                                                    <div>
                                                        <strong>{{ $leave['leave_type'] }}</strong>: {{ $leave['acrual_rate'] }}
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($employeeLeaves as $leave)
                                                    <div>
                                                        <strong>{{ $leave['leave_type'] }}</strong>: {{ $leave['maximum_leave_days'] }}
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td class="w-10 line-height-35 table-dropdown">
                                                <div class="dropdown">
                                                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-bars"></i>
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="#" wire:click.prevent="showLeave({{$employee->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    </ul>
                                                </div>
                                        </td>
                                          </tr>
                                    
                                          @empty
                                          <tr>
                                            <td colspan="7">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Employees Found ....') }}
                                                </div>
                                               
                                            </td>
                                          </tr>  
                                            @endforelse
                                    </tbody>
                                    @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                    @endif

                                  </table>

                                  <nav class="text-center" style="float: right">
                                    <ul class="pagination rounded-corners">
                                        @if (isset($employees))
                                            {{ $employees->links() }} 
                                        @endif 
                                    </ul>
                                </nav>  

                                <!-- /.col-md-12 -->
                            </div>
                        </div>
                    </div>


                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->
        </section>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="leavesImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Employee Leave Days') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form action="{{route('employees.leaves.import')}}" method="POST" enctype="multipart/form-data">
                        {{ csrf_field() }}
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Upload Employee Leave Data Excel File') }}</label>
                            @include('includes.import-template-link', ['url' => route('employees.leaves.import_template')])
                            <input type="file" class="form-control" name="file" placeholder="{{ __('Upload Employee File') }}" >
                            @error('file') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; " class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="leaveDaysModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog mw-100 w-50" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label">
                            <i class="fas fa-edit"></i> {{ __('Edit Leave Details') }}
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </h4>
                    </div>

                    <form wire:submit.prevent="update">
                        <div class="modal-body">

                            <div class="form-group">
                                <label>{{ __('Leave Type') }} <span class="required" style="color:red">*</span></label>
                                <select class="form-control" wire:model="leave_type_id" required>
                                    <option value="">{{ __('Select Leave Type') }}</option>
                                    @foreach($leave_types as $leave_type)
                                        @if($leave_type->active)
                                            <option value="{{ $leave_type->id }}">
                                                {{ $leave_type->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('leave_type_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Accrual Rate') }} <span class="required" style="color:red">*</span></label>
                                        <input type="number" step="any" class="form-control" wire:model.defer="accrual_rate" placeholder="{{ __('Enter leave accrual rate') }}" required>
                                        @error('accrual_rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Available Leave Days') }} <span class="required" style="color:red">*</span></label>
                                        <input type="number" step="any" class="form-control" wire:model.defer="leave_days" placeholder="{{ __('Enter available leave days') }}" required>
                                        @error('leave_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Maximum Leave Days') }} <span class="required" style="color:red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.defer="maximum_leave_days" placeholder="{{ __('Enter maximum leave days one can accrue') }}" required>
                                @error('maximum_leave_days') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>

                        </div>

                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                    <i class="fa fa-times"></i> {{ __('Close') }}
                                </button>

                                <button type="submit" class="btn bg-success btn-wide btn-rounded">
                                    <i class="fa fa-refresh"></i> {{ __('Update') }}
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="enforceLeaveTypeDefaultsModal" tabindex="-1" role="dialog" aria-labelledby="enforceLeaveTypeDefaultsModalLabel" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="enforceLeaveTypeDefaultsModalLabel">
                            <i class="fa fa-refresh"></i> {{ __('Enforce Leave Type Defaults') }}
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </h4>
                    </div>

                    <div class="modal-body">
                        <p>{{ __('Choose which employees and field(s) to force-update on their leave records, using each leave type\'s current defaults (or the values you enter below). Unchecked fields are left untouched. Available leave days are a running balance and are never set to the entitlement.') }}</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="enforce_staff_type">{{ __('Apply To') }}</label>
                                    <select id="enforce_staff_type" class="form-control" wire:model="enforce_staff_type">
                                        @unless (auth()->user()->hrDriversOnly())
                                        <option value="all">{{ __('All Employees') }}</option>
                                        <option value="admin">{{ __('Admin Employees') }}</option>
                                        @endunless
                                        <option value="drivers">{{ __('Drivers') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="enforce_branch_id">{{ __('Branch') }}</label>
                                    <select id="enforce_branch_id" class="form-control" wire:model="enforce_branch_id">
                                        <option value="">{{ __('All Branches') }}</option>
                                        @foreach ($this->staffFilterOptions['branches'] as $branch_option)
                                            <option value="{{ $branch_option->id }}">{{ $branch_option->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="enforce_leave_type_id">{{ __('Leave Type') }}</label>
                                    <select id="enforce_leave_type_id" class="form-control" wire:model="enforce_leave_type_id">
                                        <option value="">{{ __('All Leave Types') }}</option>
                                        @foreach ($leave_types as $leave_type)
                                            <option value="{{ $leave_type->id }}">{{ $leave_type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="checkbox" style="margin-top:0;">
                                        <label>
                                            <input type="checkbox" wire:model="enforce_selected_only"> {{ __('Only selected employees / drivers') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($enforce_selected_only)
                            <div wire:key="enforce-employee-picker" class="form-group">
                                <div class="row">
                                    <div class="col-md-7">
                                        <input type="text" class="form-control" wire:model.debounce.400ms="enforce_employee_search" placeholder="{{ __('Search by name or employee number...') }}">
                                    </div>
                                    <div class="col-md-5 text-right">
                                        <button type="button" class="btn btn-default btn-xs" wire:click="selectAllEnforceEmployees">{{ __('Tick all listed') }}</button>
                                        <button type="button" class="btn btn-default btn-xs" wire:click="clearEnforceEmployees">{{ __('Clear') }}</button>
                                    </div>
                                </div>
                                <div style="max-height:220px; overflow-y:auto; border:1px solid #ddd; border-radius:4px; padding:6px 10px; margin-top:8px;">
                                    @forelse ($this->enforceEmployeeOptions as $option)
                                        <div class="checkbox" style="margin:2px 0;" wire:key="enforce-emp-{{ $option->id }}">
                                            <label>
                                                <input type="checkbox" value="{{ $option->id }}" wire:model="enforce_employee_ids">
                                                {{ $option->name }} {{ $option->surname }}
                                                <small class="text-muted">{{ $option->employee_number }}{{ $option->post ? ' | '.$option->post : '' }}</small>
                                            </label>
                                        </div>
                                    @empty
                                        <p class="text-muted" style="margin:4px 0;">{{ __('No employees match.') }}</p>
                                    @endforelse
                                </div>
                                <small class="text-muted">{{ count((array) $enforce_employee_ids) }} {{ __('selected') }}. {{ __('Up to 50 matches are listed; search to find others.') }}</small>
                            </div>
                        @endif

                        <div class="checkbox">
                            <label>
                                <input type="checkbox" wire:model="enforce_accrual_rate"> {{ __('Accrual Rate') }}
                            </label>
                        </div>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" wire:model="enforce_maximum_leave_days"> {{ __('Maximum Leave Days') }}
                            </label>
                        </div>

                        <div class="form-group" style="margin-top:10px;">
                            <label>{{ __('Available Leave Days') }}</label>
                            <div class="radio" style="margin-top:0;">
                                <label>
                                    <input type="radio" value="none" wire:model="enforce_available_days_action"> {{ __('Leave untouched') }}
                                </label>
                            </div>
                            <div class="radio">
                                <label>
                                    <input type="radio" value="zero" wire:model="enforce_available_days_action"> {{ __('Zero out (start afresh at 0)') }}
                                </label>
                            </div>
                            <div class="radio">
                                <label>
                                    <input type="radio" value="remove_entitlement" wire:model="enforce_available_days_action"> {{ __('Remove the entitlement added by an earlier enforce (keeps accrued days, e.g. 31.83 - 30 = 1.83)') }}
                                </label>
                            </div>
                            @if ($enforce_available_days_action === 'remove_entitlement')
                                <small class="text-muted">{{ __('Subtracts each leave type\'s entitlement (or the amount entered below) from the balance. Records holding less than that amount are left unchanged.') }}</small>
                            @endif
                        </div>

                        @if (filled($enforce_leave_type_id))
                            <div wire:key="enforce-overrides">
                                <hr>
                                <p class="text-muted" style="margin-bottom:8px;">{{ __('Optional: enter values to use instead of the leave type defaults (e.g. 2.5 accrual for drivers). Leave blank to use the default.') }}</p>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="enforce_accrual_rate_value">{{ __('Accrual Rate') }}</label>
                                            <input type="number" step="0.01" min="0" id="enforce_accrual_rate_value" class="form-control" wire:model.defer="enforce_accrual_rate_value" placeholder="{{ __('Default') }}">
                                            @error('enforce_accrual_rate_value') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    @if ($enforce_available_days_action === 'remove_entitlement')
                                    <div class="col-md-4" wire:key="enforce-remove-days">
                                        <div class="form-group">
                                            <label for="enforce_leave_days_value">{{ __('Days to Remove') }}</label>
                                            <input type="number" step="0.01" min="0" id="enforce_leave_days_value" class="form-control" wire:model.defer="enforce_leave_days_value" placeholder="{{ __('Entitlement') }}">
                                            @error('enforce_leave_days_value') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="enforce_maximum_leave_days_value">{{ __('Maximum Days') }}</label>
                                            <input type="number" step="0.01" min="0" id="enforce_maximum_leave_days_value" class="form-control" wire:model.defer="enforce_maximum_leave_days_value" placeholder="{{ __('Default') }}">
                                            @error('enforce_maximum_leave_days_value') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                                <i class="fa fa-times"></i> {{ __('Close') }}
                            </button>

                            <button type="button" wire:click="enforceLeaveTypeDefaults()" onclick="return confirm('This will force update the selected field(s) on the chosen employees\' leave records, overwriting any manual adjustments. Continue?')" wire:loading.attr="disabled" wire:target="enforceLeaveTypeDefaults" class="btn btn-default border-danger btn-wide btn-rounded">
                                <i class="fa fa-refresh"></i> {{ __('Enforce Selected') }}
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="leaveDiagnosticsModal" tabindex="-1" role="dialog" aria-labelledby="leaveDiagnosticsModalLabel" data-backdrop-color="blue">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="leaveDiagnosticsModalLabel">
                            <i class="fa fa-stethoscope"></i> {{ __('Leave Setup Check') }}
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </h4>
                    </div>

                    <div class="modal-body">
                        <p>Pick a leave type to list every active employee (suspended and archived excluded) whose leave record for it is missing, or whose accrual rate, leave days or maximum leave days are not set.</p>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="diag_leave_type_id">{{ __('Leave Type') }}<span class="required" style="color: red">*</span></label>
                                    <select id="diag_leave_type_id" class="form-control" wire:model="diag_leave_type_id">
                                        <option value="">{{ __('Select Leave Type') }}</option>
                                        @foreach ($leave_types as $leave_type)
                                            <option value="{{ $leave_type->id }}">{{ $leave_type->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('diag_leave_type_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="diag_staff_type">{{ __('Employees') }}</label>
                                    <select id="diag_staff_type" class="form-control" wire:model="diag_staff_type">
                                        @unless (auth()->user()->hrDriversOnly())
                                        <option value="all">{{ __('All Employees') }}</option>
                                        <option value="admin">{{ __('Admin Employees') }}</option>
                                        @endunless
                                        <option value="drivers">{{ __('Drivers') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="diag_branch_id">{{ __('Branch') }}</label>
                                    <select id="diag_branch_id" class="form-control" wire:model="diag_branch_id">
                                        <option value="">{{ __('All Branches') }}</option>
                                        @foreach ($this->staffFilterOptions['branches'] as $branch_option)
                                            <option value="{{ $branch_option->id }}">{{ $branch_option->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>&nbsp;</label>
                                <div class="checkbox" style="margin-top:0;">
                                    <label><input type="checkbox" wire:model="diag_zero_as_missing"> {{ __('Treat 0 as not set') }}</label>
                                </div>
                            </div>
                        </div>

                        <button type="button" wire:click="runLeaveDiagnostics()" class="btn btn-default border-primary btn-wide btn-rounded">
                            <i class="fa fa-search"></i> {{ __('Run Check') }}
                        </button>

                        @if ($diag_ran)
                            @php $diagnosticResults = $this->diagnosticResults; @endphp
                            <div wire:key="leave-diagnostics-results" style="margin-top:15px;">
                                @if ($diagnosticResults->isEmpty())
                                    <div class="alert alert-success" style="margin-bottom:0;">
                                        <i class="fa fa-check"></i> {{ __('All matching employees have this leave type fully set up.') }}
                                    </div>
                                @else
                                    <p><strong>{{ $diagnosticResults->count() }}</strong> {{ __('employee(s) need attention.') }}</p>
                                    <div style="max-height:400px; overflow-y:auto;">
                                        <table class="table table-striped table-bordered table-sm" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Employee') }}</th>
                                                    <th>{{ __('Emp#') }}</th>
                                                    <th>{{ __('Branch') }}</th>
                                                    <th>{{ __('Not Set') }}</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($diagnosticResults as $row)
                                                    <tr wire:key="leave-diag-{{ $row['employee']->id }}">
                                                        <td>{{ ucfirst($row['employee']->name ?? '') }} {{ ucfirst($row['employee']->surname ?? '') }}</td>
                                                        <td>{{ $row['employee']->employee_number }}</td>
                                                        <td>{{ $row['employee']->branch?->name }}</td>
                                                        <td>
                                                            @if ($row['has_record'])
                                                                @foreach ($row['missing'] as $field)
                                                                    <span class="label label-warning">{{ $field }}</span>
                                                                @endforeach
                                                            @else
                                                                <span class="label label-danger">{{ __('No leave record') }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="#" wire:click.prevent="fixFromDiagnostics({{ $row['employee']->id }})" class="btn btn-xs btn-default border-success"><i class="fa fa-edit color-success"></i> {{ __('Fix') }}</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal">
                            <i class="fa fa-times"></i> {{ __('Close') }}
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
