<div>
    @php
        $fmt = fn ($n) => $n === null ? '' : rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
        $statusClass = ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger', 'reversed' => 'default'];
    @endphp
    <div wire:ignore.self data-backdrop="static" data-keyboard="false" class="modal" id="grvDispatchStatusModal" tabindex="-1" role="dialog" aria-labelledby="grvDispatchStatusLabel">
        <div class="modal-dialog" role="document" style="width: 95%; max-width: 1200px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="grvDispatchStatusLabel"><i class="fa fa-truck"></i> {{ __('Dispatch status') }}{{ $grv ? ': GRV ' . $grv->goods_received_number : '' }}<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button></h4>
                </div>
                <div class="modal-body">
                    <div wire:loading.flex class="text-muted">{{ __('Loading...') }}</div>
                    <div wire:loading.remove>
                    @if (!$grv)
                        <p class="text-muted">{{ __('No GRV selected.') }}</p>
                    @elseif ($rows->isEmpty())
                        <p class="text-muted">{{ __('This GRV has no stock items.') }}</p>
                    @else
                        <div style="overflow-x: auto;">
                        <table class="table table-bordered table-sm" style="margin-bottom: 5px;">
                            <thead>
                                <tr>
                                    <th>{{ __('Item') }}</th>
                                    <th class="text-right">{{ __('Received') }}</th>
                                    <th class="text-right">{{ __('Dispatched') }}</th>
                                    <th class="text-right">{{ __('Pending') }}</th>
                                    <th class="text-right">{{ __('Remaining') }}</th>
                                    <th style="min-width: 280px;">{{ __('Dispatches') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $i => $row)
                                    <tr wire:key="grv-ds-{{ $i }}">
                                        <td>
                                            <strong>{{ $row['number'] }}</strong> {{ $row['product'] }}
                                            @if ($row['serial'])<br><small class="text-muted">{{ __('SN#:') }} {{ $row['serial'] }}</small>@endif
                                            @if ($row['deleted'])<br><small class="text-danger"><em>{{ __('(deleted)') }}</em></small>@endif
                                            @if ($row['reversed'])<br><span class="badge bg-dark">{{ __('Reversed off this GRV') }}</span>
                                            @elseif ($row['reversed_qty'] > 0)<br><span class="badge bg-dark">{{ $fmt($row['reversed_qty']) }} reversed off this GRV</span>@endif
                                        </td>
                                        <td class="text-right">{{ $fmt($row['received']) }} {{ $row['unit'] }}</td>
                                        <td class="text-right">{{ $fmt($row['dispatched']) }}</td>
                                        <td class="text-right">{{ $row['pending'] > 0 ? $fmt($row['pending']) : '' }}</td>
                                        <td class="text-right"><strong>{{ $fmt($row['remaining']) }}</strong></td>
                                        <td>
                                            @forelse ($row['dispatches'] as $d)
                                                <div style="white-space: normal; word-break: break-word; padding: 2px 0;">
                                                    <a href="{{ route('dispatches.show', $d['id']) }}" target="_blank"><strong>{{ $d['number'] }}</strong></a>
                                                    <span class="badge bg-{{ $statusClass[$d['status']] ?? 'default' }}">{{ ucfirst($d['status']) }}</span>
                                                    <small>
                                                        {{ __('qty') }} {{ $fmt($d['qty']) }}
                                                        @if ($d['date']) &middot; {{ $d['date'] }} @endif
                                                        @if ($d['issued_to']) &middot; {{ $d['issued_to'] }} @endif
                                                        @if ($d['note'])<br><em class="text-muted">{{ $d['note'] }}</em>@endif
                                                    </small>
                                                </div>
                                            @empty
                                                <span class="text-muted">{{ __('Not dispatched') }}</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>
                        <small class="text-muted">
                            Dispatched counts approved dispatches only; reversed and rejected dispatches are listed but not counted.
                            Remaining is the current stock balance, so it also reflects transfers, sales and stock adjustments.
                        </small>
                    @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gray btn-wide btn-rounded" data-dismiss="modal"><i class="fa fa-times"></i>{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
