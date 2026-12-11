<div>
    <div id="invoice">
        <x-loading/>
        <div class="toolbar hidden-print">
            <div class="text-end">
                <button type="button" onclick="goBack()" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-arrow-left" style="color:black"></i> {{ __('Back') }}</button>
                {{-- <a href="#" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-envelope" style="color:red"></i> Send</a> --}}
                @if (isset($selectedVendor) && (isset($selectedType) && $selectedType == "Outstanding Bills"))
                <a href="{{route('vendor_statements.print.outstanding',['selectedVendor' => $selectedVendor, 'selectedType' => $selectedType, 'party' => $party])}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-print" style="color:black"></i> {{ __('Print') }}</a>
                <a href="{{route('vendor_statements.pdf.outstanding',['selectedVendor' => $selectedVendor, 'selectedType' => $selectedType, 'party' => $party])}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-file-pdf-o" style="color:red"></i> {{ __('Export as PDF') }}</a>
                <a href="{{route('vendor_statements.email.outstanding',['selectedVendor' => $selectedVendor, 'selectedType' => $selectedType, 'party' => $party])}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-envelope" style="color:red"></i> {{ __('Send Email') }}</a>
                @elseif(isset($selectedVendor) && (isset($selectedType) && in_array($selectedType, ["Account Activity", "Trip Settlement"])) && isset($from) && isset($to))
                <a href="{{route('vendor_statements.print.account',['selectedVendor' => $selectedVendor, 'selectedType' => $selectedType, 'from' => $from, 'to' => $to, 'party' => $party])}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-print" style="color:black"></i> {{ __('Print') }}</a>
                <a href="{{route('vendor_statements.pdf.account',['selectedVendor' => $selectedVendor, 'selectedType' => $selectedType, 'from' => $from, 'to' => $to, 'party' => $party])}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-file-pdf-o" style="color:red"></i> {{ __('Export as PDF') }}</a>
                <a href="{{route('vendor_statements.email.account',['selectedVendor' => $selectedVendor, 'selectedType' => $selectedType, 'from' => $from, 'to' => $to, 'party' => $party])}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-envelope" style="color:red"></i> {{ __('Send Email') }}</a>
                @endif
            </div>
            <hr>
        </div>
        <div class="invoice overflow-auto">
            @include('includes.messages')
            <div style="min-width: 600px">
                <header>
                    <div class="row">
                        <div class="col">
                            <a href="javascript:;"><img src="{{asset('images/uploads/'.$company->logo)}}" width="150" alt=""></a>               
                        </div>
                        <div class="col company-details">
                            <h4 class="name" >
                                <a target="_blank" href="javascript:;" style="color:  {{Auth::user()->employee->company ? Auth::user()->employee->company->color : Auth::user()->company->color }}">
                                    {{$company->name}}
                                </a>
                            </h4>
                            <div>{{$company->street_address}} {{$company->suburb}} <br>
                                {{$company->city}}, {{$company->country}}</div>
                            <div>
                                {{$company->phonenumber}}
                                @if ($company->second_phonenumber)
                                | {{$company->second_phonenumber}}
                                @endif
                                @if ($company->third_phonenumber)
                                | {{$company->third_phonenumber}}
                                @endif
                            </div>
                          
                            
                            <div>{{$company->email}}</div>
                            @if ($company->second_email)
                            <div>{{$company->second_email}}</div>
                            @endif
                            @if ($company->third_email)
                            <div>{{$company->third_email}}</div>
                            <br>
                            @endif
                            <div>
                                @if (isset($company->vat_number))
                                    VAT No.: {{$company->vat_number}}
                                @endif
                            </div>
                            <div>
                                @if (isset($company->tin_number))
                                    TIN.: {{$company->tin_number}}
                                @endif
                            </div>
                            <br>
                            <h4 class="to" >{{ __('Statement Of Account') }}</h4>
                            <div> <strong>{{$selectedType}}</strong></div>
                            <br>
                        </div>
                    </div>
                </header>
                @php
                    $currencies = App\Models\Currency::all();
                    $billed_currencies = App\Models\Bill::where($partyColumn ?? 'vendor_id',$vendor->id)->where('authorization','approved')->get()->pluck('currency_id')->toArray();
                @endphp
                @if ($selectedType == "Trip Settlement")
                    <div style="margin-bottom:6px;"><span class="text-gray-light">{{ __('TRANSPORTER:') }}</span> <strong>{{ $vendor->name }}</strong></div>
                    @include('vendor_statements._transporter_settlement', ['settlement' => $settlement, 'links' => true])
                @else
                @foreach ($currencies as $currency)
                    @if (isset($billed_currencies))
                    @if (in_array($currency->id, $billed_currencies))
        
                @if ($selectedType == "Outstanding Bills")
                <main>
                    <div class="row contacts">
                        <div class="col invoice-to" >
                            <div class="text-gray-light">{{ __('BILL TO:') }}</div>
                            <h5 class="to">{{$vendor->name}}</h5>
                            <div class="address" >
                                {{$vendor->street_address}}
                                @if ($vendor->suburb)
                                    {{$vendor->suburb ? $vendor->suburb."," : ""}} <br>
                                @endif 
                                {{$vendor->city ? $vendor->city."," : ""}} {{$vendor->country}}
                            </div>
                            <div class="email"><a href="mailto:{{$vendor->email}}">{{$vendor->email}}</a>
                            </div>
                        </div>
                        <div class="col invoice-details">
                            <h5 class="to" >{{$currency->fullname}} {{$currency->name}}</h5>
                            <div class="date" style="padding-bottom: 3px"> <strong>{{ __('As of') }} {{date('F j, Y')}}</strong> </div>
                          
                            @php
                                $balance = App\Models\Bill::where($partyColumn ?? 'vendor_id',$vendor->id)->where('currency_id',$currency->id)
                                ->where('authorization','approved')
                                ->where('status', 'Unpaid')
                                ->orWhere($partyColumn ?? 'vendor_id',$vendor->id)->where('currency_id',$currency->id)
                                ->where('authorization','approved')
                                ->where('status', 'Partial')
                                ->get()->sum('balance');
                            @endphp

                            @if (isset($balance))
                            <div class="date" style="padding-bottom: 3px" ><strong>{{ __('Outstanding Balance (') }}{{$currency->name}})</strong> {{$currency->symbol}}{{$balance}}</div>
                            @endif
                        </div>
                    </div> 
                    <table>
                        <thead>
                            <tr>
                                <th class="text-center"><strong>{{ __('Bill#') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Bill Date') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Due Date') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Currency') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Total') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Paid') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Due') }}</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bills->where('currency_id', $currency->id) as $bill)
                            @php
                            $expiry = $bill->due_date;
                            $now = new DateTime();
                            $expiry_date = new DateTime($expiry);
                            @endphp
                                 <tr>
                                    <td class="text-center"> <a href="{{ route('bills.show',$bill->id) }}">{{ $bill->bill_number}}</a> </td>
                                    <td class="text-center">{{ $bill->bill_date ? date('F j, Y', strtotime($bill->bill_date)) : '' }} </td>
                                    <td class="text-center">{{ $bill->due_date ? date('F j, Y', strtotime($bill->due_date)) : '' }}
                                         @if ($bill->due_date && $now >= $expiry_date)
                                        Overdue
                                    @endif
                                    </td>
                                    <td class="text-center"> {{$bill->currency ? $bill->currency->name : ""}}</td>
                                    <td class="text-center">
                                        @if ($bill->total)
                                        {{ $bill->currency ? $bill->currency->symbol : "" }}{{number_format($bill->total,2)}}        
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($bill->payments)
                                        {{ $bill->currency ? $bill->currency->symbol : "" }}{{number_format($bill->payments->sum('amount'),2)}}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($bill->balance)
                                        {{ $bill->currency ? $bill->currency->symbol : "" }}{{number_format($bill->balance,2)}}        
                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                           
                        </tbody>
                        <tfoot>
                            @php
                                $balance = App\Models\Bill::where($partyColumn ?? 'vendor_id',$vendor->id)->where('currency_id',$currency->id)
                                ->where('status', 'Unpaid')
                                ->where('authorization','approved')
                                ->orWhere($partyColumn ?? 'vendor_id',$vendor->id)->where('currency_id',$currency->id)
                                ->where('authorization','approved')
                                ->where('status', 'Partial')
                                ->get()->sum('balance');
                            @endphp
                         @if (isset($balance))
                         <tr>
                             <td colspan="3" ></td>
                             <td colspan="3" class="text-center">{{ __('Outstanding Balance (') }}{{$currency->name}})</td>
                             <td class="text-center">  {{$currency->symbol}}{{number_format($balance,2)}}</td>
                         </tr>
                         @endif
                           
                          
                        </tfoot>
                    </table>
                   
                </main>
                @elseif ($selectedType == "Account Activity")
                @php
                    $data = $statementByCurrency[$currency->id] ?? null;
                @endphp
                @if ($data)
                <main>
                    <div class="row contacts">
                        <div class="col invoice-to" >
                            <div class="text-gray-light">{{ __('BILL TO:') }}</div>
                            <h4 class="to">{{$vendor->name}}</h4>
                            <div class="address" >
                                {{$vendor->street_address}}
                                @if ($vendor->suburb)
                                    {{$vendor->suburb ? $vendor->suburb."," : ""}} <br>
                                @endif
                                {{$vendor->city ? $vendor->city."," : ""}} {{$vendor->country}}
                            </div>
                            <div class="email"><a href="mailto:{{$vendor->email}}">{{$vendor->email}}</a>
                            </div>
                        </div>
                        <div class="col invoice-details">
                            <h5 class="to" >{{$currency->fullname}} {{$currency->name}}</h5>
                            <div class="date" style="padding-bottom: 3px"> <strong>{{ __('From:') }} </strong>{{ date('F j, Y', strtotime($from)) }}</div>
                            <div class="date" style="padding-bottom: 3px"> <strong>{{ __('To:') }} </strong>{{ date('F j, Y', strtotime($to)) }}</div>
                            <hr>
                                    <div class="date" style="padding-bottom: 3px" ><strong>{{ __('Opening Balance(') }}{{$currency->name}}) on {{ date('F j, Y', strtotime($from)) }}</strong> {{$currency->symbol}}{{ number_format($data['opening_balance'],2) }}</div>

                                    <div class="date" style="padding-bottom: 3px" ><strong>{{ __('Billed(') }}{{$currency->name}})</strong> {{$currency->symbol}}{{ number_format($data['total_billed'],2) }}</div>
                                    <div class="date" style="padding-bottom: 3px" ><strong>{{ __('Paid(') }}{{$currency->name}})</strong> {{$currency->symbol}}{{ number_format($data['total_paid'],2) }}</div>

                                        <div class="date" style="padding-bottom: 3px" ><strong>{{ __('Closing Balance(') }}{{$currency->name}}) on {{ date('F j, Y', strtotime($to)) }}</strong> {{$currency->symbol}}{{ number_format($data['closing_balance'],2) }}</div>

                        </div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <td colspan="2"  class="text-center"><strong>{{ date('F j, Y', strtotime($from)) }}</strong></td>
                                <td colspan="3" class="text-center"><strong>{{ __('Opening Balance') }} {{ $currency->name }}</strong></td>
                                <td  class="text-center"><strong>{{ $currency->symbol }}{{  number_format($data['opening_balance'],2) }}</strong></td>
                            </tr>
                            <tr>
                                <th class="text-center"><strong>{{ __('Date') }}</strong></th>
                                <th class="text-center"> <strong>{{ __('Item') }}</strong></th>
                                <th class="text-center"> <strong>{{ __('Currency') }}</strong></th>
                                <th class="text-center"> <strong>{{ __('Amount') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Bill Bal') }}</strong></th>
                                <th class="text-center"><strong>{{ __('Accrual Balance') }}</strong></th>
                        </thead>
                        <tbody>
                            @foreach ($data['results'] as $result)
                                    <tr>
                                        <td class="text-center">{{ date('F j, Y', strtotime($result->transaction_date)) }}</td>
                                        <td class="text-center">
                                                @php
                                                    if ($result->transaction_type === 'bill') {
                                                        $bill = \App\Models\Bill::where('bill_number', $result->number)
                                                                    ->where('authorization', 'approved')
                                                                    ->first();
                                                        // use $bill
                                                    } elseif ($result->transaction_type === 'payment') {
                                                        $payment = \App\Models\Payment::where('payment_number', $result->number)
                                                                    ->first();
                                                        // use $payment
                                                    } elseif ($result->transaction_type === 'debit_note') {
                                                        $debit_note = \App\Models\DebitNote::where('debit_note_number', $result->number)
                                                                    ->where('authorization', 'approved')
                                                                    ->first();
                                                        // use $debit_note
                                                    }
                                                @endphp
                                                @if ($result->transaction_type === 'supplier_journal')
                                                    @include('vendor_statements._supplier_journal_row', ['result' => $result])
                                                @elseif ($result->transaction_type === 'customer_settlement')
                                                    @include('vendor_statements._customer_settlement_row', ['result' => $result])
                                                @elseif ($result->transaction_type === 'bill')
                                                    <a href="{{ route('bills.show',$bill->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{ __('Bill#') }} {{ $result->number }} </a><br>
                                                    {{ __('Due') }} {{ $bill->due_date }}
                                                @elseif ($result->transaction_type === 'debit_note' && isset($debit_note))
                                                    Debit Note# {{ $result->number }}
                                                    @if ($debit_note->bill)
                                                        for
                                                        <a href="{{ route('bills.show', $debit_note->bill->id) }}"
                                                           target="_blank" rel="noopener noreferrer" style="color: blue">
                                                            {{ __('Bill#') }} {{ $debit_note->bill->bill_number }}
                                                        </a>
                                                    @endif
                                                @elseif ($result->transaction_type === 'payment')
                                                <a href="{{ route('payments.show',$payment->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{ $result->number }}</a> {{ __('Payment') }}
                                                @if (isset($payment->bill))
                                                    made for <a href="{{ route('bills.show',$payment->bill->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{ __('Bill#') }} {{ $payment->bill ? $payment->bill->bill_number : "" }} </a>
                                                @else
                                                    @if ($payment->bill_payments->count()> 0)
                                                            made for
                                                            @foreach ($payment->bill_payments as $bill_payment)
                                                                <a href="{{ route('bills.show',$bill_payment->bill->id) }}" target="_blank" rel="noopener noreferrer" style="color: blue">{{ __('Bill#') }} {{ $bill_payment->bill ? $bill_payment->bill->bill_number : "" }} </a>
                                                                @if (!$loop->last)
                                                                    ,
                                                                @endif

                                                            @endforeach
                                                    @endif
                                                @endif
                                                    <br>
                                                    {{ $payment->notes }}
                                                @endif
                                        </td>
                                        <td class="text-center">{{ $currency->name}}</td>
                                        <td class="text-center">{{ $currency->symbol}}{{ number_format($result->amount,2) }}</td>
                                        <td class="text-center">{{ $currency->symbol}}{{ number_format($result->balance,2) }}</td>
                                        <td class="text-center">{{ $currency->symbol}}{{ number_format($result->accrual_balance,2) }}</td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="2"  class="text-center"><strong>{{ date('F j, Y', strtotime($to)) }}</strong></td>
                                    <td colspan="3" class="text-center"><strong>{{ __('Closing Balance') }} {{ $currency->name }}</strong></td>
                                    <td  class="text-center"><strong>{{ $currency->symbol }}{{  number_format($data['closing_balance'],2) }}</strong></td>
                                </tr>

                        </tbody>
                    </table>

                </main>
                @endif
                @endif
                @endif
                @endif
                @endforeach
                @endif
             {{-- <center> <footer>{{$company->bill_footer}}</footer></center>   --}}
            </div>
            <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
            <div></div>
        </div>
    </div>
</div>
