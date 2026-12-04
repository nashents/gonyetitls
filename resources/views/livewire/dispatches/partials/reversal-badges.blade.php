{{-- Partly reversed (some lines) / reversal cancelled; see DispatchLineReversalService --}}
@if ($dispatch->isPartlyReversed())
    <br><span class="badge bg-warning" title="Some lines were reversed">partly reversed</span>
@endif
@if ($dispatch->reversal_cancelled_at)
    <br><span class="badge bg-info" title="{{ $dispatch->reversal_cancel_comments }}">reversal cancelled</span>
    <small>{{ $dispatch->reversal_cancelled_at->format('Y-m-d') }}</small>
@endif
