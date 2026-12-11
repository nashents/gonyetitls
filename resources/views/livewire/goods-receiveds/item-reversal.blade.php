<div>
    @php
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
        $blocked = collect($preview)->contains(fn ($p) => !empty($p['blockers']));
        $wholeGrv = $preview && count($preview) === count($items) && collect($preview)->every(fn ($p) => $p['full']);
    @endphp
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="grvItemReversalModal" tabindex="-1" role="dialog" aria-labelledby="grvItemReversalLabel">
        <div class="modal-dialog" role="document" style="width: 95%; max-width: 1100px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="grvItemReversalLabel"><i class="fa fa-undo"></i> {{ __('Reverse GRV items') }} {{ $grv ? $grv->goods_received_number : '' }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    @if (!$grv)
                        <p class="text-muted">{{ __('Loading...') }}</p>
                    @elseif ($grv->authorization !== 'approved' || $grv->reversed_at)
                        <p class="text-muted">{{ __('Only approved GRVs that are not reversed can have items reversed.') }}</p>
                    @else
                        <p>Tick the items that were received wrongly and enter how many to reverse. Then tick the dispatch lines the wrong goods are coming back from:
                            only those lines are reversed (not whole dispatches). The reversed quantity leaves stock and comes off the supplier bill; the rest stays received.</p>
                        <div style="overflow-x:auto;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th style="width:30px"></th><th>{{ __('Item') }}</th>
                                        <th class="text-right">{{ __('Received') }}</th><th class="text-right">{{ __('In stock') }}</th><th class="text-right">{{ __('Value') }}</th>
                                        <th class="text-right" style="width:140px; white-space:nowrap;">{{ __('Qty to reverse') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                        <tr wire:key="grv-rev-{{ $item['key'] }}">
                                            <td><input type="checkbox" wire:model="selected" value="{{ $item['key'] }}"></td>
                                            <td>{{ $item['label'] }} @if ($item['serial'])<small class="text-muted">{{ __('SN#') }} {{ $item['serial'] }}</small>@endif</td>
                                            <td class="text-right">{{ $fmt($item['received']) }}</td>
                                            <td class="text-right">{{ $fmt($item['balance']) }}</td>
                                            <td class="text-right">{{ number_format($item['amount'], 2) }}</td>
                                            <td class="text-right">
                                                @if (in_array($item['key'], $selected))
                                                    @if ($item['can_split'])
                                                        <input type="number" step="any" min="0" max="{{ $item['received'] }}" class="form-control input-sm text-right"
                                                               wire:model.debounce.500ms="qty.{{ $item['key'] }}">
                                                    @else
                                                        {{ $fmt($item['received']) }}
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-muted">{{ __('No items left on this GRV.') }}</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @error('selected') <span class="text-danger error">{{ $message }}</span>@enderror

                        @if ($preview)
                            <h5><strong>{{ __('What will happen') }}</strong></h5>
                            @foreach ($preview as $key => $p)
                                @php $valueOff = $p['received'] > 0 ? collect($items)->firstWhere('key', $key)['amount'] * min($p['qty'], $p['received']) / $p['received'] : 0; @endphp
                                <div class="panel panel-default" style="margin-bottom:10px;" wire:key="grv-prev-{{ $key }}">
                                    <div class="panel-body" style="padding:10px;">
                                        <strong>{{ $p['label'] }}</strong>{{ __(': reverse') }} {{ $fmt($p['qty']) }} of {{ $fmt($p['received']) }}
                                        ({{ number_format($valueOff, 2) }} off the supplier bill){{ $p['full'] ? ', the whole item' : ', ' . $fmt($p['received'] - $p['qty']) . ' stay received' }}.
                                        @if ($p['lines'])
                                            <div style="margin-top:6px;">{{ __('Tick the dispatch lines the wrong goods come back from:') }}</div>
                                            <div style="column-width: 330px; margin-top:4px;">
                                                @foreach ($p['lines'] as $line)
                                                    <label style="display:block; font-weight:normal; margin:0;" wire:key="grv-line-{{ $key }}-{{ $line['id'] }}">
                                                        <input type="checkbox" wire:model="lines.{{ $key }}" value="{{ $line['id'] }}">
                                                        {{ $line['dispatch'] }}
                                                        @if ($line['reg'])<strong>{{ $line['reg'] }}</strong>@endif
                                                        <small class="text-muted">{{ __('qty') }} {{ $fmt($line['qty']) }} @if ($line['date']) &middot; {{ $line['date'] }} @endif</small>
                                                    </label>
                                                @endforeach
                                            </div>
                                            <small>{{ __('Ticked lines bring back') }} {{ $fmt($p['returns']) }}; already in stock {{ $fmt($p['in_stock']) }}
                                                @if ($p['reserved'] > 0) ({{ $fmt($p['reserved']) }} held by pending dispatches) @endif.</small>
                                        @else
                                            <div><small class="text-muted">{{ __('Not on any approved dispatch.') }}</small></div>
                                        @endif
                                        @foreach ($p['blockers'] as $b)
                                            <div class="text-danger"><small><i class="fa fa-times"></i> {{ $b }}</small></div>
                                        @endforeach
                                        @foreach ($p['warnings'] as $w)
                                            <div class="text-warning"><small><i class="fa fa-exclamation-triangle"></i> {{ $w }}</small></div>
                                        @endforeach
                                        @if (!$p['blockers'] && !$p['warnings'])
                                            <div class="text-success"><small><i class="fa fa-check"></i> OK</small></div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @if ($wholeGrv)
                                <div class="alert alert-warning">{{ __('Every remaining item is ticked in full: this reverses the whole GRV (its supplier bill is deleted and the GRV moves to Rejected).') }}</div>
                            @endif
                        @endif

                        <div class="form-group">
                            <label>{{ __('Why are these items being reversed?') }}<span class="required" style="color: red">*</span></label>
                            <textarea class="form-control" wire:model.defer="comments" rows="2" placeholder="e.g. Wrong items delivered, returned to supplier"></textarea>
                            @error('comments') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                    @endif

                    @if ($grv && $reversed->isNotEmpty())
                        <hr>
                        <h5><strong>{{ __('Already reversed') }}</strong></h5>
                        <table class="table table-bordered table-sm">
                            <thead><tr><th>{{ __('Item') }}</th><th class="text-right">{{ __('Qty') }}</th><th class="text-right">{{ __('Value') }}</th><th>{{ __('Reversed') }}</th></tr></thead>
                            <tbody>
                                @foreach ($reversed as $i => $r)
                                    <tr wire:key="grv-done-{{ $i }}">
                                        <td>{{ $r['label'] }} @if (!$r['full'])<small class="text-muted">{{ __('(part)') }}</small>@endif</td>
                                        <td class="text-right">{{ $fmt($r['qty']) }}</td>
                                        <td class="text-right">{{ number_format($r['amount'], 2) }}</td>
                                        <td style="white-space: normal;"><small>{{ $r['date'] }} {{ $r['by'] ? 'by ' . $r['by'] : '' }}
                                            @if ($r['comments'])<br><em class="text-muted">{{ $r['comments'] }}</em>@endif</small></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
                <div class="modal-footer">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                        @if ($grv && $grv->authorization === 'approved' && !$grv->reversed_at && $items)
                            <button type="button" class="btn bg-danger btn-wide btn-rounded" wire:click="reverse" wire:loading.attr="disabled"
                                    @if ($blocked || !$preview) disabled @endif>
                                <i class="fa fa-undo"></i>{{ __('Reverse') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
