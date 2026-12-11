<div>
    <div class="row mt-30">
        <div class="col-md-10 col-md-offset-1">
            <ul class="nav nav-tabs nav-justified" role="tablist">
                <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab">{{ __('Bill Details') }}</a></li>
                <li role="presentation"><a href="#bill_expenses" aria-controls="bill_expenses" role="tab" data-toggle="tab">{{ __('Bill Items') }}</a></li>
                <li role="presentation"><a href="#payments" aria-controls="payments" role="tab" data-toggle="tab">{{ __('Payments') }}</a></li>
            </ul>
            <div class="tab-content bg-white p-15">
                <div role="tabpanel" class="tab-pane active" id="basic">
                    <table class="table table-striped">
                        <tbody class="text-center line-height-35 ">
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Bill#') }}</th>
                                <td class="w-20 line-height-35">{{$bill->bill_number}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Bill Summary') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($bill->transporter)
                                        Transporter | <a href="{{ route('transporters.show',$bill->transporter->id) }}" style="color: blue" target="_blank">{{ $bill->transporter ? $bill->transporter->name  : ""}}</a> 
                                    @elseif($bill->vendor)
                                        Vendor | <a href="{{ route('vendors.show',$bill->vendor->id) }}" style="color: blue" target="_blank">{{ $bill->vendor ? $bill->vendor->name : "" }}</a>
                                        @if ($bill->trip)
                                            <br>
                                            Trip Expense | <a href="{{ route('trips.show', $bill->trip->id) }}" style="color: blue" target="_blank">{{ $bill->trip->trip_number }}</a>
                                        @endif
                                        @if ($bill->horse)
                                            <br>
                                            Horse | <a href="{{route('horses.show', $bill->horse->id)}}" style="color: blue" target="_blank">{{ $bill->horse ? $bill->horse->identifier_label : "" }} {{$bill->horse->horse_make ? $bill->horse->horse_make->name : ""}} {{$bill->horse->horse_model ? $bill->horse->horse_model->name : ""}}</a> 
                                        @elseif ($bill->vehicle)
                                            <br>
                                            Vehicle | <a href="{{route('vehicles.show', $bill->vehicle->id)}}" style="color: blue" target="_blank">{{ $bill->vehicle ? $bill->vehicle->identifier_label : "" }} {{$bill->vehicle->vehicle_make ? $bill->vehicle->vehicle_make->name : ""}} {{$bill->vehicle->vehicle_model ? $bill->vehicle->vehicle_model->name : ""}}</a> 
                                        @elseif ($bill->trailer)
                                            <br>
                                            Trailer | <a href="{{route('trailers.show', $bill->trailer->id)}}" style="color: blue" target="_blank">{{ $bill->trailer ? $bill->trailer->identifier_label : "" }} {{$bill->trailer->make}} {{$bill->trailer->model}}</a> 
                                        @elseif ($bill->driver)
                                            <br>
                                            Driver | <a href="{{route('drivers.show', $bill->driver->id)}}" style="color: blue" target="_blank">{{$bill->driver->employee ? $bill->driver->employee->name : ""}} {{$bill->driver->employee ? $bill->driver->employee->surname : ""}} </a> 
                                        @endif
                                    @elseif ( $bill->container && $bill->top_up)
                                        Fuel Topup | <a href="{{ route('containers.show', $bill->container->id) }}" style="color: blue" target="_blank">{{ $bill->container ? $bill->container->name : "" }}</a> 
                                    @elseif ( $bill->fuel)
                                        @if ($bill->trip)
                                        Trip Expense - Fuel Order | <a href="{{ route('fuels.show', $bill->fuel->id) }}" style="color: blue" target="_blank">{{ $bill->fuel ? $bill->fuel->order_number : "" }}</a> | <a href="{{ route('trips.show', $bill->trip->id) }}" style="color: blue" target="_blank">{{ $bill->trip->trip_number }}</a> 
                                        @else
                                        Fuel Order | <a href="{{ route('fuels.show', $bill->fuel->id) }}" style="color: blue" target="_blank">{{ $bill->fuel ? $bill->fuel->order_number : "" }}</a> 
                                        @endif
                                    @elseif ( $bill->invoice)
                                        Invoice VAT | <a href="{{ route('invoices.show', $bill->invoice->id) }}" style="color: blue" target="_blank">{{ $bill->invoice ? $bill->invoice->invoice_number : "" }}</a> 
                                    @elseif ( $bill->ticket)
                                        Ticket | <a href="{{ route('tickets.show', $bill->ticket->id) }}" style="color: blue" target="_blank">{{  $bill->ticket ? $bill->ticket->ticket_number : "" }}</a> 
                                    @elseif ($bill->trip && ($bill->horse || $bill->driver || $bill->driver))
                                        Trip Expense | <a href="{{ route('trips.show', $bill->trip->id) }}" style="color: blue" target="_blank">{{ $bill->trip->trip_number }}</a> 
                                    @elseif ($bill->purchase)
                                        {{ $bill->category }} | <a href="{{ route('purchases.show', $bill->purchase->id) }}" style="color: blue" target="_blank">{{ $bill->purchase->purchase_number }}</a> 
                                    @elseif ($bill->workshop_service)
                                        Service | {{$bill->workshop_service->account ? $bill->workshop_service->account->name : ""}} | <a href="{{ route('workshop_services.show', $bill->workshop_service->id) }}" style="color: blue" target="_blank">{{ $bill->workshop_service->workshop_service_number }}</a> 
                                    @elseif ($bill->horse && !$bill->vendor)
                                        Horse | <a href="{{route('horses.show', $bill->horse->id)}}" style="color: blue" target="_blank">{{ $bill->horse ? $bill->horse->identifier_label : "" }} {{$bill->horse->horse_make ? $bill->horse->horse_make->name : ""}} {{$bill->horse->horse_model ? $bill->horse->horse_model->name : ""}}</a> 
                                    @elseif ($bill->vehicle && !$bill->vendor)
                                        Vehicle | <a href="{{route('vehicles.show', $bill->vehicle->id)}}" style="color: blue" target="_blank">{{ $bill->vehicle ? $bill->vehicle->identifier_label : "" }} {{$bill->vehicle->vehicle_make ? $bill->vehicle->vehicle_make->name : ""}} {{$bill->vehicle->vehicle_model ? $bill->vehicle->vehicle_model->name : ""}}</a> 
                                    @elseif ($bill->trailer && !$bill->vendor)
                                        Trailer | <a href="{{route('trailers.show', $bill->trailer->id)}}" style="color: blue" target="_blank">{{ $bill->trailer ? $bill->trailer->identifier_label : "" }} {{$bill->trailer->make}} {{$bill->trailer->model}}</a> 
                                    @elseif ($bill->driver && !$bill->vendor)
                                        Driver | <a href="{{route('drivers.show', $bill->driver->id)}}" style="color: blue" target="_blank">{{$bill->driver->employee ? $bill->driver->employee->name : ""}} {{$bill->driver->employee ? $bill->driver->employee->surname : ""}} </a> 
                                    @endif
                                    @if ($bill->description)
                                        <br>
                                        {{$bill->description}}
                                    @endif
                                </td>
                            </tr>
                            @if ($bill->transporter)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Transporter') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->transporter ? $bill->transporter->name : ""}}</td>
                                </tr>
                            @endif
                            @if ($bill->fuel)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Fuel Order') }}</th>
                                    <td class="w-20 line-height-35"><a href="{{route('fuels.show',$bill->fuel->id)}}" style="color: blue">{{$bill->fuel ? $bill->fuel->order_number : ""}}</a></td>
                                </tr>
                            @endif
                            @if ($bill->ticket)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Ticket') }}</th>
                                    <td class="w-20 line-height-35"><a href="{{route('tickets.show',$bill->ticket->id)}}" style="color: blue">{{$bill->ticket ? $bill->ticket->ticket_number : ""}}</a></td>
                                </tr>
                            @endif
                            @if ($bill->trip)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Trip#') }}</th>
                                    <td class="w-20 line-height-35"><a href="{{ route('trips.show',$bill->trip->id) }}" style="color: blue">{{$bill->trip ? $bill->trip->trip_number : ""}}</a> </td>
                                </tr>
                            @endif
                            @if ($bill->horse)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Horse') }}</th>
                                    <td class="w-20 line-height-35"><a href="{{ route('horses.show',$bill->horse->id) }}" style="color: blue">{{$bill->horse ? $bill->horse->registration_number : ""}}</a> </td>
                                </tr>
                            @endif
                            @if ($bill->driver)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Driver') }}</th>
                                    <td class="w-20 line-height-35"><a href="{{ route('drivers.show',$bill->driver->id) }}" style="color: blue">{{$bill->driver->employee ? $bill->driver->employee->name : ""}} {{$bill->driver->employee ? $bill->driver->employee->surname : ""}}</a> </td>
                                </tr>
                            @endif
                            @if ($bill->vendor)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Vendor') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->vendor ? $bill->vendor->name : ""}}</td>
                                </tr>
                            @endif
                            @if ($bill->container)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Fueling Station') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->container ? $bill->container->name : ""}}</td>
                                </tr>
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('TopUp') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->top_up ? $bill->top_up->order_number : ""}}</td>
                                </tr>
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Bill Date') }}</th>
                                <td class="w-20 line-height-35">{{$bill->bill_date}}</td>
                            </tr>
                            @if ($bill->due_date)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Due Date') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->due_date}}</td>
                                </tr>
                            @endif
                            @if ($bill->invoice_number)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Invoice#') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->invoice_number}}</td>
                                </tr>
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Currency') }}</th>
                                <td class="w-20 line-height-35">{{$bill->currency ? $bill->currency->name : ""}}</td>
                            </tr>
                            @if ($bill->exchange_rate)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Currency conversion:') }}</th>
                                    <td class="w-20 line-height-35"> {{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : "" }} {{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : "" }}{{ number_format($bill->exchange_amount,2)}} at {{ $bill->exchange_rate}} </td>
                                </tr> 
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Subtotal') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($bill->subtotal)
                                    {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->subtotal,2)}}  
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Tax Amount') }}</th>
                                <td class="w-20 line-height-35">
                                    {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->tax_amount ? $bill->tax_amount : 0,2)}}  
                                </td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Total') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($bill->total)
                                    {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->total,2)}}  
                                    @endif
                                </td>
                            </tr>
                            @if ($bill->exchange_amount)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Total in') }} {{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : "" }}</th>
                                    <td class="w-20 line-height-35">{{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : "" }}{{$bill->exchange_amount}}</td>
                                </tr> 
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Status') }}</th>
                                <td class="w-20 line-height-35"><span class="label label-{{($bill->status == 'Paid') ? 'success' : (($bill->status == 'Partial') ? 'warning' : 'danger') }}">{{ $bill->status }}</span></td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Authorization') }}</th>
                                <td class="w-20 line-height-35"><span class="badge bg-{{($bill->authorization == 'approved') ? 'success' : (($bill->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($bill->authorization == 'approved') ? 'approved' : (($bill->authorization == 'rejected') ? 'rejected' : 'pending') }}</span></td>
                            </tr>
                            @php
                                $user = App\Models\User::find($bill->authorized_by_id);
                            @endphp
                            @if (isset($user))
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Authorized By') }}</th>
                                    <td class="w-20 line-height-35">
                                        {{ $user->name }} {{ $user->surname }}
                                    </td>
                                </tr>
                            @endif
                            @if ($bill->comments)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Authorization Comments') }}</th>
                                    <td class="w-20 line-height-35">{{ $bill->comments }}</td>
                                </tr>
                            @endif
                            @if ($bill->notes)
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Notes') }}</th>
                                    <td class="w-20 line-height-35">{{$bill->notes}}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div role="tabpanel" class="tab-pane" id="bill_expenses">
                    @livewire('bills.expenses', ['id' => $bill->id])
                </div>  
                <div role="tabpanel" class="tab-pane" id="payments">
                    <table  class="table  table-spaymented table-bordered table-sm table-responsive" cellspacing="0" width="100%" style=" width:100%; height:100%;">
                        <thead>
                            <tr>
                                <th class="th-sm">{{ __('Payment#') }}
                                </th>
                                <th class="th-sm">{{ __('Date') }}
                                </th>
                                <th class="th-sm">{{ __('MOP') }}
                                </th>
                                <th class="th-sm">{{ __('Ccy') }}
                                </th>
                                <th class="th-sm">{{ __('Amt') }}
                                </th>
                                <th class="th-sm">{{ __('Bal') }}
                                </th>
                                <th class="th-sm">{{ __('Actions') }}
                                </th>
                            </tr>
                        </thead>
                        @if (isset($payments))
                            <tbody>
                                @forelse ($payments as $payment)
                                    <tr>
                                        <td>{{ucfirst($payment->payment_number)}}</td>
                                        <td>{{$payment->mode_of_payment}}</td>
                                        <td>{{$payment->currency ? $payment->currency->name : ""}}</td>
                                        <td>
                                            @if ($payment->amount)
                                                {{$payment->currency ? $payment->currency->symbol : ""}}{{number_format($payment->amount,2)}}
                                            @endif
                                        </td>
                                        <td>
                                            @if ($payment->bill)
                                            {{$payment->currency ? $payment->currency->symbol : ""}}{{number_format($payment->bill->balance,2)}} 
                                            @elseif ($payment->invoice)
                                                {{$payment->currency ? $payment->currency->symbol : ""}}{{number_format($payment->invoice->balance,2)}} 
                                            @elseif ($payment->invoice)
                                                {{$payment->currency ? $payment->currency->symbol : ""}}{{number_format($payment->invoice->balance,2)}} 
                                            @endif
                                        </td>
                                        <td class="w-10 line-height-35 table-dropdown">
                                            <div class="dropdown">
                                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-bars"></i>
                                                    <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a href="{{route('payments.show', $payment->id)}}"><i class="fas fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                    @if ($payment->receipt)
                                                        <li><a href="{{route('receipts.preview',$payment->receipt->id)}}"  ><i class="fas fa-receipt color-primary"></i> {{ __('Receipt') }}</a></li>
                                                    @endif     
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                                {{ __('No Bill Payments Recorded....') }}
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
                            @if (isset($payments))
                                {{ $payments->links() }}
                            @endif
                        </ul>
                    </nav>
                    @php
                        $journal_allocations = \App\Models\BillPayment::with('supplier_journal')
                            ->where('bill_id', $bill->id)
                            ->where('source', \App\Services\Accounting\SupplierJournalService::SOURCE)
                            ->get();
                    @endphp
                    @if ($journal_allocations->count() > 0)
                    <div style="clear: both"></div>
                    <h5>{{ __('Suppliers Journal Debits Applied') }}</h5>
                    <table class="table table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                            <tr><th>{{ __('Journal#') }}</th><th>{{ __('Date') }}</th><th>{{ __('Details') }}</th><th>{{ __('Applied') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($journal_allocations as $journal_allocation)
                                <tr>
                                    <td><a href="{{ route('supplier_journals.index', ['search' => $journal_allocation->supplier_journal ? $journal_allocation->supplier_journal->journal_number : '']) }}" style="color: blue">{{ $journal_allocation->supplier_journal ? $journal_allocation->supplier_journal->journal_number : '' }}</a></td>
                                    <td>{{ $journal_allocation->supplier_journal && $journal_allocation->supplier_journal->date ? $journal_allocation->supplier_journal->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $journal_allocation->supplier_journal ? $journal_allocation->supplier_journal->description : '' }}</td>
                                    <td>{{ $bill->currency ? $bill->currency->symbol : '' }}{{ number_format((float) $journal_allocation->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                    @php
                        $customer_settlements = \App\Models\BillPayment::with('customer_fuel_supply.customer')
                            ->where('bill_id', $bill->id)
                            ->where('source', \App\Services\Accounting\CustomerFuelSupplyService::SOURCE)
                            ->get();
                    @endphp
                    @if ($customer_settlements->count() > 0)
                    <div style="clear: both"></div>
                    <h5>{{ __('Paid by Customer') }}</h5>
                    <table class="table table-bordered table-sm" cellspacing="0" width="100%">
                        <thead>
                            <tr><th>{{ __('Supply#') }}</th><th>{{ __('Date') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Details') }}</th><th>{{ __('Settled') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($customer_settlements as $customer_settlement)
                                @php $settled_supply = $customer_settlement->customer_fuel_supply; @endphp
                                <tr>
                                    <td><a href="{{ route('customer_fuel_supplies.index', ['search' => $settled_supply ? $settled_supply->supply_number : '']) }}" style="color: blue">{{ $settled_supply ? $settled_supply->supply_number : '' }}</a></td>
                                    <td>{{ $settled_supply && $settled_supply->date ? $settled_supply->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $settled_supply && $settled_supply->customer ? $settled_supply->customer->name : '' }}</td>
                                    <td>{{ $settled_supply ? $settled_supply->description : '' }}</td>
                                    <td>{{ $bill->currency ? $bill->currency->symbol : '' }}{{ number_format((float) $customer_settlement->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
               <div class="row">
                    <div class="col-md-12">
                        <div class="btn-group pull-right mt-10" >
                           <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i>{{ __('Back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
