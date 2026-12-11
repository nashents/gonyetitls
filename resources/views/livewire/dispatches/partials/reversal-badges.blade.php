{{-- Partly reversed (some lines) / reversal cancelled; see DispatchLineReversalService --}}
@if ($dispatch->isPartlyReversed())
    <br><span class="badge bg-warning" title="{{ __('Some lines were reversed') }}">{{ __('partly reversed') }}</span>
@endif
@if ($dispatch->reversal_cancelled_at)
    <br><span class="badge bg-info" title="{{ $dispatch->reversal_cancel_comments }}">{{ __('reversal cancelled') }}</span>
    <small>{{ $dispatch->reversal_cancelled_at->format('Y-m-d') }}</small>
@endif
