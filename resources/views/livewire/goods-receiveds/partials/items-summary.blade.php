@php
    $dispatchRows = app(\App\Services\GoodsReceiveds\GoodsReceivedDispatchStatus::class)->forGoodsReceived($goods_received);
    $stateBadge = [
        'full' => ['success', 'Dispatched'],
        'part' => ['warning', 'Part dispatched'],
    ];
@endphp
@if ($dispatchRows->isEmpty())
    <span class="text-muted">&mdash;</span>
@else
    @foreach ($dispatchRows as $item)
        @php $state = \App\Services\GoodsReceiveds\GoodsReceivedDispatchStatus::state($item); @endphp
        <div class="text-nowrap">
            <small @if ($item['deleted']) class="text-danger" @endif>
                <strong>{{ $item['number'] }}</strong>
                {{ $item['product'] }}
                x {{ $item['qty'] }}
                @if ($item['unit'])
                    ({{ $item['unit'] }})
                @endif
                @if ($item['deleted'])
                    <em>{{ __('(deleted)') }}</em>
                @endif
                @if ($item['reversed'])
                    <span class="badge bg-dark">{{ __('Reversed') }}</span>
                @elseif ($item['reversed_qty'] > 0)
                    <span class="badge bg-dark">{{ rtrim(rtrim(number_format($item['reversed_qty'], 2, '.', ''), '0'), '.') }} reversed</span>
                @endif
                @if (isset($stateBadge[$state]))
                    <span class="badge bg-{{ $stateBadge[$state][0] }}">{{ $stateBadge[$state][1] }}</span>
                @endif
                @if ($item['pending'] > 0)
                    <span class="badge bg-info">{{ __('On pending dispatch') }}</span>
                @endif
            </small>
        </div>
    @endforeach
    <button type="button" class="btn btn-xs btn-default mt-5" title="{{ __('See what was dispatched, on which dispatches, and what is left') }}"
            wire:click="$emitTo('goods-receiveds.dispatch-status', 'showGrvDispatchStatus', {{ $goods_received->id }})">
        <i class="fa fa-truck"></i> {{ __('Dispatches') }}
    </button>
@endif
