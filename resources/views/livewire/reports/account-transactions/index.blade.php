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
                                                <h5>{{ __('Account Transactions (General Ledger)') }}</h5>
                                            </div>
                                        </div>
                                        <div class="panel-body">

                                            <div class="row hidden-print">
                                                <form wire:submit.prevent="generateStatement()">
                                                <div class="col-lg-4">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                    {{ __('Account') }}
                                                    </span>
                                                    <select wire:model.debounce.300ms="account_id" class="form-control" aria-label="...">
                                                        @foreach ($accounts as $account)
                                                        <option value="{{$account->id}}">{{$account->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                  {{ __('From') }}
                                                  </span>
                                                  <input type="date" wire:model.debounce.300ms="from" class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                <div class="col-lg-2" style="margin-left: 10px">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">
                                                  {{ __('To') }}
                                                  </span>
                                                  <input type="date" wire:model.debounce.300ms="to" class="form-control" aria-label="...">
                                                    </div>
                                                    <!-- /input-group -->
                                                </div>
                                                </form>
                                            </div>
                                            <!-- /.row -->
                                            <br>
                                            <br>

                                            <div class="row hidden-print">
                                                <div class="col-md-12 text-center">
                                                    <div class="btn-group">
                                                        <button wire:click.prevent="set_report('summary')" class="btn btn-default {{$summary == "summary" ? 'border-primary' : ""}} btn-wide btn-rounded" type="button" aria-haspopup="true" aria-expanded="true">
                                                            {{ __('Summary') }}
                                                        </button>
                                                        <button wire:click.prevent="set_report('details')" class="btn btn-default {{$details == "details" ? 'border-primary' : ""}} btn-wide btn-rounded" type="button" aria-haspopup="true" aria-expanded="true">
                                                            {{ __('Transactions') }}
                                                        </button>
                                                    </div>
                                                    @if ($own_currency)
                                                    {{-- Bank/cash account with its own currency: statement in that currency, like the customer statement --}}
                                                    <div class="btn-group" style="margin-left: 25px">
                                                        <button wire:click.prevent="$set('currency_mode', 'reporting')" class="btn btn-default {{ $currency_mode !== 'account' ? 'border-primary' : '' }} btn-wide btn-rounded" type="button">
                                                            {{ __('In') }} {{ auth()->user()->employee?->company?->currency?->name ?? 'reporting currency' }}
                                                        </button>
                                                        <button wire:click.prevent="$set('currency_mode', 'account')" class="btn btn-default {{ $currency_mode === 'account' ? 'border-primary' : '' }} btn-wide btn-rounded" type="button">
                                                            {{ __('In account currency (') }}{{ $own_currency->name }})
                                                        </button>
                                                    </div>
                                                    @endif
                                                    <div class="btn-group" style="margin-left: 25px">
                                                        <a href="{{ route('reports.account_transactions.print', ['account_id' => $account_id, 'from' => $from, 'to' => $to, 'view' => $this->viewMode(), 'currency' => $own_currency ? $currency_mode : 'reporting']) }}" target="_blank" class="btn btn-default btn-wide btn-rounded">
                                                            <i class="fa fa-print"></i> {{ __('Print') }}
                                                        </a>
                                                        <a href="{{ route('reports.account_transactions.pdf', ['account_id' => $account_id, 'from' => $from, 'to' => $to, 'view' => $this->viewMode(), 'currency' => $own_currency ? $currency_mode : 'reporting']) }}" target="_blank" class="btn btn-default btn-wide btn-rounded">
                                                            <i class="fa fa-file-pdf-o"></i> {{ __('Export PDF') }}
                                                        </a>
                                                        <a href="{{ route('reports.account_transactions.excel', ['account_id' => $account_id, 'from' => $from, 'to' => $to, 'view' => $this->viewMode(), 'currency' => $own_currency ? $currency_mode : 'reporting']) }}" class="btn btn-default btn-wide btn-rounded">
                                                            <i class="fa fa-file-excel-o"></i> {{ __('Export Excel') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-md-8 col-md-offset-2">
                                                    <div class="row text-center">
                                                        <div class="col-md-4">
                                                            <h5>{{ __('Opening Balance') }}</h5>
                                                            <br>
                                                            <h4 style="margin-top:-15px">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($opening_balance)}}</h4>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h5>{{ __('Net Movement') }}</h5>
                                                            <br>
                                                            <h4 style="margin-top:-15px">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($closing_balance - $opening_balance)}}</h4>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h5>{{ __('Closing Balance') }}</h5>
                                                            <br>
                                                            <h4 style="margin-top:-15px">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($closing_balance)}}</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- /.col-md-12 -->
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="panel-body p-20"style="overflow-x:auto; width:100%; height:100%;">

                                <div class="col-md-10 col-md-offset-1">
                                    <div class="panel">
                                        <div class="panel-heading">
                                            <div class="panel-title" >
                                                <div class="col-xs-5 p-n">
                                                   <strong>{{ collect($accounts)->firstWhere('id', $account_id)->name ?? 'Account' }}</strong>
                                                </div>
                                                <div class="col-xs-6 p-n">
                                                    <p style="font-size: 15px;"><strong><span style="float: right" >{{ __('From:') }} {{$from}}</span></strong></p>
                                                    <p style="font-size: 15px;"><strong><span style="float: right" >{{ __('To:') }} {{$to}}</span></strong></p>
                                                </div>

                                            </div>

                                        </div>
                                        <br>
                                        <br>
                                        <hr style="width:100%;", size="3", color=black>


                                        <div class="panel-body ">

                                            @if (isset($details) && $summary == Null)
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('Date') }}</th>
                                                        <th>{{ __('Journal #') }}</th>
                                                        <th>{{ __('Description') }}</th>
                                                        <th class="text-right">{{ __('Debit') }}</th>
                                                        <th class="text-right">{{ __('Credit') }}</th>
                                                        <th class="text-right">{{ __('Balance') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="5"><strong>{{ __('Opening Balance') }}</strong></td>
                                                        <td class="text-right"><strong>{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($opening_balance)}}</strong></td>
                                                    </tr>
                                                    @forelse ($transactions as $t)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($t['date'])->format('d M Y') }}</td>
                                                        <td>{{ $t['journal_number'] }}</td>
                                                        <td>{{ $t['description'] }}</td>
                                                        <td class="text-right">{{ $t['debit'] != 0 ? $default_currency->name.' '.$default_currency->symbol.$this->fmt($t['debit']) : '' }}</td>
                                                        <td class="text-right">{{ $t['credit'] != 0 ? $default_currency->name.' '.$default_currency->symbol.$this->fmt($t['credit']) : '' }}</td>
                                                        <td class="text-right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($t['running_balance'])}}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted">{{ __('No transactions in this period.') }}</td>
                                                    </tr>
                                                    @endforelse
                                                    <tr style="background-color: #D3D3D3">
                                                        <td colspan="5"><strong>{{ __('Closing Balance') }}</strong></td>
                                                        <td class="text-right"><strong>{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($closing_balance)}}</strong></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            @else
                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Opening Balance') }}</span></div>
                                                <div class="col-xs-6 p-n"><span style="float: right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($opening_balance)}}</span></div>
                                            </div>
                                            <hr style="width:100%;", size="3", color=black>
                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Total Debit') }}</span></div>
                                                <div class="col-xs-6 p-n"><span style="float: right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($total_debit)}}</span></div>
                                            </div>
                                            <hr style="width:100%;", size="3", color=black>
                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Total Credit') }}</span></div>
                                                <div class="col-xs-6 p-n"><span style="float: right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($total_credit)}}</span></div>
                                            </div>
                                            <hr style="width:100%;", size="3", color=black>
                                            <div class="col-xs-12 p-n" style="background-color: #D3D3D3">
                                                <div class="col-xs-5 p-n"><strong><span style="margin-left:5px">{{ __('Closing Balance') }}</span></strong></div>
                                                <div class="col-xs-6 p-n"><strong><span style="float: right">{{$default_currency->name}} {{$default_currency->symbol}}{{$this->fmt($closing_balance)}}</span></strong></div>
                                            </div>
                                            @endif

                                        </div>

                                    </div>
                                </div>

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
