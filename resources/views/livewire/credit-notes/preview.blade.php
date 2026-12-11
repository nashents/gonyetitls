<div>
    <div id="print-area">
    <div id="invoice">
        <x-loading/>
        <div class="toolbar hidden-print">
            <div class="text-end">
                <button type="button" onclick="goBack()" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-arrow-left" style="color:black"></i> {{ __('Back') }}</button>

                {{-- ── FISCALIZE / STATUS BUTTON (approved credit notes only) ── --}}
                @if($fiscalStatus === 'approved')
                    <span class="btn btn-success btn-wide btn-rounded" style="cursor:default"><i class="fa fa-check-circle"></i> {{ __('Fiscalised') }}</span>
                @elseif(! $this->fiscalEnabled)
                    {{-- No active fiscal integration: nothing to fiscalise through. --}}
                @elseif($fiscalStatus === 'pending')
                    <button type="button" wire:click="pollFiscalStatus" wire:loading.attr="disabled" wire:target="pollFiscalStatus" class="btn btn-warning btn-wide btn-rounded">
                        <span wire:loading.remove wire:target="pollFiscalStatus"><i class="fa fa-refresh"></i> {{ __('Check Fiscal Status') }}</span>
                        <span wire:loading wire:target="pollFiscalStatus"><span class="spinner-border spinner-border-sm"></span> {{ __('Checking...') }}</span>
                    </button>
                @elseif($credit_note->authorization === 'approved')
                    <button type="button" wire:click="fiscalizeCreditNote" wire:loading.attr="disabled" wire:target="fiscalizeCreditNote"
                            class="btn {{ $fiscalStatus === 'failed' ? 'btn-danger' : 'btn-default border-primary' }} btn-wide btn-rounded">
                        <span wire:loading.remove wire:target="fiscalizeCreditNote">
                            @if($fiscalStatus === 'failed')
                                <i class="fa fa-refresh"></i> {{ __('Retry Fiscalize') }}
                            @else
                                <i class="fa fa-receipt" style="color:red"></i> {{ __('Fiscalize Credit Note') }}
                            @endif
                        </span>
                        <span wire:loading wire:target="fiscalizeCreditNote"><span class="spinner-border spinner-border-sm" role="status"></span> {{ __('Fiscalizing...') }}</span>
                    </button>
                @endif

                @if($fiscalStatus === 'approved' && $fiscalPdfFile)
                    <button type="button" wire:click="downloadFiscalPdf" class="btn btn-default border-success btn-wide btn-rounded"
                            title="The fiscal provider's own copy of this credit note, in its standard layout">
                        <i class="fa fa-file-pdf-o" style="color:green"></i> {{ __('Provider Fiscal Copy') }}
                    </button>
                @endif
                {{-- <a href="#" wire:click="sendEmail({{$credit_note->id}})" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-envelope" style="color:red"></i> Send</a> --}}
               <a href="javascript:void(0)" onclick="printSection()" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-print" style="color: black"></i> {{ __('Print') }}</a>
                <a href="{{route('credit_notes.pdf', $credit_note->id)}}" class="btn btn-default border-primary btn-wide btn-rounded"><i class="fa fa-file-pdf-o" style="color:red"></i> {{ __('Export as PDF') }}</a>
            </div>
            <hr>
            @if($fiscalMessage)
                <div class="alert mt-2 mb-2 py-2 {{ $fiscalMessageType === 'success' ? 'alert-success' : ($fiscalMessageType === 'error' ? 'alert-danger' : 'alert-warning') }}" role="alert">
                    {{ $fiscalMessage }}
                </div>
            @elseif($fiscalStatus === 'failed' && $fiscalError)
                <div class="alert mt-2 mb-2 py-2 alert-danger" role="alert">{{ __('Fiscalisation failed:') }} {{ $fiscalError }}</div>
            @endif
        </div>
        <div class="invoice overflow-auto">
            <div style="min-width: 600px">
                <header>
                    <div class="row">
                        <div class="col">
                            <a href="javascript:;">
                                            <img src="{{asset('images/uploads/'.$company->logo)}}" width="200" alt="">
                                        </a>
                        </div>
                        <div class="col company-details">
                          
                            <h4 class="name" >
                                <a target="_blank" href="javascript:;" style="color:  {{$company->color ? $company->color : "#000000" }}">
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
                                {{ __('VAT No.:') }} {{$company->vat_number}}
                            </div>
                            <div>
                                {{ __('TIN.:') }} {{$company->tin_number}}
                            </div>
                            
                        </div>
                    </div>
                  
                    <div style="padding-top: 25px; padding-bottom:15px">
                        <center><h2>{{ $credit_note->isFiscalised() ? "FISCAL CREDIT NOTE" : "CREDIT NOTE" }}</h2></center>
                    </div>
                
                </header>
                <main>
                    <div class="row contacts">
                        <div class="col invoice-to" >
                            <div class="text-gray-light">{{ __('BILL TO:') }}</div>
                            <h6 class="to"> <strong>{{ __('Customer Name:') }} </strong> {{$credit_note->customer ? $credit_note->customer->name : ""}}</h6>
                          
                            <div class="address" >
                                <strong>{{ __('Customer Address:') }} </strong>
                                @if (isset($credit_note->customer->street_address) || isset($credit_note->customer->suburb))
                                 {{$credit_note->customer ? $credit_note->customer->street_address : ""}} {{$credit_note->customer ? $credit_note->customer->suburb : ""}}, <br>  
                                @endif
                                 {{$credit_note->customer ? $credit_note->customer->city : ""}} {{$credit_note->customer ? $credit_note->customer->country : ""}}
                            </div>
                         
                            @if (isset($credit_note->customer->email))
                            <div class="email">
                                <strong>{{ __('Customer Email:') }} </strong><a href="mailto:{{$credit_note->customer->email}}">{{$credit_note->customer->email}}</a>
                            </div>
                            @endif
                            @if (isset($credit_note->customer->email))
                            <div class="email">
                                <strong>{{ __('Customer Phonenumber:') }} </strong>{{$credit_note->customer->phonenumber}}
                            </div>
                            @endif
                            <div class="email">
                             
                                <strong>{{ __('Customer VAT No:') }}</strong> {{$credit_note->customer ? $credit_note->customer->vat_number : ""}}
                              
                            </div>
                            <div class="email">
                              
                                <strong>{{ __('Customer TIN No:') }}</strong> {{$credit_note->customer ? $credit_note->customer->tin_number : ""}}
                               
                            </div>
                        </div>
                        <div class="col invoice-details">
                            @if (Auth::user()->employee->company->fiscalize == TRUE)
                            <div class="date" style="padding-bottom: 3px"> <strong>{{ __('Document No.:') }}</strong> {{$credit_note->credit_note_number}}</div>
                            @else   
                            <div class="date" style="padding-bottom: 3px"> <strong>{{ __('Credit Note No.:') }}</strong> {{$credit_note->credit_note_number}}</div>
                            @endif
                            <div class="date" style="padding-bottom: 3px"> <strong>{{ __('Reference No.:') }}</strong> {{$credit_note->invoice ? $credit_note->invoice->invoice_number : ""}}</div>
                           
                            <div class="date" style="padding-bottom: 3px"><strong>{{ __('Date:') }}</strong> {{$credit_note->date}}</div>
                          
                            <div class="date" style="padding-bottom: 3px"><strong>{{ __('Currency:') }}</strong> {{$credit_note->currency ? $credit_note->currency->name : ""}}</div>
                        </div>
                    </div>

                      <table>
                        <thead>
                            <tr >
                                <th class="text-center"><strong>{{ __('HS Code') }}</strong></th>
                                <th class="text-center"> <strong>{{ __('Description') }}</strong></th>
                                <th class="text-right"><strong>{{ __('Qty') }}</strong></th>
                                <th class="text-right"><strong>{{ __('Price') }}</strong></th>
                                <th class="text-right"><strong>{{ __('Total') }}</strong><small>{{ __('(Excl)') }}</small></th>
                                <th class="text-right"><strong>{{ __('VAT Amount') }}</strong></th>
                                <th class="text-right"><strong>{{ __('Total') }}</strong><small>{{ __('(Incl)') }}</small></th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($credit_note_items as $credit_note_item)
                                 <tr>
                                    <td class="unit text-center">
                                        @if ($credit_note_item->tax && $credit_note_item->tax->hs_code)
                                            {{$credit_note_item->tax->hs_code}}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{$credit_note_item->description}}
                                    </td>
                                    <td class="unit text-right"> {{$credit_note_item->qty}}</td>
                                    <td class="unit text-right">
                                        @if ($credit_note_item->amount)
                                        {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note_item->amount,2)}}
                                        @endif
                                    </td>
                                    <td class="unit text-right">
                                        @if ($credit_note_item->subtotal)
                                            {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note_item->subtotal,2)}}
                                        @endif
                                    </td>
                                    <td class="unit text-right">
                                        {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note_item->tax_amount ?: 0,2)}}
                                    </td>
                                    <td class="unit text-right">
                                        {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note_item->subtotal_inclusive ?: $credit_note_item->amount,2)}}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center">{{ __('No items') }}</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6">{{ __('SUB-TOTAL') }} {{ $credit_note->currency ? $credit_note->currency->name : "" }} <small>{{ __('(Excl)') }}</small></td>
                                <td>
                                    {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note->subtotal,2)}}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">{{ __('VAT TOTAL') }}</td>
                                <td>
                                    {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note->tax_amount ?: 0,2)}}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6">{{ __('CREDIT NOTE TOTAL') }} {{ $credit_note->currency ? $credit_note->currency->name : "" }} </td>
                                <td>
                                    @if ($credit_note->total)
                                          {{ $credit_note->currency ? $credit_note->currency->symbol : "" }}{{number_format($credit_note->total,2)}}
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                    {{-- Same fiscal block as the credit note PDF / print views. --}}
                    @include('fiscal.verification', ['fiscalDocument' => $this->fiscalDocumentRecord])
                    <br>
                    @if ($credit_note->credit_note_reason)
                        <div class="notices">
                        <strong>{{ __('REASON FOR CREDIT:') }} </strong>{{$credit_note->credit_note_reason}}
                        </div>
                    @endif
                    @if ($credit_note->memo)
                        <div class="notices">
                            <div><strong>{{ __('Notes / Terms & Conditions') }}</strong></div>
                            <div class="notice">{{$credit_note->memo}}</div>
                        </div>
                    @endif
                  
                    <br>
                   
                </main>
             
                <center> 
                    <footer style=" bottom: 0px; left: 0px; right: 0px; ">
                        {{$credit_note->footer}}
                        @if ($company->show_branding ?? true)
                            <br>
                            <strong style="font-size: 18px;">{{ __('Powered By') }}</strong> <img src="{{asset('images/logo.png')}}" alt="" style="width: 20%; height:20%">
                        @endif
                    </footer>
                </center>  
            </div>
            <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
            <div></div>
        </div>
    </div>
    </div>
</div>
