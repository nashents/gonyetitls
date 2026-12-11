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
                                <div class="panel-title">
                                    {{-- Row 1: all filters (wraps on smaller screens) --}}
                                    <div class="row">
                                        <div class="col-sm-6 col-md-4 col-lg-3" style="margin-bottom: 10px">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Filter By') }}</span>
                                                <select wire:model="requisition_filter" class="form-control">
                                                    <option value="created_at">{{ __('Requisition Created At') }}</option>
                                                    <option value="date">{{ __('Requisition Date') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4 col-lg-2" style="margin-bottom: 10px">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('From') }}</span>
                                                <input type="date" wire:model.debounce.300ms="from" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4 col-lg-2" style="margin-bottom: 10px">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('To') }}</span>
                                                <input type="date" wire:model.debounce.300ms="to" class="form-control">
                                            </div>
                                        </div>
                                        @include('partials.auth-status-filter', ['class' => 'col-sm-6 col-md-4 col-lg-2', 'style' => 'margin-bottom: 10px'])
                                        <div class="col-sm-6 col-md-4 col-lg-2" style="margin-bottom: 10px">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Type') }}</span>
                                                <select wire:model="type_filter" class="form-control">
                                                    <option value="">{{ __('All') }}</option>
                                                    <option value="po_requisition">{{ __('Purchase (PO)') }}</option>
                                                    <option value="payment_requisition">{{ __('Payment') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        @if ($type_filter !== 'payment_requisition')
                                        <div class="col-sm-6 col-md-4 col-lg-3" style="margin-bottom: 10px">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('PO Progress') }}</span>
                                                <select wire:model="po_status_filter" class="form-control">
                                                    <option value="">{{ __('All') }}</option>
                                                    <option value="attached">{{ __('PO Attached (acted on)') }}</option>
                                                    <option value="awaiting">{{ __('Awaiting PO (not acted on)') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    {{-- Row 2: actions + search --}}
                                    <div class="row">
                                        <div class="col-sm-12 col-md-8 col-lg-9" style="margin-bottom: 10px">
                                            <a href="#" data-toggle="modal" data-target="#requisitionModal"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Requisition') }}</a>
                                            <a href="#" wire:click.prevent="exportRequisitionExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                            <a href="#" wire:click.prevent="exportRequisitionCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                            <a href="#" wire:click.prevent="exportRequisitionPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                        </div>
                                        <div class="col-sm-12 col-md-4 col-lg-3" style="margin-bottom: 10px">
                                            <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search requisitions...') }}">
                                        </div>
                                    </div>
                              
                               
                                </div>
                               
                            </div>
                            <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            @include('partials.dashboard-drilldown')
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
                                      <tr wire:key="{{ 'b34c9e-101-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($requisition->id ?? '') }}"  
                                            @if($requisition->type == 'po_requisition')
                                                style="background-color:#e8f4fd;border-left:6px solid #17a2b8;"
                                            @elseif($requisition->type == 'payment_requisition')
                                                style="background-color:#eafaf1; border-left:6px solid #28a745;"
                                            @endif>
                                        <td>
                                            {{ucfirst($requisition->requisition_number)}} <br>
                                           
                                            <small class="text-muted">
                                                <strong>{{ __('Type:') }}</strong> 
                                                @if ($requisition->type == "po_requisition")
                                                    PO Requisition
                                                @else
                                                    Payment Requisition
                                                @endif <br>
                                                @if ($requisition->type == "po_requisition")
                                                    @if ($requisition->hasPurchaseOrder())
                                                        <span class="label label-success"><i class="fas fa-check"></i> {{ __('PO Attached') }}</span>
                                                        @foreach (collect([$requisition->purchase])->merge($requisition->purchase_orders)->filter()->unique('id') as $po)
                                                            <a href="{{ route('purchases.show', $po->id) }}" target="_blank" style="color: blue">{{ $po->purchase_number }}</a>
                                                        @endforeach
                                                    @else
                                                        <span class="label label-warning"><i class="fas fa-hourglass-half"></i> {{ __('Awaiting PO') }}</span>
                                                    @endif
                                                    <br>
                                                @endif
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
                                                <span class="label label-info">{{ __('Not payable') }}</span>  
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

                                            @if ($requisition->second_authorized_by_id)
                                                @php
                                                    $secondUser = App\Models\User::find($requisition->second_authorized_by_id);
                                                @endphp
                                                <br>
                                                <small style="background-color: #87ceeb">
                                                    <strong>{{ __('2nd AuthBy:') }} </strong>
                                                    {{ $secondUser?->name }} {{ $secondUser?->surname }}
                                                </small>
                                            @endif

                                            @if ($requisition->second_authorization_date)
                                                <br>
                                                <small style="background-color: #87ceeb">
                                                    <strong>{{ __('2nd Date:') }} </strong>
                                                    {{ $requisition->second_authorization_date }}
                                                </small>
                                            @endif

                                            @if ($requisition->second_authorization_comments)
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
                                                    @if ($requisition->authorization == "pending" || $requisition->authorization == "rejected")
                                                        <li><a href="#" wire:click="edit({{ $requisition->id }})"><i class="fa fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    @endif
                                                    @if ($requisition->authorization == "approved")
                                                        <li><a href="{{route('requisitions.preview',$requisition->id)}}"  ><i class="fas fa-file-invoice color-primary"></i> {{ __('Preview') }}</a></li>
                                                    @endif
                                                    @if ($requisition->authorization == "approved")
                                                    @php
                                                        $employee_departments = Auth::user()->employee->departments;
                                                        foreach ($employee_departments as $department) {
                                                            $department_names[] = $department->name;
                                                        }
                                                        $roles = Auth::user()->roles;
                                                        foreach ($roles as $role) {
                                                            $role_names[] = $role->name;
                                                        }
                                                    @endphp
                                                    @if (in_array('Finance', $department_names) || in_array('Super Admin', $role_names))
                                                        @if ($requisition->total)
                                                            <li><a href="#" wire:click="showPayment({{$requisition->id}})"  ><i class="fas fa-check color-success"></i> {{ __('Mark as paid') }}</a></li>
                                                        @endif
                                                    @endif
                                                     <li><a href="#" wire:click="showStatus({{$requisition->id}})"  ><i class="fas fa-check color-success"></i> {{ __('Mark as completed') }}</a></li>
                                                  
                                               @endif
                                                    <li><a href="#" data-toggle="modal" data-target="#requisitionDeleteModal{{$requisition->id}}"><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                   

                                                </ul>
                                            </div>
                                            @include('requisitions.delete')

                                    </td>
                                      </tr>
                                      @empty
                                        <tr>
                                            <td colspan="10">
                                                <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                    {{ __('No Requisitions Found ....') }}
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

 
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="requisitionPaymentModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-check"></i> {{ __('Mark requisition as paid') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="recordPayment()" >
                    <div class="modal-body">
                       <p>{{ __('Are you sure you want to mark requisition') }}
                        @if ($requisition_number)
                            {{$requisition_number}}
                        @endif
                        as paid?
                       </p>
                       <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ __('Paid On') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" wire:model.debounce.300ms="paid_date" class="form-control"  required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ __('Comments') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="paid_comments"  cols="30" rows="2"></textarea>
                                </div>
                            </div>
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

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="requisitionStatusModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-check"></i> {{ __('Mark requisition as comleted') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="updateStatus()" >
                    <div class="modal-body">
                       <p>{{ __('Are you sure you want to mark requisition') }}
                        @if ($requisition_number)
                            {{$requisition_number}}
                        @endif
                        as completed?
                       </p>
                       <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ __('Completed On') }}<span class="required" style="color: red">*</span></label>
                                    <input type="date" wire:model.debounce.300ms="completed_date" class="form-control"  required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ __('Comments') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="completed_comments"  cols="30" rows="2"></textarea>
                                </div>
                            </div>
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
        

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="requisitionModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog  mw-100 w-80" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Add Requisition') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="store()" >
                        <div class="modal-body">
                            <div class="form-group" >
                                <label for="name">{{ __('Select type of requisition') }}</label>
                                <label class="radio-inline">
                                    <input type="radio" wire:model.debounce.300ms="requisition_type" value="po_requisition" name="optradio1">{{ __('Purchase Order Requisition') }}
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" wire:model.debounce.300ms="requisition_type" value="payment_requisition" name="optradio2">{{ __('Payment Requisition') }}
                                </label>
                            </div>
                            @if (isset($requisition_type))
                                @if ($requisition_type == "payment_requisition")
                                    <div class="form-group" >
                                        <label for="name">{{ __('Select type of payment requisition to create.') }}</label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Booking" name="optradio3">{{ __('Booking') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Purchase" name="optradio4">{{ __('Purchase Order') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Trip" name="optradio5" >{{ __('Trip') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Other" name="optradio6" >{{ __('Other') }}
                                        </label>
                                    </div>
                                    @if (isset($requisition_for))
                                        @if (in_array($requisition_for,['Trip','Booking','Purchase']))
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                        {{ __('Filter By') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter" class="form-control" aria-label="..." >
                                                            <option value="created_at">{{ __('Created At') }}</option>
                                                            @if ($requisition_for == "Trip")
                                                                <option value="start_date">{{ __('Date') }}</option>
                                                            @elseif($requisition_for == "Booking")
                                                                <option value="in_date">{{ __('Date') }}</option>
                                                            @elseif($requisition_for == "Purchase")
                                                                <option value="date">{{ __('Date') }}</option>
                                                            @endif
                                                        
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-3" >
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('From') }}
                                                        </span>
                                                        <input type="date" wire:model.debounce.300ms="search_from"  class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('To') }}
                                                        </span>
                                                        <input type="date" wire:model.debounce.300ms="search_to"  class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <!-- /input-group -->
                                            </div>
                                        @endif
                                        @if ($requisition_for == "Trip")
                                            <div class="form-group">
                                                <label for="country">{{ __('Trips') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchTrip" placeholder="{{ __('Search with trip#, trip ref, horse reg#...') }}" class="form-control">
                                                <select wire:model.debounce.300ms="selectedTrip" class="form-control" size="8">
                                                    <option value="">{{ __('Select Trip') }}</option>
                                                    @if (isset($trips))
                                                        @foreach ($trips as $trip)
                                                            <option value="{{ $trip->id }}">
                                                                    {{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{ $trip->start_date }}
                                                                @if ($trip->horse)
                                                                    | {{ $trip->horse ? $trip->horse->identifier_label : "" }} 
                                                                @endif
                                                                @if ($trip->driver)
                                                                    | {{ $trip->driver->employee ? $trip->driver->employee->name : "" }} {{ $trip->driver->employee ? $trip->driver->employee->surname : "" }}
                                                                @endif
                                                                    | {{ $trip->customer ? $trip->customer->name : "" }} | {{ $trip->loading_point ? $trip->loading_point->name : "" }} - {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('selectedTrip') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @elseif($requisition_for == "Booking")
                                            <div class="form-group">
                                                <label for="country">{{ __('Bookings') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchBooking" placeholder="{{ __('Search with booking#, service tye, horse, vehicle, trailer reg#...') }}" class="form-control">
                                                <select wire:model.debounce.300ms="selectedBooking" class="form-control" size="8">
                                                    <option value="">{{ __('Select Booking') }}</option>
                                                    @foreach ($bookings as $booking)
                                                        <option value="{{ $booking->id }}"> {{ $booking->booking_number ? "Bkn#: ".$booking->booking_number : "" }}  {{ $booking->ticket ? "Tckt#: ".$booking->ticket->ticket_number : "" }}
                                                                {{ $booking->service_type ? $booking->service_type->name : "" }} 
                                                            @if ($booking->horse)
                                                                {{ $booking->horse ? $booking->horse->identifier_label : "" }}
                                                            @elseif ($booking->vehicle)
                                                                {{ $booking->vehicle ? $booking->vehicle->identifier_label : "" }}
                                                            @elseif ($booking->trailer)
                                                                {{ $booking->trailer ? $booking->trailer->identifier_label : "" }}
                                                        @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('selectedBooking') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @elseif($requisition_for == "Purchase")
                                            <div class="form-group">
                                                <label for="country">{{ __('Purchase Orders') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchPurchase" placeholder="{{ __('Search with order#, vendor, currency...') }}" class="form-control">
                                                    <select wire:model.debounce.300ms="selectedPurchase" class="form-control" size="8">
                                                        <option value="">{{ __('Select Purchase Order') }}</option>
                                                        @foreach ($purchases as $purchase)
                                                            <option value="{{ $purchase->id }}">{{ $purchase->purchase_number }} | 
                                                                {{ $purchase->date}} |
                                                                {{ $purchase->vendor ? $purchase->vendor->name : "" }} |
                                                                {{ $purchase->currency ? $purchase->currency->name : "" }} {{ $purchase->currency ? $purchase->currency->symbol : "" }}{{ number_format($purchase->total ? $purchase->total : 0,2)}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @error('selectedPurchase') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @endif
                                    @endif
                                @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="requisition_date">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                            <input type="date"  class="form-control" wire:model.debounce.300ms="requisition_date" placeholder="{{ __('Enter Date') }}" required />
                                            @error('requisition_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="country">{{ __('RequestedBy') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="employee_id" class="form-control" required >
                                            <option value="">{{ __('Select Employee') }}</option>
                                            @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->surname }}</option>
                                            @endforeach
                                        </select>
                                            @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>

                                </div>
                                @if ($requisition_type == "payment_requisition" && $requisition_for == "Other")
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group" >
                                                <label for="name">{{ __('Attach To?') }}</label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Asset" name="optradio_attach">{{ __('Asset') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Driver" name="optradio_attach">{{ __('Driver') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Horse" name="optradio_attach">{{ __('Horse') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Trailer" name="optradio_attach">{{ __('Trailer') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Transporter" name="optradio_attach">{{ __('Transporter') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Vehicle" name="optradio_attach">{{ __('Vehicle') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Employee" name="optradio_attach">{{ __('Employee') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @if ($attach_to == "Transporter")
                                        <div class="form-group">
                                            <label for="country">{{ __('Transporter(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="transporter_id" class="form-control" required>
                                                <option value="">{{ __('Select Transporter') }}</option>
                                                @foreach ($transporters as $transporter)
                                                    <option value="{{$transporter->id}}">{{$transporter->name}} </option>
                                                @endforeach
                                            </select>
                                            @error('transporter_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Vehicle")
                                        <div class="form-group">
                                            <label for="country">{{ __('Vehicle(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="vehicle_id" class="form-control" required>
                                                <option value="">{{ __('Select Vehicle') }}</option>
                                                @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{ $vehicle->identifier_label }} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('vehicle_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Asset")
                                        <div class="form-group">
                                            <label for="country">{{ __('Asset(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="asset_id" class="form-control" required>
                                                <option value="">{{ __('Select Asset') }}</option>
                                                @foreach ($assets as $asset)
                                                <option value="{{$asset->id}}"> {{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}} {{$asset->product ? $asset->product->identification_number : ""}} {{$asset->serial_number ? "SN: ".$asset->serial_number : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Horse")
                                        <div class="form-group">
                                            <label for="country">{{ __('Horse(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="horse_id" class="form-control" required>
                                                <option value="">{{ __('Select Horse') }}</option>
                                                @foreach ($horses as $horse)
                                                <option value="{{$horse->id}}"> {{ $horse->identifier_label }} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Driver")
                                        <div class="form-group">
                                            <label for="country">{{ __('Driver(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="driver_id" class="form-control" required>
                                                <option value="">{{ __('Select Driver') }}</option>
                                                @foreach ($drivers as $driver)
                                                    <option value="{{$driver->id}}">{{$driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Trailer")
                                        <div class="form-group">
                                            <label for="country">{{ __('Trailer(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="trailer_id" class="form-control" required>
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{ $trailer->identifier_label }}</option>
                                                @endforeach
                                            </select>
                                            @error('trailer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Employee")
                                        <div class="form-group">
                                            <label for="country">{{ __('Employee(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="attached_employee_id" class="form-control" required>
                                                <option value="">{{ __('Select Employee') }}</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                                @endforeach
                                            </select>
                                            @error('attached_employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @endif
                                @endif
                                <div class="row">
                                    @if (in_array($requisition_for,['Trip','Booking','Purchase']))
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Subject') }}</label>
                                                <input type="text"  class="form-control" wire:model.debounce.300ms="subject" placeholder="{{ __('Enter Requisition Subject') }}" />
                                                @error('subject') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Subject') }}</label>
                                                <input type="text"  class="form-control" wire:model.debounce.300ms="subject" placeholder="{{ __('Enter Requisition Subject') }}" />
                                                @error('subject') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="country">{{ __('Departments') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="department_id" class="form-control" required >
                                            <option value="">{{ __('Select Department') }}</option>
                                            @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                            
                                        </select>
                                            @error('department_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    @if ($requisition_for == "Other")
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="country">{{ __('Currencies') }}
                                                    @if ($requisition_type == "payment_requisition" || $this->hasAmounts())
                                                        <span class="required" style="color: red">*</span>
                                                    @endif
                                                </label>
                                                <select wire:model.debounce.300ms="selectedRequisitionCurrency" class="form-control" {{$requisition_type == "payment_requisition" || $this->hasAmounts() ? "required" : ""}} >
                                                    <option value="">{{ __('Select Currency') }}</option>
                                                    @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedRequisitionCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                            @if ($selectedRequisitionCurrency && $company && $selectedRequisitionCurrency != $company->currency_id)
                                                @php
                                                    $requisition_header_currency = \App\Models\Currency::find($selectedRequisitionCurrency);
                                                @endphp
                                                <div class="form-group">
                                                    <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="number" step="any" min="0" class="form-control"
                                                        wire:model.debounce.300ms="foreign_exchange_rate"
                                                        placeholder="Exchange Rate
                                                        {{$requisition_header_currency ?  'From '. $requisition_header_currency->name : "" }}
                                                            {{ $company->currency ? 'To '.$company->currency->name : '' }}"
                                                        required>
                                                        @error('foreign_exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                        <small style="color: green">
                                                            {{ $requisition_header_currency ? '1 '.$requisition_header_currency->name.' is how much in' : '' }}
                                                            {{ $company->currency ? $company->currency->name.'?' : '' }}
                                                        </small>
                                                </div>
                                            @endif
                                        </div> 
                                    @endif     
                                </div>
                                @if ($this->requisition_for == "Other")

                                    <div class="mt-30" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="country">{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                    <select wire:model.debounce.300ms="selectedProduct.0" class="form-control" required>
                                                    <option value="">{{ __('Select Item') }}</option>
                                                        @foreach ($products as $product)
                                                            <option value="{{$product->id}}">
                                                                <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small>
                                                        <a href="{{route('product_services.all',['category' => 'bills'])}}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}</a>
                                                        <a href="#" wire:click.prevent="refresh('products')"  style="float: right; margin-top:5px;"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                    </small>
                                                    @error('selectedProduct.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="country">{{ __('Payment Methods') }}</label>
                                                    <select wire:model.debounce.300ms="payment_method_id.0"  class="form-control"  >
                                                        <option value="">{{ __('Select Payment Method') }}</option>
                                                        @foreach ($payment_methods as $payment_method)
                                                        <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('payment_method_id.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="number" class="form-control" wire:model.debounce.300ms="qty.0"  required />
                                                    @error('qty.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="name">{{ __('Amount') }}
                                                        @if ($requisition_type == "payment_requisition")
                                                             <span class="required" style="color: red">*</span>
                                                        @endif
                                                       </label>
                                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.0" {{$requisition_type == "payment_requisition" ? "required" : ""}}/>
                                                    @error('amount.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                             <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="subheading">{{ __('Sales Tax') }}</label>
                                                    <select wire:model.debounce.300ms="selectedTax.0" class="form-control">
                                                        <option value="">{{ __('Select Tax') }}</option>
                                                            @foreach ($tax_accounts as $tax)
                                                            <option value="{{$tax->id}}">{{$tax->abbreviation}}</option>
                                                            @endforeach
                                                        </select>
                                                        <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small>
                                                    @error('selectedTax.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            @include('livewire.requisitions.partials.line-account', ['productId' => $selectedProduct[0] ?? null, 'model' => 'item_account_id.0'])
                                        </div>
                                    </div>
                                    <br>
                                @endif
                                @foreach ($inputs as $key => $value)
                                    @if ($requisition_for == "Other")
                                        <div class="mt-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                        <select wire:model.debounce.300ms="selectedProduct.{{$value}}" class="form-control" required {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : ""}}>
                                                            <option value="">{{ __('Select Item') }}</option>
                                                            @foreach ($products as $product)
                                                                <option value="{{$product->id}}">
                                                                    <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                                </option> 
                                                            @endforeach
                                                        </select>
                                                        <small>
                                                            <a href="{{route('product_services.all',['category' => 'bills'])}}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}</a>
                                                            <a href="#" wire:click.prevent="refresh('products')"  style="float: right; margin-top:5px;"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                        </small> 
                                                        @error('selectedProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">{{ __('Payment Methods') }}</label>
                                                        <select wire:model.debounce.300ms="payment_method_id.{{$value}}"  class="form-control" {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : ""}} >
                                                            <option value="">{{ __('Select Payment Method') }}</option>
                                                            @foreach ($payment_methods as $payment_method)
                                                            <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('payment_method_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                        <input type="number" class="form-control" wire:model.debounce.300ms="qty.{{ $value }}" {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : "" }}  required/>
                                                        @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="name">{{ __('Amount') }}
                                                            @if ($requisition_type == "payment_requisition")
                                                                <span class="required" style="color: red">*</span>
                                                            @endif
                                                        </label>
                                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.{{ $value }}" {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : "" }} {{$requisition_type == "payment_requisition" ? "required" : ""}} />
                                                        @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="subheading">{{ __('Sales Tax') }}</label>
                                                        <select wire:model.debounce.300ms="selectedTax.{{ $value }}" class="form-control">
                                                            <option value="">{{ __('Select Tax') }}</option>
                                                                @foreach ($tax_accounts as $tax)
                                                                <option value="{{$tax->id}}">{{$tax->abbreviation}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small>
                                                        @error('selectedTax.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label for=""></label>
                                                        <button class="btn btn-danger btn-rounded btn-xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                                @include('livewire.requisitions.partials.line-account', ['productId' => $selectedProduct[$value] ?? null, 'model' => 'item_account_id.'.$value])
                                            </div>
                                        </div>
                                    @else
                                        @php
                                            $isIncluded = (bool)($included[$value] ?? true);
                                        @endphp
                                        <div class="mt-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px; {{ $isIncluded ? '' : 'opacity:0.55;' }}">
                                            <div class="row">
                                                {{-- Include checkbox --}}
                                                <div class="col-md-1">
                                                    <div class="form-group" style="margin-top: 23px;">
                                                        <label class="d-block" style="font-weight: 600;">{{ __('Include') }}</label>
                                                        <input type="checkbox"
                                                            wire:model="included.{{ $value }}">
                                                    </div>
                                                </div>
                                                {{-- Everything else: disable when unchecked --}}
                                                <div class="col-md-4">
                                                    @if ($requisition_for == "Trip")
                                                        @if (isset($expense_id[$value]))
                                                            <div class="form-group">
                                                                <label>{{ __('Expenses') }}<span class="required" style="color: red">*</span></label>
                                                                <select wire:model.debounce.300ms="expense_id.{{ $value }}"
                                                                        class="form-control"
                                                                        disabled
                                                                        required>
                                                                    <option value="">{{ __('Select Expense') }}</option>
                                                                    @foreach ($expenses as $expense)
                                                                        <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('expense_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </div>
                                                        @else
                                                            <div class="form-group">
                                                                <label>{{ __('Allowances') }}<span class="required" style="color: red">*</span></label>
                                                                <select wire:model.debounce.300ms="allowance_id.{{ $value }}"
                                                                        class="form-control"
                                                                        disabled
                                                                        required>
                                                                    <option value="">{{ __('Select Allowance') }}</option>
                                                                    @foreach ($allowances as $allowance)
                                                                        <option value="{{ $allowance->id }}">{{ $allowance->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('allowance_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="form-group">
                                                            <label>{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                            <select wire:model.debounce.300ms="selectedProduct.{{$value}}"
                                                                    class="form-control"
                                                                    disabled
                                                                    required>
                                                                <option value="">{{ __('Select Item') }}</option>
                                                                @foreach ($products as $product)
                                                                    <option value="{{$product->id}}">
                                                                        <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <small>
                                                                <a href="{{route('product_services.all',['category' => 'bills'])}}" target="_blank">
                                                                    <i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}
                                                                </a>
                                                                <a href="#" wire:click.prevent="refresh('products')" style="float: right; margin-top:5px;">
                                                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                </a>
                                                            </small>
                                                            @error('selectedProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Repeat the same disable condition for other inputs --}}
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>{{ __('Currencies') }}</label>
                                                        <select wire:model.debounce.300ms="selectedCurrency.{{$value}}"
                                                                class="form-control"
                                                                disabled>
                                                            <option value="">{{ __('Select Currency') }}</option>
                                                            @foreach ($currencies as $currency)
                                                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('selectedCurrency.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label>{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                        <input type="number"
                                                            class="form-control"
                                                            wire:model.debounce.300ms="qty.{{ $value }}"
                                                            disabled
                                                            required />
                                                        @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>{{ __('Amount') }}</label>
                                                        <input type="number" step="any"
                                                            class="form-control"
                                                            wire:model.debounce.300ms="amount.{{ $value }}"
                                                           disabled />
                                                        @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                {{-- No remove button anymore (optional: keep it as a “hard delete” elsewhere) --}}
                                            </div>
                                        </div>
                                    @endif
                                    <br>
                                @endforeach
                                @if ($this->requisition_for == "Other")
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Item') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label for="name">{{ __('Notes') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="4"></textarea>
                                    @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                <h5 class="underline mt-n">{{ __('Upload Supporting Documents') }}</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="title">{{ __('Title') }}</label>
                                            <input type="text"  wire:model.debounce.300ms="title.0" class="form-control" placeholder="{{ __('Title') }}">
                                            @error('title.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="file">{{ __('File') }}</label>
                                            <input type="file" class="form-control" wire:model.debounce.300ms="file.0"  placeholder="{{ __('Upload File') }}" >
                                            @error('file.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="expires_at">{{ __('Expiry Date') }}</label>
                                            <input type="date" class="form-control" wire:model.debounce.300ms="expires_at.0" placeholder="{{ __('dd/mm/yy') }}" />
                                            @error('expires_at.0') <span class="text-danger error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <!-- /.col-md-6 -->
                                </div>
                                @foreach ($documentInputs as $key => $value)
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">{{ __('Title') }}</label>
                                                <input type="text"  wire:model.debounce.300ms="title.{{$value}}" class="form-control" placeholder="{{ __('Title') }}">
                                                @error('title.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="file">{{ __('File') }}</label>
                                                <input type="file" class="form-control" wire:model.debounce.300ms="file.{{$value}}"  placeholder="{{ __('Upload File') }}">
                                                @error('file.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="file">{{ __('Expiry Date') }}</label>
                                                <input type="date" class="form-control" wire:model.debounce.300ms="expires_at.{{$value}}"  placeholder="{{ __('dd/mm/yy') }}"/>
                                                @error('expires_at.'.$value) <span class="text-danger error">{{ $message }}</span>@enderror
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <label for=""></label>
                                                <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="documentsRemove({{$key}})"> <i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                        <!-- /.col-md-6 -->
                                    </div>
                                @endforeach
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="documentsAdd({{$m}})"> <i class="fa fa-plus"></i> {{ __('File') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                                <button type="submit" class="btn bg-success btn-wide btn-rounded" wire:loading.attr="disabled" wire:target="store"><i class="fa fa-save"></i><span wire:loading.remove wire:target="store">{{ __('Save') }}</span><span wire:loading wire:target="store">{{ __('Saving...') }}</span></button>
                            </div>
                            <!-- /.btn-group -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="requisitionEditModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog  mw-100 w-80" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Edit Requisition') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="update()" >
                        <div class="modal-body">
                            <div class="form-group" >
                                <label for="name">{{ __('Select type of requisition') }}</label>
                                <label class="radio-inline">
                                    <input type="radio" wire:model.debounce.300ms="requisition_type" value="po_requisition" name="optradio1">{{ __('Purchase Order Requisition') }}
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" wire:model.debounce.300ms="requisition_type" value="payment_requisition" name="optradio2">{{ __('Payment Requisition') }}
                                </label>
                            </div>
                            @if (isset($requisition_type))
                                @if ($requisition_type == "payment_requisition")
                                    <div class="form-group" >
                                        <label for="name">{{ __('Select type of payment requisition to create.') }}</label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Booking" name="optradio3">{{ __('Booking') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Purchase" name="optradio4">{{ __('Purchase Order') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Trip" name="optradio5" >{{ __('Trip') }}
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" wire:model.debounce.300ms="requisition_for" value="Other" name="optradio6" >{{ __('Other') }}
                                        </label>
                                    </div>
                                    @if (isset($requisition_for))
                                        @if (in_array($requisition_for,['Trip','Booking','Purchase']))
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                        {{ __('Filter By') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="filter" class="form-control" aria-label="..." >
                                                            <option value="created_at">{{ __('Created At') }}</option>
                                                            @if ($requisition_for == "Trip")
                                                                <option value="start_date">{{ __('Date') }}</option>
                                                            @elseif($requisition_for == "Booking")
                                                                <option value="in_date">{{ __('Date') }}</option>
                                                            @elseif($requisition_for == "Purchase")
                                                                <option value="date">{{ __('Date') }}</option>
                                                            @endif
                                                        
                                                        </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-3" >
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('From') }}
                                                        </span>
                                                        <input type="date" wire:model.debounce.300ms="search_from"  class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                            {{ __('To') }}
                                                        </span>
                                                        <input type="date" wire:model.debounce.300ms="search_to"  class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <!-- /input-group -->
                                            </div>
                                        @endif
                                        @if ($requisition_for == "Trip")
                                            <div class="form-group">
                                                <label for="country">{{ __('Trips') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchTrip" placeholder="{{ __('Search with trip#, trip ref, horse reg#...') }}" class="form-control">
                                                <select wire:model.debounce.300ms="selectedTrip" class="form-control" size="8">
                                                    <option value="">{{ __('Select Trip') }}</option>
                                                    @if (isset($trips))
                                                        @foreach ($trips as $trip)
                                                            <option value="{{ $trip->id }}">
                                                                    {{ $trip->trip_number }}{{ $trip->trip_ref ? "/".$trip->trip_ref : "" }} | {{ $trip->start_date }}
                                                                @if ($trip->horse)
                                                                    | {{ $trip->horse ? $trip->horse->identifier_label : "" }} 
                                                                @endif
                                                                @if ($trip->driver)
                                                                    | {{ $trip->driver->employee ? $trip->driver->employee->name : "" }} {{ $trip->driver->employee ? $trip->driver->employee->surname : "" }}
                                                                @endif
                                                                    | {{ $trip->customer ? $trip->customer->name : "" }} | {{ $trip->loading_point ? $trip->loading_point->name : "" }} - {{ $trip->offloading_point ? $trip->offloading_point->name : "" }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                @error('selectedTrip') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @elseif($requisition_for == "Booking")
                                            <div class="form-group">
                                                <label for="country">{{ __('Garage Bookings') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchBooking" placeholder="{{ __('Search with booking#, service tye, horse, vehicle, trailer reg#...') }}" class="form-control">
                                                <select wire:model.debounce.300ms="selectedBooking" class="form-control" size="8">
                                                    <option value="">{{ __('Select Booking') }}</option>
                                                    @foreach ($bookings as $booking)
                                                        <option value="{{ $booking->id }}"> {{ $booking->booking_number ? "Bkn#: ".$booking->booking_number : "" }}  {{ $booking->ticket ? "Tckt#: ".$booking->ticket->ticket_number : "" }}
                                                                {{ $booking->service_type ? $booking->service_type->name : "" }} 
                                                            @if ($booking->horse)
                                                                {{ $booking->horse ? $booking->horse->identifier_label : "" }}
                                                            @elseif ($booking->vehicle)
                                                                {{ $booking->vehicle ? $booking->vehicle->identifier_label : "" }}
                                                            @elseif ($booking->trailer)
                                                                {{ $booking->trailer ? $booking->trailer->identifier_label : "" }}
                                                        @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('selectedBooking') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @elseif($requisition_for == "Purchase")
                                            <div class="form-group">
                                                <label for="country">{{ __('Purchase Orders') }}</label>
                                                <input type="text" wire:model.debounce.300ms="searchPurchase" placeholder="{{ __('Search with order#, vendor, currency...') }}" class="form-control">
                                                    <select wire:model.debounce.300ms="selectedPurchase" class="form-control" size="8">
                                                        <option value="">{{ __('Select Purchase Order') }}</option>
                                                        @foreach ($purchases as $purchase)
                                                            <option value="{{ $purchase->id }}">{{ $purchase->purchase_number }} | 
                                                                {{ $purchase->date}} |
                                                                {{ $purchase->vendor ? $purchase->vendor->name : "" }} |
                                                                {{ $purchase->currency ? $purchase->currency->name : "" }} {{ $purchase->currency ? $purchase->currency->symbol : "" }}{{ number_format($purchase->total ? $purchase->total : 0,2)}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @error('selectedPurchase') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        @endif
                                    @endif
                                @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">{{ __('Date') }}<span class="required" style="color: red">*</span></label>
                                            <input type="date"  class="form-control" wire:model.debounce.300ms="requisition_date" placeholder="{{ __('Enter Date') }}" required />
                                            @error('requisition_date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="country">{{ __('RequestedBy') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="employee_id" class="form-control" required >
                                            <option value="">{{ __('Select Employee') }}</option>
                                            @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }} {{ $employee->surname }}</option>
                                            @endforeach
                                        </select>
                                            @error('employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                                @if ($requisition_type == "payment_requisition" && $requisition_for == "Other")
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group" >
                                                <label for="name">{{ __('Attach To?') }}</label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Asset" name="optradio_attach_edit">{{ __('Asset') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Driver" name="optradio_attach_edit">{{ __('Driver') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Horse" name="optradio_attach_edit">{{ __('Horse') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Trailer" name="optradio_attach_edit">{{ __('Trailer') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Transporter" name="optradio_attach_edit">{{ __('Transporter') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Vehicle" name="optradio_attach_edit">{{ __('Vehicle') }}
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" wire:model.debounce.300ms="attach_to" value="Employee" name="optradio_attach_edit">{{ __('Employee') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @if ($attach_to == "Transporter")
                                        <div class="form-group">
                                            <label for="country">{{ __('Transporter(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="transporter_id" class="form-control" required>
                                                <option value="">{{ __('Select Transporter') }}</option>
                                                @foreach ($transporters as $transporter)
                                                    <option value="{{$transporter->id}}">{{$transporter->name}} </option>
                                                @endforeach
                                            </select>
                                            @error('transporter_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Vehicle")
                                        <div class="form-group">
                                            <label for="country">{{ __('Vehicle(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="vehicle_id" class="form-control" required>
                                                <option value="">{{ __('Select Vehicle') }}</option>
                                                @foreach ($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}"> {{ $vehicle->identifier_label }} {{$vehicle->vehicle_make ? $vehicle->vehicle_make->name : ""}} {{$vehicle->vehicle_model ? $vehicle->vehicle_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('vehicle_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Asset")
                                        <div class="form-group">
                                            <label for="country">{{ __('Asset(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="asset_id" class="form-control" required>
                                                <option value="">{{ __('Select Asset') }}</option>
                                                @foreach ($assets as $asset)
                                                <option value="{{$asset->id}}"> {{$asset->product->brand ? $asset->product->brand->name : ""}} {{$asset->product ? $asset->product->name : ""}} {{$asset->product ? $asset->product->identification_number : ""}} {{$asset->serial_number ? "SN: ".$asset->serial_number : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('asset_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Horse")
                                        <div class="form-group">
                                            <label for="country">{{ __('Horse(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="horse_id" class="form-control" required>
                                                <option value="">{{ __('Select Horse') }}</option>
                                                @foreach ($horses as $horse)
                                                <option value="{{$horse->id}}"> {{ $horse->identifier_label }} {{$horse->horse_make ? $horse->horse_make->name : ""}} {{$horse->horse_model ? $horse->horse_model->name : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('horse_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Driver")
                                        <div class="form-group">
                                            <label for="country">{{ __('Driver(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="driver_id" class="form-control" required>
                                                <option value="">{{ __('Select Driver') }}</option>
                                                @foreach ($drivers as $driver)
                                                    <option value="{{$driver->id}}">{{$driver->employee ? $driver->employee->name : ""}} {{$driver->employee ? $driver->employee->surname : ""}}</option>
                                                @endforeach
                                            </select>
                                            @error('driver_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Trailer")
                                        <div class="form-group">
                                            <label for="country">{{ __('Trailer(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="trailer_id" class="form-control" required>
                                                <option value="">{{ __('Select Trailer') }}</option>
                                                @foreach ($trailers as $trailer)
                                                    <option value="{{$trailer->id}}">{{ $trailer->identifier_label }}</option>
                                                @endforeach
                                            </select>
                                            @error('trailer_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif ($attach_to == "Employee")
                                        <div class="form-group">
                                            <label for="country">{{ __('Employee(s)') }}<span class="required" style="color: red">*</span></label>
                                            <select wire:model.debounce.300ms="attached_employee_id" class="form-control" required>
                                                <option value="">{{ __('Select Employee') }}</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{$employee->id}}">{{$employee->name}} {{$employee->surname}}</option>
                                                @endforeach
                                            </select>
                                            @error('attached_employee_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @endif
                                @endif
                                <div class="row">
                                     @if (in_array($requisition_for,['Trip','Booking','Purchase']))
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">{{ __('Subject') }}</label>
                                                <input type="text"  class="form-control" wire:model.debounce.300ms="subject" placeholder="{{ __('Enter Requisition Subject') }}" />
                                                @error('subject') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">{{ __('Subject') }}</label>
                                                <input type="text"  class="form-control" wire:model.debounce.300ms="subject" placeholder="{{ __('Enter Requisition Subject') }}" />
                                                @error('subject') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="country">{{ __('Departments') }}<span class="required" style="color: red">*</span></label>
                                        <select wire:model.debounce.300ms="department_id" class="form-control" required >
                                            <option value="">{{ __('Select Department') }}</option>
                                            @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                            
                                        </select>
                                            @error('department_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    @if ($requisition_for == "Other")
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="country">{{ __('Currencies') }}
                                                @if ($requisition_type == "payment_requisition" || $this->hasAmounts())
                                                    <span class="required" style="color: red">*</span>
                                                @endif
                                                </label>
                                                <select wire:model.debounce.300ms="selectedRequisitionCurrency" class="form-control" {{$requisition_type == "payment_requisition" || $this->hasAmounts() ? "required" : ""}}>
                                                    <option value="">{{ __('Select Currency') }}</option>
                                                    @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                    @endforeach
                                                </select>
                                                @error('selectedRequisitionCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                            </div>
                                            @if ($selectedRequisitionCurrency && $company && $selectedRequisitionCurrency != $company->currency_id)
                                                @php
                                                    $requisition_header_currency = \App\Models\Currency::find($selectedRequisitionCurrency);
                                                @endphp
                                                <div class="form-group">
                                                    <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                                    <input type="number" step="any" min="0" class="form-control"
                                                    wire:model.debounce.300ms="foreign_exchange_rate"
                                                    placeholder="Exchange Rate
                                                    {{$requisition_header_currency ?  'From '. $requisition_header_currency->name : "" }}
                                                        {{ $company->currency ? 'To '.$company->currency->name : '' }}"
                                                    required>
                                                    @error('foreign_exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                                    <small style="color: green">
                                                        {{ $requisition_header_currency ? '1 '.$requisition_header_currency->name.' is how much in' : '' }}
                                                        {{ $company->currency ? $company->currency->name.'?' : '' }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                               
                                @if ($requisition_items && $requisition_for == "Other")

                                    @foreach ($requisition_items as $key => $value)
                                            <div class="mt-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        @if ($requisition_for == "Trip")
                                                            @if (isset($current_expense_id[$key]))
                                                                <div class="form-group">
                                                                    <label for="country">{{ __('Expenses') }}<span class="required" style="color: red">*</span></label>
                                                                    <select wire:model.debounce.300ms="current_expense_id.{{ $key }}" class="form-control" required >
                                                                        <option value="">{{ __('Select Expense') }}</option>
                                                                        @foreach ($expenses as $expense)
                                                                        <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('current_expense_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                                </div>
                                                            @else
                                                                <div class="form-group">
                                                                    <label for="country">{{ __('Allowances') }}<span class="required" style="color: red">*</span></label>
                                                                    <select wire:model.debounce.300ms="current_allowance_id.{{ $key }}" class="form-control" required >
                                                                        <option value="">{{ __('Select Allowance') }}</option>
                                                                        @foreach ($allowances as $allowance)
                                                                        <option value="{{ $allowance->id }}">{{ $allowance->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('current_allowance_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                                </div>
                                                            @endif
                                                        @else
                                                            <div class="form-group">
                                                                <label for="country">{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                                <select wire:model.debounce.300ms="current_selectedProduct.{{$key}}" class="form-control" required>
                                                                    <option value="">{{ __('Select Item') }}</option>
                                                                    @foreach ($products as $product)
                                                                        <option value="{{$product->id}}">
                                                                            <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <small>
                                                                    <a href="{{route('product_services.all',['category' => 'bills'])}}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}</a>
                                                                    <a href="#" wire:click.prevent="refresh('products')"  style="float: right; margin-top:5px;"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                                </small>
                                                                @error('current_selectedProduct.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="country">{{ __('Payment Methods') }}</label>
                                                            <select wire:model.debounce.300ms="current_payment_method_id.{{$key}}"  class="form-control"  >
                                                                <option value="">{{ __('Select Payment Method') }}</option>
                                                                @foreach ($payment_methods as $payment_method)
                                                                <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('current_payment_method_id.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <div class="form-group">
                                                            <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                            <input type="number" class="form-control" wire:model.debounce.300ms="current_qty.{{$key}}" required />
                                                            @error('current_qty.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="name">{{ __('Amount') }}<span class="required" style="color: red">*</span></label>
                                                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_amount.{{$key}}" required />
                                                            @error('current_amount.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="subheading">{{ __('Sales Tax') }}</label>
                                                            <select wire:model.debounce.300ms="current_selectedTax.{{$key}}" class="form-control">
                                                                <option value="">{{ __('Select Tax') }}</option>
                                                                    @foreach ($tax_accounts as $tax)
                                                                    <option value="{{$tax->id}}">{{$tax->abbreviation}}</option>
                                                                    @endforeach
                                                                </select>
                                                                <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small>
                                                            @error('current_selectedTax.'.$key) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <div class="form-group">
                                                            <label for=""></label>
                                                            <button class="btn btn-danger btn-rounded xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>
                                                    @include('livewire.requisitions.partials.line-account', ['productId' => $current_selectedProduct[$key] ?? null, 'model' => 'current_item_account_id.'.$key])
                                                </div>
                                            </div>
                                            <br>
                                    @endforeach
                                @endif
                                @foreach ($inputs as $key => $value)
                                    @if ($requisition_for == "Other")
                                        <div class="mt-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px;">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                        <select wire:model.debounce.300ms="selectedProduct.{{$value}}" class="form-control" required {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : ""}}>
                                                            <option value="">{{ __('Select Item') }}</option>
                                                            @foreach ($products as $product)
                                                                <option value="{{$product->id}}">
                                                                    <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <small>
                                                            <a href="{{route('product_services.all',['category' => 'bills'])}}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}</a>
                                                            <a href="#" wire:click.prevent="refresh('products')"  style="float: right; margin-top:5px;"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                                        </small>
                                                        @error('selectedProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">{{ __('Payment Methods') }}</label>
                                                        <select wire:model.debounce.300ms="payment_method_id.{{$value}}"  class="form-control" {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : ""}} >
                                                            <option value="">{{ __('Select Payment Method') }}</option>
                                                            @foreach ($payment_methods as $payment_method)
                                                            <option value="{{ $payment_method->id }}">{{ $payment_method->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('payment_method_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label for="name">{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                        <input type="number" class="form-control" wire:model.debounce.300ms="qty.{{ $value }}" {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : "" }}  required/>
                                                        @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="name">{{ __('Amount') }}
                                                            @if ($requisition_type == "payment_requisition")
                                                                <span class="required" style="color: red">*</span>
                                                            @endif
                                                        </label>
                                                        <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount.{{ $value }}" {{in_array($this->requisition_for, ['Trip', 'Purchase', 'Booking']) ? "disabled" : "" }} {{$requisition_type == "payment_requisition" ? "required" : ""}} />
                                                        @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label for="subheading">{{ __('Sales Tax') }}</label>
                                                        <select wire:model.debounce.300ms="selectedTax.{{ $value }}" class="form-control">
                                                            <option value="">{{ __('Select Tax') }}</option>
                                                                @foreach ($tax_accounts as $tax)
                                                                <option value="{{$tax->id}}">{{$tax->abbreviation}}</option>
                                                                @endforeach
                                                            </select>
                                                            <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small>
                                                        @error('selectedTax.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label for=""></label>
                                                        <button class="btn btn-danger btn-rounded btn-xs" style="margin-top:23px"  wire:click.prevent="remove({{$key}})"> <i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                                @include('livewire.requisitions.partials.line-account', ['productId' => $selectedProduct[$value] ?? null, 'model' => 'item_account_id.'.$value])
                                            </div>
                                        </div>
                                    @else
                                        @php
                                            $isIncluded = (bool)($included[$value] ?? true);
                                        @endphp
                                        <div class="mt-15" style="background-color: lightgrey; padding:5px; border: 1px solid #333; border-radius: 5px; {{ $isIncluded ? '' : 'opacity:0.55;' }}">
                                            <div class="row">
                                                {{-- Include checkbox --}}
                                                <div class="col-md-1">
                                                    <div class="form-group" style="margin-top: 23px;">
                                                        <label class="d-block" style="font-weight: 600;">{{ __('Include') }}</label>
                                                        <input type="checkbox"
                                                            wire:model="included.{{ $value }}">
                                                    </div>
                                                </div>
                                                {{-- Everything else: disable when unchecked --}}
                                                <div class="col-md-4">
                                                    @if ($requisition_for == "Trip")
                                                        @if (isset($expense_id[$value]))
                                                            <div class="form-group">
                                                                <label>{{ __('Expenses') }}<span class="required" style="color: red">*</span></label>
                                                                <select wire:model.debounce.300ms="expense_id.{{ $value }}"
                                                                        class="form-control"
                                                                        disabled
                                                                        required>
                                                                    <option value="">{{ __('Select Expense') }}</option>
                                                                    @foreach ($expenses as $expense)
                                                                        <option value="{{ $expense->id }}">{{ $expense->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('expense_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </div>
                                                        @else
                                                            <div class="form-group">
                                                                <label>{{ __('Allowances') }}<span class="required" style="color: red">*</span></label>
                                                                <select wire:model.debounce.300ms="allowance_id.{{ $value }}"
                                                                        class="form-control"
                                                                        disabled
                                                                        required>
                                                                    <option value="">{{ __('Select Allowance') }}</option>
                                                                    @foreach ($allowances as $allowance)
                                                                        <option value="{{ $allowance->id }}">{{ $allowance->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('allowance_id.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                            </div>
                                                        @endif
                                                    @else
                                                        <div class="form-group">
                                                            <label>{{ __('Items') }}<span class="required" style="color: red">*</span></label>
                                                            <select wire:model.debounce.300ms="selectedProduct.{{$value}}"
                                                                    class="form-control"
                                                                    disabled
                                                                    required>
                                                                <option value="">{{ __('Select Item') }}</option>
                                                                @foreach ($products as $product)
                                                                    <option value="{{$product->id}}">
                                                                        <strong>{{$product->name}}</strong> {{$product->description ? "| ".$product->description : ""}}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <small>
                                                                <a href="{{route('product_services.all',['category' => 'bills'])}}" target="_blank">
                                                                    <i class="fa fa-plus-square-o"></i> {{ __('New Product / Service') }}
                                                                </a>
                                                                <a href="#" wire:click.prevent="refresh('products')" style="float: right; margin-top:5px;">
                                                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                                                </a>
                                                            </small>
                                                            @error('selectedProduct.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Repeat the same disable condition for other inputs --}}
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>{{ __('Currencies') }}</label>
                                                        <select wire:model.debounce.300ms="selectedCurrency.{{$value}}"
                                                                class="form-control"
                                                                disabled>
                                                            <option value="">{{ __('Select Currency') }}</option>
                                                            @foreach ($currencies as $currency)
                                                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('selectedCurrency.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-1">
                                                    <div class="form-group">
                                                        <label>{{ __('Qty') }}<span class="required" style="color: red">*</span></label>
                                                        <input type="number"
                                                            class="form-control"
                                                            wire:model.debounce.300ms="qty.{{ $value }}"
                                                            disabled
                                                            required />
                                                        @error('qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <label>{{ __('Amount') }}</label>
                                                        <input type="number" step="any"
                                                            class="form-control"
                                                            wire:model.debounce.300ms="amount.{{ $value }}"
                                                           disabled />
                                                        @error('amount.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                {{-- No remove button anymore (optional: keep it as a "hard delete" elsewhere) --}}
                                            </div>
                                        </div>
                                    @endif
                                    <br>
                                @endforeach
                                @if ($this->requisition_for == "Other")
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Item') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label for="name">{{ __('Notes') }}</label>
                                    <textarea class="form-control" wire:model.debounce.300ms="description" cols="30" rows="4"></textarea>
                                    @error('description') <span class="error" style="color:red">{{ $message }}</span> @enderror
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


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="product_serviceModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog  mw-100 w-50" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('New Product / Service') }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comment">{{ __('Name') }}<span class="required" style="color: red">*</span></label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="item_name" placeholder="{{ __('Enter Item Name') }}" required>
                                @error('item_name') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comment">{{ __('Description') }}</label>
                            <textarea class="form-control" wire:model.debounce.300ms="item_description" cols="30" rows="4"></textarea>
                                @error('item_description') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-10">
                                <label for=""></label>
                                <input type="checkbox" wire:model.debounce.300ms="sell"   class="line-style" />
                                <label for="one" class="radio-label">{{ __('Sell this?') }}</label>
                                @error('sell') <span class="text-danger error">{{ $message }}</span>@enderror
                                <br>
                                <small>{{ __('Allow this product or service to be added to Invoices.') }}</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-10">
                                <input type="checkbox" wire:model.debounce.300ms="buy"   class="line-style" disabled/>
                                <label for="one" class="radio-label">{{ __('Buy this?') }}</label>
                                @error('buy') <span class="text-danger error">{{ $message }}</span>@enderror
                                <br>
                                <small>{{ __('Allow this product or service to be added to Bills.') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @if (!is_null($sell) && $sell == True)
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="subheading">{{ __('Income Accounts') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="income_account_id" class="form-control" required>
                                    <option value="">{{ __('Select Income Account') }}</option>
                                        @foreach ($income_accounts as $account)
                                        <option value="{{$account->id}}">{{$account->name}} </option> 
                                        @endforeach
                                    </select>
                                    <small><a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Income Account') }}</a></small> 
                                @error('income_account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name">{{ __('Selling Price') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="sell_price" placeholder="{{ __('Enter Selling Price') }}">
                                @error('sell_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @else
                        <div class="col-md-6">

                        </div>
                        @endif
                              
                        @if (!is_null($buy) && $buy == True)
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="subheading">{{ __('Expense Category') }}<span class="required" style="color: red">*</span></label>
                                <select wire:model.debounce.300ms="expense_account_id" class="form-control" required>
                                    <option value="">{{ __('Select Category') }}</option>
                                        @foreach ($expense_accounts as $account)
                                        <option value="{{$account->id}}">{{$account->name}} </option> 
                                        @endforeach
                                    </select> 
                                @error('expense_account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="name">{{ __('Buying Price') }}</label>
                                <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="buy_price" placeholder="{{ __('Enter Buying Price') }}">
                                @error('buy_price') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        @endif
                        
                    </div>
                    <div class="form-group">
                        <label for="subheading">{{ __('Sales Tax') }}</label>
                        <select wire:model.debounce.300ms="tax_id" class="form-control">
                            <option value="">{{ __('Select Tax') }}</option>
                                @foreach ($tax_accounts as $tax)
                                <option value="{{$tax->id}}">{{$tax->abbreviation}}</option> 
                                @endforeach
                            </select>
                            <small><a href="{{ route('taxes.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Tax') }}</a></small> 
                        @error('tax_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        <button wire:click.prevent="storeItem()" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>



    </div>
