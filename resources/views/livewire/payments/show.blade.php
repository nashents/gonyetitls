
<div>
    <div class="row mt-30">
    <div class="col-md-10 col-md-offset-1">
        <!-- /.row -->
        <ul class="nav nav-tabs nav-justified" role="tablist">
            <li role="presentation" class="active"><a href="#basic" aria-controls="basic" role="tab" data-toggle="tab">{{ __('Payment Details') }}</a></li>
            <li role="presentation" ><a href="#documents" aria-controls="documents" role="tab" data-toggle="tab">{{ __('Documents') }}</a></li>
        </ul>
        <div class="tab-content bg-white p-15">
            <div role="tabpanel" class="tab-pane active" id="basic">
                <table class="table table-striped">

                    <tbody class="text-center line-height-35 ">
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Date') }}</th>
                            <td class="w-20 line-height-35"> {{Carbon\Carbon::parse($payment->date)->format('d M Y')}}</td>
                        </tr>
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('RecordedBy') }}</th>
                            <td class="w-20 line-height-35"> {{$payment->user ? $payment->user->name : ""}} {{$payment->user ? $payment->user->surname : ""}}</td>
                        </tr>
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Description') }}</th>
                            <td class="w-20 line-height-35"> 
                                @if ($payment->invoice)
                                    {{$payment->customer ? $payment->customer->name : ""}} Payment for invoice# <a href="{{route('invoices.show',$payment->invoice->id)}}" style="color: blue">{{$payment->invoice ? $payment->invoice->invoice_number : ""}}</a> <br>
                                @elseif ($payment->invoice_payment)
                                    {{$payment->customer ? $payment->customer->name : ""}} Setoff payment for invoice# <a href="{{ route('invoices.show',$payment->invoice_payment->invoice_id) }}" style="color:blue">{{$payment->invoice_payment->invoice ? $payment->invoice_payment->invoice->invoice_number : ""}}</a>
                                @elseif($payment->bill)
                                    Bill# <a href="{{route('bills.show',$payment->bill->id)}}" style="color: blue">{{$payment->bill ? $payment->bill->bill_number : ""}}</a> {{ __('Payment to') }} {{$payment->vendor ? $payment->vendor->name : ""}} <br>
                                @elseif ($payment->customer && !$payment->invoice_payment)
                                    @php
                                        $customer_account = App\Models\Account::find($payment->customer_account_id);
                                    @endphp
                                    <a href="{{ route('customers.show',$payment->customer->id) }}" style="color:blue">{{$payment->customer ? $payment->customer->name : ""}}</a> {{ __('payment into') }}
                                    @if ($customer_account)
                                        <a href="{{ route('accounts.show',$customer_account->id) }}" style="color: blue">{{ $customer_account->name }}</a> {{ __('customer account') }}
                                    @endif
                                    <br>
                                @elseif ($payment->recovery)
                                    Recovery# <a href="{{ route('recoveries.show',$payment->recovery->id) }}" style="color:blue">{{$payment->recovery ? $payment->recovery->recovery_number : ""}}</a> {{ __('payment.') }} <br>
                                @endif
                                @if ($payment->description)
                                    {{$payment->description}}
                                @endif
                            </td>
                        </tr> 
                        @if ($payment->mode_of_payment)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Mode Of Payment') }}</th>
                                <td class="w-20 line-height-35">{{$payment->mode_of_payment}}</td>
                            </tr>
                            @if ($payment->mode_of_payment == "OTHER")
                                <tr>
                                    <th class="w-10 text-center line-height-35">{{ __('Other Explanation') }}</th>
                                    <td class="w-20 line-height-35">{{$payment->specify_other}}</td>
                                </tr>
                            @endif
                            @if ($payment->mode_of_payment == "Bank Payment" || $payment->mode_of_payment == "Credit Card" || $payment->mode_of_payment == "Paypal")
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Bank Account') }}</th>
                                <td class="w-20 line-height-35">{{$payment->bank_account ? $payment->bank_account->name : ""}} {{$payment->bank_account ? $payment->bank_account->account_number : ""}}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Reference Number') }}</th>
                                <td class="w-20 line-height-35">{{$payment->reference_code }}</td>
                            </tr>
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Proof Of Payment') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($payment->pop)
                                    <a href="{{ asset('myfiles/documents/'.$payment->pop) }}"><i class="fas fa-file"></i>{{ $payment->pop }}</a>
                                    @endif
                                </td>
                            </tr>
                           
                            @endif
                        @endif
                          
                          
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Account') }}</th>
                            <td class="w-20 line-height-35">{{$payment->account ? $payment->account->name : ""}}</td>
                        </tr>
                        <tr>
                            <th class="w-10 text-center line-height-35">{{ __('Category') }}</th>
                            <td class="w-20 line-height-35">
                                @if ($payment->transaction_category)
                                {{$payment->transaction_category}}
                                @elseif($payment->invoice)
                                Invoice# <a href="{{route('invoices.show',$payment->invoice->id)}}" style="color: blue">{{$payment->invoice ? $payment->invoice->invoice_number : ""}}</a> | Payment from {{$payment->customer ? $payment->customer->name : ""}}<br>
                                @elseif($payment->bill)
                                Bill# <a href="{{route('bills.show',$payment->bill->id)}}" style="color: blue">{{$payment->bill ? $payment->bill->bill_number : ""}}</a> {{ __('Payment to') }} {{$payment->vendor ? $payment->vendor->name : ""}} <br>
                                @endif
                            </td>
                        </tr>
                          
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Currency') }}</th>
                                <td class="w-20 line-height-35">{{$payment->currency ? $payment->currency->name : ""}}</td>
                            </tr>
                            @if ($payment->exchange_rate)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Currency conversion:') }}</th>
                                <td class="w-20 line-height-35"> {{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : "" }} {{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : "" }}{{ number_format($payment->exchange_amount,2)}} @ {{$payment->exchange_rate}} </td>
                            </tr> 
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Amount') }}</th>
                                <td class="w-20 line-height-35">
                                    @if ($payment->amount)
                                    {{ $payment->currency ? $payment->currency->symbol : "" }}{{ number_format($payment->amount,2)}}
                                    @endif
                                </td>
                            </tr>
                            @if ($payment->isCrossCurrency())
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Amount Received') }}</th>
                                <td class="w-20 line-height-35">
                                    {{ $payment->paid_currency ? $payment->paid_currency->name : "" }} {{ $payment->paid_currency ? $payment->paid_currency->symbol : "" }}{{ number_format($payment->paid_amount,2)}}
                                    @if (is_numeric($payment->paid_exchange_rate) && $payment->paid_exchange_rate != 1)
                                        @ {{ $payment->paid_exchange_rate }}
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @if ($payment->exchange_amount)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Total in') }} {{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->name : "" }}</th>
                                <td class="w-20 line-height-35">{{ Auth::user()->employee->company->currency ? Auth::user()->employee->company->currency->symbol : "" }}{{number_format($payment->exchange_amount,2)}}</td>
                            </tr> 
                            @endif
                            @if ($payment->mode_of_payment == "CASH")
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Denomitions') }}</th>
                                <td class="w-20 line-height-35">@if ($payment->denominations->count()>0)
                                    @foreach ($payment->denominations as $denomination)
                                    {{ $denomination->quantity }} {{ $payment->currency ? $payment->currency->symbol : "" }}{{ $denomination->denomination }} Note(s) ,
                                    @endforeach        

                                @endif
                            </td>
                            </tr>
                            @endif

                            @if (in_array($payment->transaction_category, ['Customer Deposits', 'Vendor Payments']))
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Drawdown Balance') }}</th>
                                <td class="w-20 line-height-35">{{ $payment->currency ? $payment->currency->symbol : "" }}{{ number_format($payment->drawdown_balance ?? 0, 2) }}</td>
                            </tr>
                            @if (!is_null($deposit_available))
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Available On This Payment') }}</th>
                                <td class="w-20 line-height-35">{{ $payment->currency ? $payment->currency->symbol : "" }}{{ number_format($deposit_available, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Drawdown Transactions') }}</th>
                                <td class="w-20 line-height-35">
                                    @php
                                        $drawdowns = $payment->transaction_category === 'Customer Deposits'
                                            ? $payment->invoice_payments
                                            : $payment->bill_payments;
                                    @endphp
                                    @if ($drawdowns->count() > 0)
                                        <table class="table table-bordered table-condensed" style="margin: 0 auto;">
                                            <thead>
                                                <tr>
                                                    <th>{{ $payment->transaction_category === 'Customer Deposits' ? 'Invoice#' : 'Bill#' }}</th>
                                                    <th>{{ __('Amount Drawn') }}</th>
                                                    <th>{{ __('Source') }}</th>
                                                    <th>{{ __('Date') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($drawdowns as $drawdown)
                                                <tr>
                                                    <td>
                                                        @if ($payment->transaction_category === 'Customer Deposits')
                                                            @if ($drawdown->invoice)
                                                            <a href="{{ route('invoices.show', $drawdown->invoice->id) }}" style="color: blue">{{ $drawdown->invoice->invoice_number }}</a>
                                                            @elseif ($drawdown->settled_debtor_journal)
                                                            Debtors Journal {{ $drawdown->settled_debtor_journal->journal_number }}
                                                            @else
                                                            <em>{{ __('Invoice deleted') }}</em>
                                                            @endif
                                                        @else
                                                            @if ($drawdown->bill)
                                                            <a href="{{ route('bills.show', $drawdown->bill->id) }}" style="color: blue">{{ $drawdown->bill->bill_number }}</a>
                                                            @elseif ($drawdown->settled_supplier_journal)
                                                            Suppliers Journal {{ $drawdown->settled_supplier_journal->journal_number }}
                                                            @else
                                                            <em>{{ __('Bill deleted') }}</em>
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td>{{ $payment->currency ? $payment->currency->symbol : "" }}{{ number_format($drawdown->amount, 2) }}</td>
                                                    <td>{{ ucfirst($drawdown->source) }}</td>
                                                    <td>{{ Carbon\Carbon::parse($drawdown->created_at)->format('d M Y') }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <span class="label label-success">{{ __('Untouched - no drawdown transactions recorded against this') }} {{ $payment->transaction_category === 'Customer Deposits' ? 'deposit' : 'prepayment' }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endif

                            @if ($payment->notes)
                            <tr>
                                <th class="w-10 text-center line-height-35">{{ __('Notes') }}</th>
                                <td class="w-20 line-height-35">
                                   
                                    {{$payment->notes}}
                                    
                                </td>
                            </tr>
                            @endif
                    </tbody>
                </table>
              
            </div>
            <div role="tabpanel" class="tab-pane" id="documents">
                @livewire('documents.index', ['id' => $payment->id,'category' =>'payment'])
              </div>

              <div class="row">
                <div class="col-md-12">
                    <div class="pull-right mt-10" >
                       @if ($payment->vendor_id)
                       <a href="{{ route('remittance_advice.preview', ['payment' => $payment->id]) }}" class="btn bg-info btn-wide btn-rounded" style="margin-right:10px;"><i class="fa fa-file-text"></i> {{ __('Remittance Advice') }}</a>
                       @endif
                       <a onclick="goBack()" class="btn bg-gray btn-wide btn-rounded"><i class="fa fa-arrow-left"></i> {{ __('Back') }}</a>
                    </div>
                </div>
                </div>

            <!-- /.section-title -->
        </div>
    </div>
    </div>
</div>
