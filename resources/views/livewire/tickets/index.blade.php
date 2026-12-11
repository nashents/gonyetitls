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
                            </div>
                            <div class="panel-body p-20">
                                <div class="panel-title">
                                 
                                    <div class="row">
                                        <div class="col-lg-3" >
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    {{ __('From') }}
                                                </span>
                                                <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <div class="col-lg-3" >
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    {{ __('To') }}
                                                </span>
                                                <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <!-- /input-group -->
                                         <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Ticket Status') }}</span>
                                                <select wire:model.debounce.300ms="ticket_status" class="form-control" aria-label="..." >
                                                    <option value="all">{{ __('All') }}</option>
                                                    <option value="0">{{ __('Closed') }}</option>
                                                    <option value="1">{{ __('Open') }}</option>
                                                </select>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                         <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Job Types') }}</span>
                                                <select wire:model.debounce.300ms="service_type_id" class="form-control" aria-label="..." >
                                                    <option value="all">{{ __('Select Job Type') }}</option>
                                                    @foreach ($service_types as $service_type)
                                                        <option value="{{ $service_type->id }}">{{ $service_type->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                    </div>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Stations') }}</span>
                                                <select wire:model.debounce.300ms="station_id" class="form-control" aria-label="..." >
                                                    <option value="all">{{ __('Select Station') }}</option>
                                                    @foreach ($stations as $station)
                                                        <option value="{{ $station->id }}">{{ $station->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Mechanics') }}</span>
                                                <select wire:model.debounce.300ms="employee_id" class="form-control" aria-label="..." >
                                                    <option value="all">{{ __('Select Mechanic') }}</option>
                                                    @foreach ($employees as $employee)
                                                        <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->surname }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                      <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Equipment') }}</span>
                                                <select wire:model.debounce.300ms="filter" class="form-control" aria-label="..." >
                                                    <option value="">{{ __('Select Option') }}</option>
                                                    <option value="asset">{{ __('Asset') }}</option>
                                                    <option value="horse">{{ __('Horse') }}</option>
                                                    <option value="trailer">{{ __('Trailer') }}</option>
                                                    <option value="vehicle">{{ __('Vehicle') }}</option>
                                                </select>
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        @if ($filter)
                                             <div class="col-md-3">
                                                <div class="input-group">
                                                    @if ($filter == "horse")
                                                         <span class="input-group-addon">
                                                            {{ __('Horses') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="selectedHorse" class="form-control" aria-label="..." >
                                                            <option value="">{{ __('Select Horse') }}</option>
                                                            @foreach ($horses as $horse)
                                                                <option value="{{ $horse->id }}">{{ $horse->identifier_label }}</option>
                                                            @endforeach
                                                        </select>
                                                    @elseif($filter == "vehicle")
                                                         <span class="input-group-addon">
                                                            {{ __('Horses') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="selectedVehicle" class="form-control" aria-label="..." >
                                                            <option value="">{{ __('Select Vehicle') }}</option>
                                                            @foreach ($vehicles as $vehicle)
                                                                <option value="{{ $vehicle->id }}">{{ $vehicle->identifier_label }}</option>
                                                            @endforeach
                                                        </select>
                                                    @elseif($filter == "asset")
                                                         <span class="input-group-addon">
                                                            {{ __('Assets') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="selectedAsset" class="form-control" aria-label="..." >
                                                            <option value="">{{ __('Select Asset') }}</option>
                                                            @foreach ($assets as $asset)
                                                                @if ($asset->product)
                                                                    <option value="{{ $asset->id }}">{{ $asset->product ? $asset->product->name : "" }} {{ $asset->product->identification_number ? "(".$asset->product->identification_number.")" : "" }} </option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    @elseif($filter == "trailer")
                                                         <span class="input-group-addon">
                                                            {{ __('Trailers') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="selectedTrailer" class="form-control" aria-label="..." >
                                                            <option value="">{{ __('Select Trailer') }}</option>
                                                            @foreach ($trailers as $trailer)
                                                                <option value="{{ $trailer->id }}">{{ $trailer->identifier_label }}</option>
                                                            @endforeach
                                                        </select>
                                                    @endif
                                                   
                                                </div>
                                            <!-- /input-group -->
                                            </div>
                                        @endif
                                </div>
                                  
                                </div>
                                   <div class="panel-title">
                                    <a href="#" wire:click="exportTicketsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                    <a href="#" wire:click="exportTicketsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                    <a href="#" wire:click="exportTicketsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a> 
                                    <br>
                                    <br>
                                </div>
                            
                                <div class="col-md-5" style="float: right; padding-right:2px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search Tickets...') }}">
                                    </div>
                                </div>

                                @if ($selectedRows)
                                <div class="row">
                                    <div class="col-lg-2" >
                                        <div class="dropdown">
                                            <button class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" type="button" id="menu12" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="fa fa-bars"></i> {{ __('Bulk Actions') }}
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu bg-gray" aria-labelledby="menu12">
                                                <li><a href="#"  wire:click="showBulkyAuthorize()"><i class="fa fa-gavel"></i>{{ __('Close Ticket(s)') }}</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3" style="margin-top: 5px; margin-left: -30px;">
                                    <span >{{ __('selected') }} {{ count($selectedRows) }} ticket(s) to close.</span>
                                    </div>
                                </div>
                                <br>
                                @endif
                            @include('partials.dashboard-drilldown')
                                <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">

                                    <thead >
                                        <tr>
                                            <th class="th-sm">
                                                <input type="checkbox" wire:model.debounce.300ms="selectPageRows" >
                                            </th>
                                        <th class="th-sm">{{ __('Ticket#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Inspection#') }}
                                        </th>
                                        <th class="th-sm">{{ __('TicketFor') }}
                                        </th>
                                        <th class="th-sm">{{ __('AssignedTo') }}
                                        </th>
                                        <th class="th-sm" style="width: 20%">{{ __('Timelines') }}
                                        </th>
                                        <th class="th-sm">{{ __('Narration') }}
                                        </th>
                                        <th class="th-sm">{{ __('Station') }}
                                        </th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>
                                      </tr>
                                    </thead>
                                    @if (isset($tickets))
                                   
                                    <tbody>
                                        @forelse ($tickets as $ticket)
                                      <tr wire:key="{{ '144026-221-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($ticket->id ?? '') }}">
                                        <td><input type="checkbox" wire:model.debounce.300ms="selectedRows" id="{{ $ticket->id }}" value="{{ $ticket->id }}"></td>
                                        <td>
                                           {{$ticket->ticket_number}}
                                        </td>
                                        <td>
                                            @if (isset($ticket->inspection))
                                                <a href="{{route('inspections.show',$ticket->inspection->id)}}" style="color: blue">{{$ticket->inspection->inspection_number}}</a>
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($ticket->booking->horse))
                                                Horse |  {{$ticket->booking->horse->identifier_label}}
                                                @elseif(isset($ticket->booking->vehicle))
                                                Vehicle |  {{$ticket->booking->vehicle->identifier_label}}
                                                @elseif(isset($ticket->booking->asset))
                                                Asset | {{$ticket->booking->asset->product->brand ? $ticket->booking->asset->product->brand->name : ""}} {{ucfirst($ticket->booking->asset->product ? $ticket->booking->asset->product->name : "")}}  {{$ticket->booking->asset->serial_number}}
                                                @elseif(isset($ticket->booking->trailer))
                                                Trailer | {{$ticket->booking->trailer->identifier_label}}
                                            @endif
                                           </td>
                                           <td>
                                            @if (isset($ticket->booking->employees) && $ticket->booking->employees->count()>0)
                                                @foreach ($ticket->booking->employees as $mechanic)
                                                     @if (Auth::user()->is_admin())
                                                        {{$mechanic->employee_number}}
                                                    @endif{{ $mechanic->name }} {{ $mechanic->surname }}
                                                    <br>
                                                @endforeach
                                            @elseif(isset($ticket->booking->vendor))
                                                {{ucfirst($ticket->booking->vendor->name)}}  
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ __('In:') }} </strong> {{$ticket->booking->in_date}} {{$ticket->booking->in_time}} <br>
                                            <strong>{{ __('Estimate:') }} </strong> {{$ticket->booking->estimated_out_date}} {{$ticket->booking->estimated_out_time}} <br>
                                            <strong>{{ __('Completed:') }} </strong> {{$ticket->booking->out_date}} {{$ticket->booking->out_time}} <br>
                                            <strong>{{ __('Out:') }} </strong> {{$ticket->booking ? $ticket->booking->workshop_out_date : ""}} {{$ticket->booking ? $ticket->booking->workshop_out_time : ""}} <br>
                                        </td>
                                        <td>
                                            <strong>{{ __('Job Type:') }} </strong> {{$ticket->service_type ? $ticket->service_type->name : ""}} <br>
                                            <small><strong>{{ __('Description:') }} </strong>{{Str::limit($ticket->booking ? $ticket->booking->description : "",100,'...')}}</small>
                                        </td>
                                        <td>{{ optional(\App\Models\Station::find($ticket->booking->station_id))->name ?? $ticket->booking->station }}</td>
                                        <td><span class="badge bg-{{$ticket->status == 1 ? "warning" : "success"}}">{{$ticket->status == 1 ? "Open" : "Closed"}}</span></td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                  <li>
                                                        <a href="#"
                                                            onclick="openTicketShow('{{ route('tickets.show', $ticket->id) }}')">
                                                            <i class="fa fa-eye color-default"></i>{{ __('View') }}
                                                        </a>
                                                    </li>
                                                    {{-- <li><a href="{{route('tickets.preview',$ticket->id)}}"   ><i class="fas fa-file-invoice color-primary"></i> Preview</a></li> --}}
                                                    <li><a href="{{route('tickets.jobcard',$ticket->id)}}"   ><i class="fas fa-file color-warning"></i> {{ __('Preview') }}</a></li>
                                                    @if ($ticket->status == 1)
                                                        <li><a href="#"  wire:click="showTicket({{$ticket->id}})"><i class="fa fa-window-close color-success"></i> {{ __('Close Ticket') }}</a></li>
                                                    @endif
                                                    {{-- <li><a href="{{route('tickets.edit', $ticket->id)}}"><i class="fa fa-edit color-success"></i> Edit</a></li> --}}
                                                    {{-- <li><a href="#" data-toggle="modal" data-target="#ticketDeleteModal{{$ticket->id}}"><i class="fa fa-trash color-danger"></i>Delete</a></li> --}}
                                                </ul>
                                            </div>
                                            @include('tickets.delete')

                                    </td>
                                      </tr>
                                      @empty
                                      <tr>
                                        <td colspan="13">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Tickets Found ....') }}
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
                                        @if (isset($tickets))
                                            {{ $tickets->links() }} 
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

        
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkyCloseTicketModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-window-close"></i> {{ __('Close Ticket(s)') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="authorizeSelectedRows()" >
                    <div class="modal-body">
                        <small class="text-muted" style="display:block; margin-bottom:8px">
                            <i class="fa fa-calendar-check-o"></i> Closing also marks done the Maintenance Planner items covered by each job card's job type.
                            Close one at a time to pick items by hand.
                        </small>
                        <div class="form-group">
                            <label for="name">{{ __('Decision') }}<span class="required" style="color: red">*</span></label>
                            <select class="form-control" wire:model.debounce.300ms="status" required>
                                <option value="">{{ __('Select Decision') }}</option>
                                <option value="0">{{ __('Close') }}</option>
                                <option value="1">{{ __('Open') }}</option>
                            </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reason">{{ __('Out of workshop date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" wire:model.debounce.300="out_of_workshop_date" class="form-control" placeholder="{{ __('Date equipment was out of workshop') }}" required>
                                    @error('out_of_workshop_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="reason">{{ __('Out of workshop time') }}<span class="required" style="color: red">*</span></label>
                                    <input type="time" wire:model.debounce.300="out_of_workshop_time" class="form-control" placeholder="{{ __('Time equipment was out of workshop') }}" required>
                                    @error('out_of_workshop_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="reason">{{ __('Comments') }}</label>
                           <textarea wire:model.debounce.300="comments" class="form-control" cols="30" rows="5"></textarea>
                            @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="closeTicketModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        @if ($ticket)
                             <h4 class="modal-title" id="modal4Label"><i class="fas fa-window-close"></i> {{ __('Close Ticket') }} {{ $ticket ? $ticket->ticket_number : "" }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                            <p> Assigned to | @foreach ($ticket->employees as $employee)
                                {{ $employee->name }} {{ $employee->surname }} @if ( !$loop->last)
                                   ,
                                @endif
                            @endforeach</p>
                        @endif
                       
                    </div>
                    <form wire:submit.prevent="closeTicket()" >
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">{{ __('Decision') }}<span class="required" style="color: red">*</span></label>
                            <select class="form-control" wire:model.debounce.300ms="status" required>
                                <option value="">{{ __('Select Decision') }}</option>
                                <option value="0">{{ __('Close') }}</option>
                                <option value="1">{{ __('Open') }}</option>
                            </select>
                            @error('status') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reason">{{ __('Out of workshop date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" wire:model.debounce.300="out_of_workshop_date" class="form-control" placeholder="{{ __('Date equipment was out of workshop') }}" required>
                                    @error('out_of_workshop_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="reason">{{ __('Out of workshop time') }}<span class="required" style="color: red">*</span></label>
                                    <input type="time" wire:model.debounce.300="out_of_workshop_time" class="form-control" placeholder="{{ __('Time equipment was out of workshop') }}" required>
                                    @error('out_of_workshop_time') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="reason">{{ __('Comments') }}</label>
                           <textarea wire:model.debounce.300="comments" class="form-control" cols="30" rows="5"></textarea>
                            @error('comments') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>

                        {{-- Maintenance Planner: tick what this job card covered (MaintenanceCompletionService) --}}
                        @if ((string) $status === '0' && $closeSchedules->count())
                            <div class="form-group" style="border-top:1px solid #eee; padding-top:10px">
                                <label><i class="fa fa-calendar-check-o"></i> {{ __('Maintenance Planner items done on this job card') }}</label>
                                <small class="text-muted" style="display:block; margin-bottom:6px">
                                    Ticked items are marked done on the close date with this job card's hours / odometer
                                    (or the unit's current reading). Items covered by this job type are ticked for you.
                                </small>
                                <table class="table table-sm table-bordered" style="margin-bottom:0">
                                    <tbody>
                                        @foreach ($closeSchedules as $sched)
                                            @php $st = $sched->dueStatus(); @endphp
                                            <tr wire:key="close-sched-{{ $sched->id }}">
                                                <td style="width:30px"><input type="checkbox" id="close-sched-{{ $sched->id }}" wire:model.defer="done_schedule_ids" value="{{ $sched->id }}"></td>
                                                <td>
                                                    <label for="close-sched-{{ $sched->id }}" style="font-weight:normal; margin:0">{{ $sched->scheduleFor() }}</label>
                                                    @if (in_array($sched->id, $matchedScheduleIds)) <span class="badge bg-info" title="Covered by this job card's job type">{{ __('Job type') }}</span> @endif
                                                </td>
                                                <td style="white-space:nowrap">
                                                    <span class="badge bg-{{ ['overdue' => 'danger', 'due_soon' => 'warning', 'ok' => 'success'][$st] ?? 'secondary' }}">{{ \App\Models\InspectionSchedule::STATUS_LABELS[$st] ?? 'No Reading' }}</span>
                                                    <small class="text-muted">{{ $sched->remainingText() }}</small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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

@section('extra-js')
    <script>
        function openTicketShow(showUrl) {
            let currentUrl = window.location.href;
            let encodedBackUrl = btoa(currentUrl);

            window.location.href = showUrl + '?back_url=' + encodeURIComponent(encodedBackUrl);
        }
    </script>
@endsection

</div>
