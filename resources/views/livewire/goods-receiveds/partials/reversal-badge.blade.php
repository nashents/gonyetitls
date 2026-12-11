{{-- Some items reversed on their own; see GoodsReceivedItemReversalService --}}
@if ($goods_received->isPartlyReversed())
    <br><span class="badge bg-warning">{{ __('partly reversed') }}</span>
    {{ $goods_received->item_reversals->count() }} item(s)
@endif
