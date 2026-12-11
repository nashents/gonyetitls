<div>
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
                                <a href="" data-toggle="modal" data-target="#fitnessModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Reminder') }}</a>
                                <a href="#" wire:click="exportRemindersExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click="exportRemindersCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click="exportRemindersPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                            </div>
                        </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search reminders...') }}">
                                </div>
                            </div>
                            @include('partials.dashboard-drilldown')
                            <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead >
                                    <tr>
                                        <th class="th-sm">{{ __('Item') }}
                                        </th>
                                        <th class="th-sm">{{ __('Issued') }}
                                        </th>
                                        <th class="th-sm">{{ __('Expires') }}
                                        </th>
                                        <th><i class="fa fa-bell text-warning"></i> {{ __('1st') }}</th>
                                        <th><i class="fa fa-bell text-warning"></i> {{ __('2nd') }}</th>
                                        <th><i class="fa fa-bell text-warning"></i> {{ __('3rd') }}</th>
                                        <th  style="width: 10%"><i class="fa fa-bell text-danger"></i> {{ __('4th') }}</th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">{{ __('CC') }}
                                        </th>
                                        <th class="th-sm">{{ __('Action') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($reminders as $reminder)
                                  <tr wire:key="{{ '3847c0-48-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($reminder->id ?? '') }}">
                                    <td>
                                        {{$reminder->reminder_item ? $reminder->reminder_item->name : ""}}
                                        @if (isset($reminder->horse))
                                        for {{$reminder->horse->horse_make ? $reminder->horse->horse_make->name : ""}} {{$reminder->horse->horse_make ? $reminder->horse->horse_model->name : ""}} {{$reminder->horse->registration_number}}
                                        @elseif ($reminder->employee)
                                        for {{$reminder->employee->name}} {{$reminder->employee->surname}}
                                        @elseif (isset($reminder->vehicle))
                                        for {{$reminder->vehicle->vehicle_make ? $reminder->vehicle->vehicle_make->name : ""}} {{$reminder->vehicle->vehicle_make ? $reminder->vehicle->vehicle_model->name : ""}} {{$reminder->vehicle->registration_number}}
                                        @elseif (isset($reminder->trailer))
                                        for trailer {{$reminder->trailer->registration_number}}
                                        @elseif ($reminder->customer)
                                        for customer <a href="{{ route('customers.show', $reminder->customer_id) }}">{{$reminder->customer->name}}</a>
                                        @elseif ($reminder->vendor)
                                        for vendor <a href="{{ route('vendors.show', $reminder->vendor_id) }}">{{$reminder->vendor->name}}</a>
                                        @endif
                                        <br>
                                        <small>
                                            <strong>{{ __('CreatedBy:') }} {{$reminder->user?->name}} {{$reminder->user?->surname}}</strong> <br>
                                            <strong>{{ __('CreatedOn:') }} {{$reminder->created_at}}</strong> 
                                        </small>
                                    </td>
                             @php
                                $dtLocalPattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?$/';

                                $fmt = function ($value) use ($dtLocalPattern) {
                                    if (!$value) return null;

                                    // If it's already a Carbon/DateTime instance
                                    if ($value instanceof \DateTimeInterface) {
                                        return \Carbon\Carbon::instance($value)->format('d M Y g:i A');
                                    }

                                    $value = trim((string) $value);

                                    try {
                                        // datetime-local: 2025-07-05T12:40 or 2025-07-05T12:40:00
                                        if (preg_match($dtLocalPattern, $value)) {
                                            $format = (substr_count($value, ':') === 2)
                                                ? 'Y-m-d\TH:i:s'
                                                : 'Y-m-d\TH:i';

                                            return \Carbon\Carbon::createFromFormat($format, $value)->format('d M Y g:i A');
                                        }

                                        // DB datetime or anything else Carbon can understand
                                        return \Carbon\Carbon::parse($value)->format('d M Y g:i A');

                                    } catch (\Throwable $e) {
                                        return $value; // fallback
                                    }
                                };
                            $pattern = '/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?\z/';
                            @endphp                  
                            <td>
                                @if ((preg_match($pattern, $reminder->issued_at)) )
                                    {{ $fmt($reminder->issued_at) }}
                                @else
                                    {{$reminder->issued_at}}
                                @endif
                            </td>
                            <td>
                                @if ((preg_match($pattern, $reminder->expires_at)) )
                                    {{ $fmt($reminder->expires_at) }}
                                @else
                                    {{ $reminder->expires_at }}
                                @endif
                            </td>
                                    <td>{{ $fmt($reminder->first_reminder_at) }}</td>
                                    <td>{{ $fmt($reminder->second_reminder_at) }}</td>
                                    <td>{{ $fmt($reminder->third_reminder_at) }}</td>
                                    <td>{{ $fmt($reminder->fourth_reminder_at) }}</td>
                                    <td>
                                        @if ($reminder->expires_at >= now()->toDateTimeString())
                                        <span class="badge bg-success">{{ __('Valid') }}</span>
                                        @else
                                        <span class="badge bg-danger">{{ __('Expired') }}</span>        
                                        @endif
                                    </td>
                                    <td>
                                        {{ !$reminder->cc ? 'No' : ($reminder->selected_copies_count ? $reminder->selected_copies_count.' picked' : 'All') }}
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{ route('fitnesses.show',$reminder->id) }}" ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                @if($reminder->document_id)<li><a href="#" wire:click="edit({{$reminder->id}})" title="{{ __('Set from a document: update it on the document') }}"><i class="fa fa-lock text-muted"></i> {{ __('Edit on document') }}</a></li>@else<li><a href="#" wire:click="edit({{$reminder->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>@endif
                                                <li><a href="#" data-toggle="modal" data-target="#reminderDeleteModal{{$reminder->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                            </ul>
                                            @include('reminders.delete')
                                        </div>
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="10">
                                        <div style="text-align:center; color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Reminders Found ....') }}
                                        </div>
                                       
                                    </td>
                                  </tr>  
                                    @endforelse
                                </tbody>
                              </table>
                              <nav class="text-center" style="float: right">
                                <ul class="pagination rounded-corners">
                                    @if (isset($reminders))
                                        {{ $reminders->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fitnessModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Reminder') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                <div class="modal-body">
                    <label for="exampleInputEmail13">{{ __('Reminder For ?') }}<span class="required" style="color: red">*</span></label>
                    <div class="mb-10">
                        <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Horse') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Trailer"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Trailer') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Employee"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Employee') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Customer"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Customer') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Vendor"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Vendor') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Other"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Other') }}</label>
                    </div>  
                    
                    @if (isset($type))
                        @if ($type != "Other")
                            <div class="row">
                                <div class="col-md-6">
                                    @if ($type == "Horse")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horse...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="horse_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Horse') }} </option>
                                                @foreach ($horses as $horse)
                                                    <option value="{{$horse->id}}">{{$horse->registration_number}} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('horse_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Vehicle")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search vehicle...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="vehicle_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Vehicle') }} </option>
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->registration_number}} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('vehicle_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Trailer")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchTrailer" placeholder="{{ __('Search trailer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="trailer_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{$trailer->registration_number}} {{$trailer->make}} {{$trailer->model}}</option>
                                                @endforeach
                                            </select>
                                            @error('trailer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Employee")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employee...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="employee_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                                @endforeach
                                            </select>
                                            @error('employee_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Customer")
                                        <div class="form-group">
                                            <label>{{ __('Customers') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchCustomer" placeholder="{{ __('Search customer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="customer_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{$customer->id}}">{{$customer->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('customer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Vendor")
                                        <div class="form-group">
                                            <label>{{ __('Vendors') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchVendor" placeholder="{{ __('Search vendor...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="vendor_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Vendor') }}</option>
                                                @foreach ($vendors as $vendor)
                                                    <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('vendor_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @endif

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                            <option value="">{{ __('Select Reminder') }}</option>
                                        @foreach ($reminder_items as $reminder_item)
                                            <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                        @endforeach
                                        </select>
                                        <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                        @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="form-group">
                                <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                    <option value="">{{ __('Select Reminder') }}</option>
                                    @foreach ($reminder_items as $reminder_item)
                                        <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                    @endforeach
                                </select>
                                <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small>
                                <a href="#" wire:click.prevent="refresh('reminder_items')" style="float: right">
                                    <i class="fa fa-refresh"></i>
                                </a> 
                                @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="number">Issued@<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control"  wire:model.debounce.300ms="issued_at" placeholder="{{ __('Issue Date') }}" required>
                                @error('issued_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="number">Expires@<span class="required" style="color: red">*</span></label>
                                <input type="datetime-local" class="form-control"  wire:model.debounce.300ms="expires_at" placeholder="{{ __('Expiry Date') }}" required>
                                @error('expires_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @include('livewire.fitnesses.partials.copy-list')
                @if (in_array($type, ['Customer', 'Vendor']) && ($type === 'Customer' ? $customer_id : $vendor_id))
                    @include('livewire.fitnesses.partials.notify-contacts', ['recipients' => $contactRecipients, 'partyLabel' => strtolower($type)])
                @endif
   
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
      <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fitnessEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Reminder') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                <div class="modal-body">
                   <label for="exampleInputEmail13">{{ __('Reminder For ?') }}<span class="required" style="color: red">*</span></label>
                    <div class="mb-10">
                        <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Horse') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Trailer"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Trailer') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Employee"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Employee') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Customer"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Customer') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Vendor"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Vendor') }}</label>
                        <input type="radio" wire:model.debounce.300ms="type" value="Other"  class="line-style"  />
                        <label for="one" class="radio-label">{{ __('Other') }}</label>
                    </div>  
                    
                    @if (isset($type))
                        @if ($type != "Other")
                            <div class="row">
                                <div class="col-md-6">
                                    @if ($type == "Horse")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horse...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="horse_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Horse') }} </option>
                                                @foreach ($horses as $horse)
                                                    <option value="{{$horse->id}}">{{$horse->registration_number}} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('horse_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Vehicle")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search vehicle...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="vehicle_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Vehicle') }} </option>
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->registration_number}} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('vehicle_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Trailer")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchTrailer" placeholder="{{ __('Search trailer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="trailer_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{$trailer->registration_number}} {{$trailer->make}} {{$trailer->model}}</option>
                                                @endforeach
                                            </select>
                                            @error('trailer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Employee")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employee...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="employee_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                                @endforeach
                                            </select>
                                            @error('employee_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Customer")
                                        <div class="form-group">
                                            <label>{{ __('Customers') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchCustomer" placeholder="{{ __('Search customer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="customer_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{$customer->id}}">{{$customer->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('customer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @elseif ($type == "Vendor")
                                        <div class="form-group">
                                            <label>{{ __('Vendors') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchVendor" placeholder="{{ __('Search vendor...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="vendor_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Vendor') }}</option>
                                                @foreach ($vendors as $vendor)
                                                    <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('vendor_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                            <option value="">{{ __('Select Reminder') }}</option>
                                        @foreach ($reminder_items as $reminder_item)
                                            <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                        @endforeach
                                        </select>
                                        <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small>
                                         <a href="#" wire:click.prevent="refresh('reminder_items')" style="float: right">
                                            <i class="fa fa-refresh"></i>
                                        </a> 
                                        @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="form-group">
                                <label for="name">{{ __('Reminder Item(s)') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="reminder_item_id" class="form-control" required>
                                    <option value="">{{ __('Select Reminder') }}</option>
                                    @foreach ($reminder_items as $reminder_item)
                                        <option value="{{ $reminder_item->id }}">{{ $reminder_item->name }}</option>
                                    @endforeach
                                </select>
                                <small>  <a href="{{ route('reminder_items.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Reminder Item') }}</a></small> 
                                 <a href="#" wire:click.prevent="refresh('reminder_items')" style="float: right">
                                    <i class="fa fa-refresh"></i>
                                </a>
                                @error('reminder_item_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    @endif
                    <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="number">Issued@<span class="required" style="color: red">*</span></label>
                            <input type="datetime-local" class="form-control"  wire:model.debounce.300ms="issued_at" placeholder="{{ __('Issue Date') }}" required>
                            @error('issued_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="number">Expires@<span class="required" style="color: red">*</span></label>
                            <input type="datetime-local" class="form-control"  wire:model.debounce.300ms="expires_at" placeholder="{{ __('Expiry Date') }}" required>
                            @error('expires_at') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                        </div>
                @include('livewire.fitnesses.partials.copy-list')
                @if (in_array($type, ['Customer', 'Vendor']) && ($type === 'Customer' ? $customer_id : $vendor_id))
                    @include('livewire.fitnesses.partials.notify-contacts', ['recipients' => $contactRecipients, 'partyLabel' => strtolower($type)])
                @endif
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Update') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>



</div>

