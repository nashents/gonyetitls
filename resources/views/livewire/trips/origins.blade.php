<div>
    {{-- <blockquote class="blockquote-reverse mt-20"> --}}
        @if (Auth::user()->employee)
        @if ($trip->authorization == "approved")
        <a href="" data-toggle="modal" data-target="#createModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Loading Point') }}</a>
        @endif
        <br>
        <br>
        @endif
        {{-- <x-loading/> --}}
        <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
            <caption>{{ __('Loading Points Details') }}</caption>
            <thead >
                <tr>
                    <th class="th-sm" style="width: 20%">{{ __('AddedBy') }}
                    </th>
                    <th class="th-sm" style="width: 20%">{{ __('Shipment') }}
                    </th>
                    <th class="th-sm" style="width: 15%">{{ __('Date') }}
                    </th>
                    <th class="th-sm">{{ __('From') }}
                    </th>
                    <th class="th-sm">{{ __('Loading Point') }}
                    </th>
                    <th class="th-sm">{{ __('Weight(t)') }}
                    </th>
                    <th class="th-sm" style="width:20%">{{ __('Qty(') }}{{$trip->units_of_measure?->name }})
                    </th>
                    <th class="th-sm">@ A(l)
                    </th>
                    <th class="th-sm">@ 20(l)
                    </th>
                    <th class="th-sm">{{ __('Rate') }}
                    </th>
                    <th class="th-sm">{{ __('Freight') }}
                    </th>
                    @if (Auth::user()->category == "employee" || Auth::user()->category == "admin")
                        <th class="th-sm">{{ __('Actions') }}
                        </th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse ($trip_origins as $trip_origin)
              <tr wire:key="{{ '347d22-45-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($trip_origin->id ?? '') }}">
                <td>
                    {{ $trip_origin->user ? $trip_origin->user->name : '' }} {{ $trip_origin->user ? $trip_origin->user->surname : '' }}
                    <br>
                    <small><strong>{{ __('On:') }} </strong> {{ date('d M, Y', strtotime($trip_origin->created_at)) }}</small>
                </td>
                 <td>
                    <small>
                        <strong>{{ __('TO#:') }}</strong>{{$trip_origin->trip_transport_order?->transport_order?->transport_order_number}} 
                        <br>
                        <strong>{{ __('TTO#:') }}</strong>{{$trip_origin->trip_transport_order?->id}}
                    </small>
                </td>
                <td>
                    @if ($trip_origin->loading_date)
                        {{$trip_origin->loading_date}}
                    @else
                        {{$trip_origin->trip_transport_order?->delivery_note?->offloaded_date}}
                    @endif
                </td>
                <td>
                    @if ($trip_origin->destination)
                        {{$trip_origin->destination->country ? $trip_origin->destination->country->name : ""}} {{$trip_origin->destination ? $trip_origin->destination->city : ""}}        
                    @endif
                </td>
                <td>{{$trip_origin->loading_point ? $trip_origin->loading_point->name : ""}}</td>
                <td>
                    @if ($trip_origin->weight)
                        {{number_format($trip_origin->weight,2)}} tons   
                    @endif
                </td>
                <td>
                    @if ($trip_origin->quantity)
                        {{number_format($trip_origin->quantity,2)}} 
                    @endif
                   </td>
                <td>
                    @if ($trip_origin->litreage)
                        {{number_format($trip_origin->litreage,2)}}   
                    @endif
                    @if (is_numeric($trip_origin->dip_litreage))
                        <br><small class="text-muted">{{ __('Dip:') }} {{ number_format($trip_origin->dip_litreage, 2) }}</small>
                    @endif
                </td>
                <td>
                    @if ($trip_origin->litreage_at_20)
                        {{number_format($trip_origin->litreage_at_20,2)}} 
                    @endif
                    @if (is_numeric($trip_origin->dip_litreage_at_20))
                        <br><small class="text-muted">{{ __('Dip:') }} {{ number_format($trip_origin->dip_litreage_at_20, 2) }}</small>
                    @endif
                </td>
                <td>
                    @if ($trip_origin->rate)
                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip_origin->rate,2)}} 
                    @endif
                </td>
                <td>
                    @if ($trip_origin->freight)
                    {{$trip->currency ? $trip->currency->symbol : ""}}{{number_format($trip_origin->freight,2)}} 
                    @endif
                </td>
                @if (Auth::user()->category == "employee" || Auth::user()->category == "admin")
                <td class="w-10 line-height-35 table-dropdown">
                    <div class="dropdown">
                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-bars"></i>
                            <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                             @if ($trip_origin->user_id == Auth::user()->id)
                            <li><a href="#" wire:click="edit({{$trip_origin->id}})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                            <li><a href="#" wire:click="delete({{$trip_origin->id}})"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                            @endif
                        </ul>
                    </div>
                  

            </td>
            @endif
            </tr>
            
            @empty
            <tr>
                <td colspan="11">
                    <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                        {{ __('No loading_point Points Found ....') }}
                    </div>
                   
                </td>
              </tr> 
            @endforelse
            @if (isset($trip_origins))
            @php
                $total_weight = $trip_origins->where('weight','!=', null)->where('weight','!=',"")->sum('weight');
                $total_quantity = $trip_origins->where('quantity','!=', null)->where('quantity','!=',"")->sum('quantity');
                $total_litreage = $trip_origins->where('litreage','!=', null)->where('litreage','!=',"")->sum('litreage');
                $total_litreage_at_20 = $trip_origins->where('litreage_at_20','!=', null)->where('litreage_at_20','!=',"")->sum('litreage_at_20');
                $total_rate = $trip_origins->where('rate','!=', null)->where('rate','!=',"")->sum('rate');
                $total_freight = $trip_origins->where('freight','!=', null)->where('freight','!=',"")->sum('freight');
            @endphp
            <tr>
                <th colspan="5"><h5 style="margin-top:-5px;"><strong>{{ __('Total') }}</strong></h5></th>
                <td  >
                    @if (isset($total_weight) && $total_weight > 0)
                    <strong>{{ number_format($total_weight,2) }} Tons </strong> 
                    @endif
                </td>
                <td  >
                    @if (isset($total_quantity) && $total_quantity > 0)
                       <strong>{{ number_format($total_quantity,2) }}  </strong> 
                    @endif
                </td>
                <td >
                    @if (isset($total_litreage) && $total_litreage > 0)
                    <strong>{{ number_format($total_litreage,2) }} </strong> 
                    @endif
                </td>
                <td >
                    @if (isset($total_litreage_at_20) && $total_litreage_at_20 > 0)
                    <strong>{{ number_format($total_litreage_at_20,2) }} </strong>
                    @endif
                </td>
                <td >
                    @if (isset($total_rate) && $total_rate > 0)
                        <strong> {{$trip->currency ? $trip->currency->symbol : ""}}{{ number_format($total_rate,2) }}</strong>
                    @endif
                </td>
                <td >
                    @if (isset($total_freight) && $total_freight > 0)
                        <strong> {{$trip->currency ? $trip->currency->symbol : ""}}{{ number_format($total_freight,2) }}</strong>
                    @endif
                </td>
                
            </tr>
            @endif
          
            </tbody>
          </table>
    {{-- </blockquote> --}}

    <div  wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="trip_origin">
            <div class="modal-content bg-danger">
                <div class="modal-body">
                <center> <strong>{{ __('Are you sure you want to delete this Loading Point?') }}</strong> </center>
                </div>
                <form wire:submit.prevent="destroy()">
                <div class="modal-footer no-border">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="createModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-70" role="trip_origin">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-plus"></i> {{ __('Add Loading Point(s)') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="store()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="expiry_date">{{ __('Loading Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date"  class="form-control"  wire:model.debounce.300ms="loading_date.0" placeholder="{{ __('Loading Date') }}" required>
                                    @error('loading_date.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="destination_id">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control"  wire:model.debounce.300ms="destination_id.0" required>
                                        <option value="">{{ __('Select Destination') }}</option>
                                        @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                        @endforeach
                                    </select>
                                    @error('destination_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> 
                                    <a href="#" wire:click.prevent="refresh('destinations')" class="float-end">
                                            <i class="fa fa-refresh" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="destination_id">{{ __('Loading Points') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control"  wire:model.debounce.300ms="loading_point_id.0" required>
                                        <option value="">{{ __('Select Loading Point') }}</option>
                                        @foreach ($loading_points as $loading_point)
                                            <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                        @endforeach
                                    
                                    </select>
                                    @error('loading_point_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    <small>  <a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New loading_point Point') }}</a></small> 
                                    <a href="#" wire:click.prevent="refresh('loading_points')" class="float-end">
                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @if (isset($cargo))
                                @if ($cargo->type == "Solid")
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Weight') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="weight.0" placeholder="{{ __('Weight in tons') }}" required>
                                            @error('weight.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="qty">{{ __('Quantity') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="quantity.0" placeholder="{{ __('Enter Quantity') }}">
                                            @error('quantity.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="customer">{{ __('Units Of Measure') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" >
                                                <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                    @foreach ($units_of_measures as $units_of_measure)
                                                        <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                    @endforeach
                                            </select>
                                            @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="rate">{{ __('Rate') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="rate.0" placeholder="$" >
                                            @error('rate.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="freight">{{ __('Freight') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="freight.0" placeholder="$">
                                            @error('freight.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @else    
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="weight">{{ __('Weight') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="weight.0" placeholder="{{ __('Weight in tons') }}">
                                            @error('weight.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="litreage">Litreage @ Ambient</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="litreage.0" placeholder="{{ __('Litreage in litres') }}">
                                            @error('litreage.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="litreage">Litreage @ 20 Degrees<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="litreage_at_20.0" placeholder="{{ __('Litreage in litres') }}" required>
                                            @error('litreage_at_20.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="rate">{{ __('Rate') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="rate.0" placeholder="$" >
                                            @error('rate.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="freight">{{ __('Freight') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="freight.0" placeholder="$">
                                            @error('freight.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                        @foreach ($inputs as $key => $value)
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="loading_date">{{ __('Loading Date') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date"  class="form-control"  wire:model.debounce.300ms="loading_date.{{ $value }}" placeholder="{{ __('loading_point Date') }}" required>
                                        @error('loading_date.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="destination_id">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                                        <select  class="form-control"  wire:model.debounce.300ms="destination_id.{{ $value }}" required>
                                            <option value="">{{ __('Select Destination') }}</option>
                                            @foreach ($destinations as $destination)
                                                <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                            @endforeach
                                        </select>
                                        @error('destination_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small>  <a href="{{ route('destinations.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Destination') }}</a></small> 
                                        <a href="#" wire:click.prevent="refresh('destinations')" class="float-end">
                                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                                </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="loading_point_id">{{ __('Loading Points') }}<span class="required" style="color: red">*</span></label>
                                        <select  class="form-control"  wire:model.debounce.300ms="loading_point_id.{{ $value }}" required>
                                            <option value="">{{ __('Select Loading Point') }}</option>
                                            @foreach ($loading_points as $loading_point)
                                                <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('loading_point_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        <small>  <a href="{{ route('loading_points.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New loading_point Point') }}</a></small> 
                                        <a href="#" wire:click.prevent="refresh('loading_points')" class="float-end">
                                            <i class="fa fa-refresh" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                @if (isset($cargo))
                                    @if ($cargo->type == "Solid")
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="weight">{{ __('Weight') }}<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="weight.{{ $value }}" placeholder="{{ __('Weight in tons') }}" required>
                                                @error('weight.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="qty">{{ __('Quantity') }}</label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="quantity.{{ $value }}" placeholder="{{ __('Enter Quantity') }}">
                                                @error('quantity.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="customer">{{ __('Units Of Measure') }}</label>
                                                <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" >
                                                    <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                        @foreach ($units_of_measures as $units_of_measure)
                                                            <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                        @endforeach
                                                </select>
                                                @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="file">{{ __('Rate') }}</label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="rate.{{ $value }}" placeholder="$" >
                                                @error('rate.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="file">{{ __('Freight') }}</label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="freight.{{ $value }}" placeholder="$">
                                                @error('freight.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @else   
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="expiry_date">{{ __('Weight') }}</label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="weight.{{ $value }}" placeholder="{{ __('Litreage in tons') }}" >
                                                @error('weight.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div> 
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="file">Litreage @ Ambient<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="litreage.{{ $value }}" placeholder="{{ __('Litreage in litres') }}" required>
                                                @error('litreage.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="file">Litreage @ 20 Degrees<span class="required" style="color: red">*</span></label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="litreage_at_20.{{ $value }}" placeholder="{{ __('Litreage in litres') }}" required>
                                                @error('litreage_at_20.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label for="file">{{ __('Rate') }}</label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="rate.{{ $value }}" placeholder="$" >
                                                @error('rate.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="file">{{ __('Freight') }}</label>
                                                <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="freight.{{ $value }}" placeholder="$">
                                                @error('freight.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @endif
                                @endif
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i> {{ __('Destination') }}</button>
                                </div>
                            </div>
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
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog mw-100 w-70" role="trip_origin">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fa fa-edit"></i> {{ __('Edit Loading Point') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="update()" >
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="loading_date">{{ __('Loading Date') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date"  class="form-control"  wire:model.debounce.300ms="loading_date" placeholder="{{ __('loading_point Date') }}" required>
                                    @error('loading_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="destination_id">{{ __('From') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control"  wire:model.debounce.300ms="destination_id" required>
                                        <option value="">{{ __('Select Destination') }}</option>
                                        @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}">{{ $destination->country ? $destination->country->name : "" }} {{ $destination->city }}</option>
                                        @endforeach
                                    
                                    </select>
                                    @error('destination_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="destination_id">{{ __('Loading Points') }}<span class="required" style="color: red">*</span></label>
                                    <select  class="form-control"  wire:model.debounce.300ms="loading_point_id" required>
                                        <option value="">{{ __('Select Loading Point') }}</option>
                                        @foreach ($loading_points as $loading_point)
                                            <option value="{{ $loading_point->id }}">{{ $loading_point->name }}</option>
                                        @endforeach
                                    
                                    </select>
                                    @error('loading_point') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @if (isset($cargo))
                                @if ($cargo->type == "Solid")
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="expiry_date">{{ __('Weight') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="weight" placeholder="{{ __('Weight in tons') }}" required>
                                            @error('weight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="file">{{ __('Quantity') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="quantity" placeholder="{{ __('Enter Quantity') }}">
                                            @error('quantity') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="customer">{{ __('Units Of Measure') }}</label>
                                            <select class="form-control" wire:model.debounce.300ms="units_of_measure_id" >
                                                <option value="">{{ __('Select Unit Of Measure') }}</option>
                                                    @foreach ($units_of_measures as $units_of_measure)
                                                        <option value="{{ $units_of_measure->id }}">{{ $units_of_measure->name }} {{ $units_of_measure->abbreviation ? "(".$units_of_measure->abbreviation.")" : "" }}</option>
                                                    @endforeach
                                            </select>
                                            @error('units_of_measure_id') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="file">{{ __('Rate') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="rate" placeholder="$" >
                                            @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="file">{{ __('Freight') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="freight" placeholder="$">
                                            @error('freight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @else    
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="expiry_date">{{ __('Weight') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="weight" placeholder="{{ __('Weight in tons') }}">
                                            @error('weight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="file">Litreage @ Ambient<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="litreage" placeholder="{{ __('Litreage in litres') }}" required>
                                            @error('litreage') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="file">Litreage @ 20 Degrees<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="litreage_at_20" placeholder="{{ __('Litreage in litres') }}" required>
                                            @error('litreage_at_20') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="file">{{ __('Rate') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="rate" placeholder="$" >
                                            @error('rate') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="file">{{ __('Freight') }}</label>
                                            <input type="number" step="any" class="form-control"  wire:model.debounce.300ms="freight" placeholder="$">
                                            @error('freight') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @endif
                            @endif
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

@section('extra-js')
<script>
    $(trip_origin).ready( function () {
        $('#trip_originsTable').DataTable();
    } );
    </script>
@endsection