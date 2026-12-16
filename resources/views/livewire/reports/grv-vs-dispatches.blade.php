@php
    $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
    $money = fn ($n) => number_format((float) $n, 2);
@endphp
<div class="container-fluid">

    <div class="row mt-15">
        <div class="col-md-12">
            <div class="panel border-primary no-border border-3-top">
                <div class="panel-heading">
                    <div class="panel-title">
                        <h5>
                            <i class="fas fa-exchange-alt"></i>
                            {{ __('GRVs vs Dispatches') }}
                        </h5>
                    </div>
                </div>

                <div class="panel-body">

                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>{{ __('From') }}</label>
                                <input type="date" class="form-control" wire:model="from">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>{{ __('To') }}</label>
                                <input type="date" class="form-control" wire:model="to">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>{{ __('Item Type') }}</label>
                                <select class="form-control" wire:model="item_type">
                                    <option value="all">{{ __('All') }}</option>
                                    <option value="inventory">{{ __('Inventory') }}</option>
                                    <option value="tyre">{{ __('Tyres') }}</option>
                                    <option value="asset">{{ __('Assets') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>{{ __('Store') }}</label>
                                <select class="form-control" wire:model="store_id">
                                    <option value="">{{ __('All Stores') }}</option>
                                    @foreach ($stores as $store)
                                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group" style="position:relative;">
                                <label>{{ __('Product') }}</label>
                                @if ($this->selectedProductLabel)
                                    <div class="form-control" style="height:auto; min-height:34px; background:#eef5ff; display:flex; align-items:center; justify-content:space-between;" title="{{ $this->selectedProductLabel }}">
                                        <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $this->selectedProductLabel }}</span>
                                        <a href="#" wire:click.prevent="clearProduct" title="{{ __('Clear product') }}" style="margin-left:6px; color:#c62828;"><i class="fa fa-times"></i></a>
                                    </div>
                                @else
                                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Type to search...') }}" autocomplete="off">
                                    @if ($this->productSuggestions->isNotEmpty())
                                        <ul class="list-group" style="position:absolute; z-index:1000; left:0; right:0; max-height:260px; overflow-y:auto; box-shadow:0 4px 10px rgba(0,0,0,.15); margin:2px 0 0; min-width:280px;">
                                            @foreach ($this->productSuggestions as $suggestion)
                                                <li class="list-group-item" style="padding:6px 10px; cursor:pointer;" wire:key="grv-prod-{{ $suggestion['id'] }}" wire:click="selectProduct({{ $suggestion['id'] }})">{{ $suggestion['label'] }}</li>
                                            @endforeach
                                        </ul>
                                    @elseif (mb_strlen(trim((string) $search)) >= 2)
                                        <small class="text-muted">{{ __('No exact product match; filtering by the text.') }}</small>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>{{ __('View') }}</label>
                                <select class="form-control" wire:model="view">
                                    <option value="summary">{{ __('Summary by product') }}</option>
                                    <option value="detail">{{ __('Detail (every GRV and dispatch)') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-bottom:10px;">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-default btn-sm" wire:click="clearFilters">
                                <i class="fa fa-refresh"></i> {{ __('Reset Filters') }}
                            </button>
                            <span wire:loading class="text-muted" style="margin-left:8px;"><i class="fa fa-spinner fa-spin"></i> {{ __('Loading...') }}</span>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="button" class="btn btn-default btn-sm border-primary" wire:click="exportExcel" wire:loading.attr="disabled">
                                <i class="fa fa-file-excel-o" style="color:green"></i> {{ __('Excel') }}
                            </button>
                            <button type="button" class="btn btn-default btn-sm border-primary" wire:click="exportPDF" wire:loading.attr="disabled">
                                <i class="fa fa-file-pdf-o" style="color:red"></i> {{ __('PDF') }}
                            </button>
                        </div>
                    </div>

                    @if ($view === 'summary')
                        <div class="row">
                            @foreach ([
                                ['label' => 'Received on GRVs', 'qty' => $rows->sum('received_qty'), 'value' => $rows->sum('received_value'), 'count' => $rows->sum('grv_count'), 'icon' => 'fa-arrow-down', 'color' => '#2e7d32'],
                                ['label' => 'Dispatched', 'qty' => $rows->sum('dispatched_qty'), 'value' => $rows->sum('dispatched_value'), 'count' => $rows->sum('dispatch_count'), 'icon' => 'fa-arrow-up', 'color' => '#c62828'],
                                ['label' => 'Pending Dispatch', 'qty' => $rows->sum('pending_qty'), 'value' => null, 'count' => null, 'icon' => 'fa-clock-o', 'color' => '#ef6c00'],
                                ['label' => 'Net (Received - Dispatched)', 'qty' => $rows->sum('net_qty'), 'value' => $rows->sum('received_value') - $rows->sum('dispatched_value'), 'count' => null, 'icon' => 'fa-balance-scale', 'color' => '#1565c0'],
                            ] as $tile)
                                <div class="col-md-3">
                                    <div style="border:1px solid #e3e3e3; border-left:4px solid {{ $tile['color'] }}; border-radius:4px; padding:10px 12px; margin-bottom:12px;">
                                        <div class="text-muted"><i class="fa {{ $tile['icon'] }}"></i> {{ __($tile['label']) }}</div>
                                        <div style="font-size:20px; font-weight:600;">{{ $fmt($tile['qty']) }} <small class="text-muted">{{ __('qty') }}</small></div>
                                        @if (!is_null($tile['value']))
                                            <div class="text-muted">{{ $currency }} {{ $money($tile['value']) }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-sm table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('Type') }}</th>
                                        <th>{{ __('Product') }}</th>
                                        <th class="text-right">{{ __('GRVs') }}</th>
                                        <th class="text-right">{{ __('Received Qty') }}</th>
                                        <th class="text-right">{{ __('Received Value') }}</th>
                                        <th class="text-right">{{ __('Dispatches') }}</th>
                                        <th class="text-right">{{ __('Dispatched Qty') }}</th>
                                        <th class="text-right">{{ __('Dispatched Value') }}</th>
                                        <th class="text-right">{{ __('Pending Qty') }}</th>
                                        <th class="text-right">{{ __('Net Qty') }}</th>
                                        <th class="text-right">{{ __('In Stock Now') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $row)
                                        <tr>
                                            <td>{{ __($row['type_label']) }}</td>
                                            <td>
                                                @if ($row['product_id'])
                                                    <a href="#" wire:click.prevent="selectProduct({{ $row['product_id'] }}, true)" title="{{ __('Show the GRVs and dispatches of this product') }}">{{ $row['product'] }}</a>
                                                @else
                                                    {{ $row['product'] }}
                                                @endif
                                                @if ($row['uom'])<small class="text-muted">({{ $row['uom'] }})</small>@endif
                                            </td>
                                            <td class="text-right">{{ $row['grv_count'] }}</td>
                                            <td class="text-right">{{ $fmt($row['received_qty']) }}</td>
                                            <td class="text-right">{{ $money($row['received_value']) }}</td>
                                            <td class="text-right">{{ $row['dispatch_count'] }}</td>
                                            <td class="text-right">{{ $fmt($row['dispatched_qty']) }}</td>
                                            <td class="text-right">{{ $money($row['dispatched_value']) }}</td>
                                            <td class="text-right">{{ $row['pending_qty'] > 0 ? $fmt($row['pending_qty']) : '' }}</td>
                                            <td class="text-right" style="font-weight:600; color:{{ $row['net_qty'] < 0 ? '#c62828' : 'inherit' }}">{{ $fmt($row['net_qty']) }}</td>
                                            <td class="text-right">{{ $fmt($row['in_stock']) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="11" class="text-center text-muted">{{ __('No GRVs or dispatches in this period.') }}</td></tr>
                                    @endforelse
                                </tbody>
                                @if ($rows->isNotEmpty())
                                    <tfoot>
                                        <tr style="font-weight:600;">
                                            <td colspan="2">{{ __('Total') }}</td>
                                            <td class="text-right">{{ $rows->sum('grv_count') }}</td>
                                            <td class="text-right">{{ $fmt($rows->sum('received_qty')) }}</td>
                                            <td class="text-right">{{ $money($rows->sum('received_value')) }}</td>
                                            <td class="text-right">{{ $rows->sum('dispatch_count') }}</td>
                                            <td class="text-right">{{ $fmt($rows->sum('dispatched_qty')) }}</td>
                                            <td class="text-right">{{ $money($rows->sum('dispatched_value')) }}</td>
                                            <td class="text-right">{{ $fmt($rows->sum('pending_qty')) }}</td>
                                            <td class="text-right">{{ $fmt($rows->sum('net_qty')) }}</td>
                                            <td class="text-right">{{ $fmt($rows->sum('in_stock')) }}</td>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-sm table-condensed table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Document') }}</th>
                                        <th>{{ __('Type') }}</th>
                                        <th>{{ __('Product') }}</th>
                                        <th>{{ __('Stock #') }}</th>
                                        <th>{{ __('Store') }}</th>
                                        <th>{{ __('Vendor / Issued To') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th class="text-right">{{ __('Qty In') }}</th>
                                        <th class="text-right">{{ __('Qty Out') }}</th>
                                        <th class="text-right">{{ __('Value') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $row)
                                        @php $isGrv = $row['kind'] === 'grv'; @endphp
                                        <tr>
                                            <td>{{ $row['date'] }}</td>
                                            <td>
                                                <span class="label {{ $isGrv ? 'label-success' : 'label-danger' }}">{{ $isGrv ? __('GRV') : __('Dispatch') }}</span>
                                                <a href="{{ $isGrv ? route('goods_receiveds.preview', $row['doc_id']) : route('dispatches.preview', $row['doc_id']) }}" target="_blank" rel="noopener">{{ $row['doc_number'] }}</a>
                                            </td>
                                            <td>{{ __($row['type_label']) }}</td>
                                            <td>
                                                @if ($row['product_id'] && !$product_id)
                                                    <a href="#" wire:click.prevent="selectProduct({{ $row['product_id'] }})" title="{{ __('Show only this product') }}">{{ $row['product'] }}</a>
                                                @else
                                                    {{ $row['product'] }}
                                                @endif
                                            </td>
                                            <td>{{ $row['stock_number'] }}</td>
                                            <td>{{ $row['store'] }}</td>
                                            <td>{{ $row['party'] }}</td>
                                            <td>
                                                @php $badge = ['approved' => 'label-success', 'pending' => 'label-warning', 'reversed' => 'label-default'][$row['status']] ?? 'label-default'; @endphp
                                                <span class="label {{ $badge }}">{{ __(ucfirst($row['status'])) }}</span>
                                            </td>
                                            <td class="text-right">{{ $isGrv ? $fmt($row['qty']) : '' }}</td>
                                            <td class="text-right">{{ $isGrv ? '' : $fmt($row['qty']) }}</td>
                                            <td class="text-right">{{ $money($row['value']) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="11" class="text-center text-muted">{{ __('No GRVs or dispatches in this period.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <p class="text-muted" style="margin-top:8px;">
                        <small>
                            {{ __('Received counts items on approved GRVs dated in the period (fully reversed items count 0). Dispatched counts lines still issued on approved, unreversed dispatches dated in the period; Pending is dispatches awaiting authorization. Stock that came in without a GRV (opening stock, imports) is not received here, so Net can be negative. Values are in :p1. In Stock Now is today\'s balance and ignores the dates.', ['p1' => $currency ?: __('the base currency')]) }}
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
