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
                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                                <table class="table  table-striped table-bordered table-sm table-responsive sortable" cellspacing="0" width="100%" style=" width:100%; height:100%;  font-size: 13px;">
                                    <thead >
                                        <th class="th-sm">{{ __('Trip#') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Type') }}
                                        </th>
                                        <th class="th-sm">{{ __('CreatedBy') }}
                                        </th>
                                        <th class="th-sm">
                                            {{ __('Departure') }} 
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Offloaded') }}
                                        </th>
                                        </th>
                                        <th class="th-sm">
                                            {{ __('Customer') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Cargo') }}
                                        </th>
                                        <th class="th-sm">
                                            {{ __('Transporter') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Driver') }}

                                        </th>
                                        <th class="th-sm">
                                            {{ __('Horse/Vehicle') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('Trailer') }}
                                        </th>
                                        <th class="th-sm">{{ __('From') }}
                                        </th>
                                        <th class="th-sm">{{ __('To') }}
                                        </th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">
                                            {{ __('Invoice') }}
                                            <hr style="margin-top:2px; margin-bottom:2px">
                                            {{ __('PODS') }}
                                        </th>
                                        <th class="th-sm">Auth
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>

                                      </tr>
                                    </thead>
                                    @if (isset($trips))
                                    <tbody>
                                        @forelse ($trips as $trip)
                                        @php
                                            $from = App\Models\Destination::find($trip->from);
                                            $to = App\Models\Destination::find($trip->to);
                                        @endphp
                                      
                                        @if ($trip->trip_status == "Offloaded")
                                      <tr wire:key="{{ '64bd8a-69-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($trip->id ?? '') }}" style="background-color: #5cb85c">
                                      
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                       <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                        
                                       
                                        <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>
                                            {{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif
                                           
                                        </td>
                                       
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                            
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "Scheduled")
                                      <tr style="background-color: #f0ad4e" >
                                    
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                       
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                       
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "Cancelled")
                                      <tr style="background-color: #C4A484" >
                                    
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                       
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                       
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "Loading Point")
                                      <tr  style="background-color: #adb5bd" >
                                      
                                      <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                    <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                    <td>
                                        @php
                                        $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                        @endphp
                                        @if ((preg_match($pattern, $trip->start_date)) )
                                            {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                        @else
                                        {{$trip->start_date}}
                                        @endif    
                                     
                                        @if ($trip->delivery_note)

                                        @php
                                        $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                        @endphp
                                        @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                            @if ($trip->start_date)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @endif
                                            {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                        @else
                                        {{$trip->delivery_note->offloaded_date}}
                                        @endif    
                                        @endif
                                    </td>
                                     <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                    <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                    <td>
                                        @if ($trip->horse)
                                            Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                        @elseif ($trip->vehicle)
                                           Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                        @endif
                                     
                                        @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                        <hr style="margin-top:5px; margin-bottom:5px">
                                            @foreach ($trip->trailers as $trailer)
                                                {{ $trailer->registration_number }} 
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        @if (isset($from))
                                        {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                        @endif
                                        @if ($trip->loading_point)
                                            @if (isset($from))
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            @endif
                                            {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                        @endif
                                       
                                    </td>
                                    <td>
                                        @if (isset($to))
                                        {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                        @endif
                                        @if ($trip->offloading_point)
                                            @if (isset($to))
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            @endif
                                            {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                        @endif
                                    </td>
                                    @if ($trip->trip_status == "Offloaded")
                                    <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                        <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "Scheduled")
                                    <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                        <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "Loading Point")
                                    <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                        <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "Loaded")
                                    <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                        <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "InTransit")
                                    <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                        <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "Started")
                                    <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                        <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "OnHold")
                                    <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                        <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "Cancelled")
                                    <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                        <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @elseif($trip->trip_status == "Offloading Point")
                                    <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                        <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                    </td>
                                    @endif
                                    <td> 
                                        @if ($trip->invoice_items->count()>0)
                                            <span class="label label-success"> {{ __('issued') }}</span>
                                        @else   
                                            <span class="label label-warning"> {{ __('pending') }}</span> 
                                        @endif
                                        <hr style="margin-top:5px; margin-bottom:5px">
                                        @php
                                            $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                        @endphp
                                        <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                        <center>
                                            @if (isset($pod->document_number))
                                                POD#: {{ $pod->document_number }}
                                            @endif
                                        </center>
                                    </td>
                                     <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                     <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                 <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                            </ul>
                                        </div>
                                        @include('trips.delete')

                                </td>
                                      </tr>
                                      @elseif($trip->trip_status == "Loaded")
                                      <tr  style="background-color: #5bc0de" >
                                      
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "Started")
                                      <tr  style="background-color: #1976D2">
                                       
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "InTransit")
                                      <tr  style="background-color: #1976D2">
                                       
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "OnHold")
                                      <tr  style="background-color: #d9534f">
                                      
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                      
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @elseif($trip->trip_status == "Offloading Point")
                                      <tr  style="background-color: #82B1FF">
                                      
                                          <td>
                                            {{ucfirst($trip->trip_number)}}
                                            @if ($trip->trip_ref)
                                            /{{$trip->trip_ref}}
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                        </td>
                                        <td>  {{ $trip->user->employee ? $trip->user->employee->name : "" }} {{ $trip->user->employee ? $trip->user->employee->surname : "" }}</td>
                                        <td>
                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->start_date)) )
                                                {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->start_date}}
                                            @endif    
                                         
                                            @if ($trip->delivery_note)

                                            @php
                                            $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                            @endphp
                                            @if ((preg_match($pattern, $trip->delivery_note->offloaded_date)) )
                                                @if ($trip->start_date)
                                                <hr style="margin-top:5px; margin-bottom:5px">
                                                @endif
                                                {{ \Carbon\Carbon::parse($trip->delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                            @else
                                            {{$trip->delivery_note->offloaded_date}}
                                            @endif    
                                            @endif
                                        </td>
                                         <td>
                                            {{ucfirst($trip->customer ? $trip->customer->name : "")}}
                                            @if ($trip->cargo)
                                            <hr style="margin-top:5px; margin-bottom:5px">  
                                            {{ucfirst($trip->cargo ? $trip->cargo->name : "")}}
                                            @endif 
                                        </td>
                                        <td>{{ucfirst($trip->transporter ? $trip->transporter->name : "")}}
                                            @if ($trip->driver)
                                            <hr style="margin-top:5px; margin-bottom:5px"> 
                                            {{$trip->driver->employee ? $trip->driver->employee->name : ""}} {{$trip->driver->employee ? $trip->driver->employee->surname : ""}}
                                            @endif</td>
                                        <td>
                                            @if ($trip->horse)
                                                Horse | {{ucfirst($trip->horse->horse_make ? $trip->horse->horse_make->name : "")}} {{ucfirst($trip->horse->horse_model ? $trip->horse->horse_model->name : "")}} {{ $trip->horse ? $trip->horse->identifier_label : "" }}
                                            @elseif ($trip->vehicle)
                                               Vehicle | {{ucfirst($trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "")}} {{ucfirst($trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "")}} {{ucfirst($trip->vehicle ? $trip->vehicle->registration_number : "")}}
                                            @endif
                                         
                                            @if (isset($trip->trailers) && $trip->trailers->count()>0)
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                                @foreach ($trip->trailers as $trailer)
                                                    {{ $trailer->registration_number }} 
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($from))
                                            {{$from->country ? $from->country->name : ""}} {{ $from->city }}
                                            @endif
                                            @if ($trip->loading_point)
                                                @if (isset($from))
                                                <hr style="margin-top:5px; margin-bottom:5px"> 
                                                @endif
                                                {{ $trip->loading_point ? $trip->loading_point->name : "" }}
                                            @endif
                                           
                                        </td>
                                        <td>
                                            @if (isset($to))
                                            {{$to->country ? $to->country->name : ""}} {{ $to->city }}
                                            @endif
                                            @if ($trip->offloading_point)
                                                @if (isset($to))
                                                <hr style="margin-top:5px; margin-bottom:5px">  
                                                @endif
                                                {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                            @endif
                                        </td>
                                        @if ($trip->trip_status == "Offloaded")
                                        <td class="table-success" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-success label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Scheduled")
                                        <td class="table-warning" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-warning label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loading Point")
                                        <td class="table-gray" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-gray label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Loaded")
                                        <td class="table-info" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-info label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Started")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "InTransit")
                                        <td class="table-primary" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-primary label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "OnHold")
                                        <td class="table-danger" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-danger label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Cancelled")
                                        <td class="table-light" style="padding-left: 5px; padding-right: 5px;">
                                            <span class="label label-light label-wide">{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @elseif($trip->trip_status == "Offloading Point")
                                        <td class="table-accent" style="padding-left: 5px; padding-right: 5px;" >
                                            <span class="label label-accent label-wide" >{{$trip->trip_status}} @if($trip->authorization == "approved")
                                                                                                                   
                                                                                                                @endif</span>
                                        </td>
                                        @endif
                                        <td> 
                                            @if ($trip->invoice_items->count()>0)
                                                <span class="label label-success"> {{ __('issued') }}</span>
                                            @else   
                                                <span class="label label-warning"> {{ __('pending') }}</span> 
                                            @endif
                                            <hr style="margin-top:5px; margin-bottom:5px">
                                            @php
                                                $pod = App\Models\TripDocument::where('trip_id',$trip->id)->where('title','POD')->get()->first();
                                            @endphp
                                            <span class="label label-{{isset($pod) ? "success" : "warning"}}"> {{isset($pod) ? "Submitted On: ".$pod->date : "pending"}}</span>
                                            <center>
                                                @if (isset($pod->document_number))
                                                    POD#: {{ $pod->document_number }}
                                                @endif
                                            </center>
                                        </td>
                                         <td><span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                                         <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                     <li><a href="#" wire:click.prevent="showRestore({{$trip->id}})" ><i class="fa fa-refresh color-default"></i>{{ __('Restore') }}</a></li>
                                                </ul>
                                            </div>
                                            @include('trips.delete')

                                    </td>
                                      </tr>
                                      @endif
                                      @empty
                                      <tr>
                                        <td colspan="14">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Trips Found ....') }}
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
                                            @if (isset($trips))
                                                {{ $trips->links() }} 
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

        <div data-backdrop="static" data-keyboard="false" class="modal fade" id="tripRestoreModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-danger">
                    <div class="modal-body">
                       <center> <strong>{{ __('Are you sure you want to restore this Trip?') }}</strong> </center>
                    </div>
                    <form wire:submit.prevent="update()">
                    <div class="modal-footer no-border">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fas fa-undo"></i> {{ __('Restore') }}</button>
                        </div>
                        <!-- /.btn-group -->
                    </div>
                </form>
                </div>
            </div>
        </div>
       
    </div>
