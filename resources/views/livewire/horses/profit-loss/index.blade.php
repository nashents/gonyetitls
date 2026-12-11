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
                                            <h5>Profit &amp; Loss</h5>
                                        </div>
                                    </div>

                                    <div class="panel-body">

                                        {{-- Horse picker filters --}}
                                        <div class="row" style="margin-bottom: 10px">
                                            <div class="col-lg-4">
                                                <div class="input-group">
                                                    <span class="input-group-addon">{{ __('Transporter') }}</span>
                                                    <select wire:model="horseTransporter" class="form-control">
                                                        <option value="">{{ __('All Transporters') }}</option>
                                                        @foreach ($transporters as $transporter)
                                                            <option value="{{ $transporter->id }}">
                                                                {{ $transporter->name }}
                                                                {{ $transporter->transporter_number ? '(' . $transporter->transporter_number . ')' : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                                    <input type="text" wire:model.debounce.400ms="horseSearch" class="form-control" placeholder="{{ __('Search horse by Reg # or Fleet #') }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="input-group" title="Which trip date places a trip (its freight and trip costs) in the period. Offloading date = delivery note offloaded date, else the date the trip was set to Offloaded; trips not yet offloaded are left out.">
                                                    <span class="input-group-addon">{{ __('Trips By') }}</span>
                                                    <select wire:model="dateBasis" class="form-control">
                                                        <option value="offloading">{{ __('Trip Offloading Date') }}</option>
                                                        <option value="start">{{ __('Trip Start Date') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2" style="padding-top: 7px">
                                                <small class="text-muted">{{ $horses->count() }} {{ \Illuminate\Support\Str::plural('horse', $horses->count()) }}</small>
                                            </div>
                                        </div>

                                        {{-- Filters --}}
                                        <div class="row">
                                            <form wire:submit.prevent="generateStatement()">
                                                <div class="col-lg-4">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">{{ __('Select Horse') }}</span>
                                                        <select wire:model.debounce.300ms="selectedHorse" class="form-control">
                                                            <option value="">{{ __('Select Horse') }}</option>
                                                            @foreach ($horses as $horse)
                                                                <option value="{{ $horse->id }}">
                                                                    {{ $horse->identifier_label }}
                                                                    {{ $horse->horse_make ? $horse->horse_make->name : '' }}
                                                                    {{ $horse->horse_model ? $horse->horse_model->name : '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">{{ __('From') }}</span>
                                                        <input type="date" wire:model.debounce.300ms="from" class="form-control">
                                                    </div>
                                                </div>

                                                <div class="col-lg-2" style="margin-left: 10px">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">{{ __('To') }}</span>
                                                        <input type="date" wire:model.debounce.300ms="to" class="form-control">
                                                    </div>
                                                </div>
                                            </form>

                                            @if (!empty($selectedHorse) && !empty($from) && !empty($to))
                                                <div class="col-lg-2">
                                                    <a href="{{ route('horses.statement.preview', ['selectedHorse' => $selectedHorse, 'from' => $from, 'to' => $to, 'basis' => $dateBasis]) }}"
                                                       class="btn btn-default border-primary btn-rounded btn-wide">
                                                        <i class="fa fa-eye"></i> {{ __('Preview Report (PDF)') }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>

                                        <br><br>

                                        {{-- Toggle --}}
                                        <div class="row">
                                            <div class="col-md-4"></div>

                                            <div class="col-md-6">
                                                <div class="col-lg-2">
                                                    <div class="btn-group">
                                                        {{-- Toggled client-side: a Livewire round trip here made morphdom
                                                             patch the summary DOM into the details DOM and the opex
                                                             tables came out blank. wire:ignore.self keeps the toggle
                                                             state across re-renders (horse/date changes). --}}
                                                        <button type="button" id="pl-btn-summary" wire:ignore.self
                                                                onclick="plSetReport('summary')"
                                                                class="btn btn-default border-primary btn-wide btn-rounded">
                                                            {{ __('Summary') }}
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2" style="margin-left: 25px">
                                                    <div class="btn-group">
                                                        <button type="button" id="pl-btn-details" wire:ignore.self
                                                                onclick="plSetReport('details')"
                                                                class="btn btn-default btn-wide btn-rounded">
                                                            {{ __('Details') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-2"></div>
                                        </div>

                                        @if (($missing_rates ?? 0) > 0)
                                            <div class="alert alert-danger">{{ $missing_rates }} trip(s) in a foreign currency have no exchange rate and are left out of Income. Enter the rate on those trips.</div>
                                        @endif

                                        {{-- KPI Row --}}
                                        <div class="row">
                                            <center>
                                                <div class="col-md-2"></div>

                                                <div class="col-md-2">
                                                    <h5>{{ __('Income') }}</h5>
                                                    <br>
                                                    <h4 style="margin-top:-15px">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_income ?? 0), 2) }} -
                                                    </h4>
                                                </div>

                                                <div class="col-md-2">
                                                    <h5>{{ __('Cost Of Goods Sold') }}</h5>
                                                    <br>
                                                    <h4 style="margin-top:-15px">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_cost_of_goods_sold ?? 0), 2) }} -
                                                    </h4>
                                                </div>

                                                <div class="col-md-2">
                                                    <h5>{{ __('Operating Expenses') }}</h5>
                                                    <br>
                                                    <h4 style="margin-top:-15px">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_operating_expenses ?? 0), 2) }} =
                                                    </h4>
                                                </div>

                                                <div class="col-md-2">
                                                    <h5>{{ __('Net Profit') }}</h5>
                                                    <br>
                                                    <h4 style="margin-top:-15px">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($net_profit ?? 0), 2) }}
                                                    </h4>
                                                </div>

                                                <div class="col-md-2"></div>
                                            </center>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="panel-body p-20 clearfix" style="overflow-x:auto; width:100%;">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="panel">

                                    <div class="panel-heading">
                                        <div class="panel-title">
                                            <div class="col-xs-5 p-n">
                                                @if (!empty($selected_horse))
                                                    <strong>
                                                        {{ $selected_horse->identifier_label }}
                                                    </strong>
                                                @endif
                                            </div>

                                            <div class="col-xs-6 p-n">
                                                <p style="font-size: 15px;">
                                                    <strong><span style="float:right">{{ __('From:') }} {{ $from }}</span></strong>
                                                </p>
                                                <p style="font-size: 15px;">
                                                    <strong><span style="float:right">{{ __('To:') }} {{ $to }}</span></strong>
                                                </p>
                                                <p style="font-size: 13px;">
                                                    <span style="float:right" class="text-muted">{{ __('Trips by') }} {{ $dateBasis === 'start' ? 'start date' : 'offloading date' }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <br><br>
                                    <hr style="width:100%;" size="3" color="black">

                                    <div class="panel-body">

                                        {{-- SUMMARY --}}
                                        <div id="pl-summary" wire:ignore.self>

                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Income') }}</span></div>
                                                <div class="col-xs-6 p-n">
                                                    <span style="float:right">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_income ?? 0), 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Cost of Goods Sold') }}</span></div>
                                                <div class="col-xs-6 p-n">
                                                    <span style="float:right">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_cost_of_goods_sold ?? 0), 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-5 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong><span style="margin-left:5px">{{ __('GROSS PROFIT') }}</span></strong>
                                                    <p style="margin-left:5px">{{ __('As a percentage of Total Income') }}</p>
                                                </div>
                                                <div class="col-xs-6 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong>
                                                        <span style="float:right">
                                                            {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                            {{ number_format((float)($gross_profit ?? 0), 2) }}
                                                        </span>
                                                    </strong>
                                                    <br>
                                                    <p><span style="float:right">{{ number_format((float)($gross_profit_percentage ?? 0), 2) }}%</span></p>
                                                </div>
                                            </div>

                                            <br>
                                            <hr style="width:100%;" size="3" color="black">

                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Operating Expenses') }}</span></div>
                                                <div class="col-xs-6 p-n">
                                                    <span style="float:right">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_operating_expenses ?? 0), 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-5 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong><span style="margin-left:5px">{{ __('NET PROFIT') }}</span></strong>
                                                    <p style="margin-left:5px">{{ __('As a percentage of Total Income') }}</p>
                                                </div>
                                                <div class="col-xs-6 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong>
                                                        <span style="float:right">
                                                            {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                            {{ number_format((float)($net_profit ?? 0), 2) }}
                                                        </span>
                                                    </strong>
                                                    <br>
                                                    <p><span style="float:right">{{ number_format((float)($net_profit_percentage ?? 0), 2) }}%</span></p>
                                                </div>
                                            </div>

                                        </div>

                                        {{-- DETAILS: LINE ITEMS --}}
                                        <div id="pl-details" wire:ignore.self style="display:none">

                                            {{-- Income --}}
                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-5 p-n">
                                                    <strong><span style="margin-left:5px">{{ __('Income') }}</span></strong>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-5 p-n"><span style="margin-left:5px">{{ __('Sales') }}</span></div>
                                                <div class="col-xs-6 p-n">
                                                    <span style="float:right">
                                                        {{ $default_currency->name }} {{ $default_currency->symbol }}
                                                        {{ number_format((float)($total_income ?? 0), 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            {{-- COGS line items --}}
                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-12 p-n">
                                                    <strong><span style="margin-left:5px">{{ __('Cost of Goods Sold (Line Items)') }}</span></strong>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            <div class="table-responsive" style="clear:both;">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:120px;">{{ __('Date') }}</th>
                                                            <th style="width:140px;">{{ __('Bill #') }}</th>
                                                            <th style="width:140px;">{{ __('Trip') }}</th>
                                                            <th style="width:180px;">{{ __('Account') }}</th>
                                                            <th>{{ __('Item') }}</th>
                                                            <th style="width:170px;">{{ __('Original Amount') }}</th>
                                                            <th style="width:220px;" class="text-right">{{ __('Amount (') }}{{ $default_currency->name }} {{ $default_currency->symbol }})</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse(($cogs_items ?? []) as $it)
                                                            <tr wire:key="pl-cogs-{{ $loop->index }}">
                                                                <td>{{ $it['date'] ?? '' }}</td>
                                                                <td>{{ $it['bill_number'] ?? '' }}</td>
                                                                <td>{{ $it['trip_ref'] ?? '' }}</td>
                                                                <td>{{ $it['account_name'] ?? '-' }}</td>
                                                                <td>{{ $it['item_name'] ?? '-' }}</td>
                                                                <td>{{ $it['expense_currency'] ?? '' }}</td>
                                                                <td class="text-right">{{ number_format((float)($it['amount'] ?? 0), 2) }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="7" class="text-center">{{ __('No COGS line items for this period.') }}</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="6" class="text-right">{{ __('Total COGS') }}</th>
                                                            <th class="text-right">{{ number_format((float)($total_cost_of_goods_sold ?? 0), 2) }}</th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>

                                            {{-- Gross Profit --}}
                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-5 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong><span style="margin-left:5px">{{ __('GROSS PROFIT') }}</span></strong>
                                                    <p style="margin-left:5px">{{ __('As a percentage of Total Income') }}</p>
                                                </div>

                                                <div class="col-xs-6 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong><span style="float:right">{{ number_format((float)($gross_profit ?? 0), 2) }}</span></strong>
                                                    <br>
                                                    <p><span style="float:right">{{ number_format((float)($gross_profit_percentage ?? 0), 2) }}%</span></p>
                                                </div>
                                            </div>

                                            <br>
                                            <hr style="width:100%;" size="3" color="black">

                                            {{-- OPEX line items, one table per account type (Operating Expense, Payment
                                                 Processing Fee, Payroll Expense, Uncategorized Expense, Loss On Foreign
                                                 Exchange, etc.) --}}
                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-12 p-n">
                                                    <strong><span style="margin-left:5px">{{ __('Operating Expenses (Line Items)') }}</span></strong>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">

                                            @forelse(($opex_groups ?? []) as $group)
                                                <div wire:key="pl-opex-group-{{ $loop->index }}">
                                                <div class="col-xs-12 p-n">
                                                    <strong><span style="margin-left:5px">{{ $group['type_name'] ?? 'Uncategorized' }}</span></strong>
                                                </div>
                                                <div class="table-responsive" style="clear:both;">
                                                    <table class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:120px;">{{ __('Date') }}</th>
                                                                <th style="width:140px;">{{ __('Bill #') }}</th>
                                                                <th style="width:140px;">{{ __('Trip') }}</th>
                                                                <th style="width:180px;">{{ __('Account') }}</th>
                                                                <th>{{ __('Item') }}</th>
                                                                <th style="width:170px;">{{ __('Original Amount') }}</th>
                                                                <th style="width:220px;" class="text-right">{{ __('Amount (') }}{{ $default_currency->name }} {{ $default_currency->symbol }})</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach (($group['items'] ?? []) as $it)
                                                                <tr wire:key="pl-opex-{{ $loop->parent->index }}-{{ $loop->index }}">
                                                                    <td>{{ $it['date'] ?? '' }}</td>
                                                                    <td>{{ $it['bill_number'] ?? '' }}</td>
                                                                    <td>{{ $it['trip_ref'] ?? '' }}</td>
                                                                    <td>{{ $it['account_name'] ?? '-' }}</td>
                                                                    <td>{{ $it['item_name'] ?? '-' }}</td>
                                                                    <td>{{ $it['expense_currency'] ?? '' }}</td>
                                                                    <td class="text-right">{{ number_format((float)($it['amount'] ?? 0), 2) }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="6" class="text-right">{{ __('Total') }} {{ $group['type_name'] ?? 'Uncategorized' }}</th>
                                                                <th class="text-right">{{ number_format((float)($group['total'] ?? 0), 2) }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                                </div>
                                            @empty
                                                <div class="col-xs-12 p-n">
                                                    <span style="margin-left:5px">{{ __('No Operating Expense line items for this period.') }}</span>
                                                </div>
                                            @endforelse

                                            <div class="col-xs-12 p-n" style="background-color:#f5f5f5">
                                                <div class="col-xs-5 p-n"><strong><span style="margin-left:5px">{{ __('Total Operating Expenses (all types)') }}</span></strong></div>
                                                <div class="col-xs-6 p-n">
                                                    <strong>
                                                        <span style="float:right">{{ number_format((float)($total_operating_expenses ?? 0), 2) }}</span>
                                                    </strong>
                                                </div>
                                            </div>

                                            {{-- Net Profit --}}
                                            <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                                <div class="col-xs-5 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong><span style="margin-left:5px">{{ __('NET PROFIT') }}</span></strong>
                                                    <p style="margin-left:5px">{{ __('As a percentage of Total Income') }}</p>
                                                </div>

                                                <div class="col-xs-6 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                    <strong><span style="float:right">{{ number_format((float)($net_profit ?? 0), 2) }}</span></strong>
                                                    <br>
                                                    <p><span style="float:right">{{ number_format((float)($net_profit_percentage ?? 0), 2) }}%</span></p>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function plSetReport(type) {
            var details = type === 'details';
            document.getElementById('pl-summary').style.display = details ? 'none' : '';
            document.getElementById('pl-details').style.display = details ? '' : 'none';
            document.getElementById('pl-btn-summary').classList.toggle('border-primary', !details);
            document.getElementById('pl-btn-details').classList.toggle('border-primary', details);
        }
    </script>
</div>