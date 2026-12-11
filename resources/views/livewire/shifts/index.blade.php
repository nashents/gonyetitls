<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Filter By') }}
                                            </span>
                                            <select wire:model.debounce.300ms="shift_filter" class="form-control" aria-label="..." >
                                                <option value="created_at">{{ __('Shift Created At') }}</option>
                                                <option value="date">{{ __('Shift Date') }}</option>
                                                <option value="shift_start_time">{{ __('Shift Start Time') }}</option>
                                            </select>
                                        </div>

                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('From') }}
                                            </span>
                                            <input type="datetime-local" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                            
                                        </div>
                                     
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('To') }}
                                            </span>
                                            <input type="datetime-local" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                    </div>
                                    @include('partials.auth-status-filter')
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Shift') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_shift_type" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Shift') }}</option>
                                                <option value="Backshift">{{ __('Backshift') }}</option>
                                                <option value="Morning">{{ __('Morning') }}</option>
                                                <option value="Night">{{ __('Night') }}</option>
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Transporters') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_transporter_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Transporter') }}</option>
                                                @foreach ($transporters as $transporter)
                                                        <option value="{{ $transporter->id }}"  >{{ ucfirst($transporter->name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Horses') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_horse_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Horse') }}</option>
                                                @foreach ($horses as $horse)
                                                    <option value="{{ $horse->id }}"  >{{ $horse->identifier_label }}  </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Vehicles') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_vehicle_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Vehicle') }}</option>
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{ $vehicle->id }}"  >{{ $vehicle->identifier_label }}  </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Drivers') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_driver_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Driver') }}</option>
                                                @foreach ($drivers as $driver)
                                                    <option value="{{ $driver->id }}"  >{{ ucfirst($driver->employee ? $driver->employee->name : " employee") }} {{ ucfirst($driver->employee ? $driver->employee->surname : "") }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                </div>
                                <div class="row">
                                     <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('Haulage Type') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_haulage_type" class="form-control  " aria-label="..." >
                                               <option value="">{{ __('Select Option') }}</option>
                                               <option value="long_haul">{{ __('Long Haul') }}</option>
                                               <option value="short_haul">{{ __('Short Haul') }}</option>
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Customers') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_customer_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}" >{{ ucfirst($customer->name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('Cargos') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_cargo_id" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Cargo') }}</option>
                                                @foreach ($cargos as $cargo)
                                                    <option value="{{ $cargo->id }}"  >{{ ucfirst($cargo->name) }}</option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('CreatedBy') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_user_id" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Employee') }}</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}">{{ $user->name }} {{ $user->surname }}</option> 
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('From') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_from_destination" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Option') }}</option>
                                                @foreach ($destinations as $destination)
                                                        <option value="{{ $destination->id }}"  > {{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('To') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_to_destination" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Option') }}</option>
                                                @foreach ($destinations as $destination)
                                                        <option value="{{ $destination->id }}"  > {{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('LPs') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_loading_point_id" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Loading Point') }}</option>
                                                @foreach ($loading_points as $loading_point)
                                                        <option value="{{ $loading_point->id }}"  > {{ $loading_point->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('OPs') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_offloading_point_id" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Offloading Point') }}</option>
                                                @foreach ($offloading_points as $offloading_point)
                                                        <option value="{{ $offloading_point->id }}"  > {{ $offloading_point->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('Teams') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_team_id" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Team') }}</option>
                                                @foreach ($teams as $team)
                                                        <option value="{{ $team->id }}"  > {{ $team->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-md-3">
                                        <div class="input-group ">
                                            <span class="input-group-addon">
                                                {{ __('Work Type') }}
                                            </span>
                                            <select wire:model.debounce.300ms="filter_for" class="form-control  " aria-label="..." >
                                                <option value="">{{ __('Select Work Type') }}</option>
                                                <option value="Trips">{{ __('Trips') }}</option>
                                                <option value="Rehandling">{{ __('Rehandling') }}</option>
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                </div>
                            </div>
                            <div class="panel-title">
                                <a href="" data-toggle="modal" data-target="#shiftModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Shift') }}</a>
                                <a href="#" wire:click.prevent="$emitTo('shifts.bulk-create', 'openBulkShifts')" class="btn btn-default" title="{{ __('Create a shift for several trucks at once') }}"><i class="fa fa-clone"></i>{{ __('Bulk Shifts') }}</a>
                                <a href="#" wire:click.prevent="exportShiftsExcel()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                <a href="#" wire:click.prevent="exportShiftsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                <a href="#" wire:click.prevent="exportShiftsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                <a href="" data-toggle="modal" data-target="#reportsModal" class="btn btn-default"><i class="fa fa-download"></i>{{ __('Other Reports') }}</a>
                                {{-- <div class="btn-group">
                                    <button type="button" class="btn btn-default border-primary btn-rounded dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-download"></i> Production Reports <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li><a href="#" wire:click.prevent="exportShiftsDailyExcel()"><i class="fa fa-file-excel-o"></i> Production Report</a></li>
                                        <li><a href="#" wire:click.prevent="exportMonthlyReport()"><i class="fa fa-file-excel-o"></i> LP Prod Report</a></li>
                                        <li><a href="#" wire:click.prevent="exportDailyShiftActivities()"><i class="fa fa-file-excel-o"></i> Daily Shift Activities Report</a></li>
                                        <li><a href="#" wire:click.prevent="exportMonthlyShiftActivities()"><i class="fa fa-file-excel-o"></i> Monthly Shift Activities Report</a></li>
                                      
                                    </ul>
                                </div> --}}
                            </div>
                        <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-5" style="float: right; padding-right:2px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search Shifts...') }}">
                                </div>
                            </div>
                            @include('partials.dashboard-drilldown')
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th class="th-sm" style="width: 15%;">{{ __('Shift') }}
                                        </th>
                                        <th class="th-sm" style="width: 20%;">
                                            {{ __('Duty') }}
                                        </th>
                                        <th class="th-sm" style="width: 20%;">{{ __('Narration') }}
                                        </th>
                                        <th class="th-sm" style="width: 20%;">{{ __('Work Done') }}
                                        </th>
                                        <th class="th-sm" style="width:10%">
                                            {{ __('Distance(Km)') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Hours(H)') }}
                                        </th>
                                        <th class="th-sm" style="width: 10%;">
                                            {{ __('Fuel(l)') }}
                                        </th>
                                        <th class="th-sm" style="width:12%">
                                            {{ __('F/C Mileage(Km/l)') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('F/C Hours(H/l)') }}
                                        </th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">{{ __('Action') }}
                                        </th>
                                    </tr>
                                </thead>
                                @if (isset($shifts))
                                    <tbody>
                                        @forelse($shifts as $shift)
                                            <tr wire:key="{{ '5dbe11-320-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($shift->id ?? '') }}">
                                                <td>
                                                    <strong>{{ucfirst($shift->type)}}  {{ucfirst($shift->for)}}</strong>
                                                    <br>
                                                    <small><strong>{{ __('CreatedBy:') }} </strong> {{$shift->user ? $shift->user->name : ""}} {{$shift->user ? $shift->user->surname : ""}}</small>
                                                    @if ($shift->team)
                                                    <br>
                                                        <small><strong>{{ __('Team:') }} </strong> {{$shift->team ? $shift->team->name : ""}}</small>
                                                    @endif
                                                    
                                                </td>
                   
                                                <td>
                                                    <strong>{{ __('Date:') }}</strong> {{$shift->date}} <br>
                                                    <strong>{{ __('Start:') }}</strong> {{$shift->shift_start_time}} <br>
                                                    <strong>{{ __('Close:') }}</strong> {{$shift->shift_end_time}} <br>
                                                    <strong>{{ __('Duration:') }}</strong> {{$this->calculatedShiftDuration($shift)}} <br>
                                                  @if ($shift->for === "Rehandling")
                                                    @php
                                                        $firstRehandling = $shift->rehandlings->first();
                                                        $lastRehandling = $shift->rehandlings->last();

                                                        $open = $firstRehandling->open_hours ?? null;
                                                        $close = $lastRehandling->close_hours ?? null;

                                                        $openMissing  = !is_numeric($open);
                                                        $closeMissing = !is_numeric($close);

                                                        $openNegative  = is_numeric($open) && $open < 0;
                                                        $closeNegative = is_numeric($close) && $close < 0;

                                                        $invalidRange  = is_numeric($open) && is_numeric($close) && $close < $open;
                                                    @endphp

                                                    <strong>{{ __('Start Hours:') }}</strong>
                                                    <span class="badge
                                                        {{ $openMissing ? 'bg-secondary' : ($openNegative ? 'bg-danger' : 'bg-success') }}">
                                                        {{ $openMissing ? 'N/A' : $open }}
                                                    </span>

                                                    @if($openNegative)
                                                        <span class="badge bg-danger">{{ __('Negative') }}</span>
                                                    @endif

                                                    <br>

                                                    <strong>{{ __('Close Hours:') }}</strong>
                                                    <span class="badge
                                                        {{ $closeMissing ? 'bg-secondary' : (($closeNegative || $invalidRange) ? 'bg-danger' : 'bg-success') }}">
                                                        {{ $closeMissing ? 'N/A' : $close }}
                                                    </span>

                                                    @if($closeNegative)
                                                        <span class="badge bg-danger">{{ __('Negative') }}</span>
                                                    @endif

                                                    @if($invalidRange)
                                                        <span class="badge bg-warning text-dark">Close &lt; Open</span>
                                                    @endif
                                                @else
                                                    @php
                                                        $open = $shift->open_mileage;
                                                        $close = $shift->close_mileage;

                                                        $openMissing  = !is_numeric($open);
                                                        $closeMissing = !is_numeric($close);

                                                        $openNegative  = is_numeric($open) && $open < 0;
                                                        $closeNegative = is_numeric($close) && $close < 0;

                                                        $invalidRange  = is_numeric($open) && is_numeric($close) && $close < $open;
                                                    @endphp

                                                    <strong>{{ __('Start Mileage:') }}</strong>
                                                    <span class="badge
                                                        {{ $openMissing ? 'bg-secondary' : ($openNegative ? 'bg-danger' : 'bg-success') }}">
                                                        {{ $openMissing ? 'N/A' : $open }}
                                                    </span>

                                                    @if($openNegative)
                                                        <span class="badge bg-danger">{{ __('Negative') }}</span>
                                                    @endif

                                                    <br>

                                                    <strong>{{ __('Close Mileage:') }}</strong>
                                                    <span class="badge
                                                        {{ $closeMissing ? 'bg-secondary' : (($closeNegative || $invalidRange) ? 'bg-danger' : 'bg-success') }}">
                                                        {{ $closeMissing ? 'N/A' : $close }}
                                                    </span>

                                                    @if($closeNegative)
                                                        <span class="badge bg-danger">{{ __('Negative') }}</span>
                                                    @endif

                                                    @if($invalidRange)
                                                        <span class="badge bg-warning text-dark">Close &lt; Open</span>
                                                    @endif
                                                @endif

                                                </td>
                                                <td>
                                                    <strong>{{ __('Customer:') }}</strong> {{$shift->customer ? $shift->customer->name : ""}} <br>
                                                    @if ($shift->driver)
                                                        <strong>{{ __('Driver:') }}</strong>  {{$shift->driver->employee ? $shift->driver->employee->name : ""}} {{$shift->driver->employee ? $shift->driver->employee->surname : ""}} <br>        
                                                    @endif
                                                    @if ($shift->horse)
                                                        <strong>{{ __('Horse:') }}</strong>  {{$shift->horse->identifier_label}} <br>
                                                    @elseif($shift->vehicle)
                                                        <strong>{{ __('Vehicle:') }}</strong> {{$shift->vehicle->identifier_label}}
                                                    @endif
                                                    @if ($shift->loading_points->isNotEmpty() && $shift->loading_points->count()>0)
                                                        <br>
                                                        <strong>{{ __('Loading Points:') }} </strong>
                                                        @foreach ($shift->loading_points as $loading_point)
                                                            {{ $loading_point->name }} @if (!$loop->last), @endif
                                                        @endforeach
                                                    @endif
                                                    @if ($shift->offloading_points->isNotEmpty())
                                                        <br>
                                                        <strong>{{ __('Offloading Points:') }} </strong>
                                                        @foreach ($shift->offloading_points as $offloading_point)
                                                            {{ $offloading_point->name }}@if (!$loop->last), @endif
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($shift->for == "Trips")
                                                        <strong>{{ __('Total Loads:') }}</strong> {{$shift->trips?->count()}} <br>
                                                        <strong>{{ __('Total Weight:') }}</strong> {{$shift->trips?->sum('weight')}} <br>
                                                        <small>
                                                            @if ($shift->trips)
                                                                @foreach ($shift->trips as $trip)
                                                                    {{$trip->trip_number}} {{$trip->cargo?->name}} {{$trip->weight ? $trip->weight."t" : ""}} @if (!$loop->last) <br> @endif
                                                                @endforeach
                                                            @endif
                                                        </small>
                                                    @elseif ($shift->for == "Rehandling")
                                                        <strong>{{ __('Total Works:') }}</strong> {{$shift->rehandlings?->count()}} <br>
                                                        <small>
                                                            @if ($shift->rehandlings)
                                                                @foreach ($shift->rehandlings as $rehandling)
                                                                    {{$rehandling->rehandling_number}} - {{$rehandling->work?->description}}@if ($rehandling->location) @ {{$rehandling->location->name}}@endif @if (!$loop->last) <br> @endif
                                                                @endforeach
                                                            @endif
                                                        </small>
                                                    @endif
                                                </td>

                                                <td>
                                                    <strong>{{ __('Act:') }}</strong> {{$shift->actual_mileage ? $shift->actual_mileage : ""}} 
                                                    @if ($shift->calculated_mileage)
                                                        <br>
                                                    <strong>{{ __('Cal:') }}</strong> {{$shift->calculated_mileage ? $shift->calculated_mileage : ""}}
                                                    @endif
                                                    
                                                        <hr style="margin-top:5px; margin-bottom:5px"> 
                                                    {{$shift->hours ? $shift->hours : ""}}
                                                </td>
                                                <td>
                                                    {{$shift->total_fuel ? $shift->total_fuel : ""}}
                                                </td>
                                                <td>
                                                    {{$shift->fuel_consumption_mileage ? number_format($shift->fuel_consumption_mileage,2) : ""}}
                                                        <hr style="margin-top:5px; margin-bottom:5px"> 
                                                    {{$shift->fuel_consumption_hours ? number_format($shift->fuel_consumption_hours,2) : ""}}
                                                </td>
                                                <td><span class="badge bg-{{$shift->status == 1 ? "warning" : "success"}}">{{$shift->status == 1 ? "Open" : "Closed"}}</span></td>
                                                <td class="w-10 line-height-35 table-dropdown">
                                                    <div class="dropdown">
                                                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-bars"></i>
                                                            <span class="caret"></span>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a href="{{ route('shifts.show', $shift->id) }}"   ><i class="fa fa-eye color-default"></i> {{ __('View') }}</a></li>
                                                            @if ($shift->status == 1)
                                                                <li><a href="#" wire:click="openClose({{$shift->id}})"  ><i class="fa fa-close color-primary"></i> {{ __('Close') }}</a></li>
                                                                <li><a href="#"  wire:click="edit({{$shift->id}})" ><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                                <li><a href="#" data-toggle="modal" data-target="#shiftDeleteModal{{ $shift->id }}" ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                            @endif
                                                        
                                                        </ul>
                                                    </div>
                                                    @include('shifts.delete')
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12">
                                                    <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                        {{ __('No Shifts Found ....') }}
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
                                    @if (isset($shifts))
                                        {{ $shifts->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="shiftsImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Shift(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="importShifts()" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('For') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="for">
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Rehandling">{{ __('Rehandling Work') }}</option>
                                        <option value="Trips">{{ __('Trips') }}</option>
                                    </select>
                                    @error('for') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Upload Shift(s) Excel File') }}</label>
                                    @include('includes.import-template-link', ['template' => 'Shifts Import File.xlsx'])
                                    <input type="file" class="form-control" wire:model.debounce.300ms="importFile"placeholder="{{ __('Upload Shifts File') }}" required>
                                    @error('importFile') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button  type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
            </div>
        </div>
    </div>
   
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="closeShiftModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-close"></i>{{ __('Close Shift') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="closeShift()" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Shift Status') }}<span class="required" style="color: red">*</span></label>
                            <select class="form-control" wire:model.debounce.300ms="status">
                                <option value="">{{ __('Select Option') }}</option>
                                <option value="1">{{ __('Open') }}</option>
                                <option value="0">{{ __('Close') }}</option>
                            </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button  type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="shiftTripsImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Shift Trip(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="importShiftTrips()" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Upload Shift(s) Excel File') }}</label>
                            @include('includes.import-template-link', ['template' => 'Shift Trips Import File.xlsx'])
                            <input type="file" class="form-control" wire:model.debounce.300ms="shift_tripsimportFile"placeholder="{{ __('Upload Shifts File') }}" required>
                            @error('shift_tripsimportFile') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button  type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="shiftModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-80" role="document">
        <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Shift') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Teams') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="team_id" disabled required>
                                        <option value="">{{ __('Select Team') }}</option>
                                        @foreach ($teams as $team)
                                            <option value="{{$team->id}}">{{$team->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('team_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="type" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Backshift">{{ __('Backshift') }}</option>
                                        <option value="Morning">{{ __('Morning') }}</option>
                                        <option value="Night">{{ __('Night') }}</option>
                                    </select>
                                    @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('For') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="for" required>
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Rehandling">{{ __('Rehandling Work') }}</option>
                                        <option value="Trips">{{ __('Trips') }}</option>
                                    </select>
                                    @error('for') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Customers') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="customer_id" required>
                                        <option value="">{{ __('Select Customer') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail13"><a href="{{ route('transporters.index') }}" target="_blank" style="color: blue">{{ __('Transporter(s)') }}<span class="required" style="color: red">*</span></a></label>
                                    <select wire:model.debounce.300ms="selectedTransporter" class="form-control" required>
                                        <option value="">{{ __('Select Transporter') }}</option>
                                        @foreach ($transporters as $transporter)
                                        <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedTransporter') <span class="text-danger error">{{ $message }}</span>@enderror
                                    <small>  <a href="{{ route('transporters.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transporter') }}</a></small> <a href="#" wire:click.prevent="refresh('transporters')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" >
                            <label for="name">{{ __('Equipment?') }}</label>
                            <label class="radio-inline">
                                <input type="radio" wire:model.debounce.300ms="equipment" value="Horse" name="optradio" >{{ __('Horse') }}
                            </label>
                            <label class="radio-inline">
                                <input type="radio" wire:model.debounce.300ms="equipment" value="Vehicle" name="optradio">{{ __('Vehicle') }}
                            </label>
                            @error('equipment') <span class="text-danger error d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                @if (isset($equipment) && $equipment == "Horse")
                                    <div class="form-group">
                                        <label for="horse"><a href="{{ route('horses.index') }}" target="_blank" style="color: blue">{{ __('Horse(s)') }}</a><span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search with reg...') }}" class="form-control">
                                        <select class="form-control" wire:model.debounce.300ms="selectedHorse"  required size="4">
                                            <option value="">{{ __('Select Horse') }} </option>
                                            @if (!is_null($selectedTransporter))
                                            @foreach ($horses as $horse)
                                            <option value="{{$horse->id}}"> {{$horse->identifier_label}} </option>
                                            @endforeach
                                            @endif

                                        </select>
                                        @error('selectedHorse') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small>  <a href="{{ route('horses.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Horse') }}</a></small> <a href="#" wire:click.prevent="refresh('horses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    </div>
                                @elseif (isset($equipment) && $equipment == "Vehicle")
                                    <div class="form-group">
                                        <label for="horse"><a href="{{ route('vehicles.index') }}" target="_blank" style="color: blue">{{ __('Vehicle(s)') }}</a><span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search with reg...') }}" class="form-control">
                                        <select class="form-control" wire:model.debounce.300ms="selectedVehicle"  required size="4">
                                            <option value="">{{ __('Select Vehicle') }} </option>
                                            @if (!is_null($selectedTransporter))
                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('selectedVehicle') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small>  <a href="{{ route('vehicles.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle') }}</a></small> <a href="#" wire:click.prevent="refresh('vehicles')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="driver"><a href="{{ route('drivers.index') }}" target="_blank" style="color: blue">{{ __('Driver(s)') }}</a><span class="required" style="color: red">*</span></label> 
                                    <input type="text" wire:model.debounce.300ms="searchDriver" placeholder="{{ __('Search with names...') }}" class="form-control" >
                                    <select class="form-control" wire:model.debounce.300ms="driver_id" required size="4" required>
                                        <option value="">{{ __('Select Driver') }}</option>
                                        @if (!is_null($selectedTransporter))
                                            @foreach ($drivers as $driver)
                                                @if (isset($driver->employee))
                                                    <option value="{{$driver->id}}">{{$driver->employee->name}} {{$driver->employee->surname}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('driver_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    <small>  <a href="{{ route('drivers.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Driver') }}</a></small> <a href="#" wire:click.prevent="refresh('drivers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Shift Date') }}" required/>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Duty Start Time') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" class="form-control" wire:model.debounce.300ms="shift_start_time" placeholder="{{ __('Enter Shift Start Time') }}" required/>
                                    @error('shift_start_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Duty Close Time') }}<span class="required" style="color: red">*</span></label>
                                    <input type="datetime-local" class="form-control" wire:model.debounce.300ms="shift_end_time" placeholder="{{ __('Enter Shift End Time') }}" required/>
                                    @error('shift_end_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @if ($for == "Trips")
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Calculated Distance') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="calculated_mileage" placeholder="{{ __('Enter Calculated Distance') }}"/>
                                        @error('calculated_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Opening Mileage') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="shift_open_mileage" placeholder="{{ __('Enter Shift Opening Mileage') }}" required/>
                                        @error('shift_open_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Closing Mileage') }}<span class="required" style="color: red">*</span></label>
                                        @if ($mileage_is_live_from_cartrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                        @endif
                                        @if ($mileage_is_live_from_ezytrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                        @endif
                                        <input type="number" step="any" min="{{$shift_open_mileage}}" class="form-control" wire:model.debounce.300ms="shift_close_mileage" {{ (is_numeric($shift_open_mileage) && $shift_open_mileage > 0) ? '' : 'disabled' }} placeholder="{{ __('Enter Shift Closing Mileage') }}" required/>
                                        @error('shift_close_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        <!-- Adding Trips to a shift -->
                            <br>

                            @php
                                $i = 1;
                            @endphp

                            @foreach ($trip_inputs as $key => $value)
                                <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                    <label for="">{{ __('Trip') }} {{$i++}}</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Trip Ref') }}</label>
                                                <input type="text" class="form-control" wire:model.debounce.300ms="trip_ref.{{$value}}" placeholder="{{ __('Enter Trip Ref') }}" />
                                                @error('trip_ref.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_type">{{ __('Trip Haulage') }}<span class="required" style="color: red">*</span></a>
                                                </label>
                                                <select class="form-control" wire:model.debounce.300ms="haulage_type.{{$value}}" required>
                                                    <option value="">{{ __('Select Option') }}</option>
                                                    <option value="short_haul">{{ __('Short Haul') }}</option>
                                                    <option value="long_haul">{{ __('Long Haul') }}</option>
                                                </select>
                                                @error('haulage_type.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Cargos') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedCargo.{{$value}}" required>
                                                    <option value="">{{ __('Select Cargo') }}</option>
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedCargo.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="weight">{{ __('Weight(t)') }}</label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="weight.{{$value}}" placeholder="{{ __('Weight') }}" >
                                                @error('weight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if (isset($selectedCargo[$value]) && !is_null($selectedCargo[$value]))
                                        <div class="row">
                                            @if ($cargo_type[$value] == "Solid")
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="quantity">{{ __('Quantity') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="quantity.{{$value}}" placeholder="{{ __('Enter Cargo Quantity') }}" >
                                                        @error('quantity.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                                    <select class="form-control" wire:model.debounce.300ms="measurement.{{$value}}" >
                                                        <option value="">{{ __('Select Measurement') }}</option>
                                                            @foreach ($solid_measurements as $measurement)
                                                                <option value="{{ $measurement->name }}">{{ $measurement->name }}</option>
                                                            @endforeach
                                                    </select>
                                                        @error('measurement.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> <a href="#" wire:click.prevent="refresh('measurements')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            @elseif ($cargo_type[$value] == "Liquid")
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="litreage">Litreage @ Ambient</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage.{{$value}}" placeholder="Enter Litreage @ Ambient Temperature" >
                                                        @error('litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="litreage">Litreage @ 20 Degrees</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage_at_20.{{$value}}" placeholder="Enter Litreage @ 20 Degrees">
                                                        @error('litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                                        <select class="form-control" wire:model.debounce.300ms="measurement.{{$value}}" >
                                                            <option value="">{{ __('Select Measurement') }}</option>
                                                            @foreach ($liquid_measurements as $measurement)
                                                                <option value="{{ $measurement->name }}">{{ $measurement->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('measurement.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> <a href="#" wire:click.prevent="refresh('measurements')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="customer"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('From') }}</a><span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="selectedFrom.{{$value}}" required>
                                                        <option value="">{{ __('Select From Location') }}</option>
                                                        @foreach ($destinations as $destination)
                                                            <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{$destination->city}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedFrom.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Loading Points') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="loading_point_id.{{$value}}"  required>
                                                    <option value="">{{ __('Select Loading Point(s)') }}</option>
                                                    @foreach ($loading_points as $loading_point)
                                                        <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('loading_point_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="destination"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedTo.{{$value}}" required>
                                                    <option value="">{{ __('Select To Location') }}</option>
                                                    @foreach ($destinations as $destination)
                                                        <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                    @endforeach
                                                </select>
                                                    @error('selectedTo.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Offloading Points') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="offloading_point_id.{{$value}}" required>
                                                    <option value="">{{ __('Select Offloading Point(s)') }}</option>
                                                    @foreach ($offloading_points as $offloading_point)
                                                        <option value="{{ $offloading_point->id }}">{{ $offloading_point->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('offloading_point_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Loading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="arrive_lp.{{$value}}"   />
                                                @error('arrive_lp.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Loading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="depart_lp.{{$value}}"  />
                                                @error('depart_lp.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Offloading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="arrive_op.{{$value}}"   />
                                                @error('arrive_op.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Offloading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="depart_op.{{$value}}"  />
                                                @error('depart_op.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Starting Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage.{{$value}}"   />
                                                @error('starting_mileage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Ending Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage.{{$value}}"   />
                                                @error('ending_mileage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Starting Hours') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_hours.{{$value}}"   />
                                                @error('starting_hours.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="">{{ __('Ending Hours') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_hours.{{$value}}"   />
                                                @error('ending_hours.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group" style="padding-top:28px; ">
                                                <label for=""></label>
                                                <button class="btn btn-danger btn-rounded btn-xs"    wire:click.prevent="removeTrip({{$key}})"> <i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            @endforeach
                            <div class="row mt-10">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="addTrip({{$t}})"> <i class="fa fa-plus"></i>{{ __('Add Trip') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    
                        @if (!is_null($for))
                            @if ($for === "Rehandling")
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Depart Workshop') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="depart_workshop_time" placeholder="{{ __('Enter Depart Workshop Time') }}" />
                                            @error('depart_workshop_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Arrive Worksite Time') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="arrive_location_time" placeholder="{{ __('Enter Arrival Worksite Time') }}" />
                                            @error('arrive_location_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Depart Worksite Time') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="depart_location_time" placeholder="{{ __('Enter Depart Worksite Time') }}" />
                                            @error('depart_location_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Arrive Workshop Time') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="arrive_workshop_time" placeholder="{{ __('Enter Arrival Workshop Time') }}" />
                                            @error('arrive_workshop_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                                <h5 class="underline mt-30">{{ __('Rehandling Work') }}</h5>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($inputs as $key => $value)
                                    <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                        <label for="">{{ __('Work') }} {{$i++}}</label>
                                        <div class="row">
                                           
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Start Time') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="time" class="form-control" wire:model.debounce.300ms="start_time.{{$value}}" placeholder="{{ __('Enter Start Time') }}" required/>
                                                    @error('start_time.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Start Hours') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="starting_hours.{{$value}}" placeholder="{{ __('Enter Start Engine Hours') }}" required/>
                                                    @error('starting_hours.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Start Mileage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage.{{$value}}" placeholder="{{ __('Enter Start Mileage') }}"/>
                                                    @error('starting_mileage.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>   
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Work Descriptions') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="work_id.{{$value}}" required>
                                                        <option value="">{{ __('Select Work/Job') }}</option>
                                                        @foreach ($works as $work)
                                                            <option value="{{$work->id}}">{{$work->description}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('work_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    <small><a href="{{ route('works.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Work') }}</a></small> <a href="#" wire:click.prevent="refresh('works')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Locations / Work Sites') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="location_id.{{$value}}" required>
                                                        <option value="">{{ __('Select Site') }}</option>
                                                        @foreach ($locations as $location)
                                                            <option value="{{$location->id}}">{{$location->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('location_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    <small><a href="{{ route('locations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location / WorkSite') }}</a></small> <a href="#" wire:click.prevent="refresh('locations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Time') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="time" class="form-control" wire:model.debounce.300ms="stop_time.{{$value}}" placeholder="{{ __('Enter Close Time') }}" required/>
                                                    @error('stop_time.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Hours') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="ending_hours.{{$value}}" placeholder="{{ __('Enter Close Engine Hours') }}" required />
                                                    @error('ending_hours.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Mileage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage.{{$value}}" placeholder="{{ __('Enter Close Mileage') }}" />
                                                    @error('ending_mileage.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Cargos') }}</label>
                                                    <select class="form-control" wire:model.debounce.300ms="selectedCargo.{{$value}}" >
                                                        <option value="">{{ __('Select Cargo') }}</option>
                                                        @foreach ($cargos as $cargo)
                                                            <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('selectedCargo.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(t)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="weight.{{$value}}" placeholder="{{ __('Weight per load') }}" >
                                                    @error('weight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Loads') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="loads.{{$value}}" placeholder="{{ __('Enter Work Loads') }}" />
                                                    @error('loads.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div> 
                                             <div class="col-md-1">
                                                <button class="btn btn-danger btn-rounded btn-sm" wire:click.prevent="remove({{ $key }})" style="margin-top:27px;">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <br>   
                                @endforeach
                                <div class="form-group text-end" style="float: right">
                                    <button class="btn btn-success btn-rounded btn-sm" wire:click.prevent="add({{ $i }})">
                                        <i class="fa fa-plus"></i> {{ __('Work') }}
                                    </button>
                                </div>

                            @endif
                        @endif
            
                        <h5 class="underline mt-30">{{ __('Comments') }}</h5>
                        <div class="form-group">
                            <textarea wire:model.debounce.300ms="shift_comments" class="form-control" rows="3" placeholder="Any comments about this shift"></textarea>
                            @error('shift_comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>

                        <h5 class="underline mt-30">{{ __('Fuel Order Details') }}</h5>
                        <div class="mb-10">
                            <input type="checkbox" wire:model.debounce.300ms="fuel_order"   class="line-style" />
                            <label for="one" class="radio-label">{{ __('Fuel Order') }}</label>
                            @error('fuel_order') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                        @if ($fuel_order == True)
                            @if ($equipment == "Horse" && $selectedHorse)
                            <div class="form-group">
                                <label>{{ __('Fuel Source') }}<span class="required" style="color: red">*</span></label>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="fuel_source" value="station" class="line-style" required/>
                                    <label for="one" class="radio-label">{{ __('Fueling Station') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="fuel_source" value="truck" class="line-style" required/>
                                    <label for="one" class="radio-label">{{ __('Another Truck') }}</label>
                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-md-3">
                                    @if ($equipment == "Horse" && $selectedHorse && $fuel_source == "truck")
                                    <div class="form-group">
                                        <label for="source_horse">{{ __('Source Truck') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedSourceHorse" class="form-control" required>
                                            <option value="">{{ __('Select Source Truck') }}</option>
                                            @foreach ($horses as $horse)
                                                @continue($horse->id == $selectedHorse)
                                                <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedSourceHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        @if ($selectedSourceHorse)
                                            @if (is_numeric($source_horse_balance))
                                                <small style="color:green">{{ __('Available fuel balance is') }} {{ $source_horse_balance }} Litres</small>
                                            @else
                                                <br><small class="text-danger">{{ __('Not set.') }}</small>
                                                <a href="#" wire:click.prevent="openSourceHorseBalanceModal({{ $selectedSourceHorse }})">{{ __('Click here to update') }}</a>
                                            @endif
                                        @endif
                                    </div>
                                    @else
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                           <option value="">{{ __('Select Fueling Station') }}</option>
                                          @include('containers._station_options')
                                       </select>
@include('containers._station_vendor_note')
                                        @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refresh('stations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        @if (!is_null($selectedContainer) && isset($selected_container) )
                                            @if ($selected_container->purchase_type == "Bulk Buy")
                                                @if (isset($container_balance))
                                                    <br>
                                                    <small style="color:green">{{ __('Available fuel balance is') }} {{ $container_balance }}Litres</small>
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_category" required>
                                            <option value="">{{ __('Select Category') }}</option>
                                           <option value="Customer">{{ __('Customer') }}</option>
                                           <option value="Self">{{ __('Self') }}</option>
                                           <option value="Transporter">{{ __('Transporter') }}</option>
                                        </select>
                                        @error('fuel_category') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Expense Account') }}</label>
                                        <select class="form-control" wire:model.debounce.300ms="account_id">
                                            <option value="">{{ __('Select Account') }}</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{$account->id}}">{{$account->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('account_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date">{{ __('Fillup Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required/>
                                        @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                <div class="form-group">
                                    <label>{{ __('Select where to deduct from') }}<span class="required" style="color: red">*</span></label>
                                    <div class="mb-10">
                                        <input type="radio" wire:model.debounce.300ms="deduct_from" value="account"  class="line-style"  required/>
                                        <label for="one" class="radio-label">Account Balance($) {{ isset($account_balance) ? "(".$account_balance.")" : "" }}</label>
                                        <input type="radio" wire:model.debounce.300ms="deduct_from" value="quantity"  class="line-style"  required/>
                                        <label for="one" class="radio-label">{{ __('Quantity Balance(l)') }}</label>
                                    </div>
                                </div>
                            @endif
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fuel_type">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_type" required @if($fuel_type_locked) disabled @endif>
                                            <option value="">{{ __('Select Fuel Type') }}</option>
                                            <option value="Diesel">{{ __('Diesel') }}</option>
                                            <option value="Petrol">{{ __('Petrol') }}</option>
                                        </select>
                                        @error('fuel_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="is_full_tank">{{ __('Full Tank Refill?') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="is_full_tank" required>
                                            <option value="">{{ __('Select Option') }}</option>
                                            <option value="1">{{ __('Yes - Tank Filled Completely') }}</option>
                                            <option value="0">{{ __('No - Partial Refill') }}</option>
                                        </select>
                                        @error('is_full_tank') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fuel_allocation_to">{{ __('Allocation To') }} @if ($for == 'Trips')<span class="required" style="color: red">*</span>@endif</label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_allocation_to" @if ($for == 'Trips') required @endif>
                                            <option value="">{{ __('Select Allocation') }}</option>
                                            <option value="long_haul">{{ __('Long Haul') }}</option>
                                            <option value="short_haul">{{ __('Short Haul') }}</option>
                                        </select>
                                        <small class="text-muted">{{ __('Daily production report haul for this fuel') }}</small>
                                        @error('fuel_allocation_to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="currencies">{{ __('Currencies') }}</label>
                                        <select class="form-control" wire:model.debounce.300ms="selectedFuelCurrency" {{ !isset($company->currency_id) ? "disabled" : ""  }}>
                                            <option value="">{{ __('Select Currency') }} </option>
                                            @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedFuelCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                    @if (!is_null($selectedFuelCurrency))
                                    @if ($company)
                                        @if ($selectedFuelCurrency != $company->currency_id)
                                        <div class="form-group">
                                            <label for="customer">{{ __('Conversion Rate') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_exchange_rate"  placeholder="Exchange Rate {{$selected_fuel_currency ? "From ".$selected_fuel_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" >
                                            @error('fuel_exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small style="color: green">{{$selected_fuel_currency ? " 1 ".$selected_fuel_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                            <small>{{$fuel_exchange_amount ? "The fuel converted amount is: ".$fuel_exchange_amount : ""}}</small> <br>       
                                        </div> 
                                        @endif
                                    @endif
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quantity">{{ __('Quantity') }}<span class="required" style="color: red">*</span></label>
                                       <input type="number" step="any" min="0"  class="form-control"  wire:model.debounce.300ms="fuel_quantity" placeholder="{{ __('Enter Fillup Quantity') }}" required />
                                        @error('fuel_quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="unit_price">{{ __('Rate') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Pump Price/Litre') }}" />
                                        @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="amount">{{ __('Total') }}</label>
                                        <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="fuel_amount" placeholder="{{ __('Enter Fuel Total') }}" />
                                        @error('fuel_amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="mileage">{{ __('Mileage') }}
                                            @if ($for == "Trips")
                                                <span class="required" style="color: red">*</span>
                                            @endif
                                        </label>
                                        @if ($mileage_is_live_from_cartrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                        @endif
                                        @if ($mileage_is_live_from_ezytrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                        @endif
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="mileage"  placeholder="{{ __('Enter Mileage') }}" {{$for == "Trips" ? "required" : ""}}/>
                                        @error('mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="hours">{{ __('Hours') }}
                                            <span class="required" style="color: red">*</span>
                                        </label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="hours"  placeholder="{{ __('Enter Engine Hours') }}" required/>
                                        @error('hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="comments">{{ __('Comments') }}</label>
                                       <input type="text" wire:model.debounce.300ms="fuel_comments" class="form-control" placeholder="{{ __('Fuel Order Comments') }}">
                                        @error('fuel_comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>   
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="shiftEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-80" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-edit"></i> {{ __('Edit Shift') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Teams') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="team_id" disabled>
                                        <option value="">{{ __('Select Team') }}</option>
                                        @foreach ($teams as $team)
                                            <option value="{{$team->id}}">{{$team->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('team_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Type') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="type">
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Backshift">{{ __('Backshift') }}</option>
                                        <option value="Morning">{{ __('Morning') }}</option>
                                        <option value="Night">{{ __('Night') }}</option>
                                    </select>
                                    @error('type') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('For') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="for">
                                        <option value="">{{ __('Select Option') }}</option>
                                        <option value="Rehandling">{{ __('Rehandling Work') }}</option>
                                        <option value="Trips">{{ __('Trips') }}</option>
                                    </select>
                                    @error('for') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Customers') }}<span class="required" style="color: red">*</span></label>
                                    <select class="form-control" wire:model.debounce.300ms="customer_id">
                                        <option value="">{{ __('Select Customer') }}</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{$customer->id}}">{{$customer->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('customer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail13"><a href="{{ route('transporters.index') }}" target="_blank" style="color: blue">{{ __('Transporter(s)') }}<span class="required" style="color: red">*</span></a></label>
                                    <select wire:model.debounce.300ms="selectedTransporter" class="form-control" required>
                                        <option value="">{{ __('Select Transporter') }}</option>
                                        @foreach ($transporters as $transporter)
                                        <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('selectedTransporter') <span class="text-danger error">{{ $message }}</span>@enderror
                                    <small>  <a href="{{ route('transporters.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transporter') }}</a></small> <a href="#" wire:click.prevent="refresh('transporters')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="form-group" >
                            <label for="name">{{ __('Equipment?') }}</label>
                            <label class="radio-inline">
                                <input type="radio" wire:model.debounce.300ms="equipment" value="Horse" name="optradio" >{{ __('Horse') }}
                            </label>
                            <label class="radio-inline">
                                <input type="radio" wire:model.debounce.300ms="equipment" value="Vehicle" name="optradio">{{ __('Vehicle') }}
                            </label>
                            @error('equipment') <span class="text-danger error d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                @if (isset($equipment) && $equipment == "Horse")
                                    <div class="form-group">
                                        <label for="horse"><a href="{{ route('horses.index') }}" target="_blank" style="color: blue">{{ __('Horse(s)') }}</a><span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search with reg...') }}" class="form-control">
                                        <select class="form-control" wire:model.debounce.300ms="selectedHorse"  required size="4">
                                            <option value="">{{ __('Select Horse') }} </option>
                                            @if (!is_null($selectedTransporter))
                                            @foreach ($horses as $horse)
                                            <option value="{{$horse->id}}"> {{$horse->identifier_label}} </option>
                                            @endforeach
                                            @endif

                                        </select>
                                        @error('selectedHorse') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small>  <a href="{{ route('horses.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Horse') }}</a></small> <a href="#" wire:click.prevent="refresh('horses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    </div>
                                @elseif (isset($equipment) && $equipment == "Vehicle")
                                    <div class="form-group">
                                        <label for="horse"><a href="{{ route('vehicles.index') }}" target="_blank" style="color: blue">{{ __('Vehicle(s)') }}</a><span class="required" style="color: red">*</span></label>
                                        <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search with reg...') }}" class="form-control">
                                        <select class="form-control" wire:model.debounce.300ms="selectedVehicle"  required size="4">
                                            <option value="">{{ __('Select Vehicle') }} </option>
                                            @if (!is_null($selectedTransporter))
                                            @foreach ($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}"> {{$vehicle->identifier_label}} </option>
                                            @endforeach
                                            @endif

                                        </select>
                                        @error('selectedVehicle') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small>  <a href="{{ route('vehicles.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle') }}</a></small> <a href="#" wire:click.prevent="refresh('vehicles')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="driver"><a href="{{ route('drivers.index') }}" target="_blank" style="color: blue">{{ __('Driver(s)') }}</a><span class="required" style="color: red">*</span></label> 
                                    <input type="text" wire:model.debounce.300ms="searchDriver" placeholder="{{ __('Search with names...') }}" class="form-control" >
                                    <select class="form-control" wire:model.debounce.300ms="driver_id" required size="4">
                                        <option value="">{{ __('Select Driver') }}</option>
                                        @if (!is_null($selectedTransporter))
                                            @foreach ($drivers as $driver)
                                                @if (isset($driver->employee))
                                                    <option value="{{$driver->id}}">{{$driver->employee->name}} {{$driver->employee->surname}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('driver_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    <small>  <a href="{{ route('drivers.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Driver') }}</a></small> <a href="#" wire:click.prevent="refresh('drivers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Shift Date') }}" required/>
                                    @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Duty Start Time') }}</label>
                                    <input type="datetime-local" class="form-control" wire:model.debounce.300ms="shift_start_time" placeholder="{{ __('Enter Shift Start Time') }}"/>
                                    @error('shift_start_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Duty Close Time') }}</label>
                                    <input type="datetime-local" class="form-control" wire:model.debounce.300ms="shift_end_time" placeholder="{{ __('Enter Shift End Time') }}" />
                                    @error('shift_end_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @if ($for == "Trips")
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Calculated Distance') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="calculated_mileage" placeholder="{{ __('Enter Calculated Distance') }}"/>
                                        @error('calculated_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Opening Mileage') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="shift_open_mileage" placeholder="{{ __('Enter Opening Mileage') }}" required/>
                                        @error('shift_open_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="name">{{ __('Closing Mileage') }}<span class="required" style="color: red">*</span></label>
                                        @if ($mileage_is_live_from_cartrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                        @endif
                                        @if ($mileage_is_live_from_ezytrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                        @endif
                                         <input type="number" step="any" min="{{$shift_open_mileage}}" class="form-control" wire:model.debounce.300ms="shift_close_mileage" {{ (is_numeric($shift_open_mileage) && $shift_open_mileage > 0) ? '' : 'disabled' }} placeholder="{{ __('Enter Shift Closing Mileage') }}" required/>
                                        @error('shift_close_mileage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        <!-- Adding Trips to a shift -->
                            <br>
                            @php
                                $st = 1;
                            @endphp

                            @if (isset($shift_trips))

                            @foreach ($shift_trips as $key => $value)
                                <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                    <label for="">{{ __('Trip') }} {{$st++}} ({{$value->trip_number}})</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Trip Ref') }}</label>
                                                <input type="text" class="form-control" wire:model.debounce.300ms="current_trip_ref.{{$key}}" placeholder="{{ __('Enter Trip Ref') }}" />
                                                @error('current_trip_ref.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_type">{{ __('Trip Haulage') }}<span class="required" style="color: red">*</span></a>
                                                </label>
                                                <select class="form-control" wire:model.debounce.300ms="current_haulage_type.{{$key}}" required>
                                                    <option value="">{{ __('Select Option') }}</option>
                                                    <option value="short_haul">{{ __('Short Haul') }}</option>
                                                    <option value="long_haul">{{ __('Long Haul') }}</option>
                                                </select>
                                                @error('current_haulage_type.'.$key) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Cargos') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="current_selectedCargo.{{$key}}" >
                                                    <option value="">{{ __('Select Cargo') }}</option>
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('current_selectedCargo.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(t)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="current_weight.{{$key}}" placeholder="{{ __('Weight') }}" >
                                                    @error('current_weight.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                        </div>
                                    </div>
                                    @if ((isset($current_selectedCargo[$key]) && !is_null($current_selectedCargo[$key])) && isset($current_cargo_type[$key]))
                                        <div class="row">
                                            @if ($current_cargo_type[$key] == "Solid")
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="quantity">{{ __('Quantity') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="current_quantity.{{$key}}" placeholder="{{ __('Enter Cargo Quantity') }}" >
                                                        @error('current_quantity.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                                    <select class="form-control" wire:model.debounce.300ms="current_measurement.{{$key}}" >
                                                        <option value="">{{ __('Select Measurement') }}</option>
                                                            @foreach ($solid_measurements as $measurement)
                                                                <option value="{{ $measurement->name }}">{{ $measurement->name }}</option>
                                                            @endforeach
                                                    </select>
                                                        @error('current_measurement.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> <a href="#" wire:click.prevent="refresh('measurements')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            @elseif ($current_cargo_type[$key] == "Liquid")
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="litreage">Litreage @ Ambient</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="current_litreage.{{$key}}" placeholder="Enter Litreage @ Ambient Temperature" >
                                                        @error('current_litreage.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="litreage">Litreage @ 20 Degrees</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="current_litreage_at_20.{{$key}}" placeholder="Enter Litreage @ 20 Degrees">
                                                        @error('current_litreage_at_20.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                                    <select class="form-control" wire:model.debounce.300ms="current_measurement.{{$key}}" >
                                                        <option value="">{{ __('Select Measurement') }}</option>
                                                        @foreach ($liquid_measurements as $measurement)
                                                        <option value="{{ $measurement->name }}">{{ $measurement->name }}</option>
                                                    @endforeach
                                                    </select>
                                                        @error('current_measurement.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> <a href="#" wire:click.prevent="refresh('measurements')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('From') }}</a><span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="current_selectedFrom.{{$key}}" required>
                                                    <option value="">{{ __('Select From Location') }}</option>
                                                    @foreach ($destinations as $destination)
                                                        <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{$destination->city}}</option>
                                                    @endforeach
                                                </select>
                                                @error('current_selectedFrom.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Loading Points') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="current_loading_point_id.{{$key}}"  required>
                                                    <option value="">{{ __('Select Loading Point(s)') }}</option>
                                                    @foreach ($loading_points as $loading_point)
                                                        <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('current_loading_point_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="destination"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                            <select class="form-control" wire:model.debounce.300ms="current_selectedTo.{{$key}}" required>
                                                <option value="">{{ __('Select To Location') }}</option>
                                                @foreach ($destinations as $destination)
                                                    <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                @endforeach
                                            </select>
                                                @error('current_selectedTo.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Offloading Points') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="current_offloading_point_id.{{$key}}" required>
                                                    <option value="">{{ __('Select Offloading Point(s)') }}</option>
                                                    @foreach ($offloading_points as $offloading_point)
                                                        <option value="{{ $offloading_point->id }}">{{ $offloading_point->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('current_offloading_point_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Loading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="current_arrive_lp.{{$key}}"   />
                                                @error('current_arrive_lp.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Loading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="current_depart_lp.{{$key}}"  />
                                                @error('current_depart_lp.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Offloading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="current_arrive_op.{{$key}}"   />
                                                @error('current_arrive_op.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Offloading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="current_depart_op.{{$key}}"  />
                                                @error('current_depart_op.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Starting Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_starting_mileage.{{$key}}"   />
                                                @error('current_starting_mileage.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Ending Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_ending_mileage.{{$key}}"   />
                                                @error('current_ending_mileage.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Starting Hours') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_starting_hours.{{$key}}"   />
                                                @error('current_starting_hours.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="">{{ __('Ending Hours') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_ending_hours.{{$key}}"   />
                                                @error('current_ending_hours.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group" style="margin-top: 29px; ">
                                                <a href="#" wire:click.prevent="removeShow({{ $value->id }})" ><i class="fa fa-trash color-danger"></i></a>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            @endforeach

                             @endif
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($trip_inputs as $key => $value)
                                <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                    <label for="">{{ __('Trip') }} {{$i++}}</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Trip Ref') }}</label>
                                                <input type="text" class="form-control" wire:model.debounce.300ms="trip_ref.{{$value}}" placeholder="{{ __('Enter Trip Ref') }}" />
                                                @error('trip_ref.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_type">{{ __('Trip Haulage') }}<span class="required" style="color: red">*</span></a>
                                                </label>
                                                <select class="form-control" wire:model.debounce.300ms="haulage_type.{{$value}}" required>
                                                    <option value="">{{ __('Select Option') }}</option>
                                                    <option value="short_haul">{{ __('Short Haul') }}</option>
                                                    <option value="long_haul">{{ __('Long Haul') }}</option>
                                                </select>
                                                @error('haulage_type.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                         <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Cargos') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedCargo.{{$value}}" >
                                                    <option value="">{{ __('Select Cargo') }}</option>
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedCargo.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="weight">{{ __('Weight(t)') }}</label>
                                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="weight.{{$value}}" placeholder="{{ __('Weight') }}" >
                                                @error('weight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if (isset($selectedCargo[$value]) && !is_null($selectedCargo[$value]))
                                        <div class="row">
                                            @if ($cargo_type[$value] == "Solid")
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="quantity">{{ __('Quantity') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="quantity.{{$value}}" placeholder="{{ __('Enter Cargo Quantity') }}" >
                                                        @error('quantity.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                                    <select class="form-control" wire:model.debounce.300ms="measurement.{{$value}}" >
                                                        <option value="">{{ __('Select Measurement') }}</option>
                                                            @foreach ($solid_measurements as $measurement)
                                                                <option value="{{ $measurement->name }}">{{ $measurement->name }}</option>
                                                            @endforeach
                                                    </select>
                                                        @error('measurement.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small><a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> <a href="#" wire:click.prevent="refresh('measurements')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            @elseif ($cargo_type[$value] == "Liquid")
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="litreage">Litreage @ Ambient</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage.{{$value}}" placeholder="Enter Litreage @ Ambient Temperature" >
                                                        @error('litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="litreage">Litreage @ 20 Degrees</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage_at_20.{{$value}}" placeholder="Enter Litreage @ 20 Degrees">
                                                        @error('litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="customer"><a href="{{ route('measurements.index') }}" target="_blank" style="color: blue">{{ __('Measurements') }}</a></label>
                                                    <select class="form-control" wire:model.debounce.300ms="measurement.{{$value}}" >
                                                        <option value="">{{ __('Select Measurement') }}</option>
                                                        @foreach ($liquid_measurements as $measurement)
                                                        <option value="{{ $measurement->name }}">{{ $measurement->name }}</option>
                                                    @endforeach
                                                    </select>
                                                        @error('measurement.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('measurements.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Measurement') }}</a></small> <a href="#" wire:click.prevent="refresh('measurements')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('From') }}</a><span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedFrom.{{$value}}" required>
                                                    <option value="">{{ __('Select From Location') }}</option>
                                                    @foreach ($destinations as $destination)
                                                        <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{$destination->city}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedFrom.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Loading Points') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="loading_point_id.{{$value}}"  required>
                                                    <option value="">{{ __('Select Loading Point(s)') }}</option>
                                                    @foreach ($loading_points as $loading_point)
                                                        <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('loading_point_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="destination"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedTo.{{$value}}" required>
                                                    <option value="">{{ __('Select To Location') }}</option>
                                                    @foreach ($destinations as $destination)
                                                        <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedTo.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Offloading Points') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="offloading_point_id.{{$value}}" required>
                                                    <option value="">{{ __('Select Offloading Point(s)') }}</option>
                                                    @foreach ($offloading_points as $offloading_point)
                                                        <option value="{{ $offloading_point->id }}">{{ $offloading_point->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('offloading_point_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Loading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="arrive_lp.{{$value}}"   />
                                                @error('arrive_lp.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Loading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="depart_lp.{{$value}}"  />
                                                @error('depart_lp.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Offloading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="arrive_op.{{$value}}"   />
                                                @error('arrive_op.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Offloading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="depart_op.{{$value}}"  />
                                                @error('depart_op.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    </div> 
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Starting Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage.{{$value}}"   />
                                                @error('starting_mileage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Ending Mileage') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage.{{$value}}"   />
                                                @error('ending_mileage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Starting Hours') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_hours.{{$value}}"   />
                                                @error('starting_hours.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="">{{ __('Ending Hours') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_hours.{{$value}}"   />
                                                @error('ending_hours.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group" style="padding-top:28px; ">
                                                <label for=""></label>
                                                <button class="btn btn-danger btn-rounded btn-xs"    wire:click.prevent="removeTrip({{$key}})"> <i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                    </div> 
                                </div>
                            @endforeach
                            <div class="row mt-10">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded btn-sm" style="float: right" wire:click.prevent="addTrip({{$t}})"> <i class="fa fa-plus"></i>{{ __('Add Trip') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    
                        @if (!is_null($for))
                            @if ($for === "Rehandling")
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Depart Workshop') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="depart_workshop_time" placeholder="{{ __('Enter Depart Workshop Time') }}" />
                                            @error('depart_workshop_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Arrive Worksite Time') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="arrive_location_time" placeholder="{{ __('Enter Arrival Worksite Time') }}" />
                                            @error('arrive_location_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Depart Worksite Time') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="depart_location_time" placeholder="{{ __('Enter Depart Worksite Time') }}" />
                                            @error('depart_location_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">{{ __('Arrive Workshop Time') }}</label>
                                            <input type="time" class="form-control" wire:model.debounce.300ms="arrive_workshop_time" placeholder="{{ __('Enter Arrival Workshop Time') }}" />
                                            @error('arrive_workshop_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>

                                <h5 class="underline mt-30">{{ __('Rehandling Work') }}</h5>
                                @php
                                    $sr = 1;
                                @endphp
                                
                                @if (isset($shift_rehandlings))
                                    
                                @foreach ($shift_rehandlings as $key => $value)

                                    <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                        <label for="">{{ __('Work') }} {{$i++}} {{$value->rehandling_number}} </label>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Start Time') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="time" class="form-control" wire:model.debounce.300ms="current_start_time.{{$key}}" placeholder="{{ __('Enter Start Time') }}" required/>
                                                    @error('current_start_time.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Open Hours') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="current_starting_hours.{{$key}}" placeholder="{{ __('Enter Start Engine Hours') }}" required/>
                                                    @error('current_starting_hours.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Open Mileage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_starting_mileage.{{$key}}" placeholder="{{ __('Enter Start Mileage') }}"/>
                                                    @error('current_starting_mileage.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>   
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Work Descriptions') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="current_work_id.{{$key}}" required>
                                                        <option value="">{{ __('Select Work/Job') }}</option>
                                                        @foreach ($works as $work)
                                                            <option value="{{$work->id}}">{{$work->description}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('current_work_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    <small><a href="{{ route('works.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Work') }}</a></small> <a href="#" wire:click.prevent="refresh('works')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Locations / Work Sites') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="current_location_id.{{$key}}" required>
                                                        <option value="">{{ __('Select Site') }}</option>
                                                        @foreach ($locations as $location)
                                                            <option value="{{$location->id}}">{{$location->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('current_location_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    <small><a href="{{ route('locations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location / WorkSite') }}</a></small> <a href="#" wire:click.prevent="refresh('locations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Time') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="time" class="form-control" wire:model.debounce.300ms="current_stop_time.{{$key}}" placeholder="{{ __('Enter Close Time') }}" required/>
                                                    @error('current_stop_time.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Hours') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="current_ending_hours.{{$key}}" placeholder="{{ __('Enter Close Engine Hours') }}" required />
                                                    @error('current_ending_hours.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Mileage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_ending_mileage.{{$key}}" placeholder="{{ __('Enter Close Mileage') }}" />
                                                    @error('current_ending_mileage.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Cargos') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="current_selectedCargo.{{$key}}" >
                                                    <option value="">{{ __('Select Cargo') }}</option>
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('current_selectedCargo.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(t)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="current_weight.{{$key}}" placeholder="{{ __('Weight per load') }}" >
                                                    @error('current_weight.'.$key) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Loads') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_loads.{{$key}}" placeholder="{{ __('Enter Work Loads') }}" />
                                                    @error('current_loads.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group" style="margin-top: 29px; ">
                                                    <a href="#" wire:click.prevent="removeRehandlingShow({{ $value->id }})" ><i class="fa fa-trash color-danger"></i></a>
                                                </div>
                                            </div> 
                                        </div>
                                    
                                    </div>
                                <br>   
                                @endforeach

                                @endif

                                @foreach ($inputs as $key => $value)
                                    <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                        <label for="">{{ __('Work') }} {{$i++}}</label>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Start Time') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="time" class="form-control" wire:model.debounce.300ms="start_time.{{$value}}" placeholder="{{ __('Enter Start Time') }}" required/>
                                                    @error('start_time.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Open Hours') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="starting_hours.{{$value}}" placeholder="{{ __('Enter Open Engine Hours') }}" required/>
                                                    @error('starting_hours.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Open Mileage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="starting_mileage.{{$value}}" placeholder="{{ __('Enter Open Mileage') }}"/>
                                                    @error('starting_mileage.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>   
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Work Descriptions') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="work_id.{{$value}}" required>
                                                        <option value="">{{ __('Select Work/Job') }}</option>
                                                        @foreach ($works as $work)
                                                            <option value="{{$work->id}}">{{$work->description}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('work_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    <small><a href="{{ route('works.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Work') }}</a></small> <a href="#" wire:click.prevent="refresh('works')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Locations / Work Sites') }}<span class="required" style="color: red">*</span></label>
                                                    <select class="form-control" wire:model.debounce.300ms="location_id.{{$value}}" required>
                                                        <option value="">{{ __('Select Site') }}</option>
                                                        @foreach ($locations as $location)
                                                            <option value="{{$location->id}}">{{$location->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('location_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    <small><a href="{{ route('locations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Location / WorkSite') }}</a></small> <a href="#" wire:click.prevent="refresh('locations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Time') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="time" class="form-control" wire:model.debounce.300ms="stop_time.{{$value}}" placeholder="{{ __('Enter Close Time') }}" required/>
                                                    @error('stop_time.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Hours') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="text" class="form-control" wire:model.debounce.300ms="ending_hours.{{$value}}" placeholder="{{ __('Enter Close Engine Hours') }}" required />
                                                    @error('ending_hours.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Close Mileage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage.{{$value}}" placeholder="{{ __('Enter Close Mileage') }}" />
                                                    @error('ending_mileage.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <button class="btn btn-danger btn-rounded btn-sm" wire:click.prevent="remove({{ $key }})" style="margin-top:27px;">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">{{ __('Cargos') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedCargo.{{$value}}" >
                                                    <option value="">{{ __('Select Cargo') }}</option>
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{$cargo->id}}">{{$cargo->name}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedCargo.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(t)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="weight.{{$value}}" placeholder="{{ __('Weight per load') }}" >
                                                    @error('weight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Loads') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="loads.{{$value}}" placeholder="{{ __('Enter Work Loads') }}" />
                                                    @error('loads.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div> 
                                        </div>
                                    </div>
                                <br>   
                                @endforeach
                                <div class="form-group text-end" style="float: right">
                                    <button class="btn btn-success btn-rounded btn-sm" wire:click.prevent="add({{ $i }})">
                                        <i class="fa fa-plus"></i> {{ __('Work') }}
                                    </button>
                                </div>

                            @endif
                        @endif
        
                        <h5 class="underline mt-30">{{ __('Comments') }}</h5>
                        <div class="form-group">
                            <textarea wire:model.debounce.300ms="shift_comments" class="form-control" rows="3" placeholder="Any comments about this shift"></textarea>
                            @error('shift_comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>

                        <h5 class="underline mt-30">{{ __('Fuel Order Details') }}</h5>
                        <div class="mb-10">
                            <input type="checkbox" wire:model.debounce.300ms="fuel_order"   class="line-style" />
                            <label for="one" class="radio-label">{{ __('Fuel Order') }}</label>
                            @error('fuel_order') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                        @if ($fuel_order == True)
                            @if ($equipment == "Horse" && $selectedHorse)
                            <div class="form-group">
                                <label>{{ __('Fuel Source') }}<span class="required" style="color: red">*</span></label>
                                <div class="mb-10">
                                    <input type="radio" wire:model.debounce.300ms="fuel_source" value="station" class="line-style" required/>
                                    <label for="one" class="radio-label">{{ __('Fueling Station') }}</label>
                                    <input type="radio" wire:model.debounce.300ms="fuel_source" value="truck" class="line-style" required/>
                                    <label for="one" class="radio-label">{{ __('Another Truck') }}</label>
                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-md-3">
                                    @if ($equipment == "Horse" && $selectedHorse && $fuel_source == "truck")
                                    <div class="form-group">
                                        <label for="source_horse">{{ __('Source Truck') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedSourceHorse" class="form-control" required>
                                            <option value="">{{ __('Select Source Truck') }}</option>
                                            @foreach ($horses as $horse)
                                                @continue($horse->id == $selectedHorse)
                                                <option value="{{$horse->id}}">{{$horse->identifier_label}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedSourceHorse') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        @if ($selectedSourceHorse)
                                            @if (is_numeric($source_horse_balance))
                                                <small style="color:green">{{ __('Available fuel balance is') }} {{ $source_horse_balance }} Litres</small>
                                            @else
                                                <br><small class="text-danger">{{ __('Not set.') }}</small>
                                                <a href="#" wire:click.prevent="openSourceHorseBalanceModal({{ $selectedSourceHorse }})">{{ __('Click here to update') }}</a>
                                            @endif
                                        @endif
                                    </div>
                                    @else
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Fueling Station') }}<span class="required" style="color: red">*</span></label>
                                       <select wire:model.debounce.300ms="selectedContainer" class="form-control" required>
                                           <option value="">{{ __('Select Fueling Station') }}</option>
                                          @include('containers._station_options')
                                       </select>
@include('containers._station_vendor_note')
                                        @error('selectedContainer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small>  <a href="{{ route('containers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Fueling Station') }}</a></small> <a href="#" wire:click.prevent="refresh('stations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        @if (!is_null($selectedContainer) && isset($selected_container) )
                                            @if ($selected_container->purchase_type == "Bulk Buy")
                                                @if (isset($container_balance))
                                                    <br>
                                                    <small style="color:green">{{ __('Available fuel balance is') }} {{ $container_balance }}Litres</small>
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_category" required>
                                            <option value="">{{ __('Select Category') }}</option>
                                           <option value="Customer">{{ __('Customer') }}</option>
                                           <option value="Self">{{ __('Self') }}</option>
                                           <option value="Transporter">{{ __('Transporter') }}</option>
                                        </select>
                                        @error('fuel_category') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Expense Account') }}</label>
                                        <select class="form-control" wire:model.debounce.300ms="account_id">
                                            <option value="">{{ __('Select Account') }}</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{$account->id}}">{{$account->name}}</option>
                                            @endforeach
                                        </select>
                                        @error('account_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date">{{ __('Fillup Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}" required/>
                                        @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @if (isset($selected_container) && $selected_container->purchase_type == "Bulk Buy")
                                <div class="form-group">
                                    <label>{{ __('Select where to deduct from') }}<span class="required" style="color: red">*</span></label>
                                    <div class="mb-10">
                                        <input type="radio" wire:model.debounce.300ms="deduct_from" value="account"  class="line-style"  required/>
                                        <label for="one" class="radio-label">Account Balance($) {{ isset($account_balance) ? "(".$account_balance.")" : "" }}</label>
                                        <input type="radio" wire:model.debounce.300ms="deduct_from" value="quantity"  class="line-style"  required/>
                                        <label for="one" class="radio-label">{{ __('Quantity Balance(l)') }}</label>
                                    </div>
                                </div>
                            @endif
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fuel_type">{{ __('Fuel Type') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_type" required @if($fuel_type_locked) disabled @endif>
                                            <option value="">{{ __('Select Fuel Type') }}</option>
                                            <option value="Diesel">{{ __('Diesel') }}</option>
                                            <option value="Petrol">{{ __('Petrol') }}</option>
                                        </select>
                                        @error('fuel_type') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="is_full_tank">{{ __('Full Tank Refill?') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.defer="is_full_tank" required>
                                            <option value="">{{ __('Select Option') }}</option>
                                            <option value="1">{{ __('Yes - Tank Filled Completely') }}</option>
                                            <option value="0">{{ __('No - Partial Refill') }}</option>
                                        </select>
                                        @error('is_full_tank') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fuel_allocation_to">{{ __('Allocation To') }} @if ($for == 'Trips')<span class="required" style="color: red">*</span>@endif</label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_allocation_to" @if ($for == 'Trips') required @endif>
                                            <option value="">{{ __('Select Allocation') }}</option>
                                            <option value="long_haul">{{ __('Long Haul') }}</option>
                                            <option value="short_haul">{{ __('Short Haul') }}</option>
                                        </select>
                                        <small class="text-muted">{{ __('Daily production report haul for this fuel') }}</small>
                                        @error('fuel_allocation_to') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="currencies">{{ __('Currencies') }}</label>
                                        <select class="form-control" wire:model.debounce.300ms="selectedFuelCurrency" {{ !isset($company->currency_id) ? "disabled" : ""  }}>
                                            <option value="">{{ __('Select Currency') }} </option>
                                            @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedFuelCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                    @if (!is_null($selectedFuelCurrency))
                                    @if ($company)
                                        @if ($selectedFuelCurrency != $company->currency_id)
                                        <div class="form-group">
                                            <label for="customer">{{ __('Conversion Rate') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_exchange_rate"  placeholder="Exchange Rate {{$selected_fuel_currency ? "From ".$selected_fuel_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" >
                                            @error('fuel_exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small style="color: green">{{$selected_fuel_currency ? " 1 ".$selected_fuel_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                            <small>{{$fuel_exchange_amount ? "The fuel converted amount is: ".$fuel_exchange_amount : ""}}</small> <br>       
                                        </div> 
                                        @endif
                                    @endif
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quantity">{{ __('Quantity') }}<span class="required" style="color: red">*</span></label>
                                       <input type="number" step="any" min="0"  class="form-control"  wire:model.debounce.300ms="fuel_quantity" placeholder="{{ __('Enter Fillup Quantity') }}" required />
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="unit_price">{{ __('Rate') }}</label>
                                        <input type="number" step="any" min="0" class="form-control" step="any" min="0"  wire:model.debounce.300ms="unit_price" placeholder="{{ __('Enter Pump Price/Litre') }}" />
                                        @error('unit_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="amount">{{ __('Total') }}</label>
                                        <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="fuel_amount" placeholder="{{ __('Enter Fuel Total') }}" />
                                        @error('fuel_amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="mileage">{{ __('Mileage') }}
                                            @if ($for == "Trips")
                                                <span class="required" style="color: red">*</span>
                                            @endif
                                        </label>
                                        @if ($mileage_is_live_from_cartrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                        @endif
                                        @if ($mileage_is_live_from_ezytrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                        @endif
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="mileage"  placeholder="{{ __('Enter Mileage') }}" {{$for == "Trips" ? "required" : ""}}/>
                                        @error('odometer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="hours">{{ __('Hours') }}
                                            <span class="required" style="color: red">*</span>
                                        </label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="hours"  placeholder="{{ __('Enter Engine Hours') }}" required/>
                                        @error('hours') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="comments">{{ __('Comments') }}</label>
                                       <input type="text" wire:model.debounce.300ms="fuel_comments" class="form-control" placeholder="{{ __('Fuel Order Comments') }}">
                                        @error('fuel_comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                           
                        @endif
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="removeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                   <center> <strong>{{ __('Are you sure you want to delete Trip') }} {{$selected_trip?->trip_number}} </strong> </center>
                </div>
                <form wire:submit.prevent="removeShiftTrip()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        @if ($shift_trips && $shift_trips->count() > 1)
                            <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Remove') }}</button>
                        @else
                            <button type="submit" class="btn bg-black btn-wide btn-rounded" disabled ><i class="fa fa-trash"></i>{{ __('Remove') }}</button>
                        @endif
                       
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="removeRehandlingModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                   <center> <strong>{{ __('Are you sure you want to delete Rehandle') }} {{$selected_rehandling?->rehandling_number}} </strong> </center>
                </div>
                <form wire:submit.prevent="removeShiftRehandling()" >
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        @if ($shift_rehandlings && $shift_rehandlings->count() > 1)
                            <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Remove') }}</button>
                        @else
                            <button type="submit" class="btn bg-black btn-wide btn-rounded" disabled ><i class="fa fa-trash"></i>{{ __('Remove') }}</button>
                        @endif
                       
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="reportsModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                     <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-line-chart"></i> {{ __('Generate Custom Range Reports') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="generateReport()" >
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="reason">{{ __('Reports') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300="report" class="form-control" required>
                                    <option value="">{{ __('Select Report') }}</option>
                                    <option value="Production Report">{{ __('Production Report') }}</option>
                                    <option value="Rehandling Production Report">{{ __('Rehandling Production Report') }}</option>
                                    <option value="Daily Consumption Report">{{ __('Daily Consumption Report') }}</option>
                                    <option value="Ops Concentrate Report">{{ __('Ops Concentrate Report') }}</option>
                                    <option value="Daily Fuel Summary">{{ __('Daily Fuel Summary (Monthly)') }}</option>
                                    <option value="Ops Flash Report">{{ __('Ops Flash Report (Monthly)') }}</option>
                                    <option value="Concentrates Haulage Report">{{ __('Concentrates Haulage Report (Monthly)') }}</option>
                                    <option value="LP Prod Report">{{ __('LP Prod Report') }}</option>
                                    <option value="Daily Shift Activities Report">{{ __('Daily Shift Activities Report') }}</option>
                                    <option value="Monthly Shift Activities Report">{{ __('Monthly Shift Activities Report') }}</option>
                                </select>
                                @error('report') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            @if (isset($report) && in_array($report, ["Production Report", "Rehandling Production Report", "Daily Consumption Report", "Ops Concentrate Report"]))
                                <div class="form-group">
                                    <label for="reason">{{ __('As At') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" wire:model.debounce.300="asAt" class="form-control" placeholder="{{ __('asAt Date') }}" required>
                                    @error('asAt') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                <small>
                                    <strong>{{ __('Reporting Cut-off Logic:') }}</strong>
                                    {{ __('The selected As At Date is used as the report cut-off date.') }} <br> {{ __('Production data is calculated using a reporting day that runs from 02:00 AM of the previous day to 01:00 AM of the selected date.') }} <br> {{ __('For example, if 31 May 2026 is selected, the report will include data captured between 30 May 2026 02:00 AM and 31 May 2026 01:00 AM.') }}
                                </small>
                            @endif
                            @if (isset($report) && in_array($report, ["Daily Fuel Summary", "Ops Flash Report", "Concentrates Haulage Report"]))
                                <div class="form-group">
                                    <label for="reportMonth">{{ __('Month') }}<span class="required" style="color: red">*</span></label>
                                    <input type="month" wire:model.debounce.300="reportMonth" class="form-control" required>
                                    @error('reportMonth') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                @if ($report == "Concentrates Haulage Report")
                                <small>
                                    Concentrate trips on shifts, per truck per day: tonnes, litres, litres/tonne, loads, km, km/load and km/litre (production day 02:00 to 01:00 next day).
                                    A shift's fuel and mileage are shared across its trips, so mixed-cargo shifts only charge their concentrate share.
                                </small>
                                @elseif ($report == "Ops Flash Report")
                                <small>
                                    One block per offloading point: daily target vs tonnage, budget vs actual loads, KM, fuel and km/litre from trips on shifts (production day 02:00 to 01:00 next day).
                                    Targets come from Shifts budgets named after the offloading point, e.g. "SMC Tonnage" and "SMC Loads" (Daily, or Monthly spread over the month).
                                </small>
                                @else
                                <small>
                                    Litres per truck / vehicle per day for the month, on Long Haul, Short Haul and Light Vehicles sheets.
                                    Shift fuel orders count on the shift's production day (02:00 to 01:00 next day); other fuel orders on their order date.
                                    Haul comes from the order's Allocation To, else the shift's or trip's haulage type; truck fuel with no haul is listed on an Unallocated Truck Fuel sheet.
                                </small>
                                @endif
                            @endif
                            
                        </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-refresh"></i>{{ __('Generate Report') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="quickFuelBalanceModal" tabindex="-1" role="dialog" aria-labelledby="quickFuelBalanceModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="quickFuelBalanceModalLabel"><i class="fa fa-tint"></i> {{ __('Update Truck Fuel Balance') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></h4>
                </div>
                <form wire:submit.prevent="updateSourceHorseBalance()">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="quickBalanceValue">{{ __('Available Fuel Balance (Litres)') }}<span class="required" style="color: red">*</span></label>
                            <input type="number" step="any" min="0" class="form-control" wire:model.defer="quickBalanceValue" placeholder="{{ __('Enter available fuel balance') }}">
                            @error('quickBalanceValue') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

