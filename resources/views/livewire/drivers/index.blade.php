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
                                <div class="panel-title" style="float: right">
                                   
                                </div>
                                <div class="panel-title">
                                    {{-- Master data is pull-only when Sage is active — hide create/import. --}}
                                    @unless ($this->sageEnabled)
                                    <a href="{{route('drivers.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Driver') }}</a>
                                    <a href="" data-toggle="modal" data-target="#importModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                    @endunless
                                    <a href="#" wire:click="exportDriversExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                    <a href="#" wire:click="exportDriversCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                    <a href="#" wire:click="exportDriversPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                    @if ($this->sageEnabled)
                                    <button wire:click="bulkSyncToSage" wire:loading.attr="disabled" class="btn btn-default border-success btn-rounded btn-wide"><i class="fa fa-cloud-upload"></i>{{ __('Sync selected to Sage') }}</button>
                                    <button wire:click="pullFromSage" wire:loading.attr="disabled" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-cloud-download"></i>{{ __('Pull from Sage') }}</button>
                                    @endif
                                </div>

                            </div>
                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                                @include('includes.staff-filters')
                                 <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search drivers...') }}">
                                    </div>
                                </div>
                            @include('partials.dashboard-drilldown')
                                <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <th class="th-sm">{{ __('Profile') }}
                                        </th>
                                        <th class="th-sm">{{ __('Transporter') }}
                                        </th>
                                        <th class="th-sm">{{ __('Fullname') }}
                                        </th>
                                        <th class="th-sm">{{ __('Gender') }}
                                        </th>
                                        <th class="th-sm">{{ __('Contact') }}
                                        </th>
                                        <th class="th-sm">{{ __('License#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Class') }}
                                        </th>
                                        <th class="th-sm">{{ __('Experience') }}
                                        </th>
                                            <th class="th-sm">{{ __('Work Details') }}
                                        </th>
                                        <th class="th-sm">{{ __('Availability') }}
                                        </th>
                                        <th class="th-sm">{{ __('Account') }}
                                        </th>
                                        <th class="th-sm">{{ __('Last Login') }}
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>

                                      </tr>
                                    </thead>
                                    @if (isset($drivers))
                                    @php $canShareCredentials = Auth::user()->canShareCredentials(); @endphp
                                    <tbody>
                                        @forelse ($drivers as $driver)
                                        @if (isset($driver->employee))
                                      <tr wire:key="{{ 'b75bc6-75-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($driver->id ?? '') }}">
                                        @php
                                            $user = App\Models\User::find($driver->user_id);
                                            $lastLogin = $user?->last_login_at;
                                            $employee = App\Models\Employee::find($driver->employee_id);
                                            $assignments  = $driver->assignments->where('status', 1);
                                            $whatsappLink = null;

                                            if ($user) {
                                                $message = "🎉 *Congratulations!* Your " . ucfirst($user->category) . " account details are ready.\n\n";
                                                $message .= "*Name:* " . ucfirst($user->name);
                                                if (isset($user->surname)) {
                                                    $message .= " " . ucfirst($user->surname);
                                                }
                                                $message .= "\n*Email:* " . $user->email;
                                                $message .= "\n*Username:* " . $user->username;
                                                $message .= "\n*PIN:* " . $employee?->pin;
                                                $message .= "\n\n🔗 Get started: " . $company->website;
                                                $message .= "\n\n🔴 *Note:* Your PIN is confidential. You may change it anytime from your dashboard under Profile Settings.";

                                                if (!empty($user->phonenumber)) {
                                                    $whatsappNumber = preg_replace('/\D/', '', $user->phonenumber);

                                                    if (str_starts_with($whatsappNumber, '2630')) {
                                                        $whatsappNumber = '263' . substr($whatsappNumber, 4);
                                                    } elseif (str_starts_with($whatsappNumber, '263')) {
                                                        // already correct
                                                    } elseif (str_starts_with($whatsappNumber, '0')) {
                                                        $whatsappNumber = '263' . substr($whatsappNumber, 1);
                                                    } else {
                                                        $whatsappNumber = '263' . $whatsappNumber;
                                                    }

                                                    // Final sanity check - must be at least 12 digits (263 + 9 digits)
                                                    if (strlen($whatsappNumber) >= 12) {
                                                        $whatsappLink = "https://wa.me/" . $whatsappNumber . "?text=" . urlencode($message);
                                                    }
                                                }
                                            }
                                        @endphp
                                        <td class="line-height-35">  
                                          <img src="{{asset('images/uploads/'.($user->profile ?? ''))}}" alt="" class="border-radius-50 img-circle profile-img " style="width: 50px; height:50px">
                                        </td>
                                       
                                        <td>{{ucfirst($driver->transporter ? $driver->transporter->name : "")}}</td>
                                        <td>
                                            @if ($this->sageEnabled)
                                            <input type="checkbox" wire:model="sageSelected" value="{{ $driver->id }}" title="{{ __('Select for Sage bulk sync') }}">
                                            @endif
                                            {{ucfirst($driver->employee ? $driver->employee->name : "")}} {{ucfirst($driver->employee ?$driver->employee->surname : "")}} <br>
                                             <small><strong>{{ __('Emp#:') }} </strong> {{ucfirst($employee->employee_number)}}</small>
                                             @if ($this->sageEnabled)
                                             <br>
                                             @php $sm = $driver->sageMapping; @endphp
                                             <small class="badge bg-{{ $sm ? ($sm->sync_status === 'synced' ? 'success' : ($sm->sync_status === 'failed' ? 'danger' : ($sm->sync_status === 'requires_attention' ? 'warning' : 'secondary'))) : 'secondary' }}"
                                                    title="{{ $sm->last_error ?? '' }}">{{ __('Sage:') }} {{ $sm ? ucwords(str_replace('_',' ', $sm->sync_status)) : 'Not synced' }}</small>
                                             @endif
                                             @if ($employee->custom_ref)
                                                        <br>
                                                        <small>
                                                            <strong>{{ __('CustomRef#:') }} </strong> {{ucfirst($employee->custom_ref)}}
                                                        </small>
                                                    @endif 
                                            @if ($assignments && $assignments->count() > 0)
                                                <br>
                                                @foreach ($assignments as $assignment)
                                                    <small> <strong>{{ __('Assigned To:') }}</strong> {{$assignment->horse ? $assignment->horse->identifier_label : ""}}</small>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>{{ucfirst(strtolower($employee->gender))}}</td>
                                        <td>
                                            <small>
                                                @if ($employee->email)
                                                    <strong><i class="fas fa-envelope"></i></strong> {{$employee->email}} <br>
                                                @endif
                                                @if ($employee->phonenumber)
                                                    <strong><i class="fas fa-phone"></i></strong> {{$employee->phonenumber}}
                                                @endif
                                            </small>
                                        </td>
                                        <td>{{$driver->license_number}}</td>
                                        <td>{{$driver->class}}</td>
                                        <td>{{$driver->experience}}</td>
                                        <td>
                                            @php
                                                $defaultDepartment = $employee->departments->firstWhere('pivot.is_default', true) ?? $employee->departments->first();
                                            @endphp
                                            <strong>{{ __('Department:') }}</strong>
                                            @if ($defaultDepartment)
                                                <span class="label label-success" title="{{ __('Default department') }}">{{ $defaultDepartment->name }}</span>
                                            @endif
                                            @foreach ($employee->departments->where('id', '!=', $defaultDepartment?->id) as $otherDepartment)
                                                <span class="label label-default" title="{{ __('Additional department') }}">{{ $otherDepartment->name }}</span>
                                            @endforeach
                                            <br>
                                            <strong>{{ __('Post:') }} </strong>{{$employee->post}} <br>
                                            @if ($employee->department_head)
                                                <strong>{{ __('HOD:') }} </strong>{{$employee->department_head?->department->name}} <br>
                                            @endif
                                            <strong>{{ __('Branch:') }} </strong>{{$employee->branch ? $employee->branch->name : ""}} <br>
                                            <strong>{{ __('Rank:') }} </strong>
                                            @if ($employee->ranks && $employee->ranks->count()>0)
                                                {{ $employee->ranks?->first()?->name }}
                                            @endif
                                             <br>
                                            <strong>{{ __('Role(s):') }}</strong> 
                                                @if ($employee->user && $employee->user->roles)
                                                    @foreach ($employee->user->roles as $role)
                                                        {{$role->name}} @if (!$loop->last),@endif
                                                    @endforeach
                                                @endif
                                        </td>
                                        <td><span class="badge bg-{{$driver->status == 1 ? "success" : "danger"}}">{{$driver->status == 1 ? "Available" : "Intransit"}}</span>@if($driver->deactivated_at) <span class="badge bg-secondary">{{ __('Deactivated') }}</span>@endif</td>
                                        <td>
                                                @if ($driver->user)
                                                    @if ($driver->user->username)
                                                        <small><strong><i class="fas fa-user"></i> </strong> {{$driver->user->username}}</small>  <br>    
                                                    @endif
                                                    <span class="badge bg-{{$driver->user->active == 1 ? "success" : "danger"}}">{{$driver->user->active == 1 ? "Active" : "Inactive"}}</span> <br>
                                                     <small><strong>{{ __('Created:') }} </strong> {{Carbon\Carbon::parse($user->created_at)->format('d-m-y')}}</small>
                                                    @if ($canShareCredentials && !empty($employee->email) && filter_var($employee->email, FILTER_VALIDATE_EMAIL))
                                                            <br>
                                                            <button type="button"  wire:click.prevent="sendCredentials({{$employee->id}})" class="btn btn-default btn-rounded btn-xs mt-5"><i class="fa fa-send-o"></i>{{$employee->user?->sent_credentials == False ? "Send Credentials" : "Resend Credentials"}}</button>
                                                    @endif
                                                    <br>
                                                    @if ($canShareCredentials && $whatsappLink)
                                                        <a  href="{{ $whatsappLink }}" target="_blank" wire:click="logWhatsappShare({{$employee->id}})" class="btn btn-default btn-rounded btn-xs mt-5">
                                                            {{ __('📲 Send via WhatsApp') }}
                                                        </a>
                                                    @endif
                                                @else
                                                <span class="badge bg-secondary">{{ __('No account') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $lastLogin ? \Carbon\Carbon::parse($lastLogin)->diffForHumans() : 'Never' }}
                                                @if($user && $user->last_login_lat)
                                                    <a href="https://www.google.com/maps?q={{ $user->last_login_lat }},{{ $user->last_login_lng }}"
                                                        target="_blank"
                                                        title="{{ $user->last_login_address }}">
                                                            {{ Str::limit($user->last_login_address, 40) }}
                                                            <small class="text-muted">(±{{ $user->last_login_accuracy }}m)</small>
                                                        </a>
                                                    @else
                                                        {{ $user->last_login_address ?? '-' }}
                                                @endif
                                            </td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('employees.show', $driver->employee->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    @if ($this->sageEnabled)
                                                    @php $ss = optional($driver->sageMapping)->sync_status; @endphp
                                                    @if ($ss === 'synced')
                                                    <li><a href="#" wire:click.prevent="syncToSage({{$driver->id}})" wire:loading.attr="disabled"><i class="fa fa-refresh color-success"></i> {{ __('Re-sync to Sage') }}</a></li>
                                                    @elseif (in_array($ss, ['failed','requires_attention']))
                                                    <li><a href="#" wire:click.prevent="retrySync({{$driver->id}})" wire:loading.attr="disabled"><i class="fa fa-refresh color-warning"></i> {{ __('Retry Sage Sync') }}</a></li>
                                                    @else
                                                    <li><a href="#" wire:click.prevent="syncToSage({{$driver->id}})" wire:loading.attr="disabled"><i class="fa fa-cloud-upload color-primary"></i> {{ __('Sync to Sage') }}</a></li>
                                                    @endif
                                                    @endif
                                                    @unless ($this->sageEnabled)
                                                    <li><a href="{{route('drivers.edit', $driver->id)}}"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    @endunless
                                                    <li><a href="#" wire:click.prevent="changePosition({{$employee->id}})"><i class="fa fa-edit color-success"></i> {{ __('Change Position') }}</a></li>
                                                    @unless ($this->sageEnabled)
                                                    <li><a href="#" data-toggle="modal" data-target="#driverDeleteModal{{$driver->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                    @endunless
                                                    @if (is_null($driver->deactivated_at))
                                                    <li><a href="{{route('drivers.deactivate',$driver->id)}}"  ><i class="fa fa-toggle-on color-danger"></i>{{ __('Deactivate') }}</a></li>
                                                    @else
                                                    <li><a href="{{route('drivers.activate',$driver->id)}}" ><i class="fa fa-toggle-off color-success"></i>{{ __('Activate') }}</a></li>
                                                    @endif
                                                    @if ($driver->user)
                                                    @if ($driver->user->active == 1)
                                                    <li><a href="{{route('employees.deactivate', $driver->employee_id)}}"  ><i class="fa fa-ban color-danger"></i>{{ __('Suspend') }}</a></li>
                                                    @else
                                                    <li><a href="{{route('employees.activate', $driver->employee_id)}}"  ><i class="fa fa-toggle-off color-success"></i>{{ __('Unsuspend') }}</a></li>
                                                    <li><a href="{{route('drivers.archive', $driver->id)}}"  ><i class="fa fa-archive color-primary"></i>{{ __('Archive') }}</a></li>
                                                    @endif
                                                    @endif

                                                </ul>
                                            </div>
                                            @include('drivers.delete')
                                        </td>
                                      </tr>
                                      @endif
                                      @empty
                                    <tr>
                                        <td colspan="13">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Drivers Found ....') }}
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
                                            @if (isset($drivers))
                                                {{ $drivers->links() }} 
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
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="importModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Drivers') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="importDrivers()">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="name">{{ __('Upload Driver(s) Excel File') }}<span class="required" style="color: red">*</span></label>
                                @include('includes.import-template-link', ['url' => route('import_templates.people', 'drivers')])
                                <input type="file" class="form-control" wire:model.debounce.3300ms="importFile" placeholder="{{ __('Upload Employee File') }}" required>
                                @error('importFile') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            <div class="mb-10">
                                <input type="checkbox" wire:model.debounce.300ms="send_creds" class="line-style" />
                                <label for="one" class="radio-label">{{ __('Send credential emails to drivers') }}</label>
                                @error('send_creds') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                                <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                            </div>
                            <!-- /.btn-group -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
          <!-- Modal -->
  <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="changePositionModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Change') }} 
                        @if (isset($selected_employee))
                            {{$selected_employee ? $selected_employee->name : ""}} {{$selected_employee ? $selected_employee->surname."` " : ""}}
                        @endif
                        Position <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div style="padding-left: 20px; padding-right:10px;">
                    <small style="color:green"> PS: if the driver needs access to modules in different departments, add each of those departments below and mark one as the default. Leave, payroll and attendance use the default department only.</small>
                </div>
                
                <form wire:submit.prevent="changeUpdate()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail13">{{ __('Job Titles') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="job_title_id" class="form-control" required>
                                    <option value="" selected > {{ __('Select Job Title') }}</option>
                                    @foreach ($job_titles as $job_title)
                                        <option value="{{$job_title->id}}">{{$job_title->title}}</option>
                                    @endforeach
                                </select>
                                <small><a href="{{ route('job_titles.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Job Title') }}</a></small> <a href="#" wire:click.prevent="refresh('job_titles')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('job_title_id') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">{{ __('Grades') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="grade_id" >
                                    <option value="">{{ __('Select Grade') }}</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->grade_code }} {{ $grade->grade_name }}</option>
                                    @endforeach
                                </select>
                                 <small><a href="{{ route('grades.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Grade') }}</a></small> <a href="#" wire:click.prevent="refresh('grades')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('grade_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                  
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">{{ __('Ranks') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="rank_id" >
                                    <option value="">{{ __('Select Rank') }}</option>
                                    @foreach ($ranks as $rank)
                                        <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                                    @endforeach
                                </select>
                                @error('rank_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">{{ __('Branches') }}</label>
                                <select class="form-control" wire:model.debounce.300ms="branch_id" >
                                    <option value="">{{ __('Select Branch') }}</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"> {{$branch->name }} </option>
                                    @endforeach
                                </select>
                                 <small><a href="{{ route('branches.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Branch') }}</a></small> <a href="#" wire:click.prevent="refresh('branches')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                @error('branch_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @include('livewire.partials.position-departments')
                    <div class="row">
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">{{ __('End Date') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="end_date" placeholder="{{ __('Previous position end date') }}"/>
                                @error('end_date') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">{{ __('Start Date') }}</label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="start_date" placeholder="{{ __('New position start date') }}"/>
                                @error('start_date') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Change Reason') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="change_reason" class="form-control" required>
                                    <option value="">{{ __('Select Option') }}</option>
                                    <option value="Acting">{{ __('Acting') }}</option>
                                    <option value="Appointment">{{ __('Appointment') }}</option>
                                    <option value="Demotion">{{ __('Demotion') }}</option>
                                    <option value="Update">{{ __('Information Update') }}</option>
                                    <option value="Promotion">{{ __('Promotion') }}</option>
                                    <option value="Transfer">{{ __('Transfer') }}</option>
                                </select>
                                @error('change_reason') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Remarks') }}</label>
                                <textarea wire:model.debounce.300ms="remarks" class="form-control" cols="30" rows="3"></textarea>
                                @error('remarks') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>


    </div>
