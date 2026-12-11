<div>
    @include('portal.partials.account-styles')

    <div class="page-title">
        <div>
            <h3>{{ __('Payments') }}</h3>
            <p>{{ __('Payments we have received from you, with receipts to download.') }}</p>
        </div>
        <a href="{{ route('customer.statement') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-file-invoice-dollar"></i> {{ __('Account statement') }}</a>
    </div>

    @if ($totals->count())
        <div class="acct-cards">
            @foreach ($totals as $row)
                @php $cur = $currencies->firstWhere('id', $row->currency_id); @endphp
                <div class="acct-card ok">
                    <div class="a-lbl">{{ __('Paid this year') }} ({{ now()->year }})</div>
                    <div class="a-amt"><small>{{ $cur?->name }}</small>{{ number_format((float) $row->total, 2) }}</div>
                    <div class="a-sub">{{ trans_choice(':count payment|:count payments', $row->cnt, ['count' => $row->cnt]) }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="p-card">
        <div class="p-card-head">
            <div class="p-filters">
                <div class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Payment #, reference, invoice #') }}">
                </div>
                @if ($currencies->count() > 1)
                    <select class="form-control" wire:model="currency" style="width:auto;">
                        <option value="">{{ __('All currencies') }}</option>
                        @foreach ($currencies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                @endif
                <input type="date" class="form-control" wire:model="from" title="{{ __('From') }}" style="width:auto;">
                <input type="date" class="form-control" wire:model="to" title="{{ __('To') }}" style="width:auto;">
                @if ($search || $currency || $from || $to)
                    <button type="button" class="btn btn-soft btn-sm" wire:click="clearFilters" style="height:36px;"><i class="fa-solid fa-xmark"></i> {{ __('Clear') }}</button>
                @endif
            </div>
            <span class="text-muted" style="font-size:12px;">{{ $payments->total() }} {{ __('payments') }}</span>
        </div>

        @if ($payments->count())
            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr><th>{{ __('Payment') }}</th><th>{{ __('Date') }}</th><th>{{ __('Method') }}</th><th>{{ __('Reference') }}</th><th>{{ __('For invoice') }}</th><th class="num">{{ __('Amount') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr wire:key="pay-{{ $payment->id }}">
                                <td><span class="p-ref">{{ $payment->payment_number ?: '#' . $payment->id }}</span></td>
                                <td>{{ $payment->date ? \Carbon\Carbon::parse($payment->date)->format('d M Y') : '-' }}</td>
                                <td>{{ $payment->mode_of_payment ? ucwords(strtolower($payment->mode_of_payment)) : '-' }}</td>
                                <td>{{ $payment->reference_code ?: '-' }}</td>
                                <td>{{ $payment->invoice?->invoice_number ?? ($payment->category === 'customer' ? __('Account / deposit') : '-') }}</td>
                                <td class="num" style="font-weight:600;"><span class="p-sub" style="display:inline;">{{ $payment->currency?->name }}</span> {{ number_format((float) $payment->amount, 2) }}</td>
                                <td class="text-right">
                                    @if (isset($receiptFor[$payment->id]))
                                        <a href="{{ route('customer.payments.receipt', $payment->id) }}" class="icon-btn" title="{{ __('Download receipt') }}"><i class="fa-solid fa-file-pdf"></i> {{ __('Receipt') }}</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($payments->hasPages())
                <div class="p-card-body" style="padding-top:6px;padding-bottom:6px;">{{ $payments->links() }}</div>
            @endif
        @else
            <div class="empty">
                <i class="fa-solid fa-money-bill-wave"></i>
                {{ ($search || $currency || $from || $to) ? __('No payments match your filters.') : __('No payments recorded yet.') }}
            </div>
        @endif
    </div>
</div>
