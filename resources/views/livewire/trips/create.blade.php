<div>
    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('New Trip Schedule') }}</h5>
                                <small style="color: green">{{ __('Asterisk') }} <span style="color: red">(*)</span> {{ __('sign indicates all mandatory fields. You should and cannot save trip form without completing those fields.') }}</small>
                            </div>
                            
                        </div>
                        <div class="panel-body">

                            @if (session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            @if ($driver_capture_id)
                                <div class="alert alert-info">
                                    <i class="fa fa-truck"></i>
                                    {{ __('Creating this trip from driver capture') }} <strong>{{ $driver_capture_ref }}</strong>.
                                    The driver's details are filled in; add the rates, freight and anything else, then save.
                                    The driver's POD files will be attached to the trip.
                                    <a href="{{ route('trip_captures.index') }}">{{ __('Back to Driver Captures') }}</a>
                                </div>
                                @error('driver_capture_id') <div class="alert alert-danger">{{ $message }}</div> @enderror
                            @endif

                            <form wire:submit.prevent="store()" class="p-20" enctype="multipart/form-data">
                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Order Details') }}</strong></h6>
                                <div class="mb-10">
                                    <input type="checkbox" wire:model.debounce.300ms="attach_transport_order"   class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Attach Transport Order(s)') }}</label>
                                    <br>
                                    <small style="color: green">{{ __('Attach a pre-created transport order or attach multiple pre-created transport orders') }}</small>
                                    @error('attach_transport_order') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                @if ($attach_transport_order == True)

                                <div class="mt-30 mb-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                    <div class="form-group">
                                        <label for="trip_type">
                                            <a href="{{ route('transport_orders.index') }}" target="_blank" style="color: blue">{{ __('Transport Orders') }}</a>
                                            <span class="required text-danger">*</span>
                                        </label>
                                        <select class="form-control" wire:model.debounce.300ms="selectedTransportOrder.0" required size="4">
                                            <option value="" disabled>{{ __('Select Transport Order') }}</option>
                                            @foreach ($transport_orders as $transport_order)
                                                <option value="{{ $transport_order->id }}"
                                                    @if(in_array($transport_order->id, $selectedTransportOrder ?? []) && ($selectedTransportOrder[0] ?? null) != $transport_order->id) 
                                                        disabled 
                                                    @endif
                                                    >
                                                    {{$transport_order->transport_order_number}}
                                                    Customer: {{ $transport_order->customer?->name }} Cargo: {{ $transport_order->cargo?->name }} Weight: {{ $transport_order->weight ? $transport_order->weight."t" : "" }} 
                                                    @if ($transport_order->quantity)
                                                        Qty: {{ $transport_order->quantity }}{{ $transport_order->units_of_measure?->name }}
                                                    @elseif($transport_order->litreage)
                                                        Litreage: {{ $transport_order->litreage }}{{ $transport_order->units_of_measure?->name }}
                                                    @endif
                                                    @if ($company->rates_managed_by_finance == 0 || ($company->rates_managed_by_finance == 1 && (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))))
                                                        Freight:  {{$transport_order->currency->name}} {{$transport_order->currency->symbol}}{{number_format($transport_order->freight ?: 0,2)}}
                                                    @endif
                                                    Order Status: {{ $transport_order->status }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small><a href="{{ route('transport_orders.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transport Order') }}</a></small> <a href="#" wire:click.prevent="refresh('transport_orders')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        @error('selectedTransportOrder.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="row">
                                        @if (isset($trip_type[0]) && $trip_type[0] != "Local")
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Allocated Weight(t)') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_weight.0" placeholder="{{ __('Allocated Weight (Tons)') }}"  />
                                                    @error('allocated_weight.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                @if (isset($cargo_type[0]) && $cargo_type[0] == "Solid")
                                                    <div class="form-group">
                                                    <label for="trip_ref">{{ __('Allocated Qty') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_quantity.0" placeholder="{{ __('Allocated Quantity') }}"  />
                                                    @error('allocated_quantity.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                                @elseif(isset($cargo_type[0]) && $cargo_type[0] == "Solid")
                                                    <div class="form-group">
                                                        <label for="trip_ref">{{ __('Allocated Litreage') }}</label>
                                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_litreage.0" placeholder="{{ __('Allocated Litreage (Tons)') }}"  />
                                                        @error('allocated_litreage.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Unit Of Measure') }}</label>
                                                    <select class="form-control" wire:model.debounce.300ms="allocated_units_of_measure_id.0">
                                                        <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                        @foreach ($units_of_measures as $units_of_measure)
                                                            <option value="{{$units_of_measure->id}}">{{$units_of_measure->name}} {{$units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : ""}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('allocated_units_of_measure_id.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Bill Of Entry') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="boe.0" placeholder="{{ __('Enter BOE') }}"  />
                                                    @error('boe.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        @else
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Allocated Weight(t)') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_weight.0" placeholder="{{ __('Allocated Weight (Tons)') }}"  />
                                                    @error('allocated_weight.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                @if (isset($cargo_type[0]) && $cargo_type[0] == "Solid")
                                                    <div class="form-group">
                                                    <label for="trip_ref">{{ __('Allocated Qty') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_quantity.0" placeholder="{{ __('Allocated Quantity') }}"  />
                                                    @error('allocated_quantity.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                                @elseif(isset($cargo_type[0]) && $cargo_type[0] == "Solid")
                                                    <div class="form-group">
                                                        <label for="trip_ref">{{ __('Allocated Litreage') }}</label>
                                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_litreage.0" placeholder="{{ __('Allocated Litreage (Tons)') }}"  />
                                                        @error('allocated_litreage.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>
                                                @endif
                                                
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Unit Of Measure') }}</label>
                                                    <select class="form-control" wire:model.debounce.300ms="allocated_units_of_measure_id.0">
                                                        <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                        @foreach ($units_of_measures as $units_of_measure)
                                                            <option value="{{$units_of_measure->id}}">{{$units_of_measure->name}} {{$units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : ""}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('allocated_units_of_measure_id.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        @endif
                                       
                                    </div>
                                </div>
                                @foreach ($to_inputs as $key => $value)
                                <div class="mt-30 mb-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                    <div class="form-group">
                                        <label for="trip_type">
                                            <a href="{{ route('transport_orders.index') }}" target="_blank" style="color: blue">{{ __('Transport Orders') }}</a>
                                            <span class="required text-danger">*</span>
                                        </label>
                                        <select class="form-control" wire:model.debounce.300ms="selectedTransportOrder.{{$value}}" required size="4">
                                            <option value="" disabled>{{ __('Select Transport Order') }}</option>
                                            @foreach ($transport_orders as $transport_order)
                                                <option value="{{ $transport_order->id }}"
                                                    @if(in_array($transport_order->id, $selectedTransportOrder ?? []) && ($selectedTransportOrder[$value] ?? null) != $transport_order->id) 
                                                        disabled 
                                                    @endif
                                                    >
                                                    {{$transport_order->transport_order_number}}
                                                    Customer: {{ $transport_order->customer?->name }} Cargo: {{ $transport_order->cargo?->name }} Weight: {{ $transport_order->weight ? $transport_order->weight."t" : "" }} 
                                                    @if ($transport_order->quantity)
                                                        Qty: {{ $transport_order->quantity }}{{ $transport_order->units_of_measure?->name }}
                                                    @elseif($transport_order->litreage)
                                                        Litreage: {{ $transport_order->litreage }}{{ $transport_order->units_of_measure?->name }}
                                                    @endif
                                                    @if ($company->rates_managed_by_finance == 0 || ($company->rates_managed_by_finance == 1 && (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))))
                                                        Freight:  {{$transport_order->currency->name}} {{$transport_order->currency->symbol}}{{number_format($transport_order->freight ?: 0,2)}}
                                                    @endif
                                                    Order Status: {{ $transport_order->status }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small><a href="{{ route('transport_orders.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transport Order') }}</a></small> <a href="#" wire:click.prevent="refresh('transport_orders')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        @error('selectedTransportOrder.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="row">

                                        @if (isset($trip_type[0]) && $trip_type[0] != "Local")
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="trip_ref">{{ __('Allocated Weight(t)') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_weight.{{$value}}" placeholder="{{ __('Allocated Weight (Tons)') }}"  />
                                                @error('allocated_weight.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                              @if (isset($cargo_type[$value]) && $cargo_type[$value] == "Solid")
                                                <div class="form-group">
                                                <label for="trip_ref">{{ __('Allocated Qty') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_quantity.{{$value}}" placeholder="{{ __('Allocated Quantity') }}"  />
                                                @error('allocated_quantity.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                            @elseif(isset($cargo_type[$value]) && $cargo_type[$value] == "Solid")
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Allocated Litreage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_litreage.{{$value}}" placeholder="{{ __('Allocated Litreage (Tons)') }}"  />
                                                    @error('allocated_litreage.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            @endif
                                            
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_ref">{{ __('Unit Of Measure') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="allocated_units_of_measure_id.{{$value}}">
                                                    <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                    @foreach ($units_of_measures as $units_of_measure)
                                                        <option value="{{$units_of_measure->id}}">{{$units_of_measure->name}} {{$units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : ""}}</option>
                                                    @endforeach
                                                </select>
                                                @error('allocated_units_of_measure_id.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                         <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_ref">{{ __('Bill Of Entry') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="boe.{{$value}}" placeholder="{{ __('Enter BOE') }}"  />
                                                @error('boe.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group " style="margin-top:32%">
                                                <button class="btn btn-danger btn-rounded btn-xs"    wire:click.prevent="toRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                        @else
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="trip_ref">{{ __('Allocated Weight(t)') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_weight.{{$value}}" placeholder="{{ __('Allocated Weight (Tons)') }}"  />
                                                @error('allocated_weight.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                              @if (isset($cargo_type[$value]) && $cargo_type[$value] == "Solid")
                                                <div class="form-group">
                                                <label for="trip_ref">{{ __('Allocated Qty') }}</label>
                                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_quantity.{{$value}}" placeholder="{{ __('Allocated Quantity') }}"  />
                                                @error('allocated_quantity.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                            @elseif(isset($cargo_type[$value]) && $cargo_type[$value] == "Solid")
                                                <div class="form-group">
                                                    <label for="trip_ref">{{ __('Allocated Litreage') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allocated_litreage.{{$value}}" placeholder="{{ __('Allocated Litreage (Tons)') }}"  />
                                                    @error('allocated_litreage.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                                </div>
                                            @endif
                                            
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_ref">{{ __('Unit Of Measure') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="allocated_units_of_measure_id.{{$value}}">
                                                    <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                    @foreach ($units_of_measures as $units_of_measure)
                                                        <option value="{{$units_of_measure->id}}">{{$units_of_measure->name}} {{$units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : ""}}</option>
                                                    @endforeach
                                                </select>
                                                @error('allocated_units_of_measure_id.'.$value) <span class="text-danger error">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group " style="margin-top:32%">
                                                <button class="btn btn-danger btn-rounded btn-xs"    wire:click.prevent="toRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                        @endif
                                        
                                        
                                    </div>
                                </div>
                                @endforeach
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="toAdd({{$i}})"> <i class="fa fa-plus"></i>{{ __('Transport Order') }}</button>
                                        </div>
                                    </div>
                                </div>
                                @elseif($attach_transport_order == False)

                                <div class="mb-10">
                                    <input type="checkbox" wire:model.debounce.300ms="with_deal"   class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Attach a deal to this transport order') }}</label>
                                    <br>
                                    <small style="color: green">{{ __('A Deal is a transport allocation, contract, or movement commitment awarded by a customer to a transporter') }}</small>
                                    @error('with_deal') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                @if (!is_null($with_deal) && $with_deal == True)
                                    <div class="form-group">
                                        <label for="trip_type">
                                            <a href="{{ route('deals.index') }}" target="_blank" style="color: blue">{{ __('Deals') }}</a>
                                            <span class="required text-danger">*</span>
                                        </label>
                                        <select class="form-control" wire:model.debounce.300ms="selectedDeal" required size="4">
                                            <option value="">{{ __('Select Deal') }}</option>
                                            @foreach ($deals as $deal)
                                                <option value="{{ $deal->id }}">{{ $deal->deal_number }} {{ $deal->reference }} {{ $deal->customer?->name }} {{ $deal->cargo?->name }}  {{ $deal->weight ? "Weight:".$deal->weight."t" : "" }} {{ $deal->litreage ? "Litreage:".$deal->litreage."l" : "" }} Qty: {{ $deal->quantity }} {{ $deal->units_of_measure?->name }} Start Date :{{ $deal->start_date }} Expiry Date: {{ $deal->end_date }}</option>
                                            @endforeach
                                        </select>
                                        <small><a href="{{ route('deals.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Deal') }}</a></small> <a href="#" wire:click.prevent="refresh('deals')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        @error('selectedDeal') <span class="text-danger error">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                     <div class="mb-10">
                                    <input type="checkbox" wire:model.debounce.300ms="with_quotation"   class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Attach a quotation') }}</label>
                                    @error('with_quotation') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                @if ($with_quotation == True)
                                    <div class="form-group">
                                        <label for="trip_type">
                                            <a href="{{ route('quotations.index') }}" target="_blank" style="color: blue">{{ __('Quotations') }}</a>
                                            <span class="required text-danger">*</span>
                                        </label>
                                        <select class="form-control" wire:model.debounce.300ms="selectedQuotation" required>
                                            <option value="">{{ __('Select Quotation') }}</option>
                                            @foreach ($quotations as $quotation)
                                                <option value="{{ $quotation->id }}">{{ $quotation->quotation_number }}{{ $quotation->custom_ref ? " / ".$quotation->custom_ref : "" }} {{ $quotation->customer ? $quotation->customer->name : "" }} {{$quotation->currency ? $quotation->currency->name : ""}} {{$quotation->currency ? $quotation->currency->symbol : ""}}{{number_format($quotation->total ? $quotation->total : 0, 2)}}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedQuotation') <span class="text-danger error">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="trip_ref">{{ __('Custom Reference') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="trip_ref" placeholder="{{ __('Custom Trip Reference#') }}"  />
                                            @error('trip_ref') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <!-- Trip Type -->
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="trip_type">
                                                <a href="{{ route('trip_types.index') }}" target="_blank" style="color: blue">{{ __('Trip Types') }}</a>
                                                <span class="required text-danger">*</span>
                                            </label>
                                            <select class="form-control" wire:model.debounce.300ms="selectedTripType" required>
                                                <option value="">{{ __('Select Trip Type') }}</option>
                                                @foreach ($trip_types as $trip_type)
                                                    <option value="{{ $trip_type->id }}">{{ $trip_type->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedTripType') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                
                                    <!-- Trip Reference -->
                                   
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="trip_type">{{ __('Trip Haulage') }}</a>
                                            </label>
                                            <select class="form-control" wire:model.debounce.300ms="haulage_type" {{$trip_type_name != "Local" ? "disabled" : ""}}>
                                                <option value="">{{ __('Select Option') }}</option>
                                                <option value="short_haul">{{ __('Short Haul') }}</option>
                                                <option value="long_haul">{{ __('Long Haul') }}</option>
                                            </select>
                                            @error('haulage_type') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <!-- Trip Group -->
                                </div>
                                
                                <!-- Return Trip Search -->
                                @if ($trip_type_name == 'Return')

                                    <div class="form-group">
                                        <label for="trips">{{ __('All Trips') }}</label>
                                        <input type="text" wire:model.lazy="searchTrip" placeholder="{{ __('Search with trip#, trip reference, horse reg#...') }}" class="form-control">
                                        <select class="form-control" wire:model.debounce.300ms="selectedTrip" size="4">
                                            <option value="">{{ __('Select Initial Trip') }}</option>
                                                @if ($trips)
                                                @foreach ($trips as $initial_trip)
                                                <option value="{{ $initial_trip->id }}" 
                                                    {{ isset($trip) && $initial_trip->id == $trip->id ? 'disabled' : '' }}
                                                    >
                                                    {{ $initial_trip->trip_number }}{{ $initial_trip->trip_ref ? '/' . $initial_trip->trip_ref : '' }} {{ $initial_trip->start_date ? " | ".$initial_trip->start_date : "" }} 
                                                    @if ($initial_trip->customer)
                                                        {{ $initial_trip->customer->name ? " | ".$initial_trip->customer->name : "" }} 
                                                    @endif 
                                                    @if ($initial_trip->horse)
                                                        {{ $initial_trip->horse->identifier_label }}
                                                    @endif
                                                    @if ($from = $this->getDestination($initial_trip->from))
                                                        @if ($from)
                                                            @if ($from->country)
                                                                {{  $from->country->name ? " | ".$from->country->name : "" }}
                                                            @endif
                                                             {{ $from->city ?? '' }}
                                                        @endif    
                                                    
                                                    @endif
                                                    {{ $initial_trip->loading_point ? '(' . $initial_trip->loading_point->name . ')' : '' }} -
                                                    @if ($to = $this->getDestination($initial_trip->to))
                                                        @if ($to)

                                                            @if ($to->country)
                                                                {{  $to->country->name ? $to->country->name : "" }}
                                                            @endif
                                                        @endif
                                                        {{ $to->city ?? '' }}
                                                    @endif
                                                     {{ $initial_trip->offloading_point ? '(' . $initial_trip->offloading_point->name . ')' : '' }}
                                                    
                                                </option>
                                                @endforeach
                                                @endif
                                        </select>
                                        <small>{{ __('Select the initial trip to link with the return trip') }}</small>
                                        @error('selectedTrip') <span class="text-danger error">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                                
                                <!-- Borders & Clearing Agents Section -->
                                @if (in_array($trip_type_name, ['Intransit', 'Cross Border', 'Inward', 'Outward', 'Return']))
                                    <div class="row">
                                        <!-- Borders and Clearing Agents are independent lists
                                             (e.g. one border crossed, with a port agent AND a border agent) -->
                                        <div class="col-md-6">
                                            <div class="row">
                                                <!-- Border(s) -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="borders">
                                                            <a href="{{ route('borders.index') }}" target="_blank" style="color: blue">{{ __('Border(s)') }}</a>
                                                        </label>
                                                        <select class="form-control" wire:model.debounce.300ms="selectedBorder.0">
                                                            <option value="">{{ __('Select Border') }}</option>
                                                            @if (!is_null($selectedTripType))
                                                                @foreach ($borders as $border)
                                                                    <option value="{{ $border->id }}">{{ $border->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('selectedBorder.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>

                                                    @foreach ($border_inputs as $key => $value)
                                                        <div class="row mb-10" wire:key="border-input-{{ $value }}">
                                                            <div class="col-xs-10 col-md-10" style="padding-right: 0;">
                                                                <select class="form-control" wire:model.debounce.300ms="selectedBorder.{{ $value }}">
                                                                    <option value="">{{ __('Select Border') }}</option>
                                                                    @if (!is_null($selectedTripType))
                                                                        @foreach ($borders as $border)
                                                                            <option value="{{ $border->id }}">{{ $border->name }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                                @error('selectedBorder.' . $value) <span class="text-danger error">{{ $message }}</span> @enderror
                                                            </div>
                                                            <div class="col-xs-2 col-md-2" style="margin-top:3px;">
                                                                <button class="btn btn-danger btn-rounded btn-sm" wire:click.prevent="borderRemove({{ $key }})">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @endforeach

                                                    <small>
                                                        <a href="{{ route('borders.index') }}" target="_blank">
                                                            <i class="fa fa-plus-square-o"></i> {{ __('New Border') }}
                                                        </a>
                                                    </small>
                                                    <a href="#" wire:click.prevent="refresh('borders')" class="float-end">
                                                        <i class="fa fa-refresh"></i>
                                                    </a>
                                                    <div class="form-group text-end mt-10">
                                                        <button class="btn btn-success btn-rounded btn-sm" wire:click.prevent="borderAdd({{ $b }})">
                                                            <i class="fa fa-plus"></i> {{ __('Border') }}
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Clearing Agent(s) -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="clearing_agents">
                                                            <a href="{{ route('clearing_agents.index') }}" target="_blank" style="color: blue">{{ __('Clearing Agent(s)') }}</a>
                                                        </label>
                                                        <select class="form-control" wire:model.debounce.300ms="clearing_agent_id.0">
                                                            <option value="">{{ __('Select Agent') }}</option>
                                                            @foreach ($clearing_agents as $clearing_agent)
                                                                <option value="{{ $clearing_agent->id }}">{{ $clearing_agent->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('clearing_agent_id.0') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>

                                                    @foreach ($clearing_agent_inputs as $key => $value)
                                                        <div class="row mb-10" wire:key="clearing-agent-input-{{ $value }}">
                                                            <div class="col-xs-10 col-md-10" style="padding-right: 0;">
                                                                <select class="form-control" wire:model.debounce.300ms="clearing_agent_id.{{ $value }}">
                                                                    <option value="">{{ __('Select Agent') }}</option>
                                                                    @foreach ($clearing_agents as $clearing_agent)
                                                                        <option value="{{ $clearing_agent->id }}">{{ $clearing_agent->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('clearing_agent_id.' . $value) <span class="text-danger error">{{ $message }}</span> @enderror
                                                            </div>
                                                            <div class="col-xs-2 col-md-2" style="margin-top:3px;">
                                                                <button class="btn btn-danger btn-rounded btn-sm" wire:click.prevent="clearingAgentRemove({{ $key }})">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @endforeach

                                                    <small>
                                                        <a href="{{ route('clearing_agents.index') }}" target="_blank">
                                                            <i class="fa fa-plus-square-o"></i> {{ __('New Clearing Agent') }}
                                                        </a>
                                                    </small>
                                                    <a href="#" wire:click.prevent="refresh('clearing_agents')" class="float-end">
                                                        <i class="fa fa-refresh"></i>
                                                    </a>
                                                    <div class="form-group text-end mt-10">
                                                        <button class="btn btn-success btn-rounded btn-sm" wire:click.prevent="clearingAgentAdd({{ $ca }})">
                                                            <i class="fa fa-plus"></i> {{ __('Clearing Agent') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                
                                        <!-- CD Numbers -->
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="cd3_number">{{ __('CD3 Number') }}</label>
                                                        <input type="text" class="form-control" wire:model.debounce.300ms="cd3_number" placeholder="{{ __('Enter CD3 Number') }}">
                                                        @error('cd3_number') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="boe">{{ __('Bill Of Entry #') }}</label>
                                                        <input type="text" class="form-control" wire:model.debounce.300ms="bill_of_entry" placeholder="{{ __('Enter BOE #') }}">
                                                        @error('bill_of_entry') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="bill_of_lading">{{ __('BOL#') }}</label>
                                                        <input type="text" class="form-control" wire:model.debounce.300ms="bill_of_lading" placeholder="{{ __('Enter BOL #') }}">
                                                        @error('bill_of_lading') <span class="text-danger error">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    @if ($trip_type_name == 'Outward')
                                                        <div class="form-group">
                                                            <label for="cd1_number">{{ __('CD1 Number') }}</label>
                                                            <input type="text" class="form-control" wire:model.debounce.300ms="cd1_number" placeholder="{{ __('Enter CD1 Number') }}">
                                                            @error('cd1_number') <span class="text-danger error">{{ $message }}</span> @enderror
                                                        </div>
                                                    @else
                                                        <div class="form-group">
                                                            <label for="manifest_number">{{ __('Manifest Number') }}</label>
                                                            <input type="text" class="form-control" wire:model.debounce.300ms="manifest_number" placeholder="{{ __('Enter Manifest Number') }}" @if($sage_integration_active) disabled @endif>
                                                            @error('manifest_number') <span class="text-danger error">{{ $message }}</span> @enderror
                                                            @if($sage_integration_active)
                                                                <small class="text-muted">{{ __('Locked while the Sage integration is active - this number becomes the Sage Project ID and cannot be changed here.') }}</small>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="customer"><a href="{{ route('customers.index') }}" target="_blank" style="color: blue">{{ __('Customer(s)') }}</a><span class="required" style="color: red">*</span></label>
                                          <select class="form-control" wire:model.debounce.300ms="customer_id" required>
                                              <option value="">{{ __('Select Customer') }}</option>
                                              @foreach ($customers as $customer)
                                                  <option value="{{$customer->id}}">{{$customer->name}}</option>
                                              @endforeach
                                          </select>
                                            @error('customer_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small><a href="{{ route('customers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Customer') }}</a></small> <a href="#" wire:click.prevent="refresh('customers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name"><a href="{{route('consignors.index')}}" style="color: blue" target="_blank">{{ __('Consignors') }}</a></label>
                                            <select class="form-control" wire:model.debounce.300ms="consignor_id">
                                                <option value="">{{ __('Select Consignor') }}</option>
                                                @foreach ($consignors as $consignor)
                                                    <option value="{{$consignor->id}}">{{$consignor->name}}</option>
                                                @endforeach
                                            </select>
                                            <small>  <a href="{{ route('consignors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Consignor') }}</a></small> <a href="#" wire:click.prevent="refresh('consignors')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('consignor_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name"><a href="{{route('consignees.index')}}" style="color: blue" target="_blank">{{ __('Consignees') }}</a></label>
                                            <select class="form-control" wire:model.debounce.300ms="consignee_id">
                                                <option value="">{{ __('Select Consignee') }}</option>
                                                @foreach ($consignees as $consignee)
                                                    <option value="{{$consignee->id}}">{{$consignee->name}}</option>
                                                @endforeach
                                            </select>
                                            <small>  <a href="{{ route('consignees.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Consignee') }}</a></small> <a href="#" wire:click.prevent="refresh('consignees')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @error('consignee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="customer"><a href="{{ route('brokers.index') }}" target="_blank" style="color: blue">{{ __('Broker(s)') }}</a></label>
                                          <select class="form-control" wire:model.debounce.300ms="selectedBroker">
                                              <option value="">{{ __('Select Broker') }}</option>
                                              @foreach ($brokers as $broker)
                                                  <option value="{{$broker->id}}">{{$broker->name}}</option>
                                              @endforeach
                                          </select>
                                            @error('selectedBroker') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small>  <a href="{{ route('brokers.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Broker') }}</a></small> <a href="#" wire:click.prevent="refresh('brokers')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="exampleInputEmail13"><a href="{{ route('agents.index') }}" target="_blank" style="color: blue">{{ __('Agent(s)') }}</a></label>
                                           <select wire:model.debounce.300ms="agent_id" class="form-control" >
                                               <option value="">{{ __('Select Agent') }}</option>
                                               @foreach ($agents as $agent)
                                                   <option value="{{$agent->id}}">{{$agent->name}} {{$agent->surname}} {{$agent->idnumber}}</option>
                                               @endforeach
                                           </select>
                                                @error('agent_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('agents.index') }}" target="_blank" ><i class="fa fa-plus-square-o"></i> {{ __('New Agent') }}</a></small> <a href="#" wire:click.prevent="refresh('agents')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        @if ($agent_id != "")
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">{{ __('Commission') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="commission" placeholder="%"  />
                                                    @error('commission') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">{{ __('Amount') }}</label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="commission_amount" placeholder="$" />
                                                    @error('commission_amount') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        @endif    
                                    </div>
                                    @if (!$attach_transport_order)
                                    <div class="col-md-4">
                                        <div class="form-group" title="Freight invoice number(s) travelling with the cargo - shown on the manifest under Invoice #(s). With a transport order attached, enter them on the order instead.">
                                            <label for="invoice_numbers">{{ __('Freight Invoice #(s)') }}</label>
                                            <input type="text" class="form-control" wire:model.debounce.300ms="invoice_numbers" placeholder="{{ __('e.g. INV-1001, INV-1002') }}">
                                            @error('invoice_numbers') <span class="text-danger error">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                 
                                <div class="mb-10">
                                   <input type="checkbox" wire:model.debounce.300ms="with_cargos"   class="line-style" />
                                   <label for="one" class="radio-label">{{ __('With Cargo') }}</label>
                                   @error('with_cargos') <span class="text-danger error">{{ $message }}</span>@enderror
                               </div>
                               @if ($with_cargos == True)
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="customer"><a href="{{ route('cargos.index') }}" target="_blank" style="color: blue">{{ __('Cargo(s)') }}</a><span class="required" style="color: red">*</span></label>
                                          <select class="form-control" wire:model.debounce.300ms="selectedCargo" required {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                              <option value="">{{ __('Select Cargo') }}</option>
                                              @foreach ($cargos as $cargo)
                                                  <option value="{{$cargo->id}}">{{$cargo->name}} {{$cargo->sku}}</option>
                                              @endforeach
                                          </select>
                                            @error('selectedCargo') <span class="text-danger error">{{ $message }}</span>@enderror
                                            @if ($with_deal && $selectedDeal)
                                                <small style="color: grey">{{ __('Cargo is set by the selected deal and cannot be changed.') }}</small>
                                            @else
                                            <small>  <a href="{{ route('cargos.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Cargo') }}</a></small> <a href="#" wire:click.prevent="refresh('cargos')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="additional">{{ __('Additional Cargo Details') }}</label>
                                            <input type="text"  class="form-control" wire:model.debounce.300ms="cargo_details" placeholder="{{ __('Additional Remarks') }}">
                                            @error('cargo_details') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Gross Weight(t)') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="weight" placeholder="{{ __('Gross Weight') }}" >
                                            @error('weight') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Net Weight(t)') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="net_weight" placeholder="{{ __('Net Weight') }}" >
                                            @error('net_weight') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                @if (!is_null($selectedCargo))
                             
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
                                            <label for="customer">{{ __('Units Of Measure') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                                <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                    @foreach ($units_of_measures as $units_of_measure)
                                                        <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                    @endforeach
                                            </select>
                                            @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    @elseif ($cargo_type == "Liquid")
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="litreage">{{ __('Litreage') }}</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="litreage" placeholder="{{ __('Enter Litreage') }}" >
                                            @error('litreage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="customer">{{ __('Units Of Measure') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                                <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                    @foreach ($units_of_measures as $units_of_measure)
                                                        <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                    @endforeach
                                            </select>
                                            @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    @endif
                                </div>
                               
                                @endif
                                @if ($cargo_type == "Solid")
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Volume(m') }}<sup>3</sup>)</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="volume" placeholder="{{ __('Cargo Volume') }}" >
                                            @error('volume') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Temparature(') }}<span>&deg;C</span>)</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="temparature" placeholder="{{ __('Cargo Temparature') }}" >
                                            @error('temparature') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Container Number(s)') }}</label>
                                            <input type="text"  class="form-control" wire:model.debounce.300ms="container_number" placeholder="{{ __('Seperate Container#s by ,') }}" >
                                            @error('container_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Seal Number(s)') }}</label>
                                            <input type="text"  class="form-control" wire:model.debounce.300ms="seal_number" placeholder="{{ __('Seperate Seal#s by ,') }}" >
                                            @error('seal_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                               </div>
                               @endif
                            @endif

                            @if (
                                $company->rates_managed_by_finance == 0 || 
                                ($company->rates_managed_by_finance == 1 && 
                                (in_array('Finance', $department_names) || in_array('Super Admin', $role_names)))
                                )
                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Freight Calculation Method') }}</strong><span class="required" style="color: red">*</span></h6>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-10">
                                                
                                                <input type="radio" wire:model.debounce.300ms="freight_calculation" value="flat_rate"  class="line-style" required />
                                                <label for="one" class="radio-label">{{ __('Flat Rate') }}</label>
                                                <input type="radio" wire:model.debounce.300ms="freight_calculation" value="rate_weight"  class="line-style" required />
                                                <label for="one" class="radio-label">{{ __('Rate * Weight/Litreage') }}</label>
                                                <input type="radio" wire:model.debounce.300ms="freight_calculation" value="rate_weight_distance"  class="line-style" required />
                                                <label for="one" class="radio-label">{{ __('Rate * Distance * Weight/Litreage') }}</label>
                                                <input type="radio" wire:model.debounce.300ms="freight_calculation" value="rate_distance"  class="line-style" required />
                                                <label for="one" class="radio-label">{{ __('Rate * Distance') }}</label>
                                                @error('freight_calculation') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                            @if (isset($freight_calculation) && isset($cargo_type) )
                                                {{-- Liquid: Ambient vs 20°C is chosen at trip status update, not at scheduling --}}
                                                @if (($freight_calculation == "rate_weight" || $freight_calculation == "rate_weight_distance") && $cargo_type == "Solid")
                                                    <div class="mb-10">
                                                        <caption style="color: green">{{ __('Select what to use to calculate freight') }}<span class="required" style="color: red">*</span>.</caption> <br>
                                                        <input type="radio" wire:model.debounce.300ms="calculation_measurement" value="weight"  class="line-style" required />
                                                        <label for="one" class="radio-label">{{ __('Weight') }}</label>
                                                        @error('calculation_measurement') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                @endif
                                            @endif
                                           
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('currencies.index') }}" target="_blank" style="color: blue">{{ __('Currencies') }}
                                                    @if ($rate)
                                                        <span class="required" style="color: red">*</span>
                                                    @endif    
                                                    </a>
                                                </label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedCurrency" {{$rate ? "required" : ""}}  {{ !isset($company->currency_id) ? "disabled" : ""  }} >
                                                    <option value="">{{ __('Select Currency') }}</option>
                                                    @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedCurrency') <span class="text-danger error">{{ $message }}</span>@enderror
                                                @if (!isset($company->currency_id))
                                                <small style="color:red">{{ __('Default company trading currency not set') }}</small>
                                                <br>
                                                @endif
                                                <small>  <a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small> <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                            @if (!is_null($selectedCurrency))
                                            @if ($company)
                                                @if ($selectedCurrency != $company->currency_id)
                                                <div class="form-group">
                                                    <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="Exchange Rate {{$selected_currency ? "From ".$selected_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
                                                    @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small style="color: green">{{$selected_currency ? " 1 ".$selected_currency->name." is how much in" : ""}} {{$company->currency ? $company->currency->name." ?" : ""}}</small>
                                                    <small>{{$exchange_customer_freight ? "The customer converted amount is: ".$exchange_customer_freight : ""}}</small> <br>
                                                    <small>{{$exchange_transporter_freight ? "The transporter converted amount is: ".$exchange_transporter_freight : ""}}</small>
                                                </div> 
                                                @endif
                                            @endif
                                            @endif
                                        </div>
                                    </div>
                                   
                                    <h6 class="underline mt-20 mb-20"><strong>{{ __('Freight Agreements') }}</strong></h6>
                                    <div class="form-group" >
                                        <label for="name">{{ __('Trip Rates (Customers)') }}</label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="with_customer_rates" value="rates" name="optradio_customer" >{{ __('Predefined Rates') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="with_customer_rates" value="custom" name="optradio_customer">{{ __('Custom Rate') }}
                                        </label>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            @if (!is_null($with_customer_rates))
                                                @if ($with_customer_rates == "rates")
                                                <div class="form-group">
                                                    <label for="customer"><a href="{{ route('rates.index') }}" target="_blank" style="color: blue">{{ __('Rates') }}</a><span class="required" style="color: red">*</span></label>
                                                  <select class="form-control" wire:model.debounce.300ms="selectedDefinedCustomerRate" required>
                                                      <option value="">{{ __('Select Rate') }}</option>
                                                      @foreach ($defined_customer_rates as $rate)
                                                          {{ $this->getDestination($rate->from) ? $this->getDestination($rate->from)->country->name : ""}}
                                                          <option value="{{$rate->id}}">{{ $rate->freight_calculation }} {{ $rate->cargo ? $rate->cargo->name : "" }} {{ $rate->weight ? $rate->weight."tons" : ""}} {{ $rate->litreage ? $rate->litreage."litres" : ""}} | {{ $this->getDestination($rate->from)->country ? $this->getDestination($rate->from)->country->name : "" }} {{ $this->getDestination($rate->from)->city}} {{ $rate->loading_point ? $rate->loading_point->name : "" }}  - {{ $this->getDestination($rate->to)->country ? $this->getDestination($rate->to)->country->name : "" }} {{ $this->getDestination($rate->to)->city}} {{$rate->offloading_point ? $rate->offloading_point->name : ""}} {{$rate->distance ? $rate->distance."Kms" : ""}} | {{$rate->currency ? $rate->currency->name : ""}} {{$rate->currency ? $rate->currency->symbol : ""}}{{$rate->rate}}</option>
                                                      @endforeach
                                                  </select>
                                                    @error('selectedDefinedCustomerRate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                  
                                                    @if (in_array('Finance', $department_names) || in_array('Management', $rank_names) || in_array('Super Admin', $role_names))
                                                    <small>  <a href="{{ route('rates.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Rate') }}</a></small> <a href="#" wire:click.prevent="refresh('rates')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    @endif
                                                </div>
                                                @elseif($with_customer_rates == "custom")
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Rate') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="rate" placeholder="{{ __('Enter Rate') }}" >
                                                    @error('rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                @endif
                                            @endif
                                           
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="weight">{{ __('Freight') }}</label>
                                                <input type="number" step="any" min="0" class="form-control"  wire:model.debounce.300ms="freight" disabled placeholder="{{ __('Enter Freight') }}"  >
                                                @error('freight') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
    
                                        <!-- /.col-md-6 -->
                                    </div>
                                   
                                    <div class="mb-10">
                                        <input type="checkbox" wire:model.debounce.300ms="transporter_agreement"   class="line-style" />
                                        <label for="one" class="radio-label">{{ __('Add Transporter Freight') }}</label>
                                        @error('transporter_agreement') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                    @if ($transporter_agreement == True)
                                    <div class="form-group" >
                                        <label for="name">{{ __('Trip Rates (Transporter)') }}</label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="with_transporter_rates" value="rates" name="optradio_transporter" >{{ __('Predefined Rates') }}
                                          </label>
                                          <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="with_transporter_rates" value="custom" name="optradio_transporter">{{ __('Custom Rate') }}
                                          </label>
                                    </div>
                                    <div class="row">
                                      
                                        <div class="col-md-6">
                                                  @if (!is_null($with_transporter_rates))
                                                @if ($with_transporter_rates == "rates")
                                                <div class="form-group">
                                                    <label for="customer"><a href="{{ route('rates.index') }}" target="_blank" style="color: blue">{{ __('Rates') }}</a><span class="required" style="color: red">*</span></label>
                                                  <select class="form-control" wire:model.debounce.300ms="selectedDefinedTransporterRate" required>
                                                      <option value="">{{ __('Select Rate') }}</option>
                                                      @foreach ($defined_transporter_rates as $rate)
                                                        <option value="{{$rate->id}}">{{ $rate->freight_calculation }} {{ $rate->cargo ? $rate->cargo->name : "" }} {{ $rate->weight ? $rate->weight."tons" : ""}} {{ $rate->litreage ? $rate->litreage."litres" : ""}} | {{ $this->getDestination($rate->from)->country ? $this->getDestination($rate->from)->country->name : "" }} {{ $this->getDestination($rate->from)->city}} {{ $rate->loading_point ? $rate->loading_point->name : "" }}  - {{ $this->getDestination($rate->to)->country ? $this->getDestination($rate->to)->country->name : "" }} {{ $this->getDestination($rate->to)->city}} {{$rate->offloading_point ? $rate->offloading_point->name : ""}} {{$rate->distance ? $rate->distance."Kms" : ""}} | {{$rate->currency ? $rate->currency->name : ""}} {{$rate->currency ? $rate->currency->symbol : ""}}{{$rate->rate}}</option>
                                                      @endforeach
                                                  </select>
                                                    @error('selectedDefinedTransporterRate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('rates.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Rate') }}</a></small> <a href="#" wire:click.prevent="refresh('rates')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                                @elseif($with_transporter_rates == "custom")
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Rate') }}</label>
                                                    <input type="number" step="any" min="0" max="{{ $rate }}"  class="form-control"  wire:model.debounce.300ms="transporter_rate" placeholder="{{ __('Enter Transporter Rate') }}" >
                                                    @error('transporter_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    @if ($transporter_rate > $rate)
                                                    <small style="color: red"> {{ __('Transporter agreed rate cannot be greater than customer agreed rate.') }}</small>
                                                @endif
                                                </div>
                                                @endif
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="weight">{{ __('Freight') }}</label>
                                                <input type="number" step="any" min="0"  max="{{ $freight }}" class="form-control"  wire:model.debounce.300ms="transporter_freight" placeholder="{{ __('Transporter Freight') }}" />
                                                @error('transporter_freight') <span class="text-danger error">{{ $message }}</span>@enderror
                                                @if ($transporter_freight > $freight)
                                                    <small style="color: red"> {{ __('Transporter agreed freight cannot be greater than customer agreed freight.') }}</small>
                                                @endif
                                            </div>
                                        </div>
    
                                        <!-- /.col-md-6 -->
                                    </div>
                                    @endif
                                @endif

                                <hr>
                                
                               <h6 class="underline mt-20 mb-20"><strong>{{ __('Location Details') }}</strong></h6>
                                <div class="mb-15 mt-15">
                                   <input type="checkbox" wire:model.debounce.300ms="multiple_destinations"   class="line-style" />
                                   <label for="one" class="radio-label">{{ __('Add multiple loading / offloading points') }}</label>
                                   @error('multiple_destinations') <span class="text-danger error">{{ $message }}</span>@enderror
                                </div>
                                @if ($multiple_destinations == False)
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('From') }}</a><span class="required" style="color: red">*</span></label>
                                                <input type="text" wire:model.debounce.300ms="searchFrom" placeholder="{{ __('Search origin locations...') }}" class="form-control">
                                                <select class="form-control" wire:model.debounce.300ms="selectedFrom" size="4" required>
                                                    <option value="">{{ __('Select From Location') }}</option>
                                                    @foreach ($from_destinations as $destination)
                                                        <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{$destination->city}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedFrom') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="customer"><a href="{{ route('loading_points.index') }}" target="_blank" style="color: blue">{{ __('Loading Point(s)') }}</a></label>
                                                <input type="text" wire:model.debounce.300ms="searchLoadingPoint" placeholder="{{ __('Search loading points...') }}" class="form-control">
                                                <select class="form-control" wire:model.debounce.300ms="loading_point_id"  size="4">
                                                    <option value="">{{ __('Select Loading Point') }}</option>
                                                    @foreach ($loading_points as $loading_point)
                                                    <option value="{{$loading_point->id}}">{{ucfirst($loading_point->name)}}</option>
                                                    @endforeach
                                                </select>
                                                @error('loading_point_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loading Point') }}</a></small> <a href="#" wire:click.prevent="refresh('loading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="destination"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                                <input type="text" wire:model.debounce.300ms="searchTo" placeholder="{{ __('Search destination locations...') }}" class="form-control">
                                                <select class="form-control" wire:model.debounce.300ms="selectedTo" size="4" required>
                                                    <option value="">{{ __('Select To Location') }}</option>
                                                    @foreach ($to_destinations as $destination)
                                                        <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedTo') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="destination"><a href="{{ route('offloading_points.index') }}" target="_blank" style="color: blue">{{ __('Offloading Point(s)') }}</a></label>
                                                <input type="text" wire:model.debounce.300ms="searchOffloadingPoint" placeholder="{{ __('Search offloading points...') }}" class="form-control">
                                                <select class="form-control" wire:model.debounce.300ms="offloading_point_id" size="4" >
                                                    <option value="">{{ __('Select Offloading Point') }}</option>
                                                    @foreach ($offloading_points as $offloading_point)
                                                        <option value="{{$offloading_point->id}}">{{ucfirst($offloading_point->name)}}</option>
                                                    @endforeach
                                                </select>
                                                @error('offloading_point_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small>  <a href="{{ route('offloading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Offloading Points') }}</a></small> <a href="#" wire:click.prevent="refresh('offloading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mt-15 mb-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="origin"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('From') }}</a><span class="required" style="color: red">*</span></label>
                                                    <input type="text" wire:model.debounce.300ms="searchFrom" placeholder="{{ __('Search origin locations...') }}" class="form-control">
                                                    <select class="form-control" wire:model.debounce.300ms="destinations_selectedFrom.0" size="4" required>
                                                        <option value="">{{ __('Select From Location') }}</option>
                                                        @foreach ($from_destinations as $destination)
                                                            <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('destinations_selectedFrom.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="destination"><a href="{{ route('loading_points.index') }}" target="_blank" style="color: blue">{{ __('Loading Point(s)') }}</a></label>
                                                    <input type="text" wire:model.debounce.300ms="searchOffloadingPoint" placeholder="{{ __('Search loading points...') }}" class="form-control">
                                                    <select class="form-control" wire:model.debounce.300ms="destinations_loading_point_id.0" size="4" >
                                                        <option value="">{{ __('Select Loading Point') }}</option>
                                                        @foreach ($loading_points as $loading_point)
                                                            <option value="{{$loading_point->id}}">{{ucfirst($loading_point->name)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('destinations_loading_point_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loading Points') }}</a></small> <a href="#" wire:click.prevent="refresh('loading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(t)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_weight.0" placeholder="{{ __('Loading Weight') }}" >
                                                    @error('loaded_weight.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Loading Date') }}</label>
                                                    <input type="date"  class="form-control" wire:model.debounce.300ms="loading_date.0" placeholder="{{ __('Loading Date') }}" >
                                                    @error('loading_date.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            @if ($cargo_type == "Solid")
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Quantity') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_quantity.0" placeholder="{{ __('Loading Qty') }}" >
                                                        @error('loaded_quantity.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="customer">{{ __('Units Of Measure') }}</label>
                                                        <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                                            <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                                @foreach ($units_of_measures as $units_of_measure)
                                                                    <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                                @endforeach
                                                        </select>
                                                        @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            @elseif($cargo_type == "Liquid")
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">Litreage @ Ambient Meter</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_litreage.0" placeholder="Loading Litreage @ Ambient" >
                                                        @error('loaded_litreage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">Litreage @ 20°C Meter</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_litreage_at_20.0" placeholder="Loading Litreage @ 20" >
                                                        @error('loaded_litreage_at_20.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="dip_litreage">Litreage @ Ambient Dips</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_dip_litreage.0" placeholder="Dips @ Ambient" >
                                                        @error('loaded_dip_litreage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="dip_litreage_at_20">Litreage @ 20°C Dips</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_dip_litreage_at_20.0" placeholder="Dips @ 20°C" >
                                                        @error('loaded_dip_litreage_at_20.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                            @endif
                                            <div class="{{ $cargo_type == 'Solid' ? 'col-md-3' : 'col-md-6' }}">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Rate') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_rate.0" placeholder="{{ __('Loading Rate') }}" >
                                                    @error('loaded_rate.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="{{ $cargo_type == 'Solid' ? 'col-md-3' : 'col-md-6' }}">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Freight') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_freight.0" placeholder="{{ __('Loading Freight') }}" >
                                                    @error('loaded_freight.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach ($origins_inputs as $key => $value)
                                        <div class="mt-15 mb-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="origin"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                                        <input type="text" wire:model.debounce.300ms="searchTo" placeholder="{{ __('Search origin locations...') }}" class="form-control">
                                                        <select class="form-control" wire:model.debounce.300ms="destinations_selectedFrom.{{$value}}" size="4" required>
                                                            <option value="">{{ __('Select From Location') }}</option>
                                                            @foreach ($from_destinations as $destination)
                                                                <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('destinations_selectedFrom.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('origins')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="origin"><a href="{{ route('loading_points.index') }}" target="_blank" style="color: blue">{{ __('Loading Point(s)') }}</a></label>
                                                        <input type="text" wire:model.debounce.300ms="searchLoadingPoint" placeholder="{{ __('Search loading points...') }}" class="form-control">
                                                        <select class="form-control" wire:model.debounce.300ms="destinations_loading_point_id.{{$value}}" size="4" >
                                                            <option value="">{{ __('Select Loading Point') }}</option>
                                                            @foreach ($loading_points as $loading_point)
                                                                <option value="{{$loading_point->id}}">{{ucfirst($loading_point->name)}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('destinations_loading_point_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Loading Points') }}</a></small> <a href="#" wire:click.prevent="refresh('loading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Weight(t)') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_weight.{{$value}}" placeholder="{{ __('Loading Weight(t)') }}" >
                                                        @error('loaded_weight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Loading Date') }}</label>
                                                        <input type="date"  class="form-control" wire:model.debounce.300ms="loading_date.{{$value}}" placeholder="{{ __('Loading Date') }}" >
                                                        @error('loading_date.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                @if ($cargo_type == "Solid")
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="weight">{{ __('Quantity') }}</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_quantity.{{$value}}" placeholder="{{ __('Loading Qty') }}" >
                                                            @error('loaded_quantity.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="customer">{{ __('Units Of Measure') }}</label>
                                                            <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                                                <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                                    @foreach ($units_of_measures as $units_of_measure)
                                                                        <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                                    @endforeach
                                                            </select>
                                                            @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                @elseif($cargo_type == "Liquid")
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="weight">Litreage @ Ambient Meter</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_litreage.{{$value}}" placeholder="Loading Litreage @ Ambient" >
                                                            @error('loaded_litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="weight">Litreage @ 20°C Meter</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_litreage_at_20.{{$value}}" placeholder="Loading Litreage @ 20" >
                                                            @error('loaded_litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="dip_litreage">Litreage @ Ambient Dips</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_dip_litreage.{{$value}}" placeholder="Dips @ Ambient" >
                                                            @error('loaded_dip_litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="dip_litreage_at_20">Litreage @ 20°C Dips</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_dip_litreage_at_20.{{$value}}" placeholder="Dips @ 20°C" >
                                                            @error('loaded_dip_litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                @endif
                                                <div class="{{ $cargo_type == 'Solid' ? 'col-md-3' : 'col-md-6' }}">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Rate') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_rate.{{$value}}" placeholder="{{ __('Loading Rate') }}" >
                                                        @error('loaded_rate.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="{{ $cargo_type == 'Solid' ? 'col-md-2' : 'col-md-5' }}">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Freight') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="loaded_freight.{{$value}}" placeholder="{{ __('Loading Freight') }}" >
                                                        @error('loaded_freight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group" style="margin-top:30%">
                                                        <label for=""></label>
                                                        <button class="btn btn-danger btn-rounded btn-xs" style="marging-left:-25px"   wire:click.prevent="removeOrigin({{$key}})"> <i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="row mt-10 mb-15">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="addOrigin({{$or}})"> <i class="fa fa-plus"></i> {{ __('Loading Point') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-15 mb-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="destination"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                                    <input type="text" wire:model.debounce.300ms="searchTo" placeholder="{{ __('Search destination locations...') }}" class="form-control">
                                                    <select class="form-control" wire:model.debounce.300ms="destinations_selectedTo.0" size="4" required>
                                                        <option value="">{{ __('Select To Location') }}</option>
                                                        @foreach ($to_destinations as $destination)
                                                            <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('destinations_selectedTo.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="destination"><a href="{{ route('offloading_points.index') }}" target="_blank" style="color: blue">{{ __('Offloading Point(s)') }}</a></label>
                                                    <input type="text" wire:model.debounce.300ms="searchOffloadingPoint" placeholder="{{ __('Search offloading points...') }}" class="form-control">
                                                    <select class="form-control" wire:model.debounce.300ms="destinations_offloading_point_id.0" size="4" >
                                                        <option value="">{{ __('Select Offloading Point') }}</option>
                                                        @foreach ($offloading_points as $offloading_point)
                                                            <option value="{{$offloading_point->id}}">{{ucfirst($offloading_point->name)}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('destinations_offloading_point_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('offloading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Offloading Points') }}</a></small> <a href="#" wire:click.prevent="refresh('offloading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Weight(t)') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_weight.0" placeholder="{{ __('Offloading Weight') }}" >
                                                    @error('offloaded_weight.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                             <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Offloading Date') }}</label>
                                                        <input type="date"  class="form-control" wire:model.debounce.300ms="offloading_date.0" placeholder="{{ __('Offloading Date') }}" >
                                                        @error('offloading_date.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="row">
                                            @if ($cargo_type == "Solid")
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Quantity') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_quantity.0" placeholder="{{ __('Offloading Qty') }}" >
                                                        @error('offloaded_quantity.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="customer">{{ __('Units Of Measure') }}</label>
                                                        <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                                            <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                                @foreach ($units_of_measures as $units_of_measure)
                                                                    <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                                @endforeach
                                                        </select>
                                                        @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            @elseif($cargo_type == "Liquid")
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">Litreage @ Ambient Meter</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_litreage.0" placeholder="Offloading Litreage @ Ambient" >
                                                        @error('offloaded_litreage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">Litreage @ 20°C Meter</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_litreage_at_20.0" placeholder="Offloading Litreage @ 20" >
                                                        @error('offloaded_litreage_at_20.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="dip_litreage">Litreage @ Ambient Dips</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_dip_litreage.0" placeholder="Dips @ Ambient" >
                                                        @error('offloaded_dip_litreage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="dip_litreage_at_20">Litreage @ 20°C Dips</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_dip_litreage_at_20.0" placeholder="Dips @ 20°C" >
                                                        @error('offloaded_dip_litreage_at_20.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="shoretank_litreage">Shoretank Reading @ Ambient</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_shoretank_litreage.0" placeholder="Shoretank @ Ambient" >
                                                        @error('offloaded_shoretank_litreage.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="shoretank_litreage_at_20">Shoretank Reading @ 20°C</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_shoretank_litreage_at_20.0" placeholder="Shoretank @ 20°C" >
                                                        @error('offloaded_shoretank_litreage_at_20.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Rate') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_rate.0" placeholder="{{ __('Offloading Rate') }}" >
                                                    @error('offloaded_rate.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="weight">{{ __('Freight') }}</label>
                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_freight.0" placeholder="{{ __('Offloading Freight') }}" >
                                                    @error('offloaded_freight.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @foreach ($destinations_inputs as $key => $value)
                                        <div class="mt-15 mb-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="destination"><a href="{{ route('destinations.index') }}" target="_blank" style="color: blue">{{ __('To') }}</a><span class="required" style="color: red">*</span></label>
                                                        <input type="text" wire:model.debounce.300ms="searchTo" placeholder="{{ __('Search destination locations...') }}" class="form-control">
                                                        <select class="form-control" wire:model.debounce.300ms="destinations_selectedTo.{{$value}}" size="4" required>
                                                            <option value="">{{ __('Select To Location') }}</option>
                                                            @foreach ($to_destinations as $destination)
                                                                <option value="{{$destination->id}}">{{$destination->country ? $destination->country->name : ""}} {{ucfirst($destination->city)}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('destinations_selectedTo.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> <a href="#" wire:click.prevent="refresh('destinations')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="destination"><a href="{{ route('offloading_points.index') }}" target="_blank" style="color: blue">{{ __('Offloading Point(s)') }}</a></label>
                                                        <input type="text" wire:model.debounce.300ms="searchOffloadingPoint" placeholder="{{ __('Search offloading points...') }}" class="form-control">
                                                        <select class="form-control" wire:model.debounce.300ms="destinations_offloading_point_id.{{$value}}" size="4" >
                                                            <option value="">{{ __('Select Offloading Point') }}</option>
                                                            @foreach ($offloading_points as $offloading_point)
                                                                <option value="{{$offloading_point->id}}">{{ucfirst($offloading_point->name)}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('destinations_offloading_point_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('offloading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Offloading Points') }}</a></small> <a href="#" wire:click.prevent="refresh('offloading_points')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Weight(t)') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_weight.{{$value}}" placeholder="{{ __('Offloading Weight(t)') }}" >
                                                        @error('offloaded_weight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                 <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Offloading Date') }}</label>
                                                        <input type="date"  class="form-control" wire:model.debounce.300ms="offloading_date.{{$value}}" placeholder="{{ __('Offloading Date') }}" >
                                                        @error('offloading_date.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                @if ($cargo_type == "Solid")
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="weight">{{ __('Quantity') }}</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_quantity.{{$value}}" placeholder="{{ __('Offloading Qty') }}" >
                                                            @error('offloaded_quantity.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="customer">{{ __('Units Of Measure') }}</label>
                                                            <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" {{ ($with_deal && $selectedDeal) ? 'disabled' : '' }}>
                                                                <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                                    @foreach ($units_of_measures as $units_of_measure)
                                                                        <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                                    @endforeach
                                                            </select>
                                                            @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                @elseif($cargo_type == "Liquid")
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="weight">Litreage @ Ambient Meter</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_litreage.{{$value}}" placeholder="Offloading Litreage @ Ambient" >
                                                            @error('offloaded_litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="weight">Litreage @ 20°C Meter</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_litreage_at_20.{{$value}}" placeholder="Offloading Litreage @ 20" >
                                                            @error('offloaded_litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="dip_litreage">Litreage @ Ambient Dips</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_dip_litreage.{{$value}}" placeholder="Dips @ Ambient" >
                                                            @error('offloaded_dip_litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="dip_litreage_at_20">Litreage @ 20°C Dips</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_dip_litreage_at_20.{{$value}}" placeholder="Dips @ 20°C" >
                                                            @error('offloaded_dip_litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="shoretank_litreage">Shoretank Reading @ Ambient</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_shoretank_litreage.{{$value}}" placeholder="Shoretank @ Ambient" >
                                                            @error('offloaded_shoretank_litreage.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="shoretank_litreage_at_20">Shoretank Reading @ 20°C</label>
                                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_shoretank_litreage_at_20.{{$value}}" placeholder="Shoretank @ 20°C" >
                                                            @error('offloaded_shoretank_litreage_at_20.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Rate') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_rate.{{$value}}" placeholder="{{ __('Offloading Rate') }}" >
                                                        @error('offloaded_rate.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="weight">{{ __('Freight') }}</label>
                                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="offloaded_freight.{{$value}}" placeholder="{{ __('Offloading Freight') }}" >
                                                        @error('offloaded_freight.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group" style="margin-top:30%">
                                                        <label for=""></label>
                                                        <button class="btn btn-danger btn-rounded btn-xs" style="marging-left:-25px"   wire:click.prevent="removeDestination({{$key}})"> <i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="row mt-10 mb-15">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="addDestination({{$d}})"> <i class="fa fa-plus"></i>{{ __('Offloading Point') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif


                                

                                  <hr>

                                @endif
                                
                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Transportation Details') }}</strong></h6>
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="start_date">{{ __('Start Date') }}<span class="required" style="color: red">*</span></label>
                                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="start_date" placeholder="{{ __('Enter Start Date') }}" required>
                                                @error('start_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="end_date">{{ __('Est End Date') }}<span class="required" style="color: red">*</span></label>
                                                <input type="datetime-local" class="form-control" wire:model.debounce.300ms="end_date" placeholder="{{ __('Estimate End Date') }}" required>
                                                @error('end_date') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="customer">{{ __('Trip Status') }}<span class="required" style="color: red">*</span></label>
                                                <select class="form-control" wire:model.debounce.300ms="selectedStatus" required>
                                                    <option value="">{{ __('Select Status') }}</option>
                                                        <option value="Scheduled">{{ __('Scheduled') }}</option>
                                                        <option value="Started">{{ __('Started') }}</option>
                                                        <option value="Loading Point">{{ __('Loading Point') }}</option>
                                                        <option value="Loaded">{{ __('Loaded') }}</option>
                                                        <option value="InTransit">{{ __('InTransit') }}</option>
                                                        <option value="Offloading Point">{{ __('Offloading Point') }}</option>
                                                        <option value="Offloaded">{{ __('Offloaded') }}</option>
                                                        <option value="OnHold">{{ __('OnHold') }}</option>
                                                        <option value="Cancelled">{{ __('Cancelled') }}</option>
                                                </select>
                                                @error('selectedStatus') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="trip_group">
                                                    <a href="{{ route('trip_groups.index') }}" target="_blank" style="color: blue">{{ __('Trips Tracking Groups') }}</a>
                                                </label>
                                                <select class="form-control" wire:model.debounce.300ms="trip_group_id">
                                                    <option value="">{{ __('Select Trips Tracking Group') }}</option>
                                                    @foreach ($trip_groups as $trip_group)
                                                        <option value="{{ $trip_group->id }}">{{ $trip_group->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('trip_group_id') <span class="text-danger error">{{ $message }}</span> @enderror
                                                <small>
                                                    <a href="{{ route('trip_groups.index') }}" target="_blank">
                                                        <i class="fa fa-plus-square-o"></i> {{ __('New Trips Tracking Group') }}
                                                    </a>
                                                </small>
                                                <a href="#" wire:click.prevent="refresh('tracking_groups')" class="float-end">
                                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="exampleInputEmail13"><a href="{{ route('transporters.index') }}" target="_blank" style="color: blue">{{ __('Transporter(s)') }}</a></label>
                                                <select wire:model.debounce.300ms="selectedTransporter" class="form-control" >
                                                    <option value="">{{ __('Select Transporter') }}</option>
                                                    @foreach ($transporters as $transporter)
                                                    @if (!$transporter_agreement || !$transporter->default)
                                                    <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                                    @endif
                                                    @endforeach
                                                </select>
                                                @error('selectedTransporter') <span class="text-danger error">{{ $message }}</span>@enderror
                                                <small><a href="{{ route('transporters.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Transporter') }}</a></small> <a href="#" wire:click.prevent="refresh('transporters')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        @if (!isset($mode_of_transport))
                                            <div class="form-group" >
                                                <label for="name">{{ __('Equipment Category?') }}</label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="mode_of_transport" value="Horse" name="optradio" >{{ __('Horse') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="mode_of_transport" value="Vehicle" name="optradio">{{ __('Vehicle') }}
                                                </label>
                                            </div>
                                        @endif
                                        @if (isset($mode_of_transport) && $mode_of_transport == "Horse")
                                        <div class="form-group">
                                            <label for="horse"><a href="{{ route('horses.index') }}" target="_blank" style="color: blue">{{ __('Horse(s)') }}</a></label>
                                            <input type="checkbox" wire:model.debounce.300ms="all_horses"   class="line-style" />
                                            <label for="one" class="radio-label">{{ __('Select from all horses') }}</label>
                                            <input type="text" wire:model.debounce.300ms="searchHorse" placeholder="{{ __('Search with reg...') }}" class="form-control">
                                            <select class="form-control" wire:model.debounce.300ms="selectedHorse"   size="4">
                                                <option value="">{{ __('Select Horse') }} </option>
                                              @if (!is_null($selectedTransporter) || !is_null($selectedBroker))
                                              @foreach ($horses as $horse)
                                              <option value="{{$horse->id}}"> {{ $horse->identifier_label }} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                              @endif

                                          </select>
                                            @error('selectedHorse') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small>  <a href="{{ route('horses.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Horse') }}</a></small> <a href="#" wire:click.prevent="refresh('horses')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                        @elseif (isset($mode_of_transport) && $mode_of_transport == "Vehicle")
                                        
                                        <div class="form-group">
                                            <label for="horse"><a href="{{ route('vehicles.index') }}" target="_blank" style="color: blue">{{ __('Vehicle(s)') }}</a></label>
                                            <input type="checkbox" wire:model.debounce.300ms="all_vehicles"   class="line-style" />
                                            <label for="one" class="radio-label">{{ __('Select from all vehicles') }}</label>
                                            <input type="text" wire:model.debounce.300ms="searchVehicle" placeholder="{{ __('Search with reg...') }}" class="form-control">
                                            <select class="form-control" wire:model.debounce.300ms="selectedVehicle"  size="4">
                                                <option value="">{{ __('Select Vehicle') }} </option>
                                                @if (!is_null($selectedTransporter) || !is_null($selectedBroker))
                                              @foreach ($vehicles as $vehicle)
                                              <option value="{{$vehicle->id}}"> {{$vehicle->registration_number}} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                              @endif

                                          </select>
                                            @error('selectedVehicle') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small>  <a href="{{ route('vehicles.create') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vehicle') }}</a></small> <a href="#" wire:click.prevent="refresh('vehicles')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-md-3">
                                        {{-- Always shown, so an auto-picked trailer can be dropped for a trailer-less trip --}}
                                            <div class="row">
                                                <div class="mb-10">
                                                    <input type="checkbox" wire:model.debounce.300ms="with_trailer"   class="line-style" />
                                                    <label for="one" class="radio-label">{{ __('With Trailer') }}</label>
                                                    @error('with_trailer') <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                            </div>
                                       
                                        @if ($with_trailer == True)
                                        @include('livewire.trips.partials.trailer-lines')
                                        <br>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="form-group">
                                                <label for="driver"><a href="{{ route('drivers.index') }}" target="_blank" style="color: blue">{{ __('Driver(s)') }}</a></label> 
                                                <input type="checkbox" wire:model.debounce.300ms="all_drivers"   class="line-style" />
                                                <label for="one" class="radio-label">{{ __('Select from all drivers') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchDriver" placeholder="{{ __('Search with name...') }}" class="form-control" >
                                                <select class="form-control" wire:model.debounce.300ms="driver_id"  size="4">
                                                    <option value="">{{ __('Select Driver') }}</option>
                                                    @if (!is_null($selectedTransporter) || !is_null($selectedBroker))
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
                                            @include('livewire.trips.partials.horse-assignment-state')
                                            <div class="form-group">
                                                <label for="notes">{{ __('Driver Notes') }}</label>
                                                <textarea wire:model.debounce.300ms="notes"  class="form-control" placeholder="Driver Notes OR Instructions eg What to do @ offloading point, collect freight payment on delivery" cols="30" rows="2"></textarea>
                                                @error('notes') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                      
                                        @foreach ($allowance_inputs as $key => $value)
                                         <div class="mt-15 mb-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="driver">{{ __('Allowance(s)') }}</label>
                                                        <select class="form-control" wire:model.debounce.300ms="allowance_id.{{ $value }}">
                                                            <option value="">{{ __('Select Allowance') }}</option>
                                                                @foreach ($allowances as $allowance)
                                                                <option value="{{$allowance->id}}">{{$allowance->name}}</option>
                                                                @endforeach
                                                        </select>
                                                        @error('allowance_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="#" data-toggle="modal" data-target="#allowanceModal" ><i class="fa fa-plus-square-o"></i> {{ __('Allowance') }}</a></small> <a href="#" wire:click.prevent="refresh('allowances')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="driver">{{ __('Vendor') }}</label>
                                                        <select class="form-control" wire:model.debounce.300ms="allowance_vendor_id.{{ $value }}">
                                                            <option value="">{{ __('Select Vendor') }}</option>
                                                            @foreach ($vendors as $vendor)
                                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('allowance_vendor_id.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small>  <a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small> <a href="#" wire:click.prevent="refresh('vendors')" class="float-end"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="driver">{{ __('Category') }}</label>
                                                        <select class="form-control" wire:model.debounce.300ms="allowance_category.{{ $value }}">
                                                            <option value="">{{ __('Select Option') }}</option>
                                                            <option value="Customer">{{ __('Customer') }}</option>
                                                            <option value="Self">{{ __('Self') }}</option>
                                                            @unless ($this->companyFleet)<option value="Transporter">{{ __('Transporter') }}</option>@endunless
                                                        </select>
                                                        @error('allowance_category.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="currency">{{ __('Currencies') }}</label>
                                                        <select class="form-control" wire:model.debounce.300ms="selectedAllowanceCurrency.{{ $value }}" >
                                                            <option value="">{{ __('Select Currency') }}</option>
                                                                @foreach ($currencies as $currency)
                                                                <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                                                @endforeach
                                                        </select>
                                                        @error('selectedAllowanceCurrency.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                        @if (isset($selectedAllowanceCurrency[$value]))
                                                    @if ($selectedAllowanceCurrency[$value] != $company->currency_id)
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                                                    <input type="number" step="any" min="0"  class="form-control" wire:model.debounce.300ms="allowance_exchange_rate.{{$value}}" wire:key="{{ $key }}"  placeholder="{{ __('Conversion Rate') }}" required>
                                                                    <small style="color: green">{{ __('The conversion is from the selected currency to') }} {{$company->currency ? $company->currency->name : ""}}</small>
                                                                    @error('allowance_exchange_rate.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                                </div> 
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="customer">{{ __('Amount in') }} {{ $company->currency ? $company->currency->name : "" }}</label>
                                                                    <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="allowance_exchange_amount.{{$value}}" wire:key="{{ $key }}" placeholder="{{ __('Converted Amount') }}" disabled>
                                                                    @error('allowance_exchange_amount.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                                </div> 
                                                            </div>
                                                    
                                                        </div>
                                                    @endif
                                                @endif 
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">{{ __('Amount') }}</label>
                                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allowance_amount.{{ $value }}"  />
                                                        @error('allowance_amount.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group" style="margin-top:7px;">
                                                        <button class="btn btn-danger btn-rounded btn-xs" style="margin-left:-25px; margin-top:26px;"   wire:click.prevent="removeAllowance({{$key}})"> <i class="fa fa-times" ></i></button>
                                                    </div>
                                                </div>
                                            </div>  
                                         </div>     
                                        @endforeach
                                        <div class="row">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="addAllowance({{$x}})"> <i class="fa fa-plus"></i>{{ __('Add Allowance') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="distance">{{ __('Trip Distance') }}</label>
                                            <input type="number" min="1" step="any" class="form-control" wire:model.debounce.300ms="distance" placeholder="{{ __('Trip Distance (Kms)') }}"  >
                                            @error('distance') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small class="text-muted">{{ __('This is the distance from the loading point to the offloading point.') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="route"><a href="{{ route('routes.index') }}" target="_blank" style="color: blue">{{ __('Route(s)') }}</a></label>
                                            <select class="form-control" wire:model.debounce.300ms="selectedRoute" >
                                                <option value="">{{ __('Select Route') }}</option>
                                                @foreach ($routes as $route)
                                                    <option value="{{$route->id}}">{{ucfirst($route->name)}}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedRoute') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small>  <a href="{{ route('routes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Route') }}</a></small> <a href="#" wire:click.prevent="refresh('routes')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                            @include('livewire.trips.partials.missing-route-alert')
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="row">  
                                            <div class="form-group">
                                                <label for="truck_stops"><a href="{{ route('truck_stops.index') }}" target="_blank" style="color: blue">{{ __('Truck Stop(s)') }}</a></label>
                                                <div class="col-md-12">
                                                    <select wire:model.debounce.300ms="truck_stop_id.0" class="form-control">
                                                        <option value="">{{ __('Select Truck Stop') }}</option>
                                                        @if (!is_null($selectedRoute))
                                                        @foreach ($truck_stops as $truck_stop)
                                                            <option value="{{ $truck_stop->id }}"
                                                                  @if(in_array($truck_stop->id, $truck_stop_id ?? []) && ($truck_stop_id[0] ?? null) != $truck_stop->id) 
                                                                    disabled 
                                                                @endif
                                                                >{{ $truck_stop->name }}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                    @error('truck_stop_id.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small>  <a href="{{ route('truck_stops.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Truck Stop') }}</a></small> <a href="#" wire:click.prevent="refresh('truck_stops')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            @foreach ($inputs as $key => $value)
                                            
                                                <div class="col-md-9">
                                                    <select wire:model.debounce.300ms="truck_stop_id.{{ $value }}" class="form-control">
                                                        <option value="">{{ __('Select Truck Stop') }} </option>
                                                       @if (!is_null($selectedRoute))
                                                            @foreach ($truck_stops as $truck_stop)
                                                                 <option value="{{ $truck_stop->id }}"
                                                                      @if(in_array($truck_stop->id, $truck_stop_id ?? []) && ($truck_stop_id[$value] ?? null) != $truck_stop->id) 
                                                                    disabled 
                                                                @endif
                                                                    >{{ $truck_stop->name }}</option>
                                                            @endforeach
                                                       @endif
                                                       
                                                    </select>
                                                    @error('truck_stop_id.'. $value) <span class="text-danger error">{{ $message }}</span>@enderror
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label for=""></label>
                                                        <button class="btn btn-danger btn-rounded btn-xs" style="marging-left:-25px"   wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                       
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-success btn-rounded btn-xs" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Truck Stop') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        </div>
                                </div>

                                <div class="mb-15 mt-15">
                                   <input type="checkbox" wire:model.debounce.300ms="timelines"   class="line-style" />
                                   <label for="one" class="radio-label">{{ __('Add Trip Timelines') }}</label>
                                   @error('timelines') <span class="text-danger error">{{ $message }}</span>@enderror
                               </div>
                               @if ($timelines == True)
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Loading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="arrive_lp"   />
                                                @error('arrive_lp') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Loading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="depart_lp"  />
                                                @error('depart_lp') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">Arrive @ Offloading Point</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="arrive_op"   />
                                                @error('arrive_op') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">{{ __('Depart Offloading Point') }}</label>
                                                <input type="time"  class="form-control" wire:model.debounce.300ms="depart_op"  />
                                                @error('depart_op') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    </div>  
                               @endif               
                            <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Starting Mileage') }}</label>
                                            @if ($odometer_is_live_from_cartrack)
                                                <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                            @endif
                                            @if ($odometer_is_live_from_fantracker)
                                                <span class="badge badge-success" title="{{ __('Pulled live from FanTracker') }}">{{ __('Live from FanTracker') }}</span>
                                            @endif
                                            @if ($odometer_is_live_from_pinpoint)
                                                <span class="badge badge-success" title="{{ __('Pulled live from Pinpoint') }}">{{ __('Live from Pinpoint') }}</span>
                                            @endif
                                            @if ($odometer_is_live_from_ezytrack)
                                                <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                            @endif
                                            <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="starting_mileage" placeholder="Mileage @ Rest" >
                                            @error('starting_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        @if (isset($starting_mileage))
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Ending Mileage') }}</label>
                                            <input type="number" step="any" min="{{$starting_mileage}}" class="form-control" wire:model.debounce.300ms="ending_mileage" placeholder="Mileage @ Offloading" >
                                            @error('ending_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @else
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Ending Mileage') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_mileage" placeholder="Mileage @ Offloading" disabled >
                                            @error('ending_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Starting Hours') }}</label>
                                            <input type="number" step="any" min="1" class="form-control" wire:model.debounce.300ms="starting_hours" placeholder="Engine Hours @ Rest" >
                                            @error('starting_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        @if (isset($starting_hours))
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Ending Hours') }}</label>
                                            <input type="number" step="any" min="{{$starting_hours}}" class="form-control" wire:model.debounce.300ms="ending_hours" placeholder="Engine Hours @ Offloading" >
                                            @error('ending_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @else
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Ending Hours') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="ending_hours" placeholder="Engine Hours @ Offloading" disabled >
                                            @error('ending_hours') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                        @endif
                                       
                                    </div>

                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="end_date">{{ __('Est Trip Fuel') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="trip_fuel" placeholder="{{ __('Estimate Trip Fuel Qty') }}">
                                            @error('trip_fuel') <span class="text-danger error">{{ $message }}</span>@enderror
                                            @if ($horse_selected)
                                                <small> <a href="{{ route('horses.show',$horse_selected->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $horse_selected->registration_number }}</a> {{ __('Fuel Tank Balance:') }} {{ $fuel_balance ? $fuel_balance : "$fuel_balance" }} </small>
                                            @endif
                                            <br>
                                            @if (isset($fuel_balance) && isset($trip_fuel))
                                                @if ($trip_fuel > $fuel_balance)
                                                <small style="color: red">{{ __('Order fuel for horse. Estimated trip fuel is greater than available fuel in horse fuel tank.') }}</small>
                                                @endif
                                            @endif
                                           
                                          
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->
                                </div>
 
                                <h6 class="underline mt-20 mb-20"><strong>{{ __('Empty Runs Details') }}</strong></h6>
                                <div class="mb-10">
                                   <input type="checkbox" wire:model.debounce.300ms="emptyrun_origin"   class="line-style" />
                                   <label for="one" class="radio-label">{{ __('Empty Run - Origin') }}</label>
                                   @error('emptyrun_origin') <span class="text-danger error">{{ $message }}</span>@enderror
                               </div>
                               @if (isset($emptyrun_origin) &&  $emptyrun_origin == True)
                               <small style="color: red">{{ __('Empty Run - Origin is the distance from your starting point to your loading point to load.') }}</small>
                               <br>
                               <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">{{ __('Starting Mileage') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_origin_starting_mileage"  />
                                            @error('emptyrun_origin_starting_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">{{ __('Ending Mileage') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_origin_ending_mileage"  />
                                            @error('emptyrun_origin_ending_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">{{ __('Distance') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_origin_distance"  required/>
                                            @error('emptyrun_origin_distance') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">{{ __('Fuel Quantity') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_origin_fuel_quantity"  />
                                            @error('emptyrun_origin_fuel_quantity') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="customer"><a href="{{ route('currencies.index') }}" target="_blank" style="color: blue">{{ __('Currencies') }}</a></label>
                                          <select class="form-control" wire:model.debounce.300ms="emptyrun_origin_currency_id"  >
                                              <option value="">{{ __('Select Currency') }}</option>
                                              @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                              @endforeach
                                          </select>
                                            @error('emptyrun_origin_currency_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small>  <a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small> <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">{{ __('Fuel Amount') }}</label>
                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_origin_fuel_amount"  />
                                            @error('emptyrun_origin_fuel_amount') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                               @endif
                              
                                <div class="mb-10">
                                   <input type="checkbox" wire:model.debounce.300ms="emptyrun_destination"   class="line-style" />
                                   <label for="one" class="radio-label">{{ __('Empty Run - Destination') }}</label>
                                   @error('emptyrun_destination') <span class="text-danger error">{{ $message }}</span>@enderror
                               </div>
                               @if (isset($emptyrun_destination) && $emptyrun_destination == True)
                               <small style="color: red">{{ __('Empty Run - Destination is the distance from your offloading point to your next load or back to the starting point.') }}</small>
                               <br>
                               <br>
                               <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Starting Mileage') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_destination_starting_mileage"  />
                                        @error('emptyrun_destination_starting_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Ending Mileage') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_destination_ending_mileage"  />
                                        @error('emptyrun_destination_ending_mileage') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Distance') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_destination_distance"  required/>
                                        @error('emptyrun_destination_distance') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Fuel Quantity') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_destination_fuel_quantity"  />
                                        @error('emptyrun_destination_fuel_quantity') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="customer"><a href="{{ route('currencies.index') }}" target="_blank" style="color: blue">{{ __('Currencies') }}</a></label>
                                      <select class="form-control" wire:model.debounce.300ms="emptyrun_destination_currency_id"  >
                                          <option value="">{{ __('Select Currency') }}</option>
                                          @foreach ($currencies as $currency)
                                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                          @endforeach
                                      </select>
                                        @error('emptyrun_destination_currency_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small>  <a href="{{ route('currencies.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Currency') }}</a></small> <a href="#" wire:click.prevent="refresh('currencies')" style="float: right"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">{{ __('Fuel Amount') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="emptyrun_destination_fuel_amount"  />
                                        @error('emptyrun_destination_fuel_amount') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="street_address">{{ __('Trip Notes/Comments') }}</label>
                                        <textarea wire:model.debounce.300ms="comments" class="form-control" placeholder="Enter Trip Notes / Comments, incl. any special agreements between consignor and carrier" cols="30" rows="3"></textarea>
                                        @error('comments') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                            </div>

                                <hr>

                            <h6 class="underline mt-20 mb-20"><strong>{{ __('Insurance') }}</strong></h6>
                            <div class="form-group">
                                <label class="checkbox-inline" style="font-weight: normal; cursor: pointer;">
                                    <input type="checkbox" wire:model="has_insurance"> <strong>{{ __('Insurance Details') }}</strong>
                                </label>
                            </div>
                            @if ($has_insurance)
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Insurer Name') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="insurer_name" placeholder="{{ __('Enter insurer name') }}">
                                        @error('insurer_name') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Insurance Policy Number') }}</label>
                                        <input type="text" class="form-control" wire:model.debounce.300ms="insurance_policy_number" placeholder="{{ __('Enter policy number') }}">
                                        @error('insurance_policy_number') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ __('Insurance Cover Amount') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="insurance_cover_amount" placeholder="{{ __('Enter cover amount') }}">
                                        @error('insurance_cover_amount') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>
                            @endif

                                <hr>

                            <h6 class="underline mt-20 mb-20"><a href="{{ route('expenses.index') }}" target="_blank" style="color: blue"><strong>{{ __('Add Trip Expense(s)') }}</strong></a></h6>
                            <div class="mb-10">
                                <input type="checkbox" wire:model.debounce.300ms="trip_expenses"   class="line-style" />
                                <label for="one" class="radio-label">{{ __('Trip Expenses') }}</label> <br>
                                <caption>
                                    <small>
                                        <a href="{{ route('expenses.index') }}" target="_blank">
                                            <i class="fa fa-plus-square-o"></i> {{ __('New Expense') }}
                                        </a>
                                    </small>
                                   
                                </caption>
                                <a href="#" wire:click.prevent="refresh('expenses')" >
                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                </a>
                                @error('trip_expenses') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                                    @if ($trip_expenses == True)
                                        <div style="height: 400px; overflow: auto">
                                            <table class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                                    
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('Expense') }}<span class="required" style="color: red">*</span></th>
                                                            <th>{{ __('Funded By') }}<span class="required" style="color: red">*</span></th>
                                                            <th>{{ __('Category') }}<span class="required" style="color: red">*</span></th>
                                                            <th>{{ __('Payment Method') }}</th>
                                                            <th>{{ __('Currency') }}<span class="required" style="color: red">*</span></th>
                                                            <th>{{ __('Vendor') }}<span class="required" style="color: red">*</span></th>
                                                            <th>{{ __('Amount') }}<span class="required" style="color: red">*</span></th>
                                                        </tr>
                                                    </thead>

                                                    @if ($expenses->count() > 0)
                                                        <tbody>
                                                            @foreach ($expenses as $expense)
                                                                @php
                                                                    $id = $expense->id;
                                                                    $rowHasInput = !empty($expense_id[$id] ?? null);
                                                                @endphp
                                                                <tr wire:key="trip-expense-row-{{ $id }}">
                                                                    <td>
                                                                        <div class="mb-10">
                                                                            <input type="checkbox" wire:model="expense_id.{{ $id }}" value="{{ $id }}" class="line-style" {{ $rowHasInput ? 'required' : '' }} />
                                                                            <label class="radio-label">{{ $expense->name }}</label>
                                                                            @error('expense_id.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                        </div>
                                                                    </td>

                                                                    {{-- Only ticked rows render their inputs: rendering every vendor/currency
                                                                         dropdown for every expense exhausts PHP memory. --}}
                                                                    @if (!$rowHasInput)
                                                                    <td colspan="6"><small class="text-muted">{{ __('Tick to enter details') }}</small></td>
                                                                    @else
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <select class="form-control" wire:model="expense_funded_by.{{ $id }}">
                                                                                <option value="0">{{ __('Company') }}</option>
                                                                                <option value="1">{{ __('Customer') }}</option>
                                                                                @unless ($this->companyFleet)<option value="2">{{ __('Transporter (record only)') }}</option>@endunless
                                                                            </select>
                                                                            @if (($expense_funded_by[$id] ?? '0') === '1')
                                                                                <small class="text-muted">{{ __('No supplier bill - credited to the trip customer.') }}</small>
                                                                            @endif
                                                                            @if (($expense_funded_by[$id] ?? '0') === '2')
                                                                                <small class="text-muted">{{ __('No supplier bill and nothing posted - recorded on the trip only. The transporter is paid in full.') }}</small>
                                                                            @endif
                                                                            @error('expense_funded_by.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <select class="form-control" wire:model="category.{{ $id }}" {{ $rowHasInput ? 'required' : '' }} @if ((($expense_funded_by[$id] ?? '0') === '2')) disabled @endif>
                                                                                <option value="">{{ __('Select Category') }}</option>
                                                                                <option value="Customer">{{ __('Customer') }}</option>
                                                                                <option value="Self">{{ __('Self') }}</option>
                                                                                @unless ($this->companyFleet)<option value="Transporter">{{ __('Transporter') }}</option>@endunless
                                                                            </select>
                                                                            @if ((($expense_funded_by[$id] ?? '0') === '2'))
                                                                                <small class="text-muted">{{ __('Set to Transporter - Funded By is Transporter.') }}</small>
                                                                            @endif
                                                                            @error('category.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                        </div>
                                                                    </td>
                                                                     <td>
                                                                           <div class="form-group">
                                                                            <select class="form-control" wire:model="payment_method_id.{{ $id }}">
                                                                                <option value="">{{ __('Select Payment Method') }}</option>
                                                                                @foreach ($payment_methods as $payment_method)
                                                                                     <option value="{{$payment_method->id}}">{{$payment_method->name}}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            @error('payment_method_id.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <select class="form-control" wire:model="expense_currency_id.{{ $id }}" {{ !isset($company->currency_id) ? 'disabled' : '' }} {{ $rowHasInput ? 'required' : '' }}>
                                                                                <option value="">{{ __('Select Currency') }}</option>
                                                                                @foreach ($currencies as $currency)
                                                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            @error('expense_currency_id.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                        </div>

                                                                        @if (isset($expense_currency_id[$id]) && $company && $expense_currency_id[$id] != $company->currency_id)
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label>{{ __('Conversion Rate') }}
                                                                                            {!! !empty($expense_id[$id]) ? '<span class="required" style="color: red">*</span>' : '' !!}
                                                                                        </label>
                                                                                        <input type="number" step="any" min="0" class="form-control" wire:model="expense_exchange_rate.{{ $id }}" placeholder="{{ __('Conversion Rate') }}" {{ !empty($expense_id[$id]) ? 'required' : '' }}>
                                                                                        <small style="color: green">
                                                                                            {{ __('Conversion is from selected currency to') }} {{ $company->currency?->name }}
                                                                                        </small>
                                                                                        @error('expense_exchange_rate.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <div class="form-group">
                                                                                        <label>{{ __('Amount in') }} {{ $company->currency?->name }}</label>
                                                                                        <input type="number" step="any" min="0" class="form-control" wire:model="expense_exchange_amount.{{ $id }}" placeholder="{{ __('Converted Amount') }}" disabled>
                                                                                        @error('expense_exchange_amount.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <select class="form-control" wire:model="expense_vendor_id.{{ $id }}" {{ $rowHasInput ? 'required' : '' }}>
                                                                                <option value="">{{ __('Select Vendor') }}</option>
                                                                                @foreach ($vendors as $vendor)
                                                                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            @error('expense_vendor_id.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                            <small>  <a href="{{ route('vendors.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Vendor') }}</a></small> <a href="#" wire:click.prevent="refresh('vendors')" class="float-end"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="form-group">
                                                                            <input type="number" step="any" min="0" class="form-control" wire:model="amount.{{ $id }}" placeholder="{{ __('Enter Expense Amount') }}" {{ empty($expense_id[$id]) ? 'disabled' : '' }} {{ $rowHasInput ? 'required' : '' }} />
                                                                            @error('amount.' . $id) <span class="text-danger error">{{ $message }}</span> @enderror
                                                                        </div>
                                                                    </td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    @else
                                                        <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{ asset('images/nodata.png') }}" alt="No data">
                                                    @endif
                                            </table>
                                        </div>
                                    @endif
                                
                            <hr>
                           
                             <h6 class="underline mt-20 mb-20"> <strong>{{ __('Fuel Order Details') }}</strong></h6>
                             <div class="mb-10">
                                <input type="checkbox" wire:model.debounce.300ms="fuel_order"   class="line-style" />
                                <label for="one" class="radio-label">{{ __('Fuel Order') }}</label>
                                @error('fuel_order') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                            @if ($fuel_order == True)
                            <div class="form-group">
                                <div class="mb-10">
                                    <input type="radio" wire:model="fuel_order_mode" value="new" class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Create New Fuel Order') }}</label>
                                    <input type="radio" wire:model="fuel_order_mode" value="attach" class="line-style" />
                                    <label for="one" class="radio-label">{{ __('Attach Existing Fuel Order(s)') }}</label>
                                </div>
                            </div>
                            @if ($fuel_order_mode == 'new')
                            @if ($selectedHorse)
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
                                    @if ($selectedHorse && $fuel_source == "truck")
                                    <div class="form-group">
                                        <label for="source_horse">{{ __('Source Truck') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="selectedSourceHorse" class="form-control" required>
                                            <option value="">{{ __('Select Source Truck') }}</option>
                                            @foreach ($horses as $horse)
                                                @continue($horse->id == $selectedHorse)
                                                <option value="{{$horse->id}}">{{ $horse->identifier_label }}</option>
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
                                @include('livewire.fuels._customer_supplied', ['part' => 'funding', 'flag' => 'fuel_supplied_by_customer', 'customerField' => 'fuel_customer_id', 'customers' => $customers, 'selectable' => $this->fuelFundingSelectable, 'col' => 'col-md-3'])
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="vendors">{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_category" required>
                                            <option value="">{{ __('Select Category') }}</option>
                                           <option value="Customer">{{ __('Customer') }}</option>
                                           <option value="Self">{{ __('Self') }}</option>
                                           @unless ($this->companyFleet)<option value="Transporter">{{ __('Transporter') }}</option>@endunless
                                        </select>
                                        @error('fuel_category') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date">{{ __('Fillup Date') }}</label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter FillUp Date') }}"/>
                                        @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                @include('livewire.fuels._customer_supplied', ['part' => 'customer', 'flag' => 'fuel_supplied_by_customer', 'customerField' => 'fuel_customer_id', 'customers' => $customers, 'selectable' => $this->fuelFundingSelectable, 'col' => 'col-md-3'])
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
                                <div class="col-md-6">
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
                                <div class="col-md-6">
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
                                            <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span><</label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="fuel_exchange_rate"  placeholder="Exchange Rate {{$selected_fuel_currency ? "From ".$selected_fuel_currency->name : ""}} {{$company->currency ? "To ".$company->currency->name : ""}}" required>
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
                                        <label for="quantity">{{ __('Quantity') }}</label>
                                        @if (isset($selected_container))
                                            @if ($selected_container->purchase_type == "Bulk Buy")
                                                <input type="number" step="any" min="0"  max="{{$container_balance}}" class="form-control"  wire:model.debounce.300ms="fuel_quantity" placeholder="{{ __('Enter Fillup Quantity') }}"  />
                                                @if (isset($horse_selected))
                                                @if (isset($fuel_tank_capacity))
                                                    <small style="color: green">{{$horse_selected->registration_number}} Tank Capacity: {{$fuel_tank_capacity}} Litres. </small> <br>
                                                @endif
                                                @if (isset($fuel_balance))
                                                    <small style="color: green">{{$horse_selected->registration_number}} Available Fuel: {{$fuel_balance}} Litres. </small> <br>
                                                @endif 
                                            @endif
                                            @else
                                                <input type="number" step="any" min="0"  class="form-control"  wire:model.debounce.300ms="fuel_quantity" placeholder="{{ __('Enter Fillup Quantity') }}"  />
                                                @if (isset($horse_selected))
                                                    @if (isset($fuel_tank_capacity))
                                                        <small style="color: green">{{$horse_selected->registration_number}} Tank Capacity: {{$fuel_tank_capacity}} Litres. </small> <br>
                                                    @endif
                                                    @if (isset($fuel_balance))
                                                        <small style="color: green">{{$horse_selected->registration_number}} Available Fuel: {{$fuel_balance}} Litres. </small> <br>
                                                    @endif 
                                                @endif
                                              
                                            @endif

                                            @error('fuel_quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            @if ($trip_fuel && $horse_fuel_total)
                                                @if ($trip_fuel > $horse_fuel_total)
                                                    <small style="color: red">{{ __('Total horse fuel is less than estimated trip fuel.') }}</small> <br>
                                                @endif
                                                @if ($horse_fuel_total > $fuel_tank_capacity)
                                                    <small style="color: red">{{$horse_fuel_total ? $horse_fuel_total." Litres" : ""}} of fuel exceeds horse tank capacity of {{$fuel_tank_capacity ? $fuel_tank_capacity." Litres" : ""}}.</small> <br>
                                                @endif
                                            @endif

                                            @if ($selected_container->purchase_type == "Bulk Buy")
                                                @if ($container_balance && $fuel_quantity)
                                                    @if ($container_balance < $fuel_quantity)
                                                    <small style="color: red">{{ __('Fuel order exceeds') }} {{ $container_balance }} litres, which is the fueling station balance.</small> <br>
                                                    @endif
                                                @endif
                                            @endif

                                        @endif
                                      

                                        @if (isset($fuel_tank_capacity) && $fuel_tank_capacity > 0)
                                            @if ($fuel_tank_capacity < $fuel_quantity)
                                                <small style="color: red">{{ __('Fuel order exceeds') }} {{ $fuel_tank_capacity }} litres, which is fuel tank capacity.</small>
                                            @endif
                                        @else   
                                            @if ($horse_selected)
                                            <small style="color: green">{{ __('Horse') }} <a href="{{ route('horses.show',$horse_selected->id) }}" target="_blank" style="color: blue">{{ __('Horse') }} {{ $horse_selected->registration_number }}</a> {{ __('fuel tank capacity not set.') }}</small> 
                                            @endif
                                        @endif
                                       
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
                                        <label for="odometer">{{ __('Horse Mileage') }}<span class="required" style="color: red">*</span></label>
                                        @if ($odometer_is_live_from_cartrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from Cartrack') }}">{{ __('Live from Cartrack') }}</span>
                                        @endif
                                        @if ($odometer_is_live_from_fantracker)
                                            <span class="badge badge-success" title="{{ __('Pulled live from FanTracker') }}">{{ __('Live from FanTracker') }}</span>
                                        @endif
                                        @if ($odometer_is_live_from_pinpoint)
                                            <span class="badge badge-success" title="{{ __('Pulled live from Pinpoint') }}">{{ __('Live from Pinpoint') }}</span>
                                        @endif
                                        @if ($odometer_is_live_from_ezytrack)
                                            <span class="badge badge-success" title="{{ __('Pulled live from EzyTrack') }}">{{ __('Live from EzyTrack') }}</span>
                                        @endif
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="odometer"  placeholder="{{ __('Enter Horse Mileage') }}" required/>
                                        @error('odometer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="odometer">{{ __('Engine Hours') }}</label>
                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="hours"  placeholder="{{ __('Enter Engine Hours') }}"/>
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
                            @else
                            @php $attachableFuels = $this->attachableFuels; @endphp
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Categories') }}<span class="required" style="color: red">*</span></label>
                                        <select class="form-control" wire:model.debounce.300ms="fuel_category" required>
                                            <option value="">{{ __('Select Category') }}</option>
                                            <option value="Customer">{{ __('Customer') }}</option>
                                            <option value="Self">{{ __('Self') }}</option>
                                            @unless ($this->companyFleet)<option value="Transporter">{{ __('Transporter') }}</option>@endunless
                                        </select>
                                        @error('fuel_category') <span class="text-danger error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <small class="text-muted d-block" style="padding-top: 30px">
                                        {{ __('Fuel orders') }}{{ ($selectedHorse || $selectedVehicle) ? ' for the selected ' . strtolower($mode_of_transport ?? 'unit') : '' }} with litres not yet on any trip. Tick an order and enter the litres going to this trip (defaults to all unallocated litres) - the rest stays available for other trips and posts to Fuel - Ops until allocated.
                                        The category applies to orders not yet on a trip; an order already split keeps its own category.
                                    </small>
                                </div>
                            </div>
                            @error('attach_fuel_ids') <span class="text-danger error">{{ $message }}</span>@enderror
                            @foreach ($errors->getMessages() as $errorKey => $errorMessages)
                                @if (\Illuminate\Support\Str::startsWith($errorKey, 'attach_fuel_quantities.'))
                                    <span class="text-danger error d-block">{{ $errorMessages[0] }}</span>
                                @endif
                            @endforeach
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>{{ __('Order #') }}</th>
                                            <th>{{ __('Reference') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th>{{ __('Horse/Vehicle') }}</th>
                                            <th>{{ __('Station') }}</th>
                                            <th>{{ __('Qty (L)') }}</th>
                                            <th>{{ __('Allocated (L)') }}</th>
                                            <th>{{ __('Available (L)') }}</th>
                                            <th style="min-width: 110px">{{ __('To This Trip (L)') }}</th>
                                            <th>{{ __('Amount') }}</th>
                                            <th>This Trip's Cost</th>
                                            <th>{{ __('Status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $attachTotals = ['litres' => 0, 'cost' => []]; @endphp
                                        @forelse ($attachableFuels as $attachableFuel)
                                            @php
                                                $attachTicked = in_array((string) $attachableFuel->id, array_map('strval', (array) $attach_fuel_ids), true);
                                                $attachQty = $attach_fuel_quantities[$attachableFuel->id] ?? null;
                                                $attachOrderAmount = is_numeric($attachableFuel->amount) && (float) $attachableFuel->amount > 0
                                                    ? (float) $attachableFuel->amount
                                                    : (float) $attachableFuel->quantity * (float) $attachableFuel->unit_price;
                                                $attachCost = $attachTicked && is_numeric($attachQty) && (float) $attachableFuel->quantity > 0
                                                    ? $attachOrderAmount * (float) $attachQty / (float) $attachableFuel->quantity
                                                    : null;
                                                if ($attachCost !== null) {
                                                    $attachCurrency = optional($attachableFuel->currency)->name ?? '';
                                                    $attachTotals['litres'] += (float) $attachQty;
                                                    $attachTotals['cost'][$attachCurrency] = ($attachTotals['cost'][$attachCurrency] ?? 0) + $attachCost;
                                                }
                                            @endphp
                                            <tr wire:key="attach-fuel-{{ $attachableFuel->id }}">
                                                <td><input type="checkbox" wire:model="attach_fuel_ids" value="{{ $attachableFuel->id }}" /></td>
                                                <td>{{ $attachableFuel->order_number }}</td>
                                                <td>{{ $attachableFuel->reference }}</td>
                                                <td>{{ $attachableFuel->date }}</td>
                                                <td>{{ optional($attachableFuel->horse)->registration_number ?? optional($attachableFuel->vehicle)->registration_number }}</td>
                                                <td>{{ optional($attachableFuel->container)->name ?? (optional($attachableFuel->source_horse)->registration_number ? 'Truck ' . $attachableFuel->source_horse->registration_number : '') }}</td>
                                                <td>{{ $attachableFuel->quantity }}</td>
                                                <td>
                                                    {{ (float) $attachableFuel->allocated_litres > 0 ? round((float) $attachableFuel->allocated_litres, 2) : '-' }}
                                                    @if ($attachableFuel->trip)
                                                        <small class="text-muted d-block">{{ __('Trip') }} {{ $attachableFuel->trip->trip_number }} &middot; {{ $attachableFuel->category }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $attachableFuel->available_litres }}</td>
                                                <td>
                                                    <input type="number" step="any" min="0" max="{{ $attachableFuel->available_litres }}" class="form-control form-control-sm"
                                                        wire:model.lazy="attach_fuel_quantities.{{ $attachableFuel->id }}" @if (!$attachTicked) disabled @endif>
                                                </td>
                                                <td>{{ optional($attachableFuel->currency)->name }} {{ is_numeric($attachableFuel->amount) ? number_format($attachableFuel->amount, 2) : '' }}</td>
                                                <td>{{ $attachCost !== null ? optional($attachableFuel->currency)->name . ' ' . number_format($attachCost, 2) : '' }}</td>
                                                <td>
                                                    {{ ucfirst($attachableFuel->authorization ?? 'pending') }}
                                                    @if ($attachableFuel->supplied_by_customer)
                                                        <span class="badge badge-info">{{ __('Customer funded') }}</span>
                                                    @endif
                                                    @if ($attachableFuel->trip)
                                                        <span class="badge badge-warning">{{ __('Partly allocated') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="13" class="text-center">{{ __('No fuel orders with unallocated litres found') }}{{ ($selectedHorse || $selectedVehicle) ? ' for this ' . strtolower($mode_of_transport ?? 'unit') : '' }}.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if ($attachTotals['litres'] > 0)
                                        <tfoot>
                                            <tr>
                                                <th colspan="9" class="text-right">{{ __('Total to this trip') }}</th>
                                                <th>{{ round($attachTotals['litres'], 2) }}</th>
                                                <th></th>
                                                <th>
                                                    @foreach ($attachTotals['cost'] as $attachCurrency => $attachCost)
                                                        <span class="d-block">{{ $attachCurrency }} {{ number_format($attachCost, 2) }}</span>
                                                    @endforeach
                                                </th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                            @endif
                            @endif
                          
                            
                            <hr>

                            <h6 class="underline mt-20 mb-20"><strong>{{ __('Automated customer - trip updates') }}</strong></h6>
                            <div class="mb-10">
                                <input type="checkbox" wire:model.debounce.300ms="customer_updates"   class="line-style" />
                                <label for="one" class="radio-label">{{ __('Send automated notifications') }}</label>
                                @error('customer_updates') <span class="text-danger error">{{ $message }}</span>@enderror
                            </div>
                            <br>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="btn-group pull-right mt-10" >
                                    <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                                    <button type="submit" class="btn bg-success btn-wide btn-rounded"   > <i class="fa fa-save"></i>{{ __('Create') }}</button>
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

    

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="allowanceModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('New Driver Allowance') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="storeAllowance()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="comment">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                        <input type="text" class="form-control" wire:model.debounce.300ms="allowance_title" placeholder="{{ __('New Driver Allowance') }}" required>
                        @error('allowance_title') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comment">{{ __('Currency') }}</label>
                              <select class="form-control" wire:model.debounce.300ms="allowance_currency_id">
                                <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                @endforeach
                              </select>
                                @error('allowance_currency_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comment">{{ __('Amount') }}</label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="allowance_amount"  >
                                @error('allowance_amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="comment">{{ __('Description') }}</label>
                      <textarea name="" class="form-control" wire:model.debounce.300ms="allowance_description" placeholder="Allowance explanation..."  cols="30" rows="3"></textarea>
                        @error('allowance_description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>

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
