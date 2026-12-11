<div>
    <style>
        th {
            width: 30%; /* Adjust width as needed */
            /* text-align: left; */
            padding: 10px;
            /* border: 1px solid #ddd; */
        }
    </style>
    <x-loading/>
    <section class="section">
        <div class="container-fluid">
            @include('includes.messages')
            <div class="row mt-15">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Trip#') }} {{$trip->trip_number}}
                                    @if ($trip->shipment_leg && $trip->shipment_leg->shipment)
                                        <a href="{{ route('freight.jobs.show', $trip->shipment_leg->shipment->freight_job_id) }}" class="label label-info label-wide">
                                            <i class="fa fa-ship"></i> {{ __('Freight Job') }} {{ $trip->shipment_leg->shipment->freight_job?->job_number }}
                                        </a>
                                    @endif
                                </h5>
                            </div>
                        </div>
                        <div class="panel-body">

                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs border-bottom border-primary" role="tablist">
                                <li role="presentation" class="active"><a class="" href="#trips" aria-controls="trips" role="tab" data-toggle="tab" >{{ __('Trip Details') }}</a></li>
                                <li role="presentation" ><a class="" href="#origins" aria-controls="origins" role="tab" data-toggle="tab" >{{ __('Loading Points') }}</a></li>
                                <li role="presentation" ><a class="" href="#destinations" aria-controls="destinations" role="tab" data-toggle="tab" >{{ __('Offloading Points') }}</a></li>
                                <li role="presentation" ><a class="" href="#documents" aria-controls="documents" role="tab" data-toggle="tab" >{{ __('Trip Documents') }}</a></li>
                                <li role="presentation" ><a class="" href="#expenses" aria-controls="expenses" role="tab" data-toggle="tab" >{{ __('Trip Expenses') }}</a></li>
                                <li role="presentation" ><a class="" href="#delivery_note" aria-controls="delivery_note" role="tab" data-toggle="tab" >{{ __('Offloading Details') }}</a></li>
                                <li role="presentation" ><a class="" href="#locations" aria-controls="locations" role="tab" data-toggle="tab" >{{ __('Location Updates') }}</a></li>
                                <li role="presentation" ><a class="" href="#trip_updates" aria-controls="trip_updates" role="tab" data-toggle="tab" >{{ __('Trip Updates') }}</a></li>
                                <li role="presentation" ><a class="" href="#edit_history" aria-controls="edit_history" role="tab" data-toggle="tab" >{{ __('Edit History') }}</a></li>
                                <li role="presentation" ><a class="" href="#breakdowns" aria-controls="breakdowns" role="tab" data-toggle="tab" >{{ __('Incidents/Defects') }}</a></li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content bg-white pt-30">
                                <div role="tabpanel" class="tab-pane active" id="trips">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Trip Details') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">

                                                    <table class="table table-condensed mb-0 border-top table-striped">
                                                        <tbody>
                                                            <tr>
                                                                <th scope="row"> {{ __('Trip Status') }}</th>
                                                                @if ($trip->trip_status == "Offloaded")
                                                                    <td class="table-success">
                                                                        <span class="label label-success label-wide " style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "Scheduled")
                                                                    <td class="table-warning" >
                                                                        <span class="label label-warning label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "Loading Point")
                                                                    <td class="table-default" >
                                                                        <span class="label label-default label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                        @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "Started")
                                                                    <td class="table-default" >
                                                                        <span class="label label-primary label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                        @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "Loaded")
                                                                    <td class="table-info">
                                                                        <span class="label label-info label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "InTransit")
                                                                    <td class="table-primary">
                                                                        <span class="label label-primary label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "OnHold")
                                                                    <td class="table-danger">
                                                                        <span class="label label-danger label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "Offloading Point")
                                                                    <td class="table-default">
                                                                        <span class="label label-default label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @elseif($trip->trip_status == "Cancelled")
                                                                    <td class="table-default">
                                                                        <span class="label label-default label-wide" style="margin-right:5px;">{{$trip->trip_status}}</span>
                                                                        @if ($trip->trip_status_date)
                                                                       
                                                                        @if ((preg_match($pattern, $trip->trip_status_date)) )
                                                                            On {{ \Carbon\Carbon::parse($trip->trip_status_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            On {{$trip->trip_status_date}}
                                                                        @endif  
                                                                    @endif
                                                                    </td>
                                                                    @endif
        
                                                                   
                                                                  
                                                            </tr>
                                                            @if ($trip->trip_status_description)
                                                            <tr>
                                                                <th scope="row"> {{ __('Trip Status Description') }}</th>
                                                                <td>
                                                                    {{$trip->trip_status_description}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th scope="row"> {{ __('Trip#') }}</th>
                                                                <td>
                                                                    {{$trip->trip_number}}
                                                                </td>
                                                            </tr>
                                                            @php
                                                                $pod_document   = App\Models\TripDocument::where('trip_id', $trip->id)
                                                                ->where('title', 'POD')
                                                                ->first();
                                                            @endphp 
                                                            <tr>
                                                                <th scope="row">{{ __('POD#') }}</th>
                                                                <td>
                                                                    {{$pod_document?->document_number}}
                                                                </td>
                                                            </tr>
                                                            @if ($initial_fuel)
                                                            <tr>
                                                                <th scope="row">{{ __('Fuel Order#') }}</th>
                                                                <td>
                                                                    <a href="{{ route('fuels.show',$initial_fuel->id) }}" style="color:blue">{{$initial_fuel->order_number}}</a>
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th scope="row">{{ __('Transporter') }}</th>
                                                                <td>
                                                                    @if ($trip->transporter)
                                                                        <a href="{{ route('transporters.show',$trip->transporter->id) }}" style="color:blue">   {{ucfirst($trip->transporter->name)}}</a>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Trip Type') }}</th>
                                                                <td>
                                                                    {{$trip->trip_type ? $trip->trip_type->name : ""}}
                                                                </td>
                                                            </tr>
                                                            @if ($trip->cd3_number)
                                                            <tr>
                                                                <th scope="row">{{ __('CD3#') }}</th>
                                                                <td>
                                                                    {{$trip->cd3_number}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if ($trip->cd1_number)
                                                            <tr>
                                                                <th scope="row">{{ __('CD1#') }}</th>
                                                                <td>
                                                                    {{$trip->cd1_number}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if ($trip->bill_of_entry)
                                                            <tr>
                                                                <th scope="row">{{ __('Bill Of Entry #') }}</th>
                                                                <td>
                                                                    {{$trip->bill_of_entry}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if ($trip->bill_of_lading)
                                                            <tr>
                                                                <th scope="row">{{ __('BOL#') }}</th>
                                                                <td>
                                                                    {{$trip->bill_of_lading}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if ($trip->manifest_number)
                                                            <tr>
                                                                <th scope="row">{{ __('Manifest#') }}</th>
                                                                <td>
                                                                    {{$trip->manifest_number}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if (isset($trip->borders) && $trip->borders->count()>0)
                                                            <tr>
                                                                <th scope="row">{{ __('Boarder(s)') }}</th>
                                                                <td>
                                                                    @foreach ($trip->borders as $border)
                                                                        {{$border->name}} <br>
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if (isset($trip->clearing_agents) && $trip->clearing_agents->count()>0)
                                                            <tr>
                                                                <th scope="row">{{ __('Clearing Agent(s)') }}</th>
                                                                <td>
                                                                    @foreach ($trip->clearing_agents as $clearing_agent)
                                                                        <a href="{{ route('clearing_agents.show',$clearing_agent->id) }}" style="color:blue">{{$clearing_agent->name}}</a> <br>
                                                                    @endforeach
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th scope="row"> {{ __('Trip Tracking Group') }}</th>
                                                                <td>
                                                                    @if ($trip->trip_group)
                                                                        <a href="{{ route('trip_groups.show', $trip->trip_group->id) }}">  {{$trip->trip_group ? $trip->trip_group->name : "no group"}}</a>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @if ($trip->broker)
                                                            <tr>
                                                                <th scope="row">{{ __('Broker') }}</th>
                                                                <td>
                                                                    <a href="{{ route('brokers.show',$trip->broker->id) }}" style="color:blue">{{ucfirst($trip->broker ? $trip->broker->name : "")}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                           <tr>
                                                                <th scope="row">{{ __('Customer') }}</th>
                                                                <td>
                                                                    @php
                                                                        $customers = collect();

                                                                        if ($trip->trip_transport_orders && $trip->trip_transport_orders->count()) {

                                                                            $customers = $trip->trip_transport_orders
                                                                                ->map(function ($trip_transport_order) {
                                                                                    $to = $trip_transport_order->transport_order;

                                                                                    if (!$to?->customer) {
                                                                                        return null;
                                                                                    }

                                                                                    return [
                                                                                        'id'   => $to->customer->id,
                                                                                        'name' => $to->customer->name,
                                                                                        'key'  => md5($to->customer->id),
                                                                                    ];
                                                                                })
                                                                                ->filter()
                                                                                ->unique('key')
                                                                                ->values();

                                                                        } else {

                                                                            // fallback (old structure)
                                                                            if ($trip->customer) {
                                                                                $customers = collect([
                                                                                    [
                                                                                        'id'   => $trip->customer->id,
                                                                                        'name' => $trip->customer->name,
                                                                                        'key'  => md5($trip->customer->id),
                                                                                    ]
                                                                                ]);
                                                                            }
                                                                        }
                                                                    @endphp

                                                                    @forelse($customers as $customer)
                                                                        <a href="{{ route('customers.show', $customer['id']) }}" style="color:blue">
                                                                            {{ $customer['name'] }}
                                                                        </a>

                                                                        @if(!$loop->last && $customers->count() > 1)
                                                                            <hr class="my-1">
                                                                        @endif
                                                                    @empty
                                                                        -
                                                                    @endforelse
                                                                </td>
                                                            </tr>
                                                            @if ($trip->consignee)
                                                            <tr>
                                                                <th scope="row">{{ __('Consignee') }}</th>
                                                                <td>
                                                                    <a href="{{ route('consignees.show',$trip->consignee->id) }}" style="color:blue"> {{$trip->consignee ? $trip->consignee->name : ""}}</a>
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th scope="row">{{ __('Equipment') }}</th>
                                                                <td>
                                                                    @if ($trip->horse)
                                                                    Horse | <a href="{{ route('horses.show',$trip->horse->id) }}" style="color:blue">  {{ $trip->horse->identifier_label }}    {{$trip->horse->horse_make ? $trip->horse->horse_make->name : "" }} {{$trip->horse->horse_model ? $trip->horse->horse_model->name : "" }} </a>
                                                                    @elseif($trip->vehicle)
                                                                    Vehicle | <a href="{{ route('vehicles.show',$trip->vehicle->id) }}" style="color:blue"> {{ $trip->vehicle->identifier_label }}  {{$trip->vehicle->vehicle_make ? $trip->vehicle->vehicle_make->name : "" }} {{$trip->vehicle->vehicle_model ? $trip->vehicle->vehicle_model->name : "" }} </a>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row"> {{ __('Trailer(s)') }}</th>
                                                                <td>
                                                                    @if ($trip->trailers->count()>0)
                                                                    [ @foreach ($trip->trailers as $trailer)
                                                                    {{$trailer->make}} {{$trailer->model}} ({{$trailer->registration_number}}),
                                                                    @endforeach
                                                                    ]
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row"> {{ __('Driver') }}</th>
                                                                <td>
                                                                    @if ($trip->driver && $trip->driver->employee)
                                                                        <a href="{{ route('employees.show',$trip->driver->employee->id) }}" style="color:blue">  {{$trip->driver->employee->name}} {{$trip->driver->employee->surname}}</a>
                                                                    @endif
                                                                    @if ($trip->notes)
                                                                        <br>
                                                                        <strong>Driver  Notes | </strong> {{ $trip->notes }}
                                                                    @endif
                                                                    @if ($trip->driver_allowances->count()>0)
                                                                    <br>
                                                                    <strong>Allowances |</strong> <br>
                                                                        @foreach ($trip->driver_allowances as $driver_allowance)
                                                                            {{$driver_allowance->allowance ? $driver_allowance->allowance->name : ""}} {{$driver_allowance->currency ? $driver_allowance->currency->name : ""}} {{$driver_allowance->currency ? $driver_allowance->currency->symbol : ""}}{{number_format($driver_allowance->amount,2)}}, 
                                                                        @endforeach
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row"> {{ __('From') }}</th>
                                                                <td>
                                                                     @php
                                                                        $fromRoutes = collect();

                                                                        if ($trip->trip_origins && $trip->trip_origins->count()) {
                                                                            $fromRoutes = $trip->trip_origins
                                                                                ->map(function ($trip_origin) {
                                                                                    $from = $trip_origin->destination
                                                                                        ? trim(($trip_origin->destination->country?->name ?? '') . ' ' . ($trip_origin->destination->city ?? ''))
                                                                                        : null;

                                                                                    $loadingPoint = $trip_origin->loading_point?->name;

                                                                                    return [
                                                                                        'label' => trim(($from ?? '') . ' - ' . ($loadingPoint ?? ''), ' -'),
                                                                                        'key'   => md5(($from ?? '') . '|' . ($loadingPoint ?? '')),
                                                                                    ];
                                                                                })
                                                                                ->filter(fn ($item) => !empty($item['label']))
                                                                                ->unique('key')
                                                                                ->values();
                                                                        } else {
                                                                            $from = $trip->fromDestination
                                                                                ? trim(($trip->fromDestination->country?->name ?? '') . ' ' . ($trip->fromDestination->city ?? ''))
                                                                                : null;

                                                                            $loadingPoint = $trip->loading_point?->name;

                                                                            $label = trim(($from ?? '') . ' - ' . ($loadingPoint ?? ''), ' -');

                                                                            if (!empty($label)) {
                                                                                $fromRoutes = collect([
                                                                                    [
                                                                                        'label' => $label,
                                                                                        'key'   => md5(($from ?? '') . '|' . ($loadingPoint ?? '')),
                                                                                    ]
                                                                                ]);
                                                                            }
                                                                        }
                                                                    @endphp

                                                                    @forelse($fromRoutes as $route)
                                                                        {{ $route['label'] }}

                                                                        @if(!$loop->last && $fromRoutes->count() > 1)
                                                                            <hr class="my-1">
                                                                        @endif
                                                                    @empty
                                                                        -
                                                                    @endforelse
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row"> {{ __('To') }}</th>
                                                                <td>
                                                                    @php
                                                                        $toRoutes = collect();
                                                                        if ($trip->trip_destinations && $trip->trip_destinations->count()) {
                                                                            $toRoutes = $trip->trip_destinations
                                                                                ->map(function ($trip_destination) {
                                                                                    $to = $trip_destination->destination
                                                                                        ? trim(($trip_destination->destination->country?->name ?? '') . ' ' . ($trip_destination->destination->city ?? ''))
                                                                                        : null;

                                                                                    $offloadingPoint = $trip_destination->offloading_point?->name;

                                                                                    return [
                                                                                        'label' => trim(($to ?? '') . ' - ' . ($offloadingPoint ?? ''), ' -'),
                                                                                        'key'   => md5(($to ?? '') . '|' . ($offloadingPoint ?? '')),
                                                                                    ];
                                                                                })
                                                                                ->filter(fn ($item) => !empty($item['label']))
                                                                                ->unique('key')
                                                                                ->values();
                                                                        } else {
                                                                            $to = $trip->toDestination
                                                                                ? trim(($trip->toDestination->country?->name ?? '') . ' ' . ($trip->toDestination->city ?? ''))
                                                                                : null;

                                                                            $offloadingPoint = $trip->offloading_point?->name;

                                                                            $label = trim(($to ?? '') . ' - ' . ($offloadingPoint ?? ''), ' -');

                                                                            if (!empty($label)) {
                                                                                $toRoutes = collect([
                                                                                    [
                                                                                        'label' => $label,
                                                                                        'key'   => md5(($to ?? '') . '|' . ($offloadingPoint ?? '')),
                                                                                    ]
                                                                                ]);
                                                                            }
                                                                        }
                                                                    @endphp

                                                                    @forelse($toRoutes as $route)
                                                                        {{ $route['label'] }}

                                                                        @if(!$loop->last && $toRoutes->count() > 1)
                                                                            <hr class="my-1">
                                                                        @endif
                                                                    @empty
                                                                        -
                                                                    @endforelse
                                                                </td>
                                                            </tr>
                                                         
                                                            <tr>
                                                                <th scope="row">{{ __('Route') }}</th>
                                                                <td>
                                                                    {{$trip->route ? $trip->route->name : ""}}
                                                                    @if ($trip->route)
                                                                    | Rank {{$trip->route ? $trip->route->rank : ""}}
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @if ($trip->emptyrun_origin == True)
                                                                <tr>
                                                                    <th scope="row"> {{ __('Empty Run - Origin') }}</th>
                                                                    <td>
                                                                        {{ __('Starting Mileage:') }} {{$emptyrun_origin->starting_mileage ? $emptyrun_origin->starting_mileage." Kms" : ""}} <br>
                                                                        {{ __('Ending Mileage:') }} {{$emptyrun_origin->ending_mileage ? $emptyrun_origin->ending_mileage." Kms" : ""}} <br>
                                                                        {{ __('Distance :') }} {{$emptyrun_origin->distance ? $emptyrun_origin->distance." Kms" : ""}} <br>
                                                                        {{ __('Fuel Quantity:') }} {{$emptyrun_origin->fuel_quantity ? $emptyrun_origin->fuel_quantity." Litres" : ""}} <br>
                                                                        {{ __('Fuel Amount:') }} {{$emptyrun_origin->currency ? $emptyrun_origin->currency->name : ""}} {{$emptyrun_origin->currency ? $emptyrun_origin->currency->symbol : ""}}{{number_format($emptyrun_origin->fuel_amount ? $emptyrun_origin->fuel_amount : 0,2)}}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($trip->emptyrun_destination == True)
                                                                <tr>
                                                                    <th scope="row"> {{ __('Empty Run - Destination') }}</th>
                                                                    <td>
                                                                        {{ __('Starting Mileage:') }} {{$emptyrun_destination->starting_mileage ? $emptyrun_destination->starting_mileage." Kms" : ""}} <br>
                                                                        {{ __('Ending Mileage:') }} {{$emptyrun_destination->ending_mileage ? $emptyrun_destination->ending_mileage." Kms" : ""}} <br>
                                                                        {{ __('Distance :') }} {{$emptyrun_destination->distance ? $emptyrun_destination->distance." Kms" : ""}} <br>
                                                                        {{ __('Fuel Quantity:') }} {{$emptyrun_destination->fuel_quantity ? $emptyrun_destination->fuel_quantity." Litres" : ""}} <br>
                                                                        {{ __('Fuel Amount:') }} {{$emptyrun_destination->currency ? $emptyrun_destination->currency->name : ""}} {{$emptyrun_destination->currency ? $emptyrun_destination->currency->symbol : ""}}{{number_format($emptyrun_destination->fuel_amount ? $emptyrun_destination->fuel_amount : 0,2)}}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($trip->truck_stops->count()>0)
                                                                <tr>
                                                                    <th scope="row">{{ __('Recommended Truck Stops') }}</th>
                                                                    <td>
                                                                        [ 
                                                                            @foreach ($trip->truck_stops as $truck_stop)
                                                                                <i class="fas fa-map-pin" style="color:red"></i> {{ $truck_stop->name }}
                                                                            @endforeach
                                                                        ]
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            
                                                            <tr>
                                                                <th scope="row">{{ __('Departure') }}</th>
                                                                <td>
                                                                    @if ((preg_match($pattern, $trip->start_date)) )
                                                                        {{ \Carbon\Carbon::parse($trip->start_date)->format('d M Y g:i A')}}
                                                                    @else
                                                                        {{$trip->start_date}}
                                                                    @endif    
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Estimated Offloading Date') }}</th>
                                                                <td>
                                                                     @if ((preg_match($pattern, $trip->end_date)) )
                                                                        {{ \Carbon\Carbon::parse($trip->end_date)->format('d M Y g:i A')}}
                                                                    @else
                                                                        {{$trip->end_date}}
                                                                    @endif
                                                                   
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Actual Offloading Date') }}</th>
                                                                <td>
                                                                    @if ($delivery_note)
                                                                        @if ((preg_match($pattern, $delivery_note->offloaded_date)) )
                                                                        {{ \Carbon\Carbon::parse($delivery_note->offloaded_date)->format('d M Y g:i A')}}
                                                                        @else
                                                                            {{$delivery_note->offloaded_date}}
                                                                        @endif
                                                                    @endif
                                                                    
                                                                </td>
                                                            </tr>
                                                            @if (isset($trip->start_date) && isset($trip->end_date))
                                                            <tr>
                                                                <th scope="row">  {{ __('Standard Trip Duration') }}</th>
                                                                <td>
                                                                   
                                                                    @if ((preg_match($pattern, $trip->start_date)) && (preg_match($pattern, $trip->end_date)) )
                                                                    
                                                                      {{ \Carbon\Carbon::parse($trip->start_date)
                                                                        ->diff(\Carbon\Carbon::parse($trip->end_date))
                                                                        ->format('%d Day(s) %h Hour(s) %i Minute(s)') }}

                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if (isset($trip->start_date) && isset($delivery_note?->offloaded_date))
                                                            <tr>
                                                                <th scope="row">  {{ __('Actual Trip Duration') }}</th>
                                                                <td>
                                                                    @if ((preg_match($pattern, $trip->start_date)) && (preg_match($pattern, $delivery_note?->offloaded_date)) )

                                                                    {{ \Carbon\Carbon::parse($trip->start_date)
                                                                        ->diff(\Carbon\Carbon::parse($delivery_note?->offloaded_date))
                                                                        ->format('%d Day(s) %h Hour(s) %i Minute(s)') }}

                                                                   
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @if ($trip->timelines == True)
                                                                <tr>
                                                                    <th scope="row">{{ __('Timelines') }}</th>
                                                                    <td>
                                                                       Arrive @ LP: {{$trip->arrive_loading_point}} Depart LP: {{$trip->depart_loading_point}} Loading Time: {{$trip->loading_time}} 
                                                                       <br>
                                                                       Arrive @ OP: {{$trip->arrive_offloading_point}} Depart OP: {{$trip->depart_offloading_point}} Offloading Time: {{$trip->offloading_time}} 
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            
                                                            <tr>
                                                                <th scope="row"> {{ __('Starting Mileage') }}</th>
                                                                <td>
                                                                    {{$trip->starting_mileage ? $trip->starting_mileage." Kms" : ""}} 
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row"> {{ __('Starting Hours') }}</th>
                                                                <td>
                                                                    {{$trip->starting_hours ? $trip->starting_hours." Hours" : ""}} 
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Ending Mileage') }}</th>
                                                                <td>
                                                                    {{$trip->ending_mileage ? $trip->ending_mileage." Kms" : ""}} 
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Ending Hours') }}</th>
                                                                <td>
                                                                    {{$trip->ending_hours ? $trip->ending_hours." Hours" : ""}} 
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Approximate Distance') }}</th>
                                                                <td>
                                                                    {{$trip->distance ? $trip->distance." Kms" : ""}} 
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Acutual Distance') }}</th>
                                                                <td>
                                                                    
                                                                    {{$actual_distance ? $actual_distance." Kms" : ""}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Approximate Trip Fuel') }}</th>
                                                                <td>
                                                                    @if ($trip->trip_fuel)
                                                                        {{$trip->trip_fuel}} l
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Fuel Consumption Mileage') }}</th>
                                                                <td>
                                                                    {{$trip->fuel_consumption_mileage ? number_format($trip->fuel_consumption_mileage, 2)." Km/l" : ""}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">{{ __('Fuel Consumption Hours') }}</th>
                                                                <td>
                                                                   {{$trip->fuel_consumption_hours ? number_format($trip->fuel_consumption_hours,2)." H/l" : ""}}
                                                                </td>
                                                            </tr>
                                                 
                                                            <tr>
                                                                <th scope="row">{{ __('Cargo') }}</th>
                                                                <td>
                                                                    @php
                                                                                $cargos = collect();

                                                                                if ($trip->trip_transport_orders && $trip->trip_transport_orders->count()) {

                                                                                    $cargos = $trip->trip_transport_orders
                                                                                        ->map(function ($trip_transport_order) {
                                                                                            $to = $trip_transport_order->transport_order;

                                                                                            if (!$to?->cargo) {
                                                                                                return null;
                                                                                            }

                                                                                            return [
                                                                                                'id'   => $to->cargo->id,
                                                                                                'name' => $to->cargo->name,
                                                                                                'key'  => md5($to->cargo->id),
                                                                                            ];
                                                                                        })
                                                                                        ->filter()
                                                                                        ->unique('key')
                                                                                        ->values();

                                                                                } else {

                                                                                    // fallback (old structure)
                                                                                    if ($trip->cargo) {
                                                                                        $cargos = collect([
                                                                                            [
                                                                                                'id'   => $trip->cargo->id,
                                                                                                'name' => $trip->cargo->name,
                                                                                                'key'  => md5($trip->cargo->id),
                                                                                            ]
                                                                                        ]);
                                                                                    }
                                                                                }
                                                                            @endphp

                                                                            @forelse($cargos as $cargo)
                                                                                {{ $cargo['name'] }}

                                                                                @if(!$loop->last && $cargos->count() > 1)
                                                                                    <hr class="my-1">
                                                                                @endif
                                                                            @empty
                                                                                -
                                                                            @endforelse
                                                                    <br>
                                                                    @if ($trip->cargo_details)
                                                                    <strong>Additional Cargo Details | </strong>  {{ $trip->cargo_details }}
                                                                    @endif
                                                                    <br>
                                                                    @if (isset($trip->cargo))
                                                                    @if ($trip->cargo->risk == "High")
                                                                    <strong>Risk Level | </strong><span class="label label-danger"> {{ $trip->cargo ? $trip->cargo->risk : "" }}</span>
                                                                    @elseif($trip->cargo->risk == "Medium")
                                                                    <strong>Risk Level | </strong><span class="label label-warning"> {{ $trip->cargo ? $trip->cargo->risk : "" }}</span>
                                                                    @elseif($trip->cargo->risk == "Low")
                                                                    <strong>Risk Level | </strong><span class="label label-success"> {{ $trip->cargo ? $trip->cargo->risk : "" }}</span>
                                                                    @endif 
                                                                    @endif
                                                                    @if ($trip->temparature)
                                                                        <br>
                                                                        <strong>{{ __('Temperature(') }}<span>&deg;C</span>)</strong>  {{$trip->temparature}}
                                                                    @endif
                                                                    @if ($trip->volume)
                                                                        <br>
                                                                        <strong>{{ __('Volume(m') }}<sup>3</sup>)</strong>  {{$trip->volume}}
                                                                    @endif
                                                                    @if ($trip->seal_number)
                                                                        <br>
                                                                        <strong>{{ __('Seal Number(s)') }}</strong>  {{$trip->seal_number}}
                                                                    @endif
                                                                    @if ($trip->container_number)
                                                                        <br>
                                                                        <strong>{{ __('Container Number(s)') }}</strong>  {{$trip->container_number}}
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @if (isset($trip->weight))
                                                                <tr>
                                                                    <th scope="row">{{ __('Scheduled Weight') }}</th>
                                                                    <td>
                                                                        {{$trip->weight ? $trip->weight." tons" : ""}} 
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">{{ __('Loaded Weight') }}</th>
                                                                    <td>
                                                                        {{$delivery_note?->loaded_weight ? $delivery_note?->loaded_weight." tons" : ""}} 
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row">{{ __('Offloading Weight') }}</th>
                                                                    <td>
                                                                        {{$delivery_note?->offloaded_weight ? $delivery_note?->offloaded_weight." tons" : ""}} 
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if (isset($trip->cargo))
                                                            @if ($trip->cargo->type == "Solid")
                                                                <tr>
                                                                    <th scope="row"> {{ __('Secheduled Quantity') }}</th>
                                                                    <td>
                                                                        {{$trip->quantity}} {{$trip->units_of_measure?->name}}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row"> {{ __('Loaded Quantity') }}</th>
                                                                    <td>
                                                                        {{$delivery_note?->loaded_quantity ? $delivery_note?->loaded_quantity : ""}} {{$trip->units_of_measure?->name}}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th scope="row"> {{ __('Offloaded Quantity') }}</th>
                                                                    <td>
                                                                        {{$delivery_note?->offloaded_quantity ? $delivery_note?->offloaded_quantity : ""}} {{$trip->units_of_measure?->name}}
                                                                    </td>
                                                                </tr>
                                                            @elseif($trip->cargo->type == "Liquid")
                                                            <tr>
                                                                <th scope="row">Scheduled Litreage @ Ambient Temperature</th>
                                                                <td>
                                                                    {{$trip->litreage}} {{$trip->units_of_measure?->name}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Scheduled Litreage @ 20 Degrees</th>
                                                                <td>
                                                                    {{$trip->litreage_at_20}} {{$trip->units_of_measure?->name}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Loaded Litreage @ Ambient Temperature</th>
                                                                <td>
                                                                     {{$delivery_note ? $delivery_note->loaded_litreage : ""}} {{$trip->units_of_measure?->name}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Loaded Litreage @ 20 Degrees</th>
                                                                <td>
                                                                    {{$delivery_note ? $delivery_note->loaded_litreage_at_20 : ""}} {{$trip->units_of_measure?->name}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Offloaded Litreage @ Ambient Temperature</th>
                                                                <td>
                                                                    {{$delivery_note ? $delivery_note->offloaded_litreage : ""}} {{$trip->units_of_measure?->name}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Offloaded Litreage @ 20 Degrees</th>
                                                                <td>
                                                                    {{$delivery_note ? $delivery_note->offloaded_litreage_at_20 : ""}} {{$trip->units_of_measure?->name}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @endif

                                                            @if ($this->company->rates_managed_by_finance == 1)
                                                                @if (in_array('Finance', $department_names) ||  in_array('Super Admin', $role_names))
                                                                    @if (!$this->user->driver)
                                                                            <tr>
                                                                                <th scope="row">{{ __('Freight Calculation Method') }}</th>
                                                                                <td>
                                                                                    @if ($trip->freight_calculation == "rate_weight_distance")
                                                                                        Rate * Weight * Distance
                                                                                    @elseif ($trip->freight_calculation == "flat_rate")
                                                                                        Flat Rate
                                                                                    @elseif ($trip->freight_calculation == "rate_distance")
                                                                                    Rate * Distance
                                                                                    @elseif ($trip->freight_calculation == "rate_weight")
                                                                                        Rate * Weight/Litreage
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            @if ($trip->currency)
                                                                                <tr>
                                                                                    <th scope="row"> {{ __('Currency') }}</th>
                                                                                    <td>
                                                                                        {{$trip->currency ? $trip->currency->name : ""}}
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if ($trip->rate)
                                                                                <tr>
                                                                                    <th scope="row">{{ __('Customer Rate') }}</th>
                                                                                    <td>
                                                                                        {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->rate,2)}}
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if ($trip->freight)
                                                                                <tr>
                                                                                    <th scope="row">{{ __('Customer Freight') }}</th>
                                                                                    <td>
                                                                                        {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->freight,2)}}
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if (isset($trip->exchange_rate) && isset($trip->exchange_customer_freight))
                                                                                <tr>
                                                                                    <th scope="row">{{ __('Customer Freight Conversion') }}</th>
                                                                                    <td>
                                                                                        {{ __('Currency conversion:') }} {{ $this->company->currency ? $this->company->currency->name : "" }} {{ $this->company->currency ? $this->company->currency->symbol : "" }}{{ number_format($trip->exchange_customer_freight,2)}} @ {{ $trip->exchange_rate}} 
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if ($trip->transporter_rate)
                                                                                <tr>
                                                                                    <th scope="row">  {{ __('Transporter Rate') }}</th>
                                                                                    <td>
                                                                                        {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->transporter_rate,2)}}
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if ($trip->transporter_freight)
                                                                                <tr>
                                                                                    <th scope="row"> {{ __('Transporter Freight') }}</th>
                                                                                    <td>
                                                                                        {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->transporter_freight,2)}}
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if (isset($trip->exchange_rate) && (isset($trip->exchange_transporter_freight) && $trip->exchange_transporter_freight > 0))
                                                                                <tr>
                                                                                    <th scope="row">  {{ __('Transporter Freight Conversion') }}</th>
                                                                                    <td>
                                                                                        {{ __('Currency conversion:') }} {{ $this->company->currency ? $this->company->currency->name : "" }} {{ $this->company->currency ? $this->company->currency->symbol : "" }}{{ number_format($trip->exchange_transporter_freight,2)}} @ {{ $trip->exchange_rate}} 
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                               <tr>
                                                                                <th scope="row">{{ __('Trip Expenses') }}</th>
                                                                                <td>
                                                                                    @if ($total_transporter_expenses)
                                                                                    Total Transporter Expenses: {{$this->company->currency ? $this->company->currency->name : ""}} {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($total_transporter_expenses,2)}} <br>
                                                                                    @endif
                                                                                    @if ($total_customer_expenses)
                                                                                        Total Customer Expenses: {{$this->company->currency ? $this->company->currency->name : ""}} {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($total_customer_expenses,2)}} <br>
                                                                                    @endif
                                                                                    @if ($total_expenses)
                                                                                        Total Self Expenses: {{$this->company->currency ? $this->company->currency->name : ""}} {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($total_expenses,2)}} <br>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th scope="row">{{ __('Turnover') }}</th>
                                                                                <td>
                                                                                    @if ($trip->turnover)
                                                                                        {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->turnover,2)}}
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Cost Of Sales') }}</th>
                                                                                <td>
                                                                                    @if ($trip->cost_of_sales)
                                                                                        {{$default_currency?->name}} {{$default_currency?->symbol}}{{number_format($trip->cost_of_sales,2)}}
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Gross Profit') }}</th>
                                                                                <td>
                                                                                    @if ($trip->freight)
                                                                                    {{ $trip->currency ? $trip->currency->symbol : "" }}{{number_format($trip->freight,2)}}
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                         
            
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Net Profit') }}</th>
                                                                                <td>
                                                                                    @if ($trip->net_profit)
                                                                                    {{$default_currency?->name}} {{$default_currency?->symbol}}{{number_format($trip->net_profit,2)}}
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th scope="row">{{ __('Net Profit Percentage') }}</th>
                                                                                <td>
                                                                                    @if (isset($trip->net_profit_percentage))
                                                                                        {{number_format($trip->net_profit_percentage,2)}}%
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th scope="row">{{ __('Markup Percentage') }}</th>
                                                                                <td>
                                                                                    @if (isset($trip->markup_percentage))
                                                                                        {{number_format($trip->markup_percentage,2)}}%
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Cost Per Kilometer') }}</th>
                                                                                <td>
                                                                                    @if (isset($cpk))
                                                                                        {{$this->company->currency ? $this->company->currency->name : ""}}   {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($cpk,2)}} / Km
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                            @if ($trip->agent)
                                                                            <tr>
                                                                                <th scope="row">  {{ __('Agent') }}</th>
                                                                                <td>
                                                                                    <a href="{{ route('agents.show',$trip->agent->id) }}" style="color:blue">   {{$trip->agent->name}} {{$trip->agent->surname}}</a>
                                                                                </td>
                                                                            </tr>
                                                                            @endif
                                                                            @if ($trip->commission)
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Agent Commission') }}</th>
                                                                                <td>
                                                                                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->commission->amount ? $trip->commission->amount : 0,2)}} @ {{$trip->commission ? $trip->commission->commission : ""}}%
                                                                                </td>
                                                                            </tr>
                                                                            @endif

                                                                        @endif
                                                                    @endif
                                                                @else 
                                                                    @if (!$this->user->driver)
                                                                        <tr>
                                                                            <th scope="row">{{ __('Freight Calculation Method') }}</th>
                                                                            <td>
                                                                                @if ($trip->freight_calculation == "rate_weight_distance")
                                                                                    Rate * Weight * Distance
                                                                                @elseif ($trip->freight_calculation == "flat_rate")
                                                                                    Flat Rate
                                                                                @elseif ($trip->freight_calculation == "rate_distance")
                                                                                Rate * Distance
                                                                                @elseif ($trip->freight_calculation == "rate_weight")
                                                                                    Rate * Weight/Litreage
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        @if ($trip->currency)
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Currency') }}</th>
                                                                                <td>
                                                                                    {{$trip->currency ? $trip->currency->name : ""}}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        @if ($trip->rate)
                                                                            <tr>
                                                                                <th scope="row">{{ __('Customer Rate') }}</th>
                                                                                <td>
                                                                                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->rate,2)}}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        @if ($trip->freight)
                                                                            <tr>
                                                                                <th scope="row">{{ __('Customer Freight') }}</th>
                                                                                <td>
                                                                                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->freight,2)}}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        @if (isset($trip->exchange_rate) && isset($trip->exchange_customer_freight))
                                                                            <tr>
                                                                                <th scope="row">{{ __('Customer Freight Conversion') }}</th>
                                                                                <td>
                                                                                    {{ __('Currency conversion:') }} {{ $this->company->currency ? $this->company->currency->name : "" }} {{ $this->company->currency ? $this->company->currency->symbol : "" }}{{ number_format($trip->exchange_customer_freight,2)}} @ {{ $trip->exchange_rate}} 
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        @if ($trip->transporter_rate)
                                                                            <tr>
                                                                                <th scope="row">  {{ __('Transporter Rate') }}</th>
                                                                                <td>
                                                                                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->transporter_rate,2)}}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        @if ($trip->transporter_freight)
                                                                            <tr>
                                                                                <th scope="row"> {{ __('Transporter Freight') }}</th>
                                                                                <td>
                                                                                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->transporter_freight,2)}}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        @if (isset($trip->exchange_rate) && (isset($trip->exchange_transporter_freight) && $trip->exchange_transporter_freight > 0))
                                                                            <tr>
                                                                                <th scope="row">  {{ __('Transporter Freight Conversion') }}</th>
                                                                                <td>
                                                                                    {{ __('Currency conversion:') }} {{ $this->company->currency ? $this->company->currency->name : "" }} {{ $this->company->currency ? $this->company->currency->symbol : "" }}{{ number_format($trip->exchange_transporter_freight,2)}} @ {{ $trip->exchange_rate}} 
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                        <tr>
                                                                            <th scope="row">{{ __('Trip Expenses') }}</th>
                                                                            <td>
                                                                                @if ($total_transporter_expenses)
                                                                                Total Transporter Expenses: {{$this->company->currency ? $this->company->currency->name : ""}} {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($total_transporter_expenses,2)}} <br>
                                                                                @endif
                                                                                @if ($total_customer_expenses)
                                                                                    Total Customer Expenses: {{$this->company->currency ? $this->company->currency->name : ""}} {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($total_customer_expenses,2)}} <br>
                                                                                @endif
                                                                                @if ($total_expenses)
                                                                                    Total Self Expenses: {{$this->company->currency ? $this->company->currency->name : ""}} {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($total_expenses,2)}} <br>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="row">{{ __('Turnover') }}</th>
                                                                            <td>
                                                                                @if ($trip->turnover)
                                                                                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->turnover,2)}}
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="row"> {{ __('Cost Of Sales') }}</th>
                                                                            <td>
                                                                                @if ($trip->cost_of_sales)
                                                                                    {{$default_currency?->name}} {{$default_currency?->symbol}}{{number_format($trip->cost_of_sales,2)}}
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="row"> {{ __('Gross Profit') }}</th>
                                                                            <td>
                                                                                @if ($trip->freight)
                                                                                {{ $trip->currency ? $trip->currency->symbol : "" }}{{number_format($trip->freight,2)}}
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        

                                                                        <tr>
                                                                            <th scope="row"> {{ __('Net Profit') }}</th>
                                                                            <td>
                                                                                @if ($trip->net_profit)
                                                                                {{$default_currency?->name}} {{$default_currency?->symbol}}{{number_format($trip->net_profit,2)}}
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="row">{{ __('Net Profit Percentage') }}</th>
                                                                            <td>
                                                                                @if (isset($trip->net_profit_percentage))
                                                                                    {{number_format($trip->net_profit_percentage,2)}}%
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="row">{{ __('Markup Percentage') }}</th>
                                                                            <td>
                                                                                @if (isset($trip->markup_percentage))
                                                                                    {{number_format($trip->markup_percentage,2)}}%
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th scope="row"> {{ __('Cost Per Kilometer') }}</th>
                                                                            <td>
                                                                                @if (isset($cpk))
                                                                                    {{$this->company->currency ? $this->company->currency->name : ""}}   {{$this->company->currency ? $this->company->currency->symbol : ""}}{{number_format($cpk,2)}} / Km
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                       
                                                                        @if ($trip->agent)
                                                                        <tr>
                                                                            <th scope="row">  {{ __('Agent') }}</th>
                                                                            <td>
                                                                                <a href="{{ route('agents.show',$trip->agent->id) }}" style="color:blue">   {{$trip->agent->name}} {{$trip->agent->surname}}</a>
                                                                            </td>
                                                                        </tr>
                                                                        @endif
                                                                        @if ($trip->commission)
                                                                        <tr>
                                                                            <th scope="row"> {{ __('Agent Commission') }}</th>
                                                                            <td>
                                                                                {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip->commission->amount ? $trip->commission->amount : 0,2)}} @ {{$trip->commission ? $trip->commission->commission : ""}}%
                                                                            </td>
                                                                        </tr>
                                                                        @endif
                                                                @endif
                                                            @endif
                                                            @if ($trip->comments)
                                                            <tr>
                                                                <th scope="row"> {{ __('Trip Comments') }}</th>
                                                                <td>
                                                                    {{$trip->comments}}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <th scope="row"> {{ __('Authorization') }}</th>
                                                                <td>
                                                                    <span class="label label-{{($trip->authorization == 'approved') ? 'success' : (($trip->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($trip->authorization == 'approved') ? 'approved' : (($trip->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                                                </td>
                                                            </tr>
                                                            @if ($trip->reason)
                                                                <tr>
                                                                    <th scope="row">{{ __('Authorization Comments') }}</th>
                                                                    <td>
                                                                        {{$trip->reason}}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if (isset($trip->authorized_by_id))
                                                                <tr>
                                                                    <th scope="row">   {{ __('Authorized By') }}</th>
                                                                    <td>
                                                                       
                                                                        {{ $authorizer->name }} {{ $authorizer->surname }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>  

                                                   
                                                  
                                               
                                                    <br>
                                                    <br>
                                                    <!-- /.col-xs-12 -->
                                                  

                                                </div>



                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->

                                        </div>

                                    </div>

                                </div>
                                <!-- /.tab-pane -->


                                <div role="tabpanel" class="tab-pane " id="origins">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Loading Points') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.origins', ['trip' => $trip])
                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->

                                        </div>

                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane " id="destinations">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Offloading Points') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.destinations', ['trip' => $trip])
                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->

                                        </div>

                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane " id="documents">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Trip Document(s)') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.documents', ['trip' => $trip])

                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->

                                        </div>

                                    </div>
                                </div>
                           
                                <div role="tabpanel" class="tab-pane" id="expenses">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Trip Expenses') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.expenses', ['trip' => $trip])
                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                             
                                <div role="tabpanel" class="tab-pane " id="delivery_note">
                                    @livewire('trips.delivery-notes', ['trip' => $trip])
                                </div>
                                <div role="tabpanel" class="tab-pane " id="locations">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Trip Location Update(s)') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.locations', ['trip' => $trip])
                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->
                                        </div>

                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane " id="trip_updates">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Trip Update(s)') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.trip-updates', ['trip' => $trip])
                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->
                                        </div>

                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane " id="edit_history">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Edit History') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.edit-history', ['trip' => $trip], key('trip-edit-history-'.$trip->id))
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane " id="breakdowns">
                                    <div class="col-md-12 p-n">
                                        <div class="col-md-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading">
                                                    <div class="panel-title">
                                                        <h5>{{ __('Trip Incident(s)') }}</h5>
                                                    </div>
                                                </div>
                                                <div class="panel-body overflow-x-auto">
                                                   @livewire('trips.breakdowns', ['trip' => $trip])
                                                </div>
                                                <!-- /.panel-body -->
                                            </div>
                                            <!-- /.panel -->
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="btn-group pull-right mt-10" >
                                            <div class="row" style="float: right; padding-right:30px">
                                                <a href="#"  onclick="goBack()" class="btn btn-default" ><i class="fas fa-arrow-left color-default"></i> <strong>{{ __('Back') }}</strong> </a> 
                                                @if ($trip->authorization == "pending" || $trip->authorization == "rejected")
                                                <a href="#" wire:click="authorize({{$trip->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a>    
                                                @endif
                                            </div>
                                        </div>
                                       
                                    </div>
                                </div>
                               
                            </div>
                            <!-- /.tab-content -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-md-12 -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="authorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Trip') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="updateAuthorization()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Authorize') }}</label>
                    <select class="form-control" wire:model.debounce.300ms="authorize" required>
                        <option value="">{{ __('Select Decision') }}</option>
                        <option value="approved">{{ __('Approve') }}</option>
                        <option value="rejected">{{ __('Reject') }}</option>
                    </select>
                        @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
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
    <!--Trip Status Modal-->
 

    

 
</div>
