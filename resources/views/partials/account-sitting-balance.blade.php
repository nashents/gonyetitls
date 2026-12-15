{{-- Sitting balance of the account picked in a receiving/paying account select.
     Pass $accounts (collection) and $selected (the selected account id). --}}
@php
    $sittingAccount = $selected ? collect($accounts)->firstWhere('id', (int) $selected) : null;
@endphp
@if ($sittingAccount)
    @php $sittingBalance = (float) $sittingAccount->balance; @endphp
    <div style="margin-top:4px;">
        <small>
            {{ __('Sitting balance') }}:
            <strong style="color: {{ $sittingBalance < 0 ? '#d9534f' : '#2e7d32' }};">
                {{ $sittingAccount->currency ? $sittingAccount->currency->symbol : '' }}{{ number_format($sittingBalance, 2) }}
            </strong>
            @if ($sittingAccount->picker_reference !== '')
                <span class="text-muted">| {{ __('Ref') }}: {{ $sittingAccount->picker_reference }}</span>
            @endif
        </small>
    </div>
@endif
