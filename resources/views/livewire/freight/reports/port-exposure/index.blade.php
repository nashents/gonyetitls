<div>

    <section class="section">
        <x-loading/>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <h5>{{ __('Port & Demurrage/Detention Exposure') }}</h5>
                                <small style="color: green">{{ __('All currently open (unstopped) container exposure, fleet-wide.') }}</small>
                            </div>
                        </div>
                        <div class="panel-body">

                            <div class="row hidden-print">
                                <form wire:submit.prevent="generateStatement()">
                                <div class="col-lg-3">
                                    <div class="input-group">
                                        <span class="input-group-addon">{{ __('Shipping Line') }}</span>
                                        <select class="form-control" wire:model="shipping_line_id">
                                            <option value="">{{ __('All') }}</option>
                                            @foreach ($this->shippingLines as $line)
                                                <option value="{{ $line->id }}">{{ $line->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                </form>
                            </div>
                            <br><br>

                            <div class="row hidden-print">
                                <div class="col-md-12 text-center">
                                    <div class="btn-group">
                                        <button wire:click.prevent="set_report('summary')" class="btn btn-default {{$summary == "summary" ? 'border-primary' : ""}} btn-wide btn-rounded" type="button">{{ __('Summary') }}</button>
                                        <button wire:click.prevent="set_report('details')" class="btn btn-default {{$details == "details" ? 'border-primary' : ""}} btn-wide btn-rounded" type="button">{{ __('Details') }}</button>
                                    </div>
                                    <div class="btn-group" style="margin-left: 25px">
                                        <a href="{{ route('freight.reports.port_exposure.print', ['shipping_line_id' => $shipping_line_id, 'view' => $this->viewMode()]) }}" target="_blank" class="btn btn-default btn-wide btn-rounded">
                                            <i class="fa fa-print"></i> {{ __('Print') }}
                                        </a>
                                        <a href="{{ route('freight.reports.port_exposure.pdf', ['shipping_line_id' => $shipping_line_id, 'view' => $this->viewMode()]) }}" target="_blank" class="btn btn-default btn-wide btn-rounded">
                                            <i class="fa fa-file-pdf-o"></i> {{ __('Export PDF') }}
                                        </a>
                                        <a href="{{ route('freight.reports.port_exposure.excel', ['shipping_line_id' => $shipping_line_id, 'view' => $this->viewMode()]) }}" class="btn btn-default btn-wide btn-rounded">
                                            <i class="fa fa-file-excel-o"></i> {{ __('Export Excel') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-md-10 col-md-offset-1">
                                    <div class="row text-center">
                                        @php
                                            $statusLabels = ['within_free_period' => 'Within Free Period', 'expiring_soon' => 'Expiring Soon', 'expiring_today' => 'Expiring Today', 'accruing' => 'Accruing'];
                                        @endphp
                                        @foreach ($statusLabels as $code => $label)
                                        <div class="col-md-3">
                                            <h5>{{ $label }}</h5><br>
                                            <h4 style="margin-top:-15px">{{ $status_breakdown[$code] ?? 0 }}</h4>
                                        </div>
                                        @endforeach
                                    </div>
                                    @if ($missing_rates > 0)
                                        <div class="alert alert-danger mt-20">{{ $missing_rates }} exposure(s) are in a currency with no rate under Exchange Rates and are left out of these {{ $default_currency?->name }} totals.</div>
                                    @endif
                                    <div class="row text-center mt-20">
                                        <div class="col-md-6">
                                            <h5>{{ __('Total Estimated Exposure') }}</h5><br>
                                            <h4 style="margin-top:-15px">{{$default_currency?->name}} {{$default_currency?->symbol}}{{$this->fmt($grand_totals['total'] ?? 0)}}</h4>
                                        </div>
                                        <div class="col-md-6">
                                            <h5>{{ __('Total Actual Charged') }}</h5><br>
                                            <h4 style="margin-top:-15px">{{$default_currency?->name}} {{$default_currency?->symbol}}{{$this->fmt($grand_totals['actual_total'] ?? 0)}}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <div class="col-xs-5 p-n"><strong>{{ __('SHIPPING LINES') }}</strong></div>
                            </div>
                        </div>
                        <hr style="width:100%;" size="3" color="black">
                        <div class="panel-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Shipping Line') }}</th>
                                        @foreach (\App\Models\ContainerChargeExposure::chargeTypes(true) as $label)
                                        <th class="text-right">{{$label}}</th>
                                        @endforeach
                                        <th class="text-right">{{ __('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($details) && $summary == null)
                                        @foreach ($pagedRows as $row)
                                        @if ($row['total'] != 0)
                                        <tr>
                                            <td>{{$row['label']}}</td>
                                            @foreach (\App\Models\ContainerChargeExposure::chargeTypes(true) as $label)
                                            <td class="text-right">{{$default_currency?->name}} {{$default_currency?->symbol}}{{$this->fmt($row['buckets'][$label] ?? 0)}}</td>
                                            @endforeach
                                            <td class="text-right"><strong>{{$default_currency?->name}} {{$default_currency?->symbol}}{{$this->fmt($row['total'])}}</strong></td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    @endif
                                    <tr style="background-color: #D3D3D3">
                                        <td><strong>{{ __('Total') }}</strong></td>
                                        @foreach (\App\Models\ContainerChargeExposure::chargeTypes(true) as $label)
                                        <td class="text-right"><strong>{{$default_currency?->name}} {{$default_currency?->symbol}}{{$this->fmt($grand_totals['buckets'][$label] ?? 0)}}</strong></td>
                                        @endforeach
                                        <td class="text-right"><strong>{{$default_currency?->name}} {{$default_currency?->symbol}}{{$this->fmt($grand_totals['total'] ?? 0)}}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                            @include('livewire.freight.partials.pagination', ['paginator' => $pagedRows])
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="panel">
                        <div class="panel-heading">
                            <div class="panel-title">
                                <div class="col-xs-8 p-n"><strong>{{ __('OPEN CONTAINER EXPOSURES') }}</strong> <small class="text-muted">({{ $containerRows->total() }})</small></div>
                            </div>
                        </div>
                        <hr style="width:100%;" size="3" color="black">
                        <div class="panel-body">
                            <div style="overflow-x:auto;">
                            <table class="table table-bordered table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>{{ __('Container #') }}</th>
                                        <th>{{ __('Shipping Line') }}</th>
                                        <th>{{ __('Charge Type') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Last Free Day') }}</th>
                                        <th class="text-right">{{ __('Chargeable Days') }}</th>
                                        <th class="text-right">{{ __('Estimated') }}</th>
                                        <th class="text-right">{{ __('Actual Charged') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($containerRows as $exposureRow)
                                        @php
                                            $statusClass = ['within_free_period' => 'success', 'expiring_soon' => 'warning', 'expiring_today' => 'warning', 'accruing' => 'danger'][$exposureRow['status']] ?? 'default';
                                        @endphp
                                        <tr>
                                            <td>{{ $exposureRow['container_number'] ?? '-' }}</td>
                                            <td>{{ $exposureRow['vendor'] ?? 'Unassigned Shipping Line' }}</td>
                                            <td>{{ $exposureRow['charge_type'] }}</td>
                                            <td><span class="badge bg-{{ $statusClass }}">{{ $statusLabels[$exposureRow['status']] ?? ucwords(str_replace('_', ' ', (string) $exposureRow['status'])) }}</span></td>
                                            <td>{{ $exposureRow['last_free_day'] ?? '-' }}</td>
                                            <td class="text-right">{{ $exposureRow['chargeable_days'] ?? 0 }}</td>
                                            <td class="text-right">{{$default_currency?->name}} {{$default_currency?->symbol}}{{ $this->fmt($exposureRow['estimated_exposure']) }}</td>
                                            <td class="text-right">{{$default_currency?->name}} {{$default_currency?->symbol}}{{ $this->fmt($exposureRow['actual_charge']) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center text-muted">{{ __('No open container exposures.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                            </div>
                            @include('livewire.freight.partials.pagination', ['paginator' => $containerRows])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
