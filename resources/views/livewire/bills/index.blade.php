<div>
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
                            <style>.bills-filters > [class*="col-"] { margin-bottom: 10px; }</style>
                            <div class="panel-title">
                                <div class="row bills-filters">
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('Filter By') }}
                                            </span>
                                            <select wire:model.debounce.300ms="bill_filter" class="form-control" aria-label="..." >
                                                <option value="created_at">{{ __('Bill Created At') }}</option>
                                                <option value="bill_date">{{ __('Bill Date') }}</option>
                                            </select>
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-3" >
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('From') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    <div class="col-lg-3" >
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                {{ __('To') }}
                                            </span>
                                            <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                        </div>
                                        <!-- /input-group -->
                                    </div>
                                    @include('partials.auth-status-filter', ['class' => 'col-lg-3'])
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Tax Status') }}</span>
                                            <select wire:model.debounce.300ms="tax_status" class="form-control" aria-label="..." >
                                            <option value="all">{{ __('All Bills') }}</option>
                                            <option value="taxed">{{ __('Taxed Bills') }}</option>
                                            <option value="non-taxed">{{ __('Non Taxed Bills') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Transporters') }}</span>
                                            <select wire:model.debounce.300ms="transporter_id" class="form-control" aria-label="..." >
                                            <option value="">{{ __('Select Transporter') }}</option>
                                            @foreach ($transporters as $transporter)
                                                <option value="{{$transporter->id}}">{{$transporter->name}}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Customers') }}</span>
                                            <select wire:model.debounce.300ms="customer_id" class="form-control" aria-label="..." >
                                            <option value="">{{ __('Select Customer') }}</option>
                                            @foreach ($customers as $customer)
                                                <option value="{{$customer->id}}">{{$customer->name}}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Currencies') }}</span>
                                            <select wire:model.debounce.300ms="currency_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Currency') }}</option>
                                                @foreach ($currencies as $currency)
                                                    <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Account Type') }}</span>
                                            <select wire:model="bill_account_type_id" class="form-control" aria-label="Account type">
                                                <option value="">{{ __('All Account Types') }}</option>
                                                @foreach ($billAccountTypes as $billAccountType)
                                                    <option value="{{ $billAccountType->id }}">{{ $billAccountType->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Expense Account') }}</span>
                                            <select wire:model="bill_account_id" class="form-control" aria-label="Expense account">
                                                <option value="">{{ __('All Accounts') }}</option>
                                                @foreach ($billAccounts as $billAccount)
                                                    @if (!$bill_account_type_id || (int) $billAccount->account_type_id === (int) $bill_account_type_id)
                                                        <option value="{{ $billAccount->id }}">{{ trim($billAccount->name) }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Fleet Type') }}</span>
                                            <select wire:model="fleet_type" class="form-control" aria-label="Fleet type">
                                                <option value="">{{ __('All Fleet') }}</option>
                                                @foreach (\App\Http\Livewire\Bills\Index::FLEET_TYPES as $fleetKey => $fleetLabel)
                                                    <option value="{{ $fleetKey }}">{{ $fleetLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ \App\Http\Livewire\Bills\Index::FLEET_TYPES[$fleet_type] ?? 'Unit' }}</span>
                                            <select wire:model="fleet_unit_id" class="form-control" aria-label="Fleet unit" @if (!$fleet_type) disabled title="{{ __('Select a fleet type first') }}" @endif>
                                                <option value="">{{ $fleet_type ? 'All '.\Illuminate\Support\Str::plural(\App\Http\Livewire\Bills\Index::FLEET_TYPES[$fleet_type]) : 'Select fleet type first' }}</option>
                                                @foreach ($this->fleetUnits as $fleetUnit)
                                                    <option value="{{ $fleetUnit['id'] }}">{{ $fleetUnit['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <span class="input-group-addon">{{ __('Trips') }}</span>
                                            <select wire:model.debounce.300ms="trip_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Trip') }}</option>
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
                                            </select>
                                        </div>
                                    </div>
                                </div>
                               <div class="row">
                                    <div class="col-lg-12">
                                        <a href="" data-toggle="modal" data-target="#billsImportModal" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-upload"></i>{{ __('Import') }}</a>
                                         <a href="#" wire:click="exportBillsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                        <a href="#" wire:click="exportBillsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                        <a href="#" wire:click="exportBillsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>
                                    </div>
                               </div>
                            </div>
                            <div class="panel-title" style="margin-top:10px;">
                                <a href="{{route('bills.create')}}"  class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Bill') }}</a>
                                <div class="btn-group" style="margin-left:4px;">
                                    <button type="button" class="btn btn-default btn-rounded btn-wide dropdown-toggle" id="billMoreActions" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-bars"></i> {{ __('More Actions') }} <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="billMoreActions">
                                        <li><a href="#" data-toggle="modal" data-target="#paymentDrawdownModal"><i class="fa fa-credit-card"></i> {{ __('Payment - Bill Matching') }}</a></li>
                                        <li><a href="#" data-toggle="modal" data-target="#bulkBillPaymentsModal" title="{{ __('Pay several bills from one account') }}"><i class="fa fa-money"></i> {{ __('Bulk Bill Payments') }}</a></li>
                                        @if ($this->unpostedBillsCount > 0)
                                            <li><a href="#" wire:click.prevent="bulkPostToLedger()" onclick="return confirm('Post {{ $this->unpostedBillsCount }} approved bill(s) to the general ledger?')" title="{{ __('Post every approved, unposted bill to the ledger') }}"><i class="fa fa-book"></i> {{ __('Bulk Post to Ledger (') }}{{ $this->unpostedBillsCount }})</a></li>
                                        @endif
                                        @if (Auth::user()->is_admin())
                                            <li role="separator" class="divider"></li>
                                            <li><a href="#" wire:click.prevent="fixForexAmounts()" onclick="return confirm('Recalculate the FX amounts for every foreign-currency bill whose exchange rate/total are set but the converted amount is missing or out of date? This updates historical bills.')" title="{{ __('Recalculate exchange_amount from exchange_rate and total for foreign-currency bills') }}"><i class="fa fa-money"></i> {{ __('Fix Forex Amounts') }}</a></li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                            @if ($selectedRows)
                            <div class="row">
                                <div class="col-lg-2" >
                                    <div class="dropdown">
                                        <button class="btn btn-default border-primary btn-rounded btn-wide dropdown-toggle" type="button" id="menuBulkIndex" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="fa fa-bars"></i> {{ __('Bulk Actions') }}
                                            <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu bg-gray" aria-labelledby="menuBulkIndex">
                                            <li><a href="#" wire:click="showBulkRequestEdit()"><i class="fa fa-unlock-alt"></i> {{ __('Request Edit Authorization') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-3" style="margin-top: 5px; margin-left: -30px;">
                                <span>{{ __('selected') }} {{ count($selectedRows) }} bill(s) to request edit on.</span>
                                </div>
                            </div>
                            <br>
                            @endif

                            <div class="col-md-3" style="float: right; padding-right:0px">
                                <div class="form-group">
                                    <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search bills...') }}">
                                </div>
                            </div>

                            @include('partials.dashboard-drilldown')
                            <table  class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                <thead>
                                  <tr>
                                    <th class="th-sm">
                                        <input type="checkbox" wire:model.debounce.300ms="selectPageRows">
                                    </th>
                                    <th class="th-sm">{{ __('Bill#') }}
                                    </th>
                                    <th class="th-sm">{{ __('Narration') }}
                                    </th>
                                    <th class="th-sm">{{ __('Items') }}
                                    </th>
                                    <th class="th-sm">{{ __('Date') }}
                                    </th>
                                    <th class="th-sm">{{ __('Ccy') }}
                                    </th>
                                    <th class="th-sm">{{ __('Subtotal') }}
                                    </th>
                                    <th class="th-sm">{{ __('Tax') }}
                                    </th>
                                    <th class="th-sm">{{ __('Total') }}
                                    </th>
                                    <th class="th-sm">{{ __('Paid') }}
                                    </th>
                                    <th class="th-sm">{{ __('Due') }}
                                    </th>
                                    <th class="th-sm">{{ __('Status') }}
                                    </th>
                                    <th class="th-sm">Auth
                                    </th>
                                    <th class="th-sm">{{ __('Ledger') }}
                                    </th>
                                    <th class="th-sm">{{ __('Action') }}
                                    </th>
                                  </tr>
                                </thead>
                                @if (isset($bills))
                                <tbody>
                                    @forelse ($bills as $bill)
                                  <tr wire:key="bill-row-{{ $bill->id }}">
                                    <td><input type="checkbox" wire:model.debounce.300ms="selectedRows" id="bill-{{ $bill->id }}" value="{{ $bill->id }}"></td>
                                    <td>
                                        {{$bill->bill_number}}
                                        <br>
                                        <small>
                                            @if ($bill->invoice_number)
                                            <strong>{{ __('Invoice#:') }}</strong> {{$bill->invoice_number}} <br>
                                            @endif
                                            <strong>{{ __('CreatedBy:') }}</strong> {{$bill->user ? $bill->user->name : ""}} {{$bill->user ? $bill->user->surname : ""}} <br>
                                            <strong>{{ __('CreatedOn:') }}</strong> {{$bill->created_at}}
                                        </small>
                                    </td>
                                    <td>
                                        @if ($bill->transporter)
                                            Transporter | <a href="{{ route('transporters.show',$bill->transporter->id) }}" style="color: blue" target="_blank">{{ $bill->transporter ? $bill->transporter->name  : ""}}</a>
                                            @if ($bill->trip)
                                                <a href="{{ route('trips.show', $bill->trip->id) }}" style="color: blue" target="_blank">{{ $bill->trip->trip_number }}</a>
                                            @endif
                                        @elseif($bill->vendor)
                                            Vendor | <a href="{{ route('vendors.show',$bill->vendor->id) }}" style="color: blue" target="_blank">{{ $bill->vendor ? $bill->vendor->name : "" }}</a>
                                            @if ($bill->trip)
                                                <br>
                                                Trip | <a href="{{ route('trips.show', $bill->trip->id) }}" style="color: blue" target="_blank">{{ $bill->trip->trip_number }}</a>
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
                                        @elseif ($bill->employee)
                                            Employee | {{$bill->employee?->name}} {{$bill->employee?->surname}}
                                        @elseif ( $bill->retread)
                                            Tyre Retread | <a href="{{ route('retreads.show', $bill->retread->id) }}" style="color: blue" target="_blank">{{ $bill->retread ? $bill->retread->retread_number : "" }}</a> 
                                        @elseif ( $bill->fuel)
                                            @if ($bill->trip)
                                            Trip Expense - Fuel Order | <a href="{{ route('fuels.show', $bill->fuel->id) }}" style="color: blue" target="_blank">{{ $bill->fuel ? $bill->fuel->order_number : "" }}</a> | <a href="{{ route('trips.show', $bill->trip->id) }}" style="color: blue" target="_blank">{{ $bill->trip->trip_number }}</a> 
                                            @else
                                            Fuel Order | <a href="{{ route('fuels.show', $bill->fuel->id) }}" style="color: blue" target="_blank">{{ $bill->fuel ? $bill->fuel->order_number : "" }}</a> 
                                            @endif 
                                        @elseif ( $bill->requisition)
                                            Requisition | <a href="{{ route('requisitions.show', $bill->requisition->id) }}" style="color: blue" target="_blank">{{ $bill->requisition ? $bill->requisition->requisition_number : "" }}</a> 
                                        @elseif ( $bill->invoice)
                                            Invoice VAT | <a href="{{ route('invoices.show', $bill->invoice->id) }}" style="color: blue" target="_blank">{{ $bill->invoice ? $bill->invoice->invoice_number : "" }}</a> 
                                         @elseif ($bill->ticket || $bill->ticket_inventory || $bill->ticket_expense)
                                            @if ($bill->ticket_inventory)
                                                Workshop Ticket | <a href="{{ route('tickets.show', $bill->ticket_inventory->ticket->id) }}" style="color: blue" target="_blank">{{  $bill->ticket_inventory->ticket ? $bill->ticket_inventory->ticket->ticket_number : "" }}</a> 
                                            @else
                                                Workshop Ticket | <a href="{{ route('tickets.show', $bill->ticket->id) }}" style="color: blue" target="_blank">{{  $bill->ticket ? $bill->ticket->ticket_number : "" }}</a> 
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
                                            @endif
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
                                  
                                    <td>
                                        @if ($bill->bill_expenses)
                                            @foreach ($bill->bill_expenses as $bill_expense)
                                                @if ($bill_expense->expense)
                                                    {{$bill_expense->expense ? $bill_expense->expense->name : ""}}
                                                @elseif ($bill_expense->bill->fuel)
                                                    Fuel Order : {{$bill_expense->bill->fuel ? $bill_expense->bill->fuel->order_number : ""}}
                                                @elseif ($bill_expense->bill->top_up)
                                                    Fuel Station Top UP {{$bill_expense->bill->top_up ? $bill_expense->bill->top_up->order_number : ""}}
                                                @elseif($bill_expense->product)
                                                    {{ $bill_expense->product->brand ? $bill_expense->product->brand->name : ""}} {{ $bill_expense->product ? $bill_expense->product->name : ""}}
                                                @elseif($bill_expense->inventory)
                                                    {{ $bill_expense->inventory->product->brand ? $bill_expense->inventory->product->brand->name : ""}} {{ $bill_expense->inventory->product ? $bill_expense->inventory->product->name : ""}}
                                                @endif
                                                @if ($bill_expense->account)
                                                    <br><small class="text-muted">{{ $bill_expense->account->name }}</small>
                                                    <br><small class="text-muted">{{ $bill_expense->account->code }}</small>
                                                @endif
                                                @if (!$loop->last)<br>@endif
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>{{$bill->bill_date}}</td>
                                    <td>{{$bill->currency ? $bill->currency->name : ""}}</td> 
                                    <td>
                                        @if ($bill->subtotal)
                                        {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->subtotal,2)}}
                                        @else
                                            @if ($bill->total)
                                                {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->total,2)}}
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->tax_amount ? $bill->tax_amount : 0,2)}}
                                    </td>
                                    <td>
                                        @if ($bill->total)
                                             {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->total,2)}}

                                             @if ($bill->currency_id && $company && (int) $bill->currency_id !== (int) $company->currency_id)
                                                <hr class="my-1">
                                                <small>
                                                    {{ $company->currency?->name }} {{ $company->currency?->symbol }}
                                                    {{ number_format(
                                                            (float) (is_numeric($bill->exchange_amount)
                                                                ? $bill->exchange_amount
                                                                : preg_replace('/[^\d\.\-]/', '', (string) ($bill->exchange_amount ?? 0))
                                                            ),
                                                            2
                                                        ) }}
                                                    <br>
                                                    <strong>{{ __('Rate:') }}</strong>
                                                    {{ is_numeric($bill->exchange_rate)
                                                        ? number_format((float) $bill->exchange_rate, 4)
                                                        : ($bill->exchange_rate ?: '-') }}
                                                </small>
                                            @endif
                                        @endif
                                    </td>
                                   <td>
                                        @php
                                            $amount_paid = $bill->payments->sum('amount');
                                            $amount_paid_bulk = App\Models\BillPayment::where('bill_id', $bill->id)
                                                ->whereHas('payment', fn($query) => $query->where('transaction_category', 'Vendor Payments'))
                                                ->sum('amount'); // no need for get()
                                            $total_paid = $amount_paid + $amount_paid_bulk;  
                                        @endphp
                                        {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($total_paid,2)}}
                                    </td>
                                    <td>
                                         {{$bill->currency ? $bill->currency->symbol : ""}}{{number_format($bill->balance ? $bill->balance : 0,2)}}
                                    </td>
                                    <td><span class="label label-{{($bill->status == 'Paid') ? 'success' : (($bill->status == 'Partial') ? 'warning' : 'danger') }}">{{ $bill->status }}</span></td>
                                    <td>
                                        <span class="badge bg-{{($bill->authorization == 'approved') ? 'success' : (($bill->authorization == 'rejected') ? 'danger' : 'warning') }}">{{($bill->authorization == 'approved') ? 'approved' : (($bill->authorization == 'rejected') ? 'rejected' : 'pending') }}</span>
                                        @if ($bill->authorized_by_id)
                                            @php
                                                $user = App\Models\User::find($bill->authorized_by_id);
                                            @endphp
                                            <br>
                                            <small style="background-color: orange"><strong >{{ __('AuthBy:') }} </strong> {{$user?->name}} {{$user?->surname}}</small>  
                                        @endif
                                        @if ($bill->authorization_date)
                                            <br>
                                            <small style="background-color: orange"><strong >{{ __('Date:') }} </strong> {{$bill->authorization_date}}</small>  
                                        @endif
                                        @if ($bill->comments)
                                            <br>
                                            <small style="background-color: orange"><strong >{{ __('Comments:') }} </strong> {{$bill->comments}}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($bill->journal_entry)
                                            @if ($bill->is_ledger_out_of_sync)
                                                <span class="badge bg-warning" title="This bill's line-item accounts no longer match what's posted in journal {{ $bill->journal_entry->journal_number }}">{{ __('Out of Sync') }}</span>
                                            @else
                                                <span class="badge bg-success" title="Journal {{ $bill->journal_entry->journal_number }}">{{ __('Posted') }}</span>
                                            @endif
                                            <br>
                                            <a href="#" wire:click.prevent="resyncLedger({{ $bill->id }})" wire:loading.attr="disabled" onclick="return confirm('Reverse the existing journal entry and repost this bill using its current figures? Use this after correcting a mistake (e.g. exchange rate) on an already-posted bill.')" style="color:#337ab7" title="Reverse and repost using this bill's current figures"><i class="fa fa-refresh"></i> {{ __('Resync to Ledger') }}</a>
                                        @elseif ($bill->authorization == 'approved')
                                            <span class="badge bg-danger">{{ __('Not Posted') }}</span>
                                            <br>
                                            <a href="#" wire:click.prevent="postToLedger({{ $bill->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Post to General Ledger') }}"><i class="fa fa-book"></i> {{ __('Post to Ledger') }}</a>
                                        @elseif ($bill->category === \App\Services\Accounting\TransporterPaymentBillService::CATEGORY)
                                            <span class="badge bg-warning" title="{{ __('Transporter payment bills post to the ledger when the trip is Offloaded') }}">{{ __('Awaiting Offload') }}</span>
                                            <br>
                                            <a href="#" wire:click.prevent="postToLedger({{ $bill->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Posts only if the trip is Offloaded') }}"><i class="fa fa-book"></i> {{ __('Post to Ledger') }}</a>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td class="w-10 line-height-35 table-dropdown">
                                        <div class="dropdown">
                                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-bars"></i>
                                                <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="{{route('bills.show',$bill->id)}}"  ><i class="fas fa-eye color-default"></i>{{ __('View') }}</a></li>
                                                @if ($bill->authorization == "approved")
                                                     <li><a href="#" wire:click="showPayment({{$bill->id}})"  ><i class="fas fa-credit-card color-primary"></i> {{ __('Record Payment') }}</a></li>
                                                @endif
                                                {{-- @if (isset($bill->bill_for)) --}}
                                                    @if ($bill->payments->isEmpty() )
                                                    <li><a href="{{route('bills.edit',$bill->id)}}"  ><i class="fas fa-edit color-success"></i> {{ __('Edit') }}</a></li>
                                                    @endif
                                                    <li><a href="#" wire:click.prevent="delete({{$bill->id}})"  ><i class="fa fa-trash color-danger"></i>{{ __('Delete') }}</a></li>
                                                {{-- @endif --}}
                                                
                                            </ul>
                                        </div>
                                        
                                </td>
                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="15">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Bills Found ....') }}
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
                                    @if (isset($bills))
                                        {{ $bills->links() }} 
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

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="bulkEditAuthorizationRequestModal" tabindex="-1" role="dialog" aria-labelledby="bulkEditAuthorizationRequestModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="bulkEditAuthorizationRequestModalLabel"><i class="fa fa-unlock-alt"></i> {{ __('Request Edit Authorization') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></h4>
                </div>
                <form wire:submit.prevent="submitBulkEditAuthorizationRequest()">
                    <div class="modal-body">
                        <p>{{ __('Requesting edit authorization on') }} <strong>{{ count($selectedRows) }}</strong> bill(s). Only bills already approved/locked will be included; the rest are already editable.</p>
                        <div class="form-group">
                            <label for="editAuthorizationReason">{{ __('Reason') }}<span class="required" style="color: red">*</span></label>
                            <textarea class="form-control" wire:model.defer="editAuthorizationReason" placeholder="Why do you need to edit these approved bills?"></textarea>
                            @error('editAuthorizationReason') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                            <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Submit Request') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-danger">
            <div class="modal-body">
               @if ($delete_block_reason)
               {{-- Raised from another document: deleting just the bill would leave the source hanging --}}
               <center><strong>{{ __('Bill') }} {{$selected_bill?->bill_number}} can't be deleted on its own</strong></center>
               <center><small>{{ $delete_block_reason }}</small></center>
               @else
               <center> <strong>{{ __('Are you sure you want to delete Bill') }} {{$selected_bill?->bill_number}}</strong> </center>
               @endif
               @if (! $delete_block_reason && $selected_bill && $selected_bill->payments->isNotEmpty())
               <center>
                   <small>
                       {{ __('This bill has existing payments totalling') }} {{ number_format($selected_bill->payments->sum('amount'), 2) }}.
                       Deleting it will reverse those transactions and restore the affected account/wallet balances.
                   </small>
               </center>
               @endif
            </div>
            <form wire:submit.prevent = "destroy">
               
            <div class="modal-footer no-border">
                <div class="btn-group" role="group">
                    <button type="button" class="btn bg-white btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                    @unless ($delete_block_reason)
                    <button type="submit" class="btn bg-black btn-wide btn-rounded" ><i class="fa fa-trash"></i>{{ __('Delete') }}</button>
                    @endunless
                </div>
                <!-- /.btn-group -->
            </div>
        </form>
        </div>
    </div>
</div>


    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Record a manual payment') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="recordPayment()" >
                <div class="modal-body">
                   
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Date Of Payment') }}<span class="required" style="color: red">*</span></label>
                                <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required />
                                @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Method Of Payment') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="mode_of_payment" class="form-control" required >
                                   <option value="">{{ __('Select Method Of Payment') }}</option>
                                   <option value="Cash">{{ __('Cash') }}</option>
                                    <option value="Bank Payment">{{ __('Bank Payment') }}</option>
                                    <option value="Credit Card">{{ __('Credit Card') }}</option>
                                    <option value="Loan">{{ __('Loan') }}</option>
                                    <option value="Paypal">{{ __('Paypal') }}</option>
                                    <option value="Other">{{ __('Other') }}</option>   
                               </select>
                                @error('mode_of_payment') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Payment Accounts') }}<span class="required" style="color: red">*</span></label>
                               <select wire:model.debounce.300ms="account_id" class="form-control" required>
                                   <option value="">{{ __('Select Payment Account') }}</option>
                                   @foreach ($accounts as $account)
                                   @if ($bill_currency && $account->currency)
                                        @if ($account->currency->id == $bill_currency->id)
                                        <option value="{{ $account->id }}">{{ $account->picker_label }}</option>
                                        @endif     
                                   @else  
                                   select currency for bill
                                   @endif
                                   @endforeach
                               </select>
                                @include('partials.account-sitting-balance', ['accounts' => $accounts, 'selected' => $account_id])
                                @error('account_id') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                <small style="color: green">{{ __('Any account into which you deposit and withdraw funds from.') }}</small> <br>
                                <small><a href="{{ route('accounts.index') }}" target="_blank"><i class="fa fa-plus-square-o"></i> {{ __('New Account') }}</a></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vat">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                               <select class="form-control" wire:model.debounce.300ms="selectedCurrency" required disabled>
                                <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                              
                                @endforeach
                               </select>
                                @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            @if (!is_null($bill_currency))
                                @if (Auth::user()->employee->company)
                                    @if ($bill_currency->id != Auth::user()->employee->company->currency_id)
                                    <div class="form-group">
                                        <label for="vendor">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                        <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="{{ __('Exchange Rate') }}" required>
                                        @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                        <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small>
                                    </div> 
                                    @endif
                                @endif
                            @endif 
                        </div>
                    </div>
                  
               
                    @if ($mode_of_payment == "Bank Payment" || $mode_of_payment == "Credit Card" || $mode_of_payment == "Paypal")
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Reference Code') }}</label>
                                <input type="text" class="form-control" wire:model.debounce.300ms="reference_code" placeholder="{{ __('Enter Reference / Approval code') }}"  >
                                @error('reference_code') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Proof Of Payment') }}</label>
                                <input type="file" class="form-control" wire:model.debounce.300ms="pop" placeholder="{{ __('Upload Pop') }}" >
                                @error('pop') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                      
                    </div>
                    @elseif ($mode_of_payment == "Loan")
                    <div class="form-group">
                        <label for="country">{{ __('Pending Loans') }}</label>
                        <select wire:model.debounce.300ms="selectedLoan" class="form-control"  >
                            <option value="">{{ __('Select Loan') }}</option>
                            @foreach ($loans as $loan)
                                <option value="{{$loan->id}}">{{$loan->loan_number}} {{$loan->vendor ? $loan->vendor->name : ""}} {{$loan->currency ? $loan->currency->name : ""}} {{$loan->currency ? $loan->currency->symbol : ""}}{{number_format($loan->amount,2)}} {{$loan->interest ? '@ '.$loan->interest."%" : ""}} - {{$loan->currency ? $loan->currency->symbol : ""}}{{number_format($loan->total,2)}} | Balance: {{$loan->currency ? $loan->currency->symbol : ""}}{{number_format($loan->balance,2)}} | Installments: {{$loan->currency ? $loan->currency->symbol : ""}}{{number_format($loan->payment_per_month,2)}}</option>
                            @endforeach
                        </select>
                        @error('selectedLoan') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>
                    @elseif ($mode_of_payment == "Cash")
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">{{ __('Denomination') }}</label>
                               <select wire:model.debounce.300ms="denomination.0" class="form-control"  >
                                   <option value="">{{ __('Select Denomination') }}</option>
                                   <option value="1">1</option>
                                   <option value="2">2</option>
                                   <option value="5">5</option>
                                   <option value="10">10</option>
                                   <option value="20">20</option>
                                   <option value="50">50</option>
                                   <option value="100">100</option>
                                   <option value="200">200</option>
                               </select>
                                @error('denomination.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="name">{{ __('Quantity') }}</label>
                            <input type="number" step="any" class="form-control" wire:model.debounce.300ms="denomination_qty.0" placeholder="{{ __('Enter Quantity') }}"  >
                            @error('denomination_qty.0') <span class="error" style="color:red">{{ $message }}</span> @enderror
                        </div>
                        </div>
                      
                        <div class="row">
                            @foreach ($inputs as $key => $value)
                            <div class="col-md-5">
                                <div class="form-group">
                                    {{-- <label for="country">Denomination</label> --}}
                                   <select wire:model.debounce.300ms="denomination.{{ $value }}" class="form-control"  >
                                       <option value="">{{ __('Select Denomination') }}</option>
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="5">5</option>
                                       <option value="10">10</option>
                                       <option value="20">20</option>
                                       <option value="50">50</option>
                                       <option value="100">100</option>
                                       <option value="200">200</option>
                                   </select>
                                    @error('denomination.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-5">
                                {{-- <label for="name">Quantity</label> --}}
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="denomination_qty.{{ $value }}" placeholder="{{ __('Enter Quantity') }}"  >
                                @error('denomination_qty.'.$value) <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for=""></label>
                                    <button class="btn btn-danger btn-rounded xs"   wire:click.prevent="remove({{$key}})" > <i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Denomination') }}</button>
                                </div>
                            </div>
                        </div>
        
                
                    @endif
                  
                    
                    <div class="row">
                        @if ($mode_of_payment == "OTHER")
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Value') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" {{ $amount > $bill_balance ? "disabled" : "" }} class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Value') }}" required />
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if ($amount > $bill_balance)
                                    <small style="color: red">{{ __('Amount should be less than or equal to bill balance.') }}</small>   
                                @endif
                            </div>
                        </div>
                        @else   
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Amount') }}<span class="required" style="color: red">*</span></label>
                                <input type="number"  max="{{ $bill_balance }}" step="any" {{ $amount > $bill_balance ? "disabled" : "" }} class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Amount') }}" required />
                                @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if ($amount > $bill_balance)
                                    <small style="color: red">{{ __('Amount should be less than or equal to bill balance.') }}</small>   
                                @endif
                            </div>
                        </div>
                        @endif
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Balance') }}<span class="required" style="color: red">*</span></label>
                                <input type="number" step="any" class="form-control" wire:model.debounce.300ms="current_balance" placeholder="{{ __('Current Balance') }}" required disabled />
                                @error('current_balance') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                @if ($current_balance < 0)
                                <small style="color: red">{{ __('Bill balance can not be negative') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="">{{ __('Memo / Notes (Optional)') }}</label>
                        <textarea class="form-control" wire:model.debounce.300ms="notes" cols="30" rows="5" placeholder="Write payment notes..."></textarea>
                        @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        @if ($current_balance >= 0)
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" ><i class="fa fa-save" ></i>{{ __('Save') }}</button>      
                        @elseif ($amount > $bill_balance)
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" disabled ><i class="fa fa-save" ></i>{{ __('Save') }}</button> 
                        @else
                            <button type="submit" class="btn bg-success btn-wide btn-rounded" disabled ><i class="fa fa-save" ></i>{{ __('Save') }}</button> 
                        @endif
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

      <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="paymentDrawdownModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Payment - Bill Matching') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <form wire:submit.prevent="drawdownPayments()" >
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">{{ __('Vendors') }}<span class="required" style="color: red">*</span></label>
                               <select  class="form-control" wire:model.debounce.300ms="selectedVendor" required>
                                <option value="">{{ __('Select Vendor') }}</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                               </select>
                                @error('selectedVendor') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vat">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                               <select class="form-control" wire:model.debounce.300ms="selectedCurrency" required>
                                <option value="">{{ __('Select Currency') }}</option>
                                @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                              
                                @endforeach
                               </select>
                                @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                            </div>
                        </div>
                       
                    </div>
                  
                    @php
                        $drawdown_ready = filled($selectedVendor) && filled($selectedCurrency);
                        $drawdown_symbol = isset($selected_currency) ? $selected_currency->symbol : "";
                        $drawdown_bills = $drawdown_ready && $unpaid_bills ? $unpaid_bills : collect();
                        $to_apply = round($allocating['payments']->sum(), 2);
                        $over_allocated = $prepayments->contains(fn ($prepayment) => ($allocating['payments'][$prepayment->payment->id] ?? 0) > $prepayment->available + 0.005)
                            || $drawdown_bills->contains(fn ($bill) => ($allocating['bills'][$bill->id] ?? 0) > (float) $bill->balance + 0.005)
                            || $credit_journals->contains(fn ($journal) => ($allocating['bills']['j'.$journal->id] ?? 0) > $journal->outstanding + 0.005);
                        $incomplete_line = collect($allocations)->contains(fn ($line) => (filled($line['payment_id']) || filled($line['bill_id']) || filled($line['amount'])) && (blank($line['payment_id']) || blank($line['bill_id']) || !is_numeric($line['amount']) || $line['amount'] <= 0));
                    @endphp
                    @if ($drawdown_ready)
                        <blockquote>
                            {{ isset($selected_vendor) ? $selected_vendor->name : "" }} has {{ isset($selected_currency) ? $selected_currency->name : "" }} {{ $drawdown_symbol }}{{ number_format($prepayments->sum('available'), 2) }} available across {{ $prepayments->count() }} payment(s)
                        </blockquote>

                        <div class="form-group">
                            <label>{{ __('Apply Payments To Bills / Journals') }}<span class="required" style="color: red">*</span></label>
                            <br>
                            <small style="color: green">Each line applies one payment to one bill or credit journal (e.g. an opening balance). Add more lines to split a payment, or to put several payments on one bill.</small>
                            <table class="table table-bordered table-condensed" style="margin-bottom: 5px">
                                <thead>
                                    <tr>
                                        <th>{{ __('Payment') }}</th>
                                        <th>{{ __('Bill / Journal') }}</th>
                                        <th style="width: 150px">{{ __('Amount') }}</th>
                                        <th style="width: 40px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allocations as $index => $line)
                                    <tr wire:key="bill-allocation-{{ $line['key'] }}">
                                        <td>
                                            <select class="form-control" wire:model="allocations.{{ $index }}.payment_id">
                                                <option value="">{{ __('Select Payment') }}</option>
                                                @foreach ($prepayments as $prepayment)
                                                <option value="{{ $prepayment->payment->id }}">{{ $prepayment->payment->payment_number }} | {{ $prepayment->payment->date }} | Available: {{ $drawdown_symbol }}{{ number_format($prepayment->available, 2) }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select class="form-control" wire:model="allocations.{{ $index }}.bill_id">
                                                <option value="">{{ __('Select Bill / Journal') }}</option>
                                                @if ($credit_journals->isNotEmpty())
                                                <optgroup label="Bills">
                                                @endif
                                                @foreach ($drawdown_bills as $bill)
                                                <option value="{{ $bill->id }}">{{ $bill->bill_number }} | {{ $bill->bill_date }} | Balance: {{ $drawdown_symbol }}{{ number_format((float) $bill->balance, 2) }}</option>
                                                @endforeach
                                                @if ($credit_journals->isNotEmpty())
                                                </optgroup>
                                                <optgroup label="Credit Journals (e.g. opening balances)">
                                                    @foreach ($credit_journals as $journal)
                                                    <option value="j{{ $journal->id }}">{{ $journal->journal_number }} | {{ $journal->date?->format('Y-m-d') }} | {{ \Illuminate\Support\Str::limit($journal->description ?: $journal->reference, 30) }} | Balance: {{ $drawdown_symbol }}{{ number_format($journal->outstanding, 2) }}</option>
                                                    @endforeach
                                                </optgroup>
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="allocations.{{ $index }}.amount" placeholder="{{ __('Amount') }}">
                                        </td>
                                        <td>
                                            @if (count($allocations) > 1)
                                            <button type="button" class="btn btn-danger btn-rounded xs" wire:click.prevent="removeAllocation({{ $index }})"><i class="fa fa-times"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <button type="button" class="btn btn-success btn-rounded" wire:click.prevent="addAllocation()"><i class="fa fa-plus"></i>{{ __('Line') }}</button>
                        </div>

                        <div class="form-group">
                            <label>{{ __('Payments') }}</label>
                            <div style="max-height: 200px; overflow-y: auto;">
                                <table class="table table-bordered table-condensed" style="margin-bottom: 0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Payment#') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="text-right">{{ __('Amount') }}</th>
                                            <th class="text-right">{{ __('Available') }}</th>
                                            <th class="text-right">{{ __('Applying Now') }}</th>
                                            <th class="text-right">{{ __('Left After') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($prepayments as $prepayment)
                                        @php
                                            $applying = $allocating['payments'][$prepayment->payment->id] ?? 0;
                                            $left = round($prepayment->available - $applying, 2);
                                        @endphp
                                        <tr wire:key="bill-prepayment-{{ $prepayment->payment->id }}">
                                            <td>{{ $prepayment->payment->payment_number }}</td>
                                            <td>{{ $prepayment->payment->date }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format((float) $prepayment->payment->amount, 2) }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format($prepayment->available, 2) }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format($applying, 2) }}</td>
                                            <td class="text-right" style="{{ $left < 0 ? 'color: red' : '' }}">{{ $drawdown_symbol }}{{ number_format($left, 2) }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center">{{ __('No payments with funds available for this vendor and currency.') }}</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>{{ __('Bills / Journals') }}</label>
                            <div style="max-height: 200px; overflow-y: auto;">
                                <table class="table table-bordered table-condensed" style="margin-bottom: 0">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Bill# / Journal#') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="text-right">{{ __('Total') }}</th>
                                            <th class="text-right">{{ __('Balance') }}</th>
                                            <th class="text-right">{{ __('Applying Now') }}</th>
                                            <th class="text-right">{{ __('Balance After') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($drawdown_bills as $bill)
                                        @php
                                            $applying = $allocating['bills'][$bill->id] ?? 0;
                                            $left = round((float) $bill->balance - $applying, 2);
                                        @endphp
                                        <tr wire:key="bill-target-{{ $bill->id }}">
                                            <td>{{ $bill->bill_number }}</td>
                                            <td>{{ $bill->bill_date }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format((float) $bill->total, 2) }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format((float) $bill->balance, 2) }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format($applying, 2) }}</td>
                                            <td class="text-right" style="{{ $left < 0 ? 'color: red' : '' }}">{{ $drawdown_symbol }}{{ number_format($left, 2) }}</td>
                                        </tr>
                                        @endforeach
                                        @foreach ($credit_journals as $journal)
                                        @php
                                            $applying = $allocating['bills']['j'.$journal->id] ?? 0;
                                            $left = round($journal->outstanding - $applying, 2);
                                        @endphp
                                        <tr wire:key="bill-journal-{{ $journal->id }}">
                                            <td>{{ $journal->journal_number }} <small class="text-muted">{{ __('(Credit Journal)') }}</small></td>
                                            <td>{{ $journal->date?->format('Y-m-d') }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format((float) $journal->amount, 2) }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format($journal->outstanding, 2) }}</td>
                                            <td class="text-right">{{ $drawdown_symbol }}{{ number_format($applying, 2) }}</td>
                                            <td class="text-right" style="{{ $left < 0 ? 'color: red' : '' }}">{{ $drawdown_symbol }}{{ number_format($left, 2) }}</td>
                                        </tr>
                                        @endforeach
                                        @if ($drawdown_bills->isEmpty() && $credit_journals->isEmpty())
                                        <tr>
                                            <td colspan="6" class="text-center">{{ __('No unpaid bills or open credit journals for this vendor and currency.') }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <strong>{{ __('Total to be applied:') }} {{ $drawdown_symbol }}{{ number_format($to_apply, 2) }}</strong>
                        @if ($over_allocated)
                        <br><small style="color: red">{{ __('The lines add up to more than a payment has available or a bill/journal has outstanding - see the figures in red.') }}</small>
                        @elseif ($incomplete_line)
                        <br><small style="color: red">{{ __('Every line needs a payment, a bill or journal, and an amount.') }}</small>
                        @endif
                    @endif

                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        @if ($to_apply > 0 && !$over_allocated && !$incomplete_line)
                        <button type="submit" class="btn bg-success btn-wide btn-rounded"><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        @else
                        <button type="submit" class="btn bg-success btn-wide btn-rounded" disabled><i class="fa fa-save"></i>{{ __('Save') }}</button>
                        @endif
                       
                    </div>
                    <!-- /.btn-group -->
                </div>
            </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="billsImportModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modal4Label"><i class="fa fa-upload"></i>{{ __('Import Bills') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
            </div>
            <form wire:submit.prevent="importBills"  enctype="multipart/form-data">
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">{{ __('Upload Bill(s) Excel File') }}<span class="required" style="color: red">*</span></label>
                    @include('includes.import-template-link', ['template' => 'Bills Import File.xlsx'])
                    <input type="file" class="form-control" wire:model.debounce.300ms="importFile" placeholder="{{ __('Upload Bills File') }}" required>
                    @if ($errors->has('importFile'))
                        <ul style="color:red; padding-left: 18px; margin-bottom: 0;">
                            @foreach ($errors->get('importFile') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                    <button type="submit"  class="btn bg-success btn-wide btn-rounded"><i class="fa fa-upload"></i>{{ __('Upload') }}</button>
                </div>
                <!-- /.btn-group -->
            </div>
        </form>
        </div>
    </div>
</div><!-- Modal -->

  
</div>

