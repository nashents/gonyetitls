<div>
    @php $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.'); @endphp
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="grvItemReversalModal" tabindex="-1" role="dialog" aria-labelledby="grvItemReversalLabel">
        <div class="modal-dialog" role="document" style="width: 95%; max-width: 1100px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="grvItemReversalLabel"><i class="fa fa-undo"></i> Reverse GRV items {{ $grv ? $grv->goods_received_number : '' }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    @if (!$grv)
                        <p class="text-muted">Loading...</p>
                    @elseif ($grv->authorization !== 'approved' || $grv->reversed_at)
                        <p class="text-muted">Only approved GRVs that are not reversed can have items reversed.</p>
                    @else
                        <p>Tick the items that were received wrongly. Any approved dispatch lines holding exactly these items are reversed first
                            (only those lines, not whole dispatches), then the items leave stock and come off the supplier bill. The other items stay received.</p>
                        <div style="overflow-x:auto;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr><th style="width:30px"></th><th>Item</th><th class="text-right">Qty</th><th class="text-right">In stock</th><th class="text-right">Value</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                        <tr wire:key="grv-rev-{{ $item['key'] }}">
                                            <td><input type="checkbox" wire:model="selected" value="{{ $item['key'] }}"></td>
                                            <td>{{ $item['label'] }} @if ($item['serial'])<small class="text-muted">SN# {{ $item['serial'] }}</small>@endif</td>
                                            <td class="text-right">{{ $item['qty'] }}</td>
                                            <td class="text-right">{{ $fmt($item['balance']) }}</td>
                                            <td class="text-right">{{ number_format((float) $item['amount'], 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-muted">No items left on this GRV.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @error('selected') <span class="text-danger error">{{ $message }}</span>@enderror

                        @if ($preview)
                            @php $blocked = collect($preview)->contains(fn ($p) => !empty($p['blockers'])); @endphp
                            <h5><strong>What will happen</strong></h5>
                            <div style="overflow-x:auto;">
                                <table class="table table-bordered table-sm">
                                    <thead><tr><th>Item</th><th>Dispatch lines to reverse</th><th>Problems</th></tr></thead>
                                    <tbody>
                                        @foreach ($preview as $key => $p)
                                            <tr wire:key="grv-prev-{{ $key }}">
                                                <td>{{ $p['label'] }}</td>
                                                <td style="white-space: normal;">
                                                    @forelse ($p['lines'] as $line)
                                                        <div>{{ $line['dispatch'] }} <small>qty {{ $fmt($line['qty']) }} @if ($line['date']) &middot; {{ $line['date'] }} @endif</small></div>
                                                    @empty
                                                        <span class="text-muted">Not dispatched</span>
                                                    @endforelse
                                                </td>
                                                <td style="white-space: normal;">
                                                    @forelse ($p['blockers'] as $b)
                                                        <div class="text-danger"><small>{{ $b }}</small></div>
                                                    @empty
                                                        <span class="text-success"><small>OK</small></span>
                                                    @endforelse
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if (count($preview) === count($items))
                                <div class="alert alert-warning">Every remaining item is ticked: this reverses the whole GRV (its supplier bill is deleted and the GRV moves to Rejected).</div>
                            @endif
                        @endif

                        <div class="form-group">
                            <label>Why are these items being reversed?<span class="required" style="color: red">*</span></label>
                            <textarea class="form-control" wire:model.defer="comments" rows="2" placeholder="e.g. Wrong items delivered, returned to supplier"></textarea>
                            @error('comments') <span class="text-danger error">{{ $message }}</span>@enderror
                        </div>
                    @endif

                    @if ($grv && $reversed->isNotEmpty())
                        <hr>
                        <h5><strong>Items already reversed</strong></h5>
                        <table class="table table-bordered table-sm">
                            <thead><tr><th>Item</th><th class="text-right">Qty</th><th class="text-right">Value</th><th>Reversed</th></tr></thead>
                            <tbody>
                                @foreach ($reversed as $i => $r)
                                    <tr wire:key="grv-done-{{ $i }}">
                                        <td>{{ $r['label'] }}</td>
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
                        <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>Close</button>
                        @if ($grv && $grv->authorization === 'approved' && !$grv->reversed_at && $items)
                            <button type="button" class="btn bg-danger btn-wide btn-rounded" wire:click="reverse" wire:loading.attr="disabled"
                                    @if (!empty($blocked)) disabled @endif>
                                <i class="fa fa-undo"></i>Reverse ticked items
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
