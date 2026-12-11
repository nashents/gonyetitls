<div>
    @section('title', ($selected_transporter?->name ?? 'Statement')
    .'_'.\Carbon\Carbon::parse($from)->format('Y-m-d')
    .'_'.\Carbon\Carbon::parse($to)->format('Y-m-d')
    .'_Profit_and_Loss'
)
    <div id="print-area">
        <div id="invoice">
            <x-loading/>

            {{-- Toolbar --}}
            <div class="toolbar hidden-print">
                <div class="text-end">
                    <button type="button" onclick="goBack()"
                            class="btn btn-default border-primary btn-wide btn-rounded">
                        <i class="fa fa-arrow-left" style="color:black"></i> {{ __('Back') }}
                    </button>

                    <a href="javascript:void(0)" onclick="printSection()"
                       class="btn btn-default border-primary btn-wide btn-rounded">
                        <i class="fa fa-print" style="color: black"></i> {{ __('Print') }}
                    </a>

                </div>
                <hr>
            </div>

            <div class="invoice overflow-auto">
                <div style="min-width: 600px">

                    {{-- Header --}}
                    <header>
                        <div class="row">
                            <div class="col">
                                @if(!empty($company?->logo))
                                    <a href="javascript:;">
                                        <img src="{{ asset('images/uploads/'.$company->logo) }}" width="150" alt="Company Logo">
                                    </a>
                                @endif
                            </div>

                            <div class="col company-details">
                                <h4 class="name">
                                    <a href="javascript:;"
                                       style="color: {{ Auth::user()->employee->company?->color ?? Auth::user()->company?->color ?? '#000' }}">
                                        {{ $company?->name }}
                                    </a>
                                </h4>

                                <div>
                                    {{ $company?->street_address }} {{ $company?->suburb }}<br>
                                    {{ $company?->city }}, {{ $company?->country }}
                                </div>

                                <div>
                                    {{ $company?->phonenumber }}
                                    @if ($company?->second_phonenumber) | {{ $company->second_phonenumber }} @endif
                                    @if ($company?->third_phonenumber) | {{ $company->third_phonenumber }} @endif
                                </div>

                                <div>{{ $company?->email }}</div>
                                @if ($company?->second_email)
                                    <div>{{ $company->second_email }}</div>
                                @endif
                                @if ($company?->third_email)
                                    <div>{{ $company->third_email }}</div>
                                @endif

                                <br>
                                <h5 class="to">{{ __('Statement of Comprehensive Income') }}</h5>
                                <div><strong>{{ $selected_transporter?->name ?? '-' }}</strong></div>
                                <div><small>{{ $basis === 'cash' ? 'Cash Basis (trip payments by payment date, paid bills)' : 'Accrual Basis' }}</small></div>
                                <br>
                            </div>
                        </div>
                    </header>

                    <main>
                        {{-- Statement meta --}}
                        <div class="row contacts">
                            <div class="col invoice-to">
                                <div class="text-gray-light">{{ __('Statement For:') }}</div>

                                <h6 class="to">
                                    {{ __('Transporter:') }} {{ $selected_transporter?->name ?? '-' }}
                                    {{ $selected_transporter?->transport_number ? '('.$selected_transporter->transport_number.')' : '' }}
                                </h6>

                                <h6 class="to">
                                    {{ __('Trucks in Fleet:') }} {{ $total_trucks ?? 0 }}
                                </h6>
                            </div>

                            <div class="col invoice-details">
                                <h5 class="to">
                                    {{ $default_currency?->fullname }}
                                    {{ $default_currency?->name }}
                                    {{ $default_currency?->symbol ? '(' . $default_currency->symbol . ')' : '' }}
                                </h5>

                                <div class="date" style="padding-bottom:3px;">
                                    <strong>{{ __('From:') }}</strong> {{ \Carbon\Carbon::parse($from)->format('d F Y') }}
                                </div>

                                <div class="date" style="padding-bottom:3px;">
                                    <strong>{{ __('To:') }}</strong> {{ \Carbon\Carbon::parse($to)->format('d F Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="panel-body p-20" style="overflow-x:auto; width:100%; height:100%;">
                            <div class="col-md-12">
                                <div class="panel">

                                    {{-- Quick stats --}}
                                    <div class="panel-heading">
                                        <div class="panel-title">
                                            <div class="col-xs-12 p-n">
                                                <div class="text-gray-light">
                                                    {{ __('Total Truck(s):') }} <strong>{{ $total_trucks ?? 0 }}</strong>
                                                </div>
                                                <div class="text-gray-light">
                                                    {{ __('Total Trip(s):') }} <strong>{{ $total_trips ?? 0 }}</strong>
                                                </div>
                                                <div class="text-gray-light">
                                                    {{ __('Total Fuel Order(s):') }} <strong>{{ $total_fuel_orders ?? 0 }}</strong>
                                                </div>
                                                <div class="text-gray-light">
                                                    {{ __('Total Fuel Usage:') }}
                                                    <strong>{{ isset($total_fuel) ? number_format($total_fuel, 2) . ' Litres' : '0.00 Litres' }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="mb-3 mt-3" style="width:100%;" size="3" color="black">

                                    <div class="panel-body">

                                        {{-- ===================== INCOME ===================== --}}
                                        <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Income') }}</span></strong>
                                            </div>
                                        </div>

                                        <hr class="mb-3 mt-3" style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <span style="margin-left:5px">{{ __('Freight Income') }}</span>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_income ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Total Income') }}</span></strong>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_income ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        {{-- ===================== COGS (SUMMARY BY ACCOUNT) ===================== --}}
                                        <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Cost of Goods Sold') }}</span></strong>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        @if(!empty($cogs_lines))
                                            @foreach($cogs_lines as $line)
                                                <div class="col-xs-12 p-n">
                                                    <div class="col-xs-12 p-n">
                                                        <span style="margin-left:5px">{{ $line['name'] ?? '-' }}</span>
                                                        <span style="float:right; padding-right:5px;">
                                                            {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                            {{ number_format((float)($line['amount'] ?? 0), 2) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <hr style="width:100%;" size="3" color="black">
                                            @endforeach
                                        @else
                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-12 p-n">
                                                    <span style="margin-left:5px">{{ __('No COGS posted for this period') }}</span>
                                                    <span style="float:right; padding-right:5px;">
                                                        {{ $default_currency?->name }} {{ $default_currency?->symbol }}0.00
                                                    </span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">
                                        @endif

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Total Cost of Goods Sold') }}</span></strong>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_cost_of_goods_sold ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        {{-- ===================== GROSS PROFIT ===================== --}}
                                        <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                            <div class="col-xs-6 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                <strong><span style="margin-left:5px">{{ __('GROSS PROFIT') }}</span></strong>
                                                <p style="margin-left:5px">{{ __('As a percentage of Total Income') }}</p>
                                            </div>

                                            <div class="col-xs-6 p-n">
                                                <strong>
                                                    <span style="float:right; margin-top:-55px; padding-right:5px;">
                                                        {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                        {{ number_format((float)($gross_profit ?? 0), 2) }}
                                                    </span>
                                                </strong>
                                                <br>
                                                <p>
                                                    <span style="float:right; margin-top:-55px; padding-right:5px;">
                                                        {{ number_format((float)($gross_profit_percentage ?? 0), 2) }}%
                                                    </span>
                                                </p>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        {{-- ===================== OPEX, GROUPED BY ACCOUNT TYPE =====================
                                             Operating Expense, Payment Processing Fee, Payroll Expense, Uncategorized
                                             Expense, Loss On Foreign Exchange, and any other type under Expenses. --}}
                                        <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Operating Expenses') }}</span></strong>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        @if(!empty($opex_groups))
                                            @foreach($opex_groups as $group)
                                                <div class="col-xs-12 p-n">
                                                    <div class="col-xs-12 p-n">
                                                        <strong><span style="margin-left:5px">{{ $group['type_name'] ?? 'Uncategorized' }}</span></strong>
                                                        <strong>
                                                            <span style="float:right; padding-right:5px;">
                                                                {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                                {{ number_format((float)($group['total'] ?? 0), 2) }}
                                                            </span>
                                                        </strong>
                                                    </div>
                                                </div>
                                                <hr style="width:100%;" size="1" color="#eee">

                                                @php
                                                    $groupAccountLines = [];
                                                    foreach (($group['items'] ?? []) as $gi) {
                                                        $gName = $gi['account_name'] ?? '-';
                                                        $groupAccountLines[$gName] = ($groupAccountLines[$gName] ?? 0) + (float) ($gi['amount'] ?? 0);
                                                    }
                                                    ksort($groupAccountLines);
                                                @endphp
                                                @foreach($groupAccountLines as $accountName => $accountAmount)
                                                    <div class="col-xs-12 p-n">
                                                        <div class="col-xs-12 p-n">
                                                            <span style="margin-left:15px">{{ $accountName }}</span>
                                                            <span style="float:right; padding-right:5px;">
                                                                {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                                {{ number_format($accountAmount, 2) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                                <hr style="width:100%;" size="3" color="black">
                                            @endforeach
                                        @else
                                            <div class="col-xs-12 p-n">
                                                <div class="col-xs-12 p-n">
                                                    <span style="margin-left:5px">{{ __('No Operating Expenses posted for this period') }}</span>
                                                    <span style="float:right; padding-right:5px;">
                                                        {{ $default_currency?->name }} {{ $default_currency?->symbol }}0.00
                                                    </span>
                                                </div>
                                            </div>
                                            <hr style="width:100%;" size="3" color="black">
                                        @endif

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Total Operating Expenses') }}</span></strong>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_operating_expenses ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        {{-- ===================== NET PROFIT ===================== --}}
                                        <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                            <div class="col-xs-6 p-n" style="margin-top:10px; margin-bottom:-10px;">
                                                <strong><span style="margin-left:5px">{{ __('NET PROFIT') }}</span></strong>
                                                <p style="margin-left:5px">{{ __('As a percentage of Total Income') }}</p>
                                            </div>

                                            <div class="col-xs-6 p-n">
                                                <strong>
                                                    <span style="float:right; margin-top:-55px; padding-right:5px;">
                                                        {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                        {{ number_format((float)($net_profit ?? 0), 2) }}
                                                    </span>
                                                </strong>
                                                <br>
                                                <p>
                                                    <span style="float:right; margin-top:-55px; padding-right:5px;">
                                                        {{ number_format((float)($net_profit_percentage ?? 0), 2) }}%
                                                    </span>
                                                </p>
                                            </div>
                                        </div>

                                        @include('livewire.transporters.profit-loss._settlement')

                                        {{-- ===================== EXPENSES BY RESOURCE ===================== --}}
                                        <br><br>
                                        <hr style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
                                            <div class="col-xs-12 p-n">
                                                <strong><span style="margin-left:5px">{{ __('Expenses by Resource') }}</span></strong>
                                            </div>
                                        </div>

                                        <hr style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <span style="margin-left:5px">{{ __('Truck Expenses') }}</span>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_truck_expenses ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <hr style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <span style="margin-left:5px">{{ __('Trailer Expenses') }}</span>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_trailer_expenses ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <hr style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <span style="margin-left:5px">{{ __('Driver Expenses') }}</span>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_driver_expenses ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <hr style="width:100%;" size="3" color="black">

                                        <div class="col-xs-12 p-n">
                                            <div class="col-xs-12 p-n">
                                                <span style="margin-left:5px">{{ __('Other Expenses') }}</span>
                                                <span style="float:right; padding-right:5px;">
                                                    {{ $default_currency?->name }} {{ $default_currency?->symbol }}
                                                    {{ number_format((float)($total_other_expenses ?? 0), 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <hr style="width:100%;" size="3" color="black">

                                        {{-- ===================== DETAIL TABLES ===================== --}}
                                        <br><br>
                                        <hr style="width:100%;" size="3" color="black">

                                        <h5 style="margin-left:5px;"><strong>{{ __('COGS Line Items') }}</strong></h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="width:110px;">{{ __('Date') }}</th>
                                                        <th style="width:140px;">{{ __('Bill #') }}</th>
                                                        <th style="width:140px;">{{ __('Trip') }}</th>
                                                        <th style="width:180px;">{{ __('Account') }}</th>
                                                        <th>{{ __('Item') }}</th>
                                                        <th style="width:150px;">{{ __('Resource') }}</th>
                                                        <th style="width:170px;">{{ __('Original Amount') }}</th>
                                                        <th style="width:190px;" class="text-right">{{ __('Amount (') }}{{ $default_currency->name ?? '' }})</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($cogs_items ?? []) as $it)
                                                        <tr>
                                                            <td>{{ $it['date'] ?? '' }}</td>
                                                            <td>{{ $it['bill_number'] ?? '' }}</td>
                                                            <td>{{ $it['trip_ref'] ?? '' }}</td>
                                                            <td>{{ $it['account_name'] ?? '-' }}</td>
                                                            <td>{{ $it['item_name'] ?? '-' }}</td>
                                                            <td>{{ $it['resource_type'] ?? '-' }} {{ !empty($it['resource_name']) ? '('.$it['resource_name'].')' : '' }}</td>
                                                            <td>{{ $it['expense_currency'] ?? '' }}</td>
                                                            <td class="text-right">{{ number_format((float)($it['amount'] ?? 0), 2) }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center">{{ __('No COGS line items for this period.') }}</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <br>
                                        <h5 style="margin-left:5px;"><strong>{{ __('Operating Expense Line Items') }}</strong></h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th style="width:110px;">{{ __('Date') }}</th>
                                                        <th style="width:140px;">{{ __('Bill #') }}</th>
                                                        <th style="width:140px;">{{ __('Trip') }}</th>
                                                        <th style="width:180px;">{{ __('Account') }}</th>
                                                        <th>{{ __('Item') }}</th>
                                                        <th style="width:150px;">{{ __('Resource') }}</th>
                                                        <th style="width:170px;">{{ __('Original Amount') }}</th>
                                                        <th style="width:190px;" class="text-right">{{ __('Amount (') }}{{ $default_currency->name ?? '' }})</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($opex_items ?? []) as $it)
                                                        <tr>
                                                            <td>{{ $it['date'] ?? '' }}</td>
                                                            <td>{{ $it['bill_number'] ?? '' }}</td>
                                                            <td>{{ $it['trip_ref'] ?? '' }}</td>
                                                            <td>{{ $it['account_name'] ?? '-' }}</td>
                                                            <td>{{ $it['item_name'] ?? '-' }}</td>
                                                            <td>{{ $it['resource_type'] ?? '-' }} {{ !empty($it['resource_name']) ? '('.$it['resource_name'].')' : '' }}</td>
                                                            <td>{{ $it['expense_currency'] ?? '' }}</td>
                                                            <td class="text-right">{{ number_format((float)($it['amount'] ?? 0), 2) }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center">{{ __('No Operating Expense line items for this period.') }}</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>

                </div>
                <div></div>
            </div>
        </div>
    </div>
</div>
