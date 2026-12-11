<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                    
                        <div class="panel-body">

                            <form wire:submit.prevent="store()" class="p-20" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Incident Type') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="incident_type" class="form-control"  required>
                                                <option value="">{{ __('Select Incident Type') }}</option>
                                                <option value="LTI (Lost Time Injury)">{{ __('LTI (Lost Time Injury)') }}</option>
                                                <option value="RTA (Road Traffic Accident)">{{ __('RTA (Road Traffic Accident)') }}</option>
                                                <option value="MTC (Medical Treatment Case)">{{ __('MTC (Medical Treatment Case)') }}</option>
                                                <option value="Property Damage/Loss">{{ __('Property Damage/Loss') }}</option>
                                                <option value="Near Miss">{{ __('Near Miss') }}</option>
                                            </select>
                                            @error('incident_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">{{ __('Select Incident Category') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="category" value="Other"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Other Incident') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="category" value="Trip"  class="line-style" required/>   
                                            <label for="one" class="radio-label">{{ __('Trip Incident') }}</label>    
                                        </div>
                                    </div>
                                </div>

                                @if (isset($category) && $category == "Trip")
                                    <input type="checkbox" wire:model.debounce.300ms="create_trip"   class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Add trip details manually') }}</label>
                                    @if ($create_trip == False)
                                        <div class="form-group">
                                           
                                            <label for="exampleInputEmail13">{{ __('Trips') }}</label>
                                            <input type="text" wire:model.debounce.300ms="searchTrip" placeholder="{{ __('Search with trip#, trip ref, horse reg#...') }}" class="form-control">
                                            <select wire:model.debounce.300ms="selectedTrip" class="form-control" size="4" >
                                                <option value="">{{ __('Select Trip') }}</option>
                                                @if (isset($trips))
                                                    @foreach ($trips as $trip)
                                                        <option value="{{ $trip->id }}">
                                                                {{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{ $trip->start_date }}
                                                            @if ($trip->horse)
                                                                | {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                                            @endif
                                                            @if ($trip->driver)
                                                                | {{ $trip->driver->employee ? $trip->driver->employee->name : "" }} {{ $trip->driver->employee ? $trip->driver->employee->surname : "" }}
                                                            @endif
                                                                | {{ $trip->customer ? $trip->customer->name : "" }} | {{ $trip->loading_point ? $trip->loading_point->name : "" }} - {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('selectedTrip') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    @else
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Transporters') }}</label>
                                                    <select wire:model.debounce.300ms="selectedTransporter" class="form-control"  >
                                                        <option value="">{{ __('Select Transporter') }}</option>
                                                        @foreach ($transporters as $transporter)
                                                            <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedTransporter') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                @if ($type == Null)
                                                <div class="mb-10">
                                                    <label for="">{{ __('Select Mode of Transport') }}</label>
                                                    <input type="radio" wire:model.debounce.300ms="type" value="Horse"  class="line-style"  />
                                                    <label for="one" class="radio-label">{{ __('Horse') }}</label>
                                                    <input type="radio" wire:model.debounce.300ms="type" value="Vehicle"  class="line-style" />
                                                    <label for="one" class="radio-label">{{ __('Vehicle') }}</label>
                                                </div>      
                                                @endif
                                                @if ($type == "Horse")
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Horses') }}</label>
                                                    <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search horse...') }}" class="form-control" >
                                                    <select wire:model.debounce.300ms="selectedHorse" class="form-control"  size="4">
                                                        <option value="">{{ __('Select Horse') }} </option>
                                                        @foreach ($horses as $horse)
                                                            <option value="{{$horse->id}}">{{$horse->registration_number}} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedHorse') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                @elseif ($type == "Vehicle")
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Vehicles') }}</label>
                                                    <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search vehicles...') }}" class="form-control" >
                                                    <select wire:model.debounce.300ms="selectedVehicle" class="form-control"  size="4">
                                                        <option value="">{{ __('Select Horse') }} </option>
                                                        @foreach ($vehicles as $vehicle)
                                                            <option value="{{$vehicle->id}}">{{$vehicle->registration_number}} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedVehicle') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                @if ($assigned_to == Null)
                                                <div class="mb-10">
                                                    <label for="">{{ __('Incident By') }}</label>
                                                    <input type="radio" wire:model.debounce.300ms="assigned_to" value="Driver"  class="line-style"  />
                                                    <label for="one" class="radio-label">{{ __('Driver') }}</label>
                                                    <input type="radio" wire:model.debounce.300ms="assigned_to" value="Employee"  class="line-style" />
                                                    <label for="one" class="radio-label">{{ __('Employee') }}</label>
                                                </div>  
                                                @endif
                                                @if ($assigned_to == "Employee")
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Employees') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employee...') }}" class="form-control" >
                                                    <select wire:model.debounce.300ms="employee_id" class="form-control"   size="4" required>
                                                        <option value="">{{ __('Select Employee') }}</option>
                                                        @foreach ($employees as $employee)
                                                            <option value="{{$employee->id}}">{{ucfirst($employee->name)}} {{ucfirst($employee->surname)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('employee_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                @elseif ($assigned_to == "Driver")
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Drivers') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" wire:model.debounce.300ms="searchDriver" placeholder="{{ __('Search driver...') }}" class="form-control" >
                                                    <select wire:model.debounce.300ms="driver_id" class="form-control"   size="4" required>
                                                        <option value="">{{ __('Select Driver') }}</option>
                                                        @foreach ($drivers as $driver)
                                                            <option value="{{$driver->id}}">{{ucfirst($driver->employee ? $driver->employee->name : "")}} {{ucfirst($driver->employee ? $driver->employee->surname : "")}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('driver_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Cargo') }}</label>
                                                    <select wire:model.debounce.300ms="selectedCargo" class="form-control"   >
                                                        <option value="">{{ __('Select Cargo') }}</option>
                                                        @foreach ($cargos as $cargo)
                                                            <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedCargo') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(Tons)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="weight" placeholder="{{ __('Enter Cargo Weight') }}" >
                                                    @error('weight') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Destination') }}</label>
                                                    <select wire:model.debounce.300ms="destination_id" class="form-control"   >
                                                        <option value="">{{ __('Select Destination') }}</option>
                                                        @foreach ($destinations as $destination)
                                                            <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('destination_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                    @if (!is_null($selectedCargo))
                                    @php
                                        $liquid_measurements = App\Models\Measurement::where('cargo_type','Liquid')->get();
                                        $solid_measurements = App\Models\Measurement::where('cargo_type','Solid')->get();
                                    @endphp
                                    <div class="row">
                            
                                        @if ($cargo_type == "Solid")
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="quantity">{{ __('Quantity') }}</label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Cargo Quantity') }}" >
                                                @error('quantity') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                            <select class="form-control" wire:model.debounce.300ms="measurement_id" >
                                                <option value="">{{ __('Select Measurement') }}</option>
                                                    @foreach ($solid_measurements as $measurement)
                                                        <option value="{{ $measurement->id }}">{{ $measurement->name }}</option>
                                                    @endforeach
                                            </select>
                                                @error('measurement_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                            </div>
                                        </div>
                                        @elseif ($cargo_type == "Liquid")
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="quantity">Litreage @ Ambient</label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage" placeholder="Enter Litreage @ Ambient Temperature" >
                                                @error('litreage') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="quantity">Litreage @ 20 Degrees</label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage_at_20" placeholder="Enter Litreage @ 20 Degrees" >
                                                @error('litreage_at_20') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                            <select class="form-control" wire:model.debounce.300ms="measurement_id" >
                                                <option value="">{{ __('Select Measurement') }}</option>
                                                @foreach ($liquid_measurements as $measurement)
                                                <option value="{{ $measurement->id }}">{{ $measurement->name }}</option>
                                            @endforeach
                                            </select>
                                                @error('measurement_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> 
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    @endif

                                    @endif
                                    
                                @endif
                               
                                <div class="row">
                                    <div class="col-md-3">
                                         <div class="form-group">
                                            <label for="exampleInputEmail13">{{ __('Employees') }}</label>
                                            <input type="text" wire:model.debounce.300ms="searchEmployee" placeholder="{{ __('Search employee...') }}" class="form-control" >
                                            <select wire:model.debounce.300ms="employee_id" class="form-control"   size="4">
                                                <option value="">{{ __('Select Employee') }}</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{$employee->id}}">{{ucfirst($employee->name)}} {{ucfirst($employee->surname)}}</option>
                                                @endforeach
                                            </select>
                                            @error('employee_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Location of Incident') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="location" placeholder="{{ __('Enter Incident Location') }}" required>
                                            @error('location') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Date of incident') }}<span class="required" style="color: red">*</span></label>
                                            <input type="datetime-local" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Incident Date') }}" required>
                                            @error('date') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Date of report') }}<span class="required" style="color: red">*</span></label>
                                            <input type="datetime-local" class="form-control" wire:model.debounce.300ms="report_date" placeholder="{{ __('Enter Report Date') }}" required>
                                            @error('report_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 class="underline mt-30">{{ __('Injury or Illness') }}</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Injured Person Fullname') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="name.0" placeholder="{{ __('Enter injured fullname') }}" >
                                                    @error('name.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Taken to') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="taken_to.0" placeholder="{{ __('Enter taken to location') }}" >
                                                    @error('taken_to.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Body Part') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="body_part.0" placeholder="{{ __('Enter body part') }}" >
                                                    @error('body_part.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Days lost') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="days_lost.0" placeholder="{{ __('Enter days lost') }}" >
                                                    @error('days_lost.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Nature of Injury') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="nature_of_injury.0" placeholder="{{ __('Enter nature of injury') }}" >
                                                    @error('nature_of_injury.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Object inflicting harm') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="injury_object.0" placeholder="{{ __('Object, Equipment, Substance inflicting harm') }}" >
                                                    @error('injury_object.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        @foreach ($injuries_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Injured Person Fullname') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="name.{{ $value }}" placeholder="{{ __('Enter injured fullname') }}" >
                                                    @error('name.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Taken to') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="taken_to.{{ $value }}" placeholder="{{ __('Enter taken to location') }}" >
                                                    @error('taken_to.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Body Part') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="body_part.{{ $value }}" placeholder="{{ __('Enter body part') }}" >
                                                    @error('body_part.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Days lost') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="days_lost.{{ $value }}" placeholder="{{ __('Enter days lost') }}" >
                                                    @error('days_lost.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Nature of Injury') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="nature_of_injury.{{ $value }}" placeholder="{{ __('Enter nature of injury') }}" >
                                                    @error('nature_of_injury.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Object inflicting harm') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="injury_object.{{ $value }}" placeholder="{{ __('Object, Equipment, Substance inflicting harm') }}" >
                                                    @error('injury_object.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="injuriesRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                     @endforeach
                                     <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="injuriesAdd({{$k}})"> <i class="fa fa-plus"></i> {{ __('Injury') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="underline mt-30">{{ __('Property Damage') }}</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Property Damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="damage.0" placeholder="{{ __('Enter property damage') }}" >
                                                    @error('damage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Nature of damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="nature_of_damage.0" placeholder="{{ __('Enter nature of damage') }}" >
                                                    @error('nature_of_damage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Currencies') }}</label>
                                                   <select  class="form-control" wire:model.debounce.300ms="damage_currency_id.0">
                                                        <option value="">{{ __('Select Currency') }}</option>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                        @endforeach
                                                   </select>
                                                    @error('damage_currency_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Estimated Cost') }}</label>
                                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="estimated_cost.0" placeholder="{{ __('Enter estimated cost') }}" >
                                                    @error('estimated_cost.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Actual Cost') }}</label>
                                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="actual_cost.0" placeholder="{{ __('Enter actual') }}" >
                                                    @error('actual_cost.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Object, Equipment, Substance inflicting damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="damage_object.0" placeholder="{{ __('Enter Object, Equipment, Substance inflicting damage') }}" >
                                                    @error('damage_object.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                          
                                        </div>
                                        @foreach ($damages_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Property Damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="damage.{{ $value }}" placeholder="{{ __('Enter property damage') }}" >
                                                    @error('damage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Nature of damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="nature_of_damage.{{ $value }}" placeholder="{{ __('Enter nature of damage') }}" >
                                                    @error('nature_of_damage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Currencies') }}</label>
                                                   <select  class="form-control" wire:model.debounce.300ms="damage_currency_id.{{ $value }}">
                                                        <option value="">{{ __('Select Currency') }}</option>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                        @endforeach
                                                   </select>
                                                    @error('damage_currency_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Estimated Cost') }}</label>
                                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="estimated_cost.{{ $value }}" placeholder="{{ __('Enter estimated cost') }}" >
                                                    @error('estimated_cost.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Actual Cost') }}</label>
                                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="actual_cost.{{ $value }}" placeholder="{{ __('Enter actual') }}" >
                                                    @error('actual_cost.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Object, Equipment, Substance inflicting damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="damage_object.{{ $value }}" placeholder="{{ __('Enter Object, Equipment, Substance inflicting damage') }}" >
                                                    @error('damage_object.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="damagesRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="damagesAdd({{$d}})"> <i class="fa fa-plus"></i> {{ __('Damage') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="underline mt-30">{{ __('Other Incidents') }}</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Incident Type') }}</label>
                                                    <select wire:model.debounce.300ms="other_type.0" class="form-control"  >
                                                        <option value="">{{ __('Select Incident Type') }}</option>
                                                        <option value="LTI">{{ __('LTI (Lost Time Injury)') }}</option>
                                                        <option value="RTA">{{ __('RTA (Road Traffic Accident)') }}</option>
                                                        <option value="MTC">{{ __('MTC (Medical Treatment Case)') }}</option>
                                                        <option value="Property Damage">{{ __('Property Damage/Loss') }}</option>
                                                        <option value="Near Miss">{{ __('Near Miss') }}</option>

                                                    </select>
                                                    @error('other_type.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Nature of loss') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="nature_of_loss.0" placeholder="{{ __('Enter Nature of loss') }}" >
                                                    @error('nature_of_loss.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                         
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Currencies') }}</label>
                                                   <select  class="form-control" wire:model.debounce.300ms="other_currency_id.0">
                                                        <option value="">{{ __('Select Currency') }}</option>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                        @endforeach
                                                   </select>
                                                    @error('other_currency_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Cost') }}</label>
                                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="cost.0" placeholder="{{ __('Enter cost') }}" >
                                                    @error('cost.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                   
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Object, Equipment, Substance inflicting damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="other_object.0" placeholder="{{ __('Enter Object, Equipment, Substance inflicting damage') }}" >
                                                    @error('other_object.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                          
                                        </div>
                                        @foreach ($others_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail13">{{ __('Incident Type') }}</label>
                                                    <select wire:model.debounce.300ms="other_type.{{ $value }}" class="form-control"  >
                                                        <option value="">{{ __('Select Incident Type') }}</option>
                                                        <option value="LTI">{{ __('LTI (Lost Time Injury)') }}</option>
                                                        <option value="RTA">{{ __('RTA (Road Traffic Accident)') }}</option>
                                                        <option value="MTC">{{ __('MTC (Medical Treatment Case)') }}</option>
                                                        <option value="Property Damage">{{ __('Property Damage/Loss') }}</option>
                                                        <option value="Near Miss">{{ __('Near Miss') }}</option>
                                                    </select>
                                                    @error('other_type.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Nature of loss') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="nature_of_loss.{{ $value }}" placeholder="{{ __('Enter Nature of loss') }}" >
                                                    @error('nature_of_loss.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                         
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Currencies') }}</label>
                                                   <select  class="form-control" wire:model.debounce.300ms="other_currency_id.{{ $value }}">
                                                        <option value="">{{ __('Select Currency') }}</option>
                                                        @foreach ($currencies as $currency)
                                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                        @endforeach
                                                   </select>
                                                    @error('other_currency_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Cost') }}</label>
                                                    <input type="number" min="0" step="any" class="form-control" wire:model.debounce.300ms="cost.{{ $value }}" placeholder="{{ __('Enter cost') }}" >
                                                    @error('cost.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                   
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Object, Equipment, Substance inflicting damage') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="other_object.0" placeholder="{{ __('Enter Object, Equipment, Substance inflicting damage') }}" >
                                                    @error('other_object.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="othersRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="othersAdd({{$p}})"> <i class="fa fa-plus"></i> {{ __('Other') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                 
                                   
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Occupation') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="occupation" placeholder="{{ __('Enter Occupation') }}" required>
                                            @error('occupation') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Experience') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="experience" placeholder="{{ __('Enter Experience') }}" required>
                                            @error('experience') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('Person Controlling Activity at Occurrence') }}<span class="required" style="color: red">*</span></label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="controling_activity" placeholder="{{ __('Enter Person Controlling Activity at Occurrence') }}" required>
                                            @error('controling_activity') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Media Coverage') }}<span class="required" style="color: red">*</span></label>
                                            <input type="radio" wire:model.debounce.300ms="media_coverage" value="Yes"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Yes') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="media_coverage" value="No"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('No') }}</label>
                                            @error('media_coverage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-10">
                                            <label for="">{{ __('Loss Potential') }}<span class="required" style="color: red">*</span></label>
                                            <input type="radio" wire:model.debounce.300ms="loss_potential" value="Major"  class="line-style" required />
                                            <label for="one" class="radio-label">{{ __('Major') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="loss_potential" value="Serious"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Serious') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="loss_potential" value="Minor"  class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Minor') }}</label>
                                        </div>     
                                    </div>
                                    <div class="col-md-5">
                                        <div class="mb-10">
                                            <label for="">{{ __('Probability of Occurrence') }}<span class="required" style="color: red">*</span></label>
                                            <input type="radio" wire:model.debounce.300ms="occurance" value="Frequent"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Frequent') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="occurance" value="Occassional"  class="line-style"  required/>
                                            <label for="one" class="radio-label">{{ __('Occassional') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="occurance" value="Seldom"  class="line-style" required/>
                                            <label for="one" class="radio-label">{{ __('Seldom') }}</label>
                                        </div>     
                                    </div>
                                   
                                </div>
                                <div class="form-group">
                                    <label for="number">{{ __('Incident Description') }}<span class="required" style="color: red">*</span></label>
                                   <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="3" placeholder="Describe How the Event Occurred" required></textarea>
                                    @error('description') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                <div class="row">
                                  
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('Immediate Causes') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="immediate_cause_id.0">
                                                <option value="">{{ __('Select Immediate Cause') }}</option>
                                                    @foreach ($losses as $loss)
                                                        <option value="{{$loss->id}}">{{$loss->name}}</option>
                                                    @endforeach
                                            </select>
                                             <small>  <a href="{{ route('losses.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loss Cause') }}</a></small> <a href="#" wire:click.prevent="refresh('losses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('immediate_cause_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @foreach ($immediate_causes_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Immediate Causes') }}</label>
                                                    <select class="form-control" wire:model.debounce.300ms="immediate_cause_id.{{$value}}">
                                                        <option value="">{{ __('Select Immediate Cause') }}</option>
                                                            @foreach ($losses as $loss)
                                                                <option value="{{$loss->id}}">{{$loss->name}}</option>
                                                            @endforeach
                                                    </select>
                                                     <small>  <a href="{{ route('losses.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loss Cause') }}</a></small> <a href="#" wire:click.prevent="refresh('losses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    @error('immediate_cause_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="immediateRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="immediateAdd({{$r}})"> <i class="fa fa-plus"></i> {{ __('Immediate Cause') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('Basic Causes') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="basic_cause_id.0">
                                                <option value="">{{ __('Select Basic Cause') }}</option>
                                                    @foreach ($losses as $loss)
                                                        <option value="{{$loss->id}}">{{$loss->name}}</option>
                                                    @endforeach
                                            </select>
                                             <small>  <a href="{{ route('losses.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loss Cause') }}</a></small> <a href="#" wire:click.prevent="refresh('losses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('basic_cause_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @foreach ($basic_causes_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <label for="number">{{ __('Basic Causes') }}</label>
                                                    <select class="form-control" wire:model.debounce.300ms="basic_cause_id.{{$value}}">
                                                        <option value="">{{ __('Select Basic Cause') }}</option>
                                                            @foreach ($losses as $loss)
                                                                <option value="{{$loss->id}}">{{$loss->name}}</option>
                                                            @endforeach
                                                    </select>
                                                     <small>  <a href="{{ route('losses.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loss Cause') }}</a></small> <a href="#" wire:click.prevent="refresh('losses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    @error('basic_cause_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="basicRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="basicAdd({{$z}})"> <i class="fa fa-plus"></i> {{ __('Basic Cause') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="number">{{ __('Corrective Actions') }}<span class="required" style="color: red">*</span></label>
                                           <textarea class="form-control" wire:model.debounce.300ms="corrections" cols="30" rows="3" placeholder="What has and/or Should be Done to Control the Causes Listed?" required></textarea>
                                            @error('corrections') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Where to lodge police report') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="report" placeholder="{{ __('Enter Where to lodge police report') }}" >
                                            @error('report') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="number">{{ __('Authorities Onsite?') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="authorities" value="Yes"  class="line-style"  />
                                            <label for="one" class="radio-label">{{ __('Yes') }}</label>
                                            <input type="radio" wire:model.debounce.300ms="authorities" value="No"  class="line-style"  />
                                            <label for="one" class="radio-label">{{ __('No') }}</label>
                                            @error('authorities') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                              
                               
                                <div class="row">
                                    <div class="col-md-8">
                                        <label for="name">{{ __('Authorities Contact Details') }}</label>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Name') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="contact_name.0" placeholder="{{ __('Enter Name') }}"  />
                                                    @error('contact_name.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Surname') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="contact_surname.0" placeholder="{{ __('Enter Surname') }}"  />
                                                    @error('contact_surname.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email">Email</label>
                                                    <input type="email" class="form-control" wire:model.debounce.300ms="contact_email.0" placeholder="{{ __('Enter Email') }}" />
                                                    @error('contact_email.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="phonenumber">{{ __('Phonenumber') }}</label>
                                                    <input type="number" class="form-control" wire:model.debounce.300ms="contact_phonenumber.0" placeholder="{{ __('Enter Mobile Number') }}" />
                                                    @error('contact_phonenumber.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="department">{{ __('Department') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="department.0" placeholder="{{ __('Enter Department') }}" />
                                                    @error('department.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        </div>
                                        @foreach ($contacts_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Name') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="contact_name.{{ $value }}" placeholder="{{ __('Enter Name') }}"  />
                                                    @error('contact_name.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Surname') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="contact_surname.{{ $value }}" placeholder="{{ __('Enter Surname') }}" />
                                                    @error('contact_surname.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email">Email</label>
                                                    <input type="email" class="form-control" wire:model.debounce.300ms="contact_email.{{ $value }}" placeholder="{{ __('Enter Email') }}"/>
                                                    @error('contact_email.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="phonenumber">{{ __('Phonenumber') }}</label>
                                                    <input type="number" class="form-control" wire:model.debounce.300ms="contact_phonenumber.{{ $value }}" placeholder="{{ __('Enter Mobile Number') }}"  />
                                                    @error('contact_phonenumber.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="department">{{ __('Department') }}</label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="department.{{ $value }}" placeholder="{{ __('Enter Department') }}"  />
                                                    @error('department.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="contactsRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="contactsAdd({{$o}})"> <i class="fa fa-plus"></i> {{ __('Contact') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                      
                                            <div class="form-group">
                                                <label for="name">{{ __('Followup Date') }}</label>
                                                <input type="date" class="form-control" wire:model.debounce.300ms="followup_date.0" placeholder="{{ __('Enter Date') }}"  />
                                                @error('followup_date.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        
                                       
                                        @foreach ($dates_inputs as $key => $value)
                                        <div class="row">
                                            <div class="col-md-9">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Next Followup') }}</label>
                                                    <input type="date" class="form-control" wire:model.debounce.300ms="followup_date.{{ $value }}" placeholder="{{ __('Enter Date') }}"  />
                                                    @error('followup_date.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1" style="margin-left: -20px">
                                                <div class="form-group">
                                                    <label for=""></label>
                                                    <button class="btn btn-danger btn-rounded btn-sm" style="margin-top:23px"  wire:click.prevent="datesRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="datesAdd({{$g}})"> <i class="fa fa-plus"></i> {{ __('Date') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                   
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="btn-group pull-right mt-10" >
                                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                            <button type="submit" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>{{ __('Save') }}</button>
                                        </div>
                                    </div>
                                    </div>
                            </form>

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
