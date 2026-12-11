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
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                                <div class="panel-title">
                                    <div class="row">
                                    
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                      {{ __('Filter By') }}
                                      </span>
                                      <select wire:model.debounce.300ms="requisition_filter" class="form-control" aria-label="..." >
                                        <option value="created_at">{{ __('Requisition Created At') }}</option>
                                  </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    @if ($requisition_filter == "created_at")
                                    <div class="col-lg-2" style="margin-right: 7px">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                      {{ __('From') }}
                                      </span>
                                      <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-2" style="margin-left: 30px">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                      {{ __('To') }}
                                      </span>
                                      <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                              
                                    @endif
                                   
                                    <!-- /input-group -->
                                </div>
                              
                               
                                </div>
                                <br>
                                <div class="col-md-3" style="float: right; padding-right:0px">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search requisitions...') }}">
                                    </div>
                                </div>
                                 <table  class="table  table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                    <thead >
                                        <th class="th-sm">{{ __('Requisition#') }}
                                        </th>
                                        <th class="th-sm">{{ __('RequestedBy') }}
                                        </th>
                                        <th class="th-sm">{{ __('Item(s)') }}
                                        </th>
                                        <th class="th-sm">{{ __('Summary') }}
                                        </th>
                                        <th class="th-sm">{{ __('Date') }}
                                        </th>
                                        <th class="th-sm">{{ __('Total') }}
                                        </th>
                                        <th class="th-sm">{{ __('Payment') }}
                                        </th>
                                        <th class="th-sm">{{ __('Status') }}
                                        </th>
                                        <th class="th-sm">Auth
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>

                                      </tr>
                                    </thead>
                                    @if (isset($requisitions))
                                    <tbody>
                                        @forelse ($requisitions as $requisition)
                                        <tr wire:key="{{ '058a6f-94-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($requisition->id ?? '') }}"  
                                            @if($requisition->type == 'po_requisition')
                                                style="background-color:#e8f4fd;border-left:6px solid #17a2b8;"
                                            @elseif($requisition->type == 'payment_requisition')
                                                style="background-color:#eafaf1; border-left:6px solid #28a745;"
                                            @endif
                                        >
                                        <td>
                                            {{ucfirst($requisition->requisition_number)}} <br>
                                           
                                            <small class="text-muted">
                                                <strong>{{ __('Type:') }}</strong> 
                                                @if ($requisition->type == "po_requisition")
                                                    PO Requisition
                                                @else
                                                    Payment Requisition
                                                @endif <br>
                                                <strong>{{ __('CreatedBy:') }}</strong> {{ucfirst($requisition->user ? $requisition->user->name : "")}} {{ucfirst($requisition->user ? $requisition->user->surname : "")}} <br>
                                                <strong>{{ __('CreatedOn:') }}</strong> {{$requisition->created_at}}
                                            </small>
                                        </td>
                                        <td>
                                            {{ucfirst($requisition->employee ? $requisition->employee->name : "")}} {{ucfirst($requisition->employee ? $requisition->employee->surname : "")}}
                                            <br>
                                            <small><strong><i>{{ucfirst($requisition->department ? $requisition->department->name : "")}}</i></strong></small>
                                        </td>
                                        <td>
                                             @if ($requisition->requisition_items)
                                             <small>
                                                @php   
                                                    $count = 1;
                                                @endphp
                                                    @foreach ($requisition->requisition_items as $requisition_item)
                                                    <strong>{{$count++}}) </strong>
                                                    @if ($requisition_item->expense)
                                                        {{$requisition_item->expense ? $requisition_item->expense->name : ""}} 
                                                    @elseif($requisition_item->allowance)
                                                        {{ $requisition_item->allowance ? $requisition_item->allowance->name : ""}}
                                                    @elseif($requisition_item->product)
                                                        {{ $requisition_item->product->brand ? $requisition_item->product->brand->name : ""}} {{ $requisition_item->product ? $requisition_item->product->name : ""}}
                                                    @elseif($requisition_item->inventory)
                                                        {{ $requisition_item->inventory->product->brand ? $requisition_item->inventory->product->brand->name : ""}} {{ $requisition_item->inventory->product ? $requisition_item->inventory->product->name : ""}}
                                                    @endif
                                                    {{$requisition_item->qty ? " X (".$requisition_item->qty.")" : ""}}
                                                    @if ($requisition_item->amount)
                                                         @ {{ $requisition_item->currency ? $requisition_item->currency->name : ""}} {{ $requisition_item->currency ? $requisition_item->currency->symbol : ""}}{{ number_format($requisition_item->amount,2)}}
                                                         @if ($requisition_item->currency_id != $company->currency_id)
                                                            {{ " (".$company->currency->symbol.number_format($requisition_item->exchange_amount,2).")" }} at {{$requisition_item->exchange_rate}}
                                                             
                                                         @endif
                                                    @endif
                                                    {{$requisition_item->payment_method ? $requisition_item->payment_method->name : ""}}
                                                    @if (!$loop->last), @endif <br>
                                                @endforeach
                                             </small>
                                               
                                            @endif
                                           
                                        </td>
                                        <td>
                                            {{ $requisition->subject ? "Subject: ".$requisition->subject : "" }}

                                            @if ($trip = $requisition->trip)
                                               
                                                  Trip: 
                                                <a href="{{ route('trips.show', $trip->id) }}" style="color: blue" target="_blank">
                                                  
                                                    {{ $trip->trip_number }} | 
                                                    {{ $trip->horse?->registration_number }} 
                                                    {{ $trip->driver?->employee?->name }} {{ $trip->driver?->employee?->surname }} |
                                                    {{ $trip->customer?->name }} | 
                                                    {{ $trip->loading_point?->name }} - {{ $trip->offloading_point?->name }}
                                                </a>

                                            @elseif ($booking = $requisition->booking)
                                              
                                                  Booking:
                                                <a href="{{ route('bookings.show', $booking->id) }}" style="color: blue" target="_blank">
                                                  
                                                    {{ $booking->booking_number }} | 
                                                    {{ $booking->service_type?->name }} |

                                                    @if ($horse = $booking->horse)
                                                        {{ $horse->identifier_label }}
                                                    @elseif ($vehicle = $booking->vehicle)
                                                        {{ $vehicle->identifier_label }}
                                                    @elseif ($trailer = $booking->trailer)
                                                        {{ $trailer->identifier_label }}
                                                    @endif
                                                </a>

                                            @elseif ( $purchase = $requisition->purchase)
                                                    Purchase Order:
                                                    <a href="{{ route('purchases.show', $purchase->id) }}" style="color: blue" target="_blank"> 
                                                        {{ $purchase->purchase_number }} | 
                                                        {{ $purchase->date }} |
                                                        {{ $purchase->vendor?->name }} |
                                                        {{ $purchase->currency?->name }} 
                                                        {{ $purchase->currency?->symbol }}{{ number_format($purchase->total ?? 0, 2) }}
                                                    </a>
                                               
                                            @endif

                                            @if ($requisition->description)
                                                Description: {{ $requisition->description }}
                                            @endif
                                        </td>
                                        <td>{{$requisition->date }}</td>
                                        <td>
                                            {{ $requisition->currency?->name ?? $company->currency?->name }}
                                            {{ $requisition->currency?->symbol ?? $company->currency?->symbol }}{{number_format($requisition->total,2)}}   
                                        </td>
                                        <td>
                                            @if ($requisition->total)
                                                <span class="label label-{{($requisition->status == 'Paid') ? 'success' : (($requisition->status == 'Partial') ? 'warning' : 'danger') }}">{{ $requisition->status }}</span>
                                            @else
                                                <span class="label label-info">{{ __('No payment') }}</span>  
                                            @endif
                                             @if ($requisition->paid_by_id)
                                                <br>
                                                 <small style="background-color: orange"><strong >{{ __('MarkedBy:') }} </strong> {{$this->findUser($requisition->paid_by_id)}}</small>  
                                            @endif
                                            @if ($requisition->paid_on)
                                                <br>
                                                 <small style="background-color: orange"><strong >{{ __('Date:') }} </strong> {{$requisition->paid_on}}</small>  
                                            @endif
                                            @if ($requisition->paid_comments)
                                                <br>
                                                <small style="background-color: orange"><strong >{{ __('Comments:') }} </strong> {{$requisition->paid_comments}}</small>  
                                            @endif 
                                        </td>
                                        <td>
                                            <span class="label label-{{($requisition->is_completed == False ? 'warning' : 'success') }}">{{ $requisition->is_completed == False ? "inprogress" : "completed" }}</span>
                                            @if ($requisition->completed_by_id)
                                                <br>
                                                 <small style="background-color: orange"><strong >{{ __('MarkedBy:') }} </strong> {{$this->findUser($requisition->completed_by_id)}}</small>  
                                            @endif
                                            @if ($requisition->completed_on)
                                                <br>
                                                 <small style="background-color: orange"><strong >{{ __('Date:') }} </strong> {{$requisition->completed_on}}</small>  
                                            @endif
                                            @if ($requisition->completed_comments)
                                                <br>
                                                <small style="background-color: orange"><strong >{{ __('Comments:') }} </strong> {{$requisition->completed_comments}}</small>  
                                            @endif 
                                        </td>
                                       <td>
                                            @php
                                                $isTwoStep = ($requisition->company?->enable_requisition_two_step_authorization ?? false)
                                                    && $requisition->type == "payment_requisition";

                                                $badgeClass = 'warning';
                                                $statusText = 'pending';

                                                if ($requisition->authorization == 'approved') {
                                                    $badgeClass = 'success';
                                                    $statusText = 'approved';
                                                } elseif ($requisition->authorization == 'rejected') {
                                                    $badgeClass = 'danger';
                                                    $statusText = 'rejected';
                                                } elseif ($isTwoStep && $requisition->authorization_stage == 1) {
                                                    $badgeClass = 'info';
                                                    $statusText = 'first approved';
                                                }
                                            @endphp

                                            <span class="badge bg-{{ $badgeClass }}">
                                                {{ $statusText }}
                                            </span>

                                            @if ($requisition->authorized_by_id)
                                                @php
                                                    $firstUser = App\Models\User::find($requisition->authorized_by_id);
                                                @endphp
                                                <br>
                                                <small style="background-color: orange">
                                                    <strong>{{ __('1st AuthBy:') }} </strong>
                                                    {{ $firstUser?->name }} {{ $firstUser?->surname }}
                                                </small>
                                            @endif

                                            @if ($requisition->authorization_date)
                                                <br>
                                                <small style="background-color: orange">
                                                    <strong>{{ __('1st Date:') }} </strong>
                                                    {{ $requisition->authorization_date }}
                                                </small>
                                            @endif

                                            @if ($requisition->reason)
                                                <br>
                                                <small style="background-color: orange">
                                                    <strong>{{ __('1st Comments:') }} </strong>
                                                    {{ $requisition->reason }}
                                                </small>
                                            @endif

                                            @if ($isTwoStep && $requisition->second_authorized_by_id)
                                                @php
                                                    $secondUser = App\Models\User::find($requisition->second_authorized_by_id);
                                                @endphp
                                                <br>
                                                <small style="background-color: #87ceeb">
                                                    <strong>{{ __('2nd AuthBy:') }} </strong>
                                                    {{ $secondUser?->name }} {{ $secondUser?->surname }}
                                                </small>
                                            @endif

                                            @if ($isTwoStep && $requisition->second_authorization_date)
                                                <br>
                                                <small style="background-color: #87ceeb">
                                                    <strong>{{ __('2nd Date:') }} </strong>
                                                    {{ $requisition->second_authorization_date }}
                                                </small>
                                            @endif

                                            @if ($isTwoStep && $requisition->second_authorization_comments)
                                                <br>
                                                <small style="background-color: #87ceeb">
                                                    <strong>{{ __('2nd Comments:') }} </strong>
                                                    {{ $requisition->second_authorization_comments }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                        <li><a href="{{route('requisitions.show', $requisition->id)}}"><i class="fa fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                        <li><a href="#" wire:click="authorize({{$requisition->id}})"><i class="fas fa-gavel color-success"></i> {{ __('Authorization') }}</a></li>
                                                </ul>
                                            </div>
                                          

                                    </td>
                                      </tr>
                                      @empty
                                        <tr>
                                            <td colspan="10">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Pending Requisitions Found ....') }}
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
                                        @if (isset($requisitions))
                                            {{ $requisitions->links() }} 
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
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="authorizationModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-gavel"></i> {{ __('Authorize Requisition') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="update()" >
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
                        <div class="form-group">
                            <input type="checkbox" wire:model.debounce.300ms="stay_on_page" class="line-style" id="stay_on_page" />
                            <label for="stay_on_page" class="radio-label">Stay on this page after authorizing (don't redirect to Approved/Rejected)</label>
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
