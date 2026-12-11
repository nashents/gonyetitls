<div>
        <section class="section">
            <x-loading/>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel">
                                <div>
                                    @include('includes.messages')
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel">
                                            <div class="panel-heading">
                                                <div class="panel-title">
                                                    <h5>{{ __('Customer Statements') }}</h5>
                                                </div>
                                            </div>
                                            <div class="panel-body">
                                                <div class="row">
                                                    <form wire:submit.prevent="generateStatement()">
                                                	<div class="col-lg-3">
                                                	  <div class="input-group">
                                                		<span class="input-group-addon">
                                                            {{ __('Customers') }}
                                                        </span>
                                                        <select wire:model.debounce.300ms="selectedCustomer" class="form-control" aria-label="..." >
                                                                <option value="">{{ __('Select Customer') }}</option>
                                                                @foreach ($customers as $customer)
                                                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                                                @endforeach
                                                        </select>
                                                		</div>
                                                		<!-- /input-group -->
                                                	</div>
                                                	<!-- /.col-lg-6 -->
                                                	<div class="col-lg-3">
                                                		<div class="input-group">
                                                			<span class="input-group-addon">
                                                      {{ __('Type') }}
                                                      </span>
                                                      <select wire:model.debounce.300ms="selectedType" class="form-control" aria-label="..." >
                                                        <option value="">{{ __('Select Type') }}</option>
                                                        <option value="Outstanding Invoices">{{ __('Outstanding Invoices') }}</option>
                                                        <option value="Account Activity">{{ __('Account Activity') }}</option>
                                                      </select>
                                                		</div>
                                                		<!-- /input-group -->
                                                	</div>
                                                    @if (!is_null($selectedType) && $selectedType == "Account Activity" )
                                                    <div class="col-lg-2">
                                                		<div class="input-group">
                                                			<span class="input-group-addon">
                                                      {{ __('From') }}
                                                      </span>
                                                      <input type="date" wire:model.debounce.300ms="from" class="form-control" aria-label="...">
                                                		</div>
                                                		<!-- /input-group -->
                                                	</div>
                                                	<div class="col-lg-2">
                                                		<div class="input-group" style="margin-left:15px;">
                                                			<span class="input-group-addon">
                                                      {{ __('To') }}
                                                      </span>
                                                      <input type="date" wire:model.debounce.300ms="to" class="form-control" aria-label="...">
                                                		</div>
                                                		<!-- /input-group -->
                                                	</div> 
                                                    @endif
                                                    </form>
                                                </div>
                                                <!-- /.row -->
                                                <br>
                                                <br>
                                                @if (isset($invoices))
                                                    @if ($invoices->count()>0)
                                                <div class="row">
                                                    <div class="col-md-4">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="col-lg-2">
                                                            <div class="btn-group">
                                                                @if (isset($selectedCustomer) && (isset($selectedType) && $selectedType == "Outstanding Invoices"))
                                                                <a href="{{route('customer_statements.preview.outstanding',['selectedCustomer' => $selectedCustomer, 'selectedType' => $selectedType])}}" class="btn btn-default border-primary btn-wide btn-rounded" type="button"  aria-haspopup="true" aria-expanded="true">
                                                                    <i class="fas fa-file-invoice"></i> {{ __('Preview') }}
                                                                </a>
                                                                @elseif(isset($selectedCustomer) && (isset($selectedType) && $selectedType == "Account Activity") && isset($from) && isset($to))  
                                                                <a href="{{route('customer_statements.preview.account',['selectedCustomer' => $selectedCustomer, 'selectedType' => $selectedType, 'from' => $from, 'to' => $to])}}" class="btn btn-default border-primary btn-wide btn-rounded" type="button"  aria-haspopup="true" aria-expanded="true">
                                                                    <i class="fas fa-file-invoice"></i> {{ __('Preview') }}
                                                                </a>
                                                                @endif
                                                               
                                                            </div>
                                                            <!-- /input-group -->
                                                        </div>
                                                        <div class="col-lg-2">
                                                            <div class="btn-group">
                                                                @if (isset($selectedCustomer) && (isset($selectedType) && $selectedType == "Outstanding Invoices"))
                                                                <button type="buttom" wire:click="exportCustomerStatementExcel()" class="btn btn-default border-primary btn-wide btn-rounded" type="button"  aria-haspopup="true" aria-expanded="true">
                                                                   <i class="fas fa-download"></i> Excel
                                                                </button>
                                                                @endif
                                                            </div>
                                                            <!-- /input-group -->
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                    </div>
                                                </div>
                                                @endif
                                                @endif
                                                <!-- /.col-md-12 -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                           
                                <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">   
                                    @if ($selectedType == "Outstanding Invoices")
                                    <table id="invoicesTable" class="table table-striped table-bordered table-sm table-responsive" cellspacing="0" width="100%">
                                        <caption>{{ __('Outstanding Invoices for') }} {{ App\Models\Customer::find($selectedCustomer)->name }}</caption>
                                        <thead>
                                          <tr>
                                            <th class="th-sm">{{ __('Invoice#') }}
                                            </th>
                                            <th class="th-sm">{{ __('Customer') }}
                                            </th>
                                            <th class="th-sm">{{ __('Invoice Date') }}
                                            </th>
                                            <th class="th-sm">{{ __('Due Date') }}
                                            </th>
                                            <th class="th-sm">{{ __('Currency') }}
                                            </th>
                                            <th class="th-sm">{{ __('Invoice Total') }}
                                            </th>
                                            <th class="th-sm">{{ __('Amount Paid') }}
                                            </th>
                                            <th class="th-sm">{{ __('Amount Due') }}
                                            </th>
                                            <th class="th-sm">{{ __('Status') }}
                                            </th>
                                          </tr>
                                        </thead>
                                        @if ($invoices)
                                            @if ($invoices->count()>0)
                                        <tbody>
                                            @foreach ($invoices as $invoice)
                                                <tr>
                                                    
                                                    <td><a href="{{route('invoices.show',$invoice->id)}}" style="color: blue">{{$invoice->invoice_number}}</a></td>
                                                    <td>{{$invoice->customer ? $invoice->customer->name : ""}}</td>
                                                    <td>{{$invoice->date}}</td>
                                                    <td>{{$invoice->expiry}}</td>
                                                    <td>{{$invoice->currency ? $invoice->currency->name : ""}}</td>
                                                    <td>{{$invoice->currency ? $invoice->currency->symbol : ""}}{{number_format($invoice->total,2)}}</td>
                                                    <td>
                                                        @php
                                                            $sum = $invoice->payments->sum('amount');
                                                        @endphp
                                                        @if (isset($sum))
                                                             {{$invoice->currency ? $invoice->currency->symbol : ""}}{{number_format($sum,2)}}</td>
                                                        @endif
                                                       
                                                    <td>
                                                        @if ($invoice->balance)
                                                            {{$invoice->currency ? $invoice->currency->symbol : ""}}{{number_format($invoice->balance,2)}}
                                                        @endif
                                                    </td>
                                                    <td><span class="label label-{{($invoice->status == 'Paid') ? 'success' : (($invoice->status == 'Partial') ? 'warning' : 'danger') }}">{{ $invoice->status }}</span></td>
                                                  </tr>
                                          @endforeach
                                        </tbody>
                                        @else 
                                        <img style="padding-left: 35%; padding-top:7%; width:100% height:100%" src="{{asset('images/nodata.png')}}" alt="">
                                        @endif
                                        @else
                                           
                                            <div class="row">
                                                <center>
                                                    <img style="width:25%; height:25%;" src="{{asset('images/invoice.png')}}" alt="">
                                                    <h3>{{ __('Keep customers informed') }}</h3> 
                                                    <p>{{ __('Remind your customers about outstanding invoices or send details of their account activity.') }}</p>
                                                    <p>{{ __('Create a statement by selecting a customer and statement type from the form above.') }}</p>
                                                </center>
                                            </div>
                                         @endif
                                      </table>
                                    @endif
                                                                 
                                    
        
                                    <!-- /.col-md-12 -->
                                </div>
                        </div>
                    </div>


                </div>
                <!-- /.row -->
           
            </div>
            <!-- /.container-fluid -->
        </section>

          <!-- Modal -->


    </div>
