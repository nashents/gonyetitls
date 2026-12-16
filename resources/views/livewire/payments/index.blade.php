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
                                    <div class="row">
                                
                                        <div class="col-lg-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                          {{ __('Filter By') }}
                                          </span>
                                          <select wire:model.debounce.300ms="payment_filter" class="form-control" aria-label="..." >
                                            <option value="created_at">{{ __('Payment Recorded At') }}</option>
                                            <option value="date">{{ __('Payment Date') }}</option>
                                      </select>
                                            </div>
        
                                            <!-- /input-group -->
                                        </div>
                                    
                                        <div class="col-lg-2" style="margin-right: 7px; margin-left:-15px;">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                        {{ __('From') }}
                                        </span>
                                        <input type="date" wire:model.debounce.300ms="from"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                        <div class="col-lg-2" style="margin-left: 7px">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                        {{ __('To') }}
                                        </span>
                                        <input type="date" wire:model.debounce.300ms="to"  class="form-control" aria-label="...">
                                            </div>
                                            <!-- /input-group -->
                                        </div>
                                  
                                       
                                       
                                        <!-- /input-group -->
                                    </div>
                                </div>
                                <div class="panel-title" style="margin-top:10px;">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Movement') }}</span>
                                                <select wire:model.debounce.300ms="movement" class="form-control" aria-label="..." >
                                                <option value="all">{{ __('All Payments') }}</option>
                                                <option value="Debit">{{ __('Debit') }}</option>
                                                <option value="Credit">{{ __('Credit') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Customer') }}</span>
                                                <select wire:model.debounce.300ms="filter_customer_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                                @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">{{ __('Vendor') }}</span>
                                                <select wire:model.debounce.300ms="filter_vendor_id" class="form-control" aria-label="..." >
                                                <option value="">{{ __('Select Vendor') }}</option>
                                                @foreach ($vendors as $vendor)
                                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                                @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <a href="#" wire:click="exportPaymentsExcel()"  class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>Excel</a>
                                        <a href="#" wire:click="exportPaymentsCSV()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>CSV</a>
                                        <a href="#" wire:click="exportPaymentsPDF()" class="btn btn-default border-primary btn-rounded btn-wide"><i class="fa fa-download"></i>PDF</a>  --}}
                                    </div>
                                </div>
                                <div class="panel-title" style="margin-top:10px;">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <a href="" data-toggle="modal" data-target="#paymentModal" class="btn btn-default"><i class="fa fa-plus-square-o"></i>{{ __('Record payment') }}</a>
                                        @if ($this->unpostedPaymentsCount > 0)
                                                <a href="#" style="margin-left:8px;" wire:click.prevent="bulkPostToLedger()" wire:loading.attr="disabled" onclick="return confirm('Post {{ $this->unpostedPaymentsCount }} payment(s) to the general ledger?')" class="btn btn-default border-danger btn-rounded btn-wide" title="{{ __('Post every unposted payment to the ledger') }}"><i class="fa fa-book"></i> {{ __('Bulk Post to Ledger (') }}{{ $this->unpostedPaymentsCount }})</a>
                                        @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">
                                <div class="col-md-3" style="float: right; padding-right:0px; ">
                                    <div class="form-group">
                                        <input type="text" wire:model.debounce.300ms="search" class="form-control" placeholder="{{ __('Search payments...') }}">
                                    </div>
                                </div>
                                @include('partials.dashboard-drilldown')
                                <table  class="table  table-spaymented table-bordered table-sm table-responsive" cellspacing="0" width="100%" style=" width:100%; height:100%;">
                                    <thead >
                                        <th class="th-sm">{{ __('Payment#') }}
                                        </th>
                                        <th class="th-sm">{{ __('Date') }}
                                        </th>
                                        <th class="th-sm">{{ __('Description') }}
                                        </th>
                                        <th class="th-sm">{{ __('MOP') }}
                                        </th>
                                        <th class="th-sm">{{ __('Account') }}
                                        </th>
                                        <th class="th-sm">{{ __('Category') }}
                                        </th>
                                        <th class="th-sm">{{ __('Movement') }}
                                        </th>
                                        <th class="th-sm">{{ __('Currency') }}
                                        </th>
                                        <th class="th-sm">{{ __('Amt') }}
                                        </th>
                                        <th class="th-sm">{{ __('Ledger') }}
                                        </th>
                                        <th class="th-sm">{{ __('Actions') }}
                                        </th>

                                      </tr>
                                    </thead>
                               
                                    @if (isset($payments))
                                    <tbody>
                                        @forelse ($payments as $payment)
                                      <tr wire:key="{{ '2758e2-147-' . ($loop->parent?->index ?? 'r') . '-' . $loop->index . '-' . ($payment->id ?? '') }}">
                                        <td>
                                            {{$payment->payment_number}}
                                            <small>
                                                <strong>{{ __('Recorded By:') }}</strong> {{$payment->user?->name}} {{$payment->user?->surname}} <br>
                                                <strong>{{ __('On:') }}</strong> {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y H:i:s') }}
                                            </small>
                                        </td>
                                        <td>{{Carbon\Carbon::parse($payment->date)->format('d M Y')}}</td>
                                        <td>
                                            @if ($payment->invoice)
                                                {{$payment->customer ? $payment->customer->name : ""}} Payment for invoice# <a href="{{route('invoices.show',$payment->invoice->id)}}" style="color: blue">{{$payment->invoice ? $payment->invoice->invoice_number : ""}}</a> <br>
                                            @elseif ($payment->invoice_payment)
                                                {{$payment->customer ? $payment->customer->name : ""}} Setoff payment for invoice# <a href="{{ route('invoices.show',$payment->invoice_payment->invoice_id) }}" style="color:blue">{{$payment->invoice_payment->invoice ? $payment->invoice_payment->invoice->invoice_number : ""}}</a>
                                            @elseif ($payment->bill_payment)
                                                {{$payment->vendor ? $payment->vendor->name : ""}} Setoff payment for bill# <a href="{{ route('bills.show',$payment->bill_payment->bill_id) }}" style="color:blue">{{$payment->bill_payment->bill ? $payment->bill_payment->bill->bill_number : ""}}</a>
                                            @elseif($payment->bill)
                                                Bill# <a href="{{route('bills.show',$payment->bill->id)}}" style="color: blue">{{$payment->bill ? $payment->bill->bill_number : ""}}</a> {{ __('Payment to') }} {{$payment->vendor ? $payment->vendor->name : ""}} <br>
                                            @elseif ($payment->customer && !$payment->invoice)
                                                <a href="{{ route('customers.show',$payment->customer->id) }}" style="color:blue">{{$payment->customer ? $payment->customer->name : ""}}</a> {{ __('deposit') }}
                                            @elseif ($payment->vendor && !$payment->bill)
                                                <a href="{{ route('vendors.show',$payment->vendor->id) }}" style="color:blue">{{$payment->vendor ? $payment->vendor->name : ""}}</a> {{ __('payment') }}
                                            @elseif ($payment->recovery)
                                            Recovery# <a href="{{ route('recoveries.show',$payment->recovery->id) }}" style="color:blue">{{$payment->recovery ? $payment->recovery->recovery_number : ""}}</a> {{ __('payment.') }} <br>
                                            @endif
                                           
                                            @if ($payment->description)
                                                {{$payment->description}}
                                            @endif
                                        </td>
                                        <td>{{$payment->mode_of_payment}}</td>
                                        <td>{{$payment->account ? $payment->account->name : ""}}</td>
                                        <td>
                                            @if ($payment->transaction_category)
                                                {{$payment->transaction_category}}
                                            @elseif($payment->invoice)
                                                Invoice# <a href="{{route('invoices.show',$payment->invoice->id)}}" style="color: blue">{{$payment->invoice ? $payment->invoice->invoice_number : ""}}</a> | Payment from {{$payment->customer ? $payment->customer->name : ""}}<br>
                                            @elseif($payment->bill)
                                                Bill# <a href="{{route('bills.show',$payment->bill->id)}}" style="color: blue">{{$payment->bill ? $payment->bill->bill_number : ""}}</a> {{ __('Payment to') }} {{$payment->vendor ? $payment->vendor->name : ""}} <br>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($payment->invoice)
                                               Crt
                                            @elseif ($payment->invoice_payment)
                                                Crt
                                            @elseif($payment->bill)
                                               Dbt
                                            @elseif($payment->bill_payment)
                                               Dbt
                                            @elseif ($payment->vendor && !$payment->bill)
                                                Dbt
                                            @elseif ($payment->customer && !$payment->invoice)
                                                Crt
                                            @elseif ($payment->recovery)
                                                Crt
                                            @endif
                                        </td>
                                        <td>{{$payment->currency ? $payment->currency->name : ""}}</td>
                                        <td>
                                            @if ($payment->amount)
                                                {{$payment->currency ? $payment->currency->symbol : ""}}{{number_format($payment->amount,2)}}
                                            @endif
                                            @if ($payment->isCrossCurrency())
                                                <br>
                                                <small>{{ __('Received') }} {{ $payment->paid_currency?->name }} {{ $payment->paid_currency?->symbol }}{{ number_format($payment->paid_amount, 2) }}</small>
                                            @endif

                                            @php $payCompany = Auth::user()->employee->company ?? null; @endphp
                                            @if ($payment->currency_id && $payCompany && (int) $payment->currency_id !== (int) $payCompany->currency_id)
                                                <hr class="my-1">
                                                <small>
                                                    {{ $payCompany->currency?->name }} {{ $payCompany->currency?->symbol }}
                                                    {{ number_format(
                                                            (float) (is_numeric($payment->exchange_amount)
                                                                ? $payment->exchange_amount
                                                                : preg_replace('/[^\d\.\-]/', '', (string) ($payment->exchange_amount ?? 0))
                                                            ),
                                                            2
                                                        ) }}
                                                    <br>
                                                    <strong>{{ __('Rate:') }}</strong>
                                                    {{ is_numeric($payment->exchange_rate)
                                                        ? number_format((float) $payment->exchange_rate, 4)
                                                        : ($payment->exchange_rate ?: '-') }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($payment->journalEntry)
                                                <span class="badge bg-success" title="Journal {{ $payment->journalEntry->journal_number }}">{{ __('Posted') }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ __('Not Posted') }}</span>
                                                <br>
                                                <a href="#" wire:click.prevent="postToLedger({{ $payment->id }})" wire:loading.attr="disabled" style="color:#d9534f" title="{{ __('Post to General Ledger') }}"><i class="fa fa-book"></i> {{ __('Post to Ledger') }}</a>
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
                                                   @if ($payment->vendor_id)
                                                   <li><a href="{{ route('remittance_advice.preview', ['payment' => $payment->id]) }}"><i class="fa fa-file-text color-info"></i> {{ __('Remittance Advice') }}</a></li>
                                                   @endif
                                                   {{-- @if (Auth::user()->is_admin()) --}}
                                                        <li><a href="#" wire:click.prevent="delete({{$payment->id}})"><i class="fas fa-trash color-danger"></i>{{ __('Delete') }}</a></li> 
                                                   {{-- @endif --}}
                                                </ul>
                                            </div>
                                     
                                    
                                    </td>
                                      </tr>
                                      @empty
                                  <tr>
                                    <td colspan="9">
                                        <div style="text-align:center; text-color:grey; padding-top:5px; padding-bottom:5px; font-size:17px">
                                            {{ __('No Payments Found ....') }}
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

                                <!-- /.col-md-12 -->
                            </div>
                        </div>
                    </div>


                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->
        </section>

        <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal fade" id="paymentDeleteModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-danger">
                    <div class="modal-body">
                    <center> <strong>{{ __('Are you sure you want to delete Payment') }} {{$selected_payment?->payment_number}}?. Please note deleting the payment reverses the entire transaction</strong> </center> 
                    </div>
                    <form wire:submit.prevent="destroy()" >
                    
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


          <!-- Modal -->
          <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="modal4Label" data-backdrop-color="blue">
            <div class="modal-dialog mw-100 w-60" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal4Label"><i class="fas fa-plus"></i> {{ __('Record bulk payment') }} <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                    </div>
                    <form wire:submit.prevent="recordPayment()" >
                    <div class="modal-body">
                        <p>{{ __('Record all bulk payments received from your customers to offset pending invoices OR sent to vendors to offset pending bills.') }}</p>
                      
                        <h5 class="underline mt-10">{{ __('Select Source / Destination') }}</h5>
                        <div class="mb-10">
                            <label class="radio-inline">
                                <input type="radio" wire:model.debounce.300ms="source_destination" value="Customer" name="optradio" >{{ __('Customer') }}
                                </label>
                            <label class="radio-inline">
                                <input type="radio" wire:model.debounce.300ms="source_destination" value="Vendor" name="optradio">{{ __('Vendor') }}
                            </label>
                            @error('source_destination') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                     
                            <div class="row">
                                <div class="col-md-6">
                                    @if ($source_destination == "Customer")
                                        <div class="form-group">
                                            <label for="name">{{ __('Customers') }}<span class="required" style="color: red">*</span></label>
                                            <select  class="form-control" wire:model.debounce.300ms="selectedCustomer" required>
                                                <option value="">{{ __('Select Customer') }}</option>
                                                @foreach ($customers as $customer)
                                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedCustomer') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                        </div>
                                    @elseif($source_destination == "Vendor")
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
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Date Of Payment') }}<span class="required" style="color: red">*</span></label>
                                        <input type="date" class="form-control" wire:model.debounce.300ms="date" placeholder="{{ __('Enter Date') }}" required >
                                        @error('date') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                   
                                </div>
                              
                            </div>
          
                      
                        <div class="row">
                                <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Currencies') }}<span class="required" style="color: red">*</span></label>
                                   <select  class="form-control" wire:model.debounce.300ms="selectedCurrency" required>
                                    <option value="">{{ __('Select Currency') }}</option>
                                        @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}">{{ $currency->name }} ({{ $currency->symbol }}) {{ $currency->fullname }}</option>                                              
                                        @endforeach
                                   </select>
                                    @error('selectedCurrency') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                                @if (!is_null($selectedCurrency))
                                @if (Auth::user()->employee->company)
                                    @if ($selectedCurrency != Auth::user()->employee->company->currency_id)
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="customer">{{ __('Conversion Rate') }}<span class="required" style="color: red">*</span></label>
                                            <input type="number" step="any" min="0" class="form-control" wire:model.debounce.300ms="exchange_rate"  placeholder="{{ __('Exchange Rate') }}" required>
                                            @error('exchange_rate') <span class="text-danger error">{{ $message }}</span>@enderror
                                            <small>{{$exchange_amount ? "The converted amount is: ".$exchange_amount : ""}}</small>
                                        </div> 
                                    </div>
                                    @endif
                                @endif
                            @endif 
                            </div>
                            <div class="col-md-4">
                                @if ($source_destination == "Customer")
                                    <div class="form-group">
                                        <label for="country">{{ __('Receiving Accounts') }}<span class="required" style="color: red">*</span> </label>
                                        <select wire:model.debounce.300ms="selectedAccount" class="form-control" required>
                                            <option value="">{{ __('Select Receiving Account') }}</option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->picker_label }}</option>    
                                                @endforeach
                                        </select>
                                        @include('partials.account-sitting-balance', ['accounts' => $accounts, 'selected' => $selectedAccount])
                                        @error('selectedAccount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                 @elseif($source_destination == "Vendor")   
                                    <div class="form-group">
                                        <label for="country">{{ __('Sending Accounts') }}<span class="required" style="color: red">*</span> </label>
                                        <select wire:model.debounce.300ms="selectedAccount" class="form-control" required>
                                            <option value="">{{ __('Select Sending Account') }}</option>
                                                @foreach ($accounts as $account)
                                                    <option value="{{ $account->id }}">{{ $account->picker_label }}</option>    
                                                @endforeach
                                        </select>
                                        @include('partials.account-sitting-balance', ['accounts' => $accounts, 'selected' => $selectedAccount])
                                        @error('selectedAccount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                        
                            <div class="col-md-4">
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
                      
                       
                            @foreach ($inputs as $key => $value)
                            <div class="row">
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
                        </div>
                            @endforeach
                       
    
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-rounded" style="float: right" wire:click.prevent="add({{$i}})"> <i class="fa fa-plus"></i>{{ __('Denomination') }}</button>
                                    </div>
                                </div>
                            </div>

                        @elseif ($mode_of_payment == "OTHER")
                        <div class="form-group">
                            <label for="">{{ __('Specify Other') }}</label>
                            <textarea wire:model.debounce.300ms="specify_other" class="form-control" cols="30" rows="2"></textarea>
                        </div>
                    
                        @endif
                     
                        <div class="row">
                            @if ($mode_of_payment == "OTHER")
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Value') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Value') }}" required >
                                    @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @else   
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">{{ __('Amount') }}<span class="required" style="color: red">*</span></label>
                                    <input type="number" step="any" class="form-control" wire:model.debounce.300ms="amount" placeholder="{{ __('Enter Amount') }}" required >
                                    @error('amount') <span class="error" style="color:red">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            @endif
                           <div class="col-md-6">
                            <div class="form-group">
                                <label for="">{{ __('Memo / Notes (Optional)') }}</label>
                                <textarea class="form-control" wire:model.debounce.300ms="notes" cols="30" rows="5"></textarea>
                                @error('notes') <span class="error" style="color:red">{{ $message }}</span> @enderror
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

    </div>
