<div>

    <div class="row mt-30">
        <x-loading/>

        <!-- /.col-md-3 -->

        <div class="col-md-10 col-md-offset-1">

            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab"><strong>{{ __('Tyre Details') }}</strong> </a></li>
                <li role="presentation" ><a href="#assignments" aria-controls="assignments" role="tab" data-toggle="tab"><strong>{{ __('Assignments') }}</strong> </a></li>
                 <li role="presentation"><a href="#documents" aria-controls="documents" role="tab" data-toggle="tab">{{ __('Attachments') }}</a></li>
            </ul>
            <div class="tab-content bg-white p-15">
                <div role="tabpanel" class="tab-pane active" id="basic">
                    <table class="table table-striped">
                        <tbody class="text-center line-height-35 ">

                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Tyre#') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->tyre_number}} </td>
                            </tr>
                           <tr>
                                <th class="w-10 text-center line-height-35">{{ __('CreatedBy') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->user ? $tyre->user->name : ""}} {{$tyre->user ? $tyre->user->surname : ""}} </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Location') }}</th>
                                <td class="w-20 line-height-35">
                                    @php
                                           $assignment =  $tyre->tyre_assignments->where('status',1)->first();
                                        @endphp
                                        @if ($assignment)
                                            <a href="{{route('tyre_assignments.show',$assignment->id)}}" style="color: blue">
                                            @if ($assignment->horse)
                                                Horse: {{$assignment->horse->identifier_label}}
                                                <br>
                                                {{$assignment->axle}} {{$assignment->position}}
                                            @elseif($assignment->trailer)
                                                Trailer: {{$assignment->trailer->identifier_label}}
                                                <br>
                                                {{$assignment->axle}} {{$assignment->position}}
                                            @elseif($assignment->vehicle)
                                                Vehicle: {{$assignment->vehicle->identifier_label}}
                                                <br>
                                                {{$assignment->axle}} {{$assignment->position}}
                                            @endif
                                            </a>
                                          
                                        @else
                                            <span class="badge bg-success">{{ __('Instore') }}</span>
                                            <br>
                                            {{$tyre->store ? $tyre->store->name : ""}}
                                        @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Vendor') }}</th>
                                <td class="w-20 line-height-35"> {{$tyre->vendor ? $tyre->vendor->name : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Product') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->product && $tyre->product->brand ? $tyre->product->brand->name : ""}} {{$tyre->product ? $tyre->product->name : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Product Department') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->product?->department}} </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Type') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->type}} </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Dimensions') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->width}} / {{$tyre->aspect_ratio}} R {{$tyre->diameter}}</td>
                            </tr>
                           
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Currency') }}</th>
                                <td class="w-20 line-height-35"> {{$tyre->currency ? $tyre->currency->name : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Amount') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($tyre->subtotal)
                                        {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format($tyre->subtotal,2)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Tax Amt') }}</th>
                                <td class="w-20 line-height-35">
                                    {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format($tyre->tax_amount ? $tyre->tax_amount : 0,2)}}
                                </td>
                            </tr>
                             <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Additional Cost') }}</th>
                                <td class="w-20 line-height-35">
                                    {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format( $tyre->cost ? $tyre->cost : 0,2)}}
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Total') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($tyre->subtotal_incl)
                                        {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format($tyre->subtotal_incl,2)}}
                                    @endif
                                </td>
                            </tr>
                           
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Acquisition Date') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->purchase_date}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Purchase Type') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->purchase_type}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Warrant Expiry Date') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->warranty_exp_date}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Useful Life') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($tyre->life)
                                         {{$tyre->life}}Year(s)
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Residual Value') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($tyre->residual_value)
                                    {{$tyre->currency ? $tyre->currency->symbol : ""}}{{number_format($tyre->residual_value,2)}}        
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Description') }}</th>
                                <td class="w-20 line-height-35">{{$tyre->description}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Status') }}</th>
                                <td class="w-20 line-height-35"> <span class="badge bg-{{$tyre->status == 1 ? "warning" : "success"}}">{{$tyre->status == 1 ? "Unassigned" : "Assigned"}}</span>        </td>
                            </tr>
                        </tbody>
                    </table>
                   
                </div>
                <div role="tabpanel" class="tab-pane" id="assignments">
                           <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">{{ __('Tyre#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Assigned On') }}
                                    </th>
                                    <th class="th-sm">{{ __('Fitting Mileage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Ending Mileage') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tyre Life(Kms)') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($tyre_assignments))
                                <tbody>
                                    @forelse ($tyre_assignments as $tyre_assignment)
                                  <tr>
                                    <td>{{$tyre_assignment->tyre ? $tyre_assignment->tyre->tyre_number : ""}}</td>
                                    <td>
                                        @if ($tyre_assignment->horse)
                                        Horse | {{$tyre_assignment->horse->horse_make ? $tyre_assignment->horse->horse_make->name : ""}} {{$tyre_assignment->horse->horse_model ? $tyre_assignment->horse->horse_model->name : ""}} [ {{$tyre_assignment->horse ? $tyre_assignment->horse->registration_number : ""}} ]
                                        @elseif ($tyre_assignment->trailer)
                                        Trailer | {{$tyre_assignment->trailer ? $tyre_assignment->trailer->make : ""}} {{$tyre_assignment->trailer ? $tyre_assignment->trailer->model : ""}} [{{$tyre_assignment->trailer ? $tyre_assignment->trailer->registration_number : ""}}]
                                        @elseif ($tyre_assignment->vehicle)
                                        Vehicle | {{$tyre_assignment->vehicle->vehicle_make ? $tyre_assignment->vehicle->vehicle_make->name : ""}} {{$tyre_assignment->vehicle->vehicle_model ? $tyre_assignment->vehicle->vehicle_model->name : ""}} [{{$tyre_assignment->vehicle ? $tyre_assignment->vehicle->registration_number : ""}}]
                                        @endif
                                    </td>
                                    <td>{{$tyre_assignment->starting_odometer ? $tyre_assignment->starting_odometer."Kms" : ""}}</td>
                                    <td>{{$tyre_assignment->ending_odometer ? $tyre_assignment->ending_odometer."Kms" : ""}}</td>
                                    <td>
                                        @if ($tyre_assignment->tyre)
                                            {{$tyre_assignment->tyre->mileage ? $tyre_assignment->tyre->mileage."Kms" : ""}}
                                        @endif
                                    </td>
                                    <td>
                                         <span class="badge bg-{{$tyre_assignment->status == 1 ? "success" : "warning"}}">{{$tyre_assignment->status == 1 ? "Active" : "Unassigned"}}</span>
                                         @if ($tyre_assignment->date_fitted)
                                            <br><small>{{ __('Fitted:') }} {{$tyre_assignment->date_fitted}}</small>
                                         @endif
                                         @if ($tyre_assignment->status != 1 && $tyre_assignment->unassigned_date)
                                            <br><small>{{ __('Removed:') }} {{$tyre_assignment->unassigned_date}}{{$tyre_assignment->unassignedBy ? " by ".$tyre_assignment->unassignedBy->name." ".$tyre_assignment->unassignedBy->surname : ""}}</small>
                                         @endif
                                         @if ($tyre_assignment->status != 1 && $tyre_assignment->unassignment_reason)
                                            <br><small><em>{{$tyre_assignment->unassignment_reason}}</em></small>
                                         @endif
                                    </td>
                                    <td><a href="{{route('tyre_assignments.show',$tyre_assignment->id)}}"><i class="fa fa-eye"></i></a></td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="8">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Tyre Assignments Found ....') }}
                                        </div>
                                       
                                    </td>
                                  </tr> 
                                  @endforelse
                                </tbody>
                                @else
                                    <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                 @endif
                              </table>
                </div>
                  <div role="tabpanel" class="tab-pane" id="documents">
                    @livewire('documents.index', ['id' => $tyre->id,'category' =>'tyre'])
                  </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10" >
                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                            {{-- <button type="submit" wire:click="store({{$inspection->id}})" class="btn bg-success btn-wide btn-rounded" > <i class="fa fa-save"></i>Save</button> --}}
                        </div>
                    </div>
                    </div>

                <!-- /.section-title -->
            </div>
        </div>
        <!-- /.col-md-9 -->
    </div>
</div>
