<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                    
                        <div class="panel-body">

                            <form wire:submit.prevent="store()" class="p-20" enctype="multipart/form-data">
                                <h5 class="underline mt-30 mb-30">{{ __('Create Workshop Booking') }}</h5>
                                @if ($incident_report)
                                    <div class="alert alert-warning">
                                        <i class="fa fa-wrench"></i> {{ __('Booking in') }} {{ strtolower($incident_report->category) }} report <strong>{{ $incident_report->breakdown_number }}</strong>
                                        {{ __('reported by') }} {{ $incident_report->reporter_label }}
                                        @if ($incident_report->date) on {{ \Carbon\Carbon::parse($incident_report->date)->format('d M Y H:i') }} @endif
                                        @if ($incident_report->location) at {{ $incident_report->location }} @endif.
                                        Saving this booking links it to the report and marks it as Booked In.
                                        @php $reportFiles = $incident_report->attachments()->count(); @endphp
                                        @if ($reportFiles)
                                            <br><a href="#" wire:click.prevent="$emit('openReportAttachments', {{ $incident_report->id }})" style="color: blue; text-decoration: underline;"><i class="fa fa-camera"></i> {{ __('View') }} {{ $reportFiles }} photo(s) / file(s) on the report</a>
                                        @endif
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-{{ $transaction_type == 'income' ? '4' : '6' }}">
                                        <label for="exampleInputEmail13">{{ __('Transaction Type') }}<span class="required" style="color: red">*</span></label>
                                        <div class="mb-10">
                                            <input type="radio" wire:model.debounce.300ms="transaction_type" value="expense"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Expense/Internal Job') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="transaction_type" value="income"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Income/External Job') }}</label>
                                        </div>
                                    </div>
                                    @if ($transaction_type == "income")
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Customer') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchCustomer" placeholder="{{ __('Search customer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="customer_id" class="form-control" required size="4">
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{$customer->id}}">{{$customer->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('customer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small> <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-md-{{ $transaction_type == 'income' ? '4' : '6' }}">
                                        <label for="exampleInputEmail13">{{ __('Booking For') }}<span class="required" style="color: red">*</span></label>
                                        <div class="mb-10">
                                            <input type="radio" wire:model.debounce.300ms="type" value="Asset"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Asset') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="type" value="Trailer"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Trailer') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        @if ($type == "Horse")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Horses') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horse...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="selectedHorse" class="form-control" required size="4">
                                                <option value="">{{ __('Select Horse') }} </option>
                                                @foreach ($horses as $horse)
                                                    <option value="{{$horse->id}}">{{$horse->identifier_label}} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedHorse') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @elseif ($type == "Asset")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Assets') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchAsset" placeholder="{{ __('Search vehicle...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="selectedAsset" class="form-control" required size="4">
                                                <option value="">{{ __('Select Asset') }}</option>
                                                @foreach ($assets as $asset)
                                                    <option value="{{$asset->id}}">{{$asset->brand ? $asset->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}} {{$asset->serial_number ? "SN:".$asset->serial_number : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedAsset') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @elseif ($type == "Vehicle")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Vehicles') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search vehicle...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="selectedVehicle" class="form-control" required size="4">
                                                <option value="">{{ __('Select Vehicle') }}</option>
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}">{{$vehicle->identifier_label}} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedVehicle') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @elseif ($type == "Trailer")
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Trailers') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchTrailer" placeholder="{{ __('Search trailer...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="selectedTrailer" class="form-control" required size="4">
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{$trailer->identifier_label}} {{$trailer->make}} {{$trailer->model}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedTrailer') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="number">{{ __('Mileage') }}<span class="required" style="color: red">*</span></label>
                                            @if ($mileage_is_live_from_cartrack)
                                                <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                            @endif
                                            @if ($mileage_is_live_from_fantracker)
                                                <span class="badge badge-success" title="{{ __('Pulled live from FanTracker') }}">{{ __('Live from FanTracker') }}</span>
                                            @endif
                                            @if ($mileage_is_live_from_pinpoint)
                                                <span class="badge badge-success" title="{{ __('Pulled live from Pinpoint') }}">{{ __('Live from Pinpoint') }}</span>
                                            @endif
                                            @if ($mileage_is_live_from_ezytrack)
                                                <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                            @endif
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="mileage" {{$type == "Asset" ? "disabled" : ""}} placeholder="{{ __('Enter Mileage') }}" required>
                                            @error('mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="number">{{ __('Hours') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="hours" {{$type == "Asset" ? "disabled" : ""}} placeholder="{{ __('Enter Engine Hours') }}">
                                            @error('hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Job Types') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="service_type_id" class="form-control" required>
                                           <option value="">{{ __('Select Job Type') }}</option>
                                         @foreach ($service_types as $service_type)
                                            <option value="{{$service_type->id}}">{{$service_type->name}}{{ ($checklistCounts[$service_type->id] ?? 0) ? '' : ' (no checklist)' }}</option>
                                         @endforeach
                                       </select>
                                            @error('service_type_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            @php
                                                $selectedJobType = $service_type_id ? $service_types->firstWhere('id', $service_type_id) : null;
                                            @endphp
                                            @if ($selectedJobType)
                                                @if ($checklistCounts[$selectedJobType->id] ?? 0)
                                                    <small class="d-block" style="color: green">
                                                        <i class="fa fa-check-square-o"></i> {{ __('Checklist has') }} {{ $checklistCounts[$selectedJobType->id] }} item(s).
                                                        <a href="{{ route('service_types.show', $selectedJobType->id) }}" target="_blank" style="color: blue; text-decoration: underline;">{{ __('View / update checklist') }}</a>
                                                    </small>
                                                @else
                                                    <small class="d-block text-danger">
                                                        <i class="fa fa-exclamation-triangle"></i> {{ __('No checklist attached to this job type.') }}
                                                        <a href="{{ route('service_types.show', $selectedJobType->id) }}" target="_blank" style="color: blue; text-decoration: underline;">{{ __('Add checklist items') }}</a>{{ __(', then click refresh.') }}
                                                    </small>
                                                @endif
                                            @endif
                                            <small><a href="{{ route('service_types.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Job Type') }}</a></small> <a href="#" wire:click.prevent="refresh('service_types')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                </div>
                                @if ($existing_bookings?->isNotEmpty())
                                    <div class="form-group">
                                            <label for="">{{ __('There are still open bookings for') }} 
                                                @if ($type == "Asset")
                                                    Asset: {{$selected_equipment->product ? $selected_equipment->product->name : ""}}
                                                @elseif($type == "Horse")
                                                    Horse: {{ $selected_equipment->identifier_label }}
                                                @elseif($type == "Vehicle")
                                                    Vehicle: {{ $selected_equipment->identifier_label }}
                                                @elseif($type == "Trailer")
                                                    Trailer: {{ $selected_equipment->identifier_label }}
                                                @endif
                                            </label>
                                            @foreach ($existing_bookings as $booking)
                                                <small>
                                                    <a href="{{route('bookings.show',$booking->id)}}" target="_blank" style="color: blue"><strong>{{ __('Booking#:') }}</strong> {{$booking->booking_number}}  {{$booking->ticket ? "Ticket#: ".$booking->ticket->ticket_number : ""}} <strong>{{ __('Job:') }} </strong>{{$booking->service_type ? $booking->service_type->name : ""}} <strong>{{ __('Date:') }}</strong> {{$booking->in_date}} <strong>{{ __('Reason:') }} </strong> {{$booking->description}}</a>@if(!$loop->last), @endif <br>
                                                </small>
                                            @endforeach
                                        </div>   
                                @endif
                                    <label for="exampleInputEmail13">{{ __('Assigned To') }}<span class="required" style="color: red">*</span></label>
                                    <div class="mb-10">
                                        <input type="radio" wire:model.debounce.300ms="assigned_to" value="Mechanic"  class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Mechanic') }}</label>
                                        <input type="radio" wire:model.debounce.300ms="assigned_to" value="Vendor"  class="line-style"  />
                                        <label for="one" class="radio-label">{{ __('Vendor') }}</label>
                                    </div>    
                                 <div class="row">

                                    <div class="col-md-6">
                                            @if ($assigned_to == "Mechanic")
                                                <div class="form-group">
                                                     <label for="stops">{{ __('AssignedTo') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="mechanic_id.0" required size="4">
                                                      <option value="">{{ __('Select Mechanic') }} </option>
                                                        @foreach ($mechanics as $mechanic)
                                                            <option value="{{$mechanic->id}}"
                                                                @if(in_array($mechanic->id, $mechanic_id ?? []) && ($mechanic_id[0] ?? null) != $mechanic->id) 
                                                                    disabled 
                                                                @endif
                                                                >{{$mechanic->name}} {{$mechanic->surname}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('mechanic_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>     
                                                @foreach ($inputs as $key => $value)
                                                <div class="row">
                                                    <div class="col-md-10">
                                                        <div class="form-group">
                                                            <label for="stops">{{ __('AssignedTo') }}<span class="required" style="color: red">*</span></label>
                                                                <select class="form-control" wire:model.debounce.300ms="mechanic_id.{{ $value }}" required size="4">
                                                                  <option value="" disabled>{{ __('Select Mechanic') }} </option>
                                                                    @foreach ($mechanics as $mechanic)
                                                                        <option value="{{$mechanic->id}}"
                                                                        @if(in_array($mechanic->id, $mechanic_id ?? []) && ($mechanic_id[$value] ?? null) != $mechanic->id) 
                                                                            disabled 
                                                                        @endif
                                                                            >{{$mechanic->name}} {{$mechanic->surname}}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('mechanic_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div> 
                                                    </div>
                                                   
                                                    <div class="col-md-1" style="padding-top:60px;">
                                                        <div class="form-group" >
                                                            <label for=""></label>
                                                            <button class="btn btn-danger btn-rounded btn-xs"   wire:click.prevent="remove({{$key}})" > <i class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                @endforeach
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Mechanic') }}</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="form-group">
                                                    <label for="stops">{{ __('Vendor(s)') }}</label>
                                                    <input type="text" wire:model.debounce.300ms="searchVendor" placeholder="{{ __('Search vendor...') }}" class="form-control" >
                                                        <select class="form-control" wire:model.debounce.300ms="vendor_id"  size="4">
                                                          <option value="">{{ __('Select Vendor') }} </option>
                                                            @foreach ($vendors as $vendor)
                                                                <option value="{{$vendor->id}}">{{$vendor->name}} {{$vendor->surname}}</option>
                                                            @endforeach
                                                        </select>
                                                        <small>  <a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small> 
                                                        @error('vendor_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div> 
                                            @endif
                                      
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('RequestedBy') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employee...') }}" class="form-control" >
                                       <select wire:model.debounce.300ms="employee_id" class="form-control"  required size="4">
                                           <option value="">{{ __('Select Employee') }}</option>
                                           @foreach ($employees as $employee)
                                               <option value="{{$employee->id}}">{{ucfirst($employee->name)}} {{ucfirst($employee->surname)}}</option>
                                           @endforeach
                                       </select>
                                            @error('employee_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->
                                </div>
                                <div class="form-group">
                                    <label for="stops">{{ __('Incident/Defect Report') }} <small class="text-muted">(open reports on the selected unit; booking one marks it Booked In)</small></label>
                                        <select class="form-control" wire:model.debounce.300ms="breakdown_id"  size="4">
                                            <option value="">{{ __('No report') }}</option>
                                            @foreach ($breakdowns as $breakdown)
                                                <option value="{{$breakdown->id}}">{{ $breakdown->breakdown_number }} | {{ $breakdown->category }} | {{$breakdown->location}} {{$breakdown->date}}
                                                    @if ($breakdown->horse)
                                                        {{ $breakdown->horse->identifier_label }}                                                        
                                                    @elseif($breakdown->vehicle)    
                                                        {{ $breakdown->vehicle->identifier_label }}                                                        
                                                    @elseif($breakdown->trailer)
                                                        {{ $breakdown->trailer->identifier_label }}                                                        
                                                    @endif
                                                    {{$breakdown->description}}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('breakdown_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div> 

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('In Date') }}<span class="required" style="color: red">*</span></label>
                                            <input type="date" class="form-control" wire:model.debounce.300ms="in_date" placeholder="{{ __('Enter In Date') }}" required>
                                            @error('in_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('In Time') }}<span class="required" style="color: red">*</span></label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="in_time" placeholder="{{ __('Enter In Time') }}" required>
                                            @error('in_time') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('Estimated Out Date') }}<span class="required" style="color: red">*</span></label>
                                            <input type="date" class="form-control" wire:model.debounce.300ms="estimated_out_date" placeholder="{{ __('Enter Estimated Finish Date') }}" required>
                                            @error('estimated_out_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('Estimated Out Time') }}<span class="required" style="color: red">*</span></label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="estimated_out_time" placeholder="{{ __('Enter Estimated Finish Time') }}" required>
                                            @error('estimated_out_time') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="number">{{ __('Work Stations') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="station_id">
                                                 <option value="">{{ __('Select Work Station') }}</option>
                                                 @foreach ($stations as $station)
                                                     <option value="{{$station->id}}">{{$station->name}}</option>
                                                 @endforeach
                                            </select>
                                            @error('station_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small><a href="{{ route('stations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Work Station') }}</a></small> <a href="#" wire:click.prevent="refresh('stations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-10">
                                            <label for=""></label>
                                            <input type="checkbox" wire:model.debounce.300ms="is_safety_incident" class="line-style" />
                                            <label for="one" class="radio-label">{{ __('Safety Incident?') }}</label>
                                            @error('is_safety_incident') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <br>
                                            <small>{{ __('Check if this vehicle had a mechanical failure') }} <strong>{{ __('on the road') }}</strong> {{ __('that caused or nearly caused an accident, injury, or danger to the driver or public.') }}</small>
                                        </div>
                                    </div>
                                  
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Problem Categories') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" wire:model.debounce.300ms="searchProblem" placeholder="{{ __('Search problem category...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="problem_category_id" class="form-control"  required size="4">
                                                <option value="">{{ __('Select Problem Category') }}</option>
                                                @foreach ($problem_categories as $category)
                                                    <option value="{{$category->id}}">{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('problem_category_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="description">{{ __('Reason/Problem') }}<span class="required"  style="color: red">*</span></label>
                                            <textarea wire:model.debounce.300ms="description" id="" cols="30" class="form-control" rows="5" placeholder="Enter reason for booking" required></textarea>
                                            @error('description') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                </div>
                              
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="btn-group pull-right mt-10" >
                                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                            <button type="submit" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>{{ __('Save') }}</button>
                                        </div>
                                    </div>
                                    </div>
                            </form>
                            @livewire('breakdowns.attachments', key('report-attachments-popup'))

                            <!-- /.col-md-12 -->
                        </div>
                    </div>
                </div>
                <!-- /.col-md-6 -->


            </div>

        </div>
        <!-- /.container-fluid -->
    </section>

@section('extra-js')
<script>

    //define the variable globally
    var selectStr = "";

    function searchSelect(field) {

    key = window.event.keyCode;

    //Only allow the space and upper/lower case letters
    if ( key==32 || (key>=65 && key<=90) || (key>=97 && key<=122) ) {
        letter = String.fromCharCode(key);
        selectStr += letter;
    }

    for (i=0; i<field.options.length; i++) {
        if (field.options[i].text.substr(0,selectStr.length).toLowerCase() == selectStr.toLowerCase()) {
            field.selectedIndex = i;
            break;
        }
    }
    }

    </script>
@endsection
</div>
