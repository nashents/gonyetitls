<div>
    <div class="row mt-30">
    <div class="col-md-10 col-md-offset-1">
        <ul class="nav nav-tabs nav-justified" role="tablist">
            <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab">{{ __('Booking Details') }}</a></li>
        </ul>
        <div class="tab-content bg-white p-15">
            <div role="tabpanel" class="tab-pane active" id="basic">
                <table class="table table-striped">

                    <tbody class="text-center line-height-35 ">

                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Booking#') }}</th>
                            <td class="w-20 line-height-35">{{ucfirst($booking->booking_number)}}</td>
                        </tr>
                        @if ($booking->ticket)
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Ticket#') }}</th>
                            <td class="w-20 line-height-35">
                                <a href="{{ route('tickets.show',$booking->ticket->id)}}" style="color: blue"> {{ucfirst($booking->ticket->ticket_number)}}</a>
                            </td>
                        </tr>
                        @endif
                        @if ($booking->breakdown)
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Incident/Defect Report#') }}</th>
                            <td class="w-20 line-height-35">
                                <a href="{{ route('breakdowns.show',$booking->breakdown->id) }}" style="color: blue"> {{ucfirst($booking->breakdown->breakdown_number)}}</a>
                                @php $reportFiles = $booking->breakdown->attachments()->count(); @endphp
                                <a href="#" wire:click.prevent="$emit('openReportAttachments', {{ $booking->breakdown->id }})" style="color: blue; text-decoration: underline; margin-left: 10px;"><i class="fa fa-camera"></i> {{ $reportFiles ? $reportFiles . ' photo(s) / file(s)' : 'Add photos' }}</a>
                            </td>
                        </tr>
                        @endif
                      
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('CreatedBy') }}</th>
                            <td class="w-20 line-height-35">{{ucfirst($booking->user ? $booking->user->name : "")}} {{ucfirst($booking->user ? $booking->user->surname : "")}}</td>
                        </tr>
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Requested By') }}</th>
                            <td class="w-20 line-height-35">{{ucfirst($booking->employee ? $booking->employee->name : "")}} {{ucfirst($booking->employee ? $booking->employee->surname : "")}}</td>
                        </tr>
                         <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Job Type') }}</th>
                            <td class="w-20 line-height-35">{{$booking->service_type ? $booking->service_type->name : ""}}</td>
                        </tr>
                            <tr>
                            <th class="w-10 text-center line-height-35">{{ __('AssignedTo') }}</th>
                            <td class="w-20 line-height-35">
                                @if (isset($booking->employees) && $booking->employees->count()>0)
                                @foreach ($booking->employees as $mechanic)
                                    {{ $mechanic->name }} {{ $mechanic->surname }}
                                    <br>
                                @endforeach
                            @elseif(isset($booking->vendor))
                                {{ucfirst($booking->vendor->name)}}  
                            @endif
                            </td>
                                
                            </tr>
                         
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Booking For') }}</th>
                                <td class="w-20 line-height-35">
                                    @if (isset($booking->horse))
                                        Horse | {{ucfirst($booking->horse->horse_make ? $booking->horse->horse_make->name : "")}} {{ucfirst($booking->horse->horse_model ? $booking->horse->horse_model->name : "" )}} {{ucfirst($booking->horse->registration_number)}}
                                        @elseif(isset($booking->vehicle))
                                        Vehicle | {{ucfirst($booking->vehicle->vehicle_make->name)}} {{ucfirst($booking->vehicle->vehicle_model->name)}} {{ucfirst($booking->vehicle->registration_number)}}
                                          @elseif(isset($booking->asset))
                                            Asset | {{ucfirst($booking->asset->product->brand ? $booking->asset->product->brand->name : "")}} {{ucfirst($booking->asset->product ? $booking->asset->product->name : "")}}  {{$booking->asset->serial_number}}
                                        @elseif(isset($booking->trailer))
                                        Trailer | {{ucfirst($booking->trailer->name)}} {{ucfirst($booking->trailer->registration_number)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('In Date & Time') }}</th>
                                <td class="w-20 line-height-35">{{$booking->in_date}} @ {{$booking->in_time}}</td>
                            </tr>
                            @if (isset($booking->estimated_out_date))
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Estimated Out Date & Time') }}</th>
                                <td class="w-20 line-height-35">{{$booking->estimated_out_date}} @ {{$booking->estimated_out_time}}</td>
                            </tr>
                            @endif
                            @if (isset($booking->_out_date))
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Out Date & Time') }}</th>
                                <td class="w-20 line-height-35">{{$booking->out_date}} @ {{$booking->out_time}}</td>
                            </tr>
                            @endif

                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Work Station') }}</th>
                                <td class="w-20 line-height-35">{{$work_station ? $work_station->name : ""}}</td>
                            </tr>
                          
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Mileage') }}</th>
                                    <td class="w-20 line-height-35">
                                        {{$booking->odometer ? $booking->odometer."Kms" : ""}}
                                    </td>
                            </tr>
                          
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Problem Description') }}</th>
                                <td class="w-20 line-height-35">{{$booking->description}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Authorization') }}</th>
                                <td class="w-20 line-height-35"><span class="badge bg-{{($booking->authorization == 'approved') ? 'success' : (($booking->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($booking->authorization == 'approved') ? 'approved' : (($booking->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Status') }}</th>
                                <td class="w-20 line-height-35"><span class="badge bg-{{$booking->status == 1 ? "warning" : "success"}}">{{$booking->status == 1 ? "Open" : "Closed"}}</span></td>
                            </tr>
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
    </div>
    @livewire('breakdowns.attachments', key('report-attachments-popup'))
</div>
