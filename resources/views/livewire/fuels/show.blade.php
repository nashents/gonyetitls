<div>

    <div class="col-md-10 col-md-offset-1">
        <ul class="nav nav-tabs nav-justified" role="tablist">
            <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab">{{ __('Fuel Order Details') }}</a></li>
        </ul>
        <div class="tab-content bg-white p-15">
            <div role="tabpanel" class="tab-pane active" id="basic">
                <table class="table table-striped">

                    <tbody class="text-center line-height-35 ">

                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Fuel Order#') }}</th>
                            <td class="w-20 line-height-35"> {{$fuel->order_number}}</td>
                        </tr>
                        @if ($fuel->reference)
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Reference') }}</th>
                            <td class="w-20 line-height-35">{{$fuel->reference}}</td>
                        </tr>
                        @endif
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Type') }}</th>
                            <td class="w-20 line-height-35">{{ucfirst($fuel->type)}}</td>
                        </tr>
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Created By') }}</th>
                            <td class="w-20 line-height-35">{{ucfirst($fuel->user ? $fuel->user->name : "")}} {{ucfirst($fuel->user ? $fuel->user->surname : "")}}</td>
                        </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Date') }}</th>
                                <td class="w-20 line-height-35">
                                    @php
                                        $pattern = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/';
                                        @endphp
                                        @if ((preg_match($pattern, $fuel->date)) )
                                            {{ \Carbon\Carbon::parse($fuel->date)->format('d M Y g:i A')}}
                                        @else
                                        {{$fuel->date}}
                                        @endif  
                                </td>
                            </tr>
                            @if ($fuel->asset)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Asset') }}</th>
                                    <td class="w-20 line-height-35">{{ucfirst($fuel->asset ? $fuel->asset->product->brand->name : "")}} {{ucfirst($fuel->asset ? $fuel->asset->product->name : "")}}</td>
                                </tr>
                            @endif
                            @if ($fuel->trip)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Trip') }}</th>
                                <td class="w-20 line-height-35">
                                    {{ucfirst($fuel->trip ? $fuel->trip->trip_number : "")}} <strong>{{ __('From:') }}</strong> {{ucfirst($fuel->trip->loading_point ? $fuel->trip->loading_point->name : "")}} <strong>{{ __('To:') }}</strong> {{ucfirst($fuel->trip->offloading_point ? $fuel->trip->offloading_point->name : "")}}
                                </td>
                            </tr>
                            @php $fuel_allocations = $fuel->trip_allocations()->with('trip:id,trip_number')->get(); @endphp
                            @if ($fuel_allocations->count() > 1 || $fuel->unallocatedQuantity() > 0)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Trip Allocations') }}</th>
                                <td class="w-20 line-height-35">
                                    @foreach ($fuel_allocations as $allocation)
                                        {{ $allocation->trip?->trip_number }}: {{ number_format((float) ($allocation->quantity ?? $fuel->quantity), 2) }} L ({{ number_format((float) $allocation->amount, 2) }})<br>
                                    @endforeach
                                    @if ($fuel->unallocatedQuantity() > 0)
                                        <span class="text-warning">{{ __('Unallocated:') }} {{ number_format($fuel->unallocatedQuantity(), 2) }} L (booked to Fuel - Ops)</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @endif
                            @if ($fuel->horse)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Horse') }}</th>
                                <td class="w-20 line-height-35"> 
                                    {{ucfirst($fuel->horse->horse_make ? $fuel->horse->horse_make->name : "")}} {{ucfirst($fuel->horse->horse_model ? $fuel->horse->horse_model->name : "")}} ({{ucfirst($fuel->horse ? $fuel->horse->registration_number : "")}})
                                </td>
                            </tr>
                            @endif
                            @if ($fuel->driver)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Driver') }}</th>
                                <td class="w-20 line-height-35">{{ucfirst($fuel->driver ? $fuel->driver->employee->name : "")}} {{ucfirst($fuel->driver ? $fuel->driver->employee->surname : "")}}</td>
                            </tr>
                            @endif
                            @if ($fuel->vehicle)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Vehicle') }}</th>
                                <td class="w-20 line-height-35"> 
                                    {{ucfirst($fuel->vehicle->vehicle_make ? $fuel->vehicle->vehicle_make->name : "")}} {{ucfirst($fuel->vehicle->vehicle_model ? $fuel->vehicle->vehicle_model->name : "")}} ({{ucfirst($fuel->vehicle ? $fuel->vehicle->registration_number : "")}})
                                </td>
                            </tr>
                            @endif
                            @if ($fuel->employee)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Employee') }}</th>
                                <td class="w-20 line-height-35"> 
                                    {{ucfirst($fuel->employee ? $fuel->employee->name : "")}} {{ucfirst($fuel->employee ? $fuel->employee->surname : "")}} 
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ $fuel->source_horse ? "Source Truck" : "Fueling Station" }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($fuel->container)
                                        {{ucfirst($fuel->container->name)}}
                                    @elseif ($fuel->source_horse)
                                        {{$fuel->source_horse->identifier_label}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Quantity') }}</th>
                                <td class="w-20 line-height-35"> {{$fuel->quantity}}L</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Currency') }}</th>
                                <td class="w-20 line-height-35">{{$fuel->currency ? $fuel->currency->name : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Buying Rate') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($fuel->unit_price)
                                        {{$fuel->currency ? $fuel->currency->symbol : ""}}{{number_format($fuel->unit_price,2)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Buying Total') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($fuel->amount)
                                        {{$fuel->currency ? $fuel->currency->symbol : ""}}{{number_format($fuel->amount,2)}}
                                    @endif
                                </td>
                            </tr>
                            @if ($fuel->transporter_price)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Retail Rate') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($fuel->transporter_price)
                                        {{$fuel->currency ? $fuel->currency->symbol : ""}}{{number_format($fuel->transporter_price,2)}}
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @if ($fuel->transporter_total)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Retail Total') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($fuel->amount)
                                        {{$fuel->currency ? $fuel->currency->symbol : ""}}{{number_format($fuel->transporter_total,2)}}
                                    @endif
                                </td>
                            </tr>
                            @endif

                            @if ($fuel->profit)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Profit') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($fuel->profit)
                                        {{$fuel->currency ? $fuel->currency->symbol : ""}}{{number_format($fuel->profit,2)}}
                                    @endif
                                </td>
                            </tr>
                            @endif

                            @if ($fuel->odometer)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Mileage') }}</th>
                                <td class="w-20 line-height-35">{{$fuel->odometer ? $fuel->odometer : ""}}KMs</td>
                            </tr>
                            @endif
                          
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Fillup') }}</th>
                                <td class="w-20 line-height-35"> {{$fuel->fillup == "1" ? "Initial" : "Top Up"}}</td>
                            </tr>
                            @if ($fuel->comments)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Fuel Order Comments') }}</th>
                                <td class="w-20 line-height-35"> {{$fuel->comments? $fuel->comments : "No comment recorded"}}</td>
                            </tr>
                            @endif
                           
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Authorization') }}</th>
                                <td class="w-20 line-height-35"> <span class="badge bg-{{($fuel->authorization == 'approved') ? 'success' : (($fuel->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($fuel->authorization == 'approved') ? 'approved' : (($fuel->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                @if ($fuel->authorization != 'approved')
                                      <a href="#" wire:click="authorize({{$fuel->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a>
                                @endif
                                </td>
                            </tr>
                            @if ($fuel->reason)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Authorization Comments') }}</th>
                                <td class="w-20 line-height-35"> {{$fuel->reason? $fuel->reason : ""}}</td>
                            </tr>
                            @endif
                         

                    </tbody>
                </table>
                <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10" >
                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                        </div>
                    </div>
                    </div>
            </div>

            <!-- /.section-title -->
        </div>
    </div>


        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="fuelAuthorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-gas-pump"></i> {{ __('Authorize Fuel Order') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="authorizeFuel()" >
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">{{ __('Authorize') }}<span class="required" style="color: red">*</span></label>
                    <select class="form-control" wire:model.debounce.300ms="authorize" required>
                        <option value="">{{ __('Select Decision') }}</option>
                        <option value="approved">{{ __('Approve') }}</option>
                        <option value="rejected">{{ __('Reject') }}</option>
                    </select>
                        @error('authorize') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="comment">{{ __('Comment') }}</label>
                  <textarea class="form-control" wire:model.debounce.300ms="comments" cols="30" rows="3"></textarea>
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

</div>
