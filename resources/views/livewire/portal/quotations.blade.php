<div>
    @include('portal.partials.account-styles')

    <div class="page-title">
        <div>
            <h3>{{ __('Quotations') }}</h3>
            <p>{{ __('Quotations we have prepared for you and the orders confirmed from them.') }}</p>
        </div>
    </div>

    <div class="p-card">
        <div class="p-card-head">
            <div class="p-filters">
                <div class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Quotation #, order #, description') }}">
                </div>
                <select class="form-control" wire:model="status" style="width:auto;">
                    <option value="">{{ __('All quotations') }}</option>
                    <option value="valid">{{ __('Valid') }}</option>
                    <option value="expired">{{ __('Expired') }}</option>
                    <option value="sales_order">{{ __('Confirmed orders') }}</option>
                    <option value="closed">{{ __('Closed') }}</option>
                </select>
            </div>
            <span class="text-muted" style="font-size:12px;">{{ $quotations->total() }} {{ __('quotations') }}</span>
        </div>

        @if ($quotations->count())
            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr><th>{{ __('Quotation') }}</th><th>{{ __('Description') }}</th><th>{{ __('Date') }}</th><th>{{ __('Valid until') }}</th><th class="num">{{ __('Total') }}</th><th>{{ __('Status') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($quotations as $quotation)
                            @php
                                $isOrder = $quotation->isSalesOrder();
                                $expired = $quotation->status && $quotation->expiry && \Carbon\Carbon::parse($quotation->expiry)->lt(now()->startOfDay());
                                [$tone, $label] = $isOrder ? ['done', __('Confirmed order')]
                                    : (! $quotation->status ? ['pending', __('Closed')]
                                    : ($expired ? ['hold', __('Expired')] : ['active', __('Valid')]));
                            @endphp
                            <tr wire:key="q-{{ $quotation->id }}">
                                <td>
                                    <span class="p-ref">{{ $quotation->quotation_number }}</span>
                                    @if ($isOrder)<span class="p-sub">{{ __('Order') }} {{ $quotation->sales_order_number }}</span>@endif
                                </td>
                                <td style="max-width:280px;">{{ \Illuminate\Support\Str::limit(strip_tags((string) $quotation->subheading), 70) ?: '-' }}</td>
                                <td>{{ $quotation->date ? \Carbon\Carbon::parse($quotation->date)->format('d M Y') : '-' }}</td>
                                <td>{{ $quotation->expiry ? \Carbon\Carbon::parse($quotation->expiry)->format('d M Y') : '-' }}</td>
                                <td class="num"><span class="p-sub" style="display:inline;">{{ $quotation->currency?->name }}</span> {{ number_format((float) $quotation->total, 2) }}</td>
                                <td><span class="pill pill-{{ $tone }}">{{ $label }}</span></td>
                                <td class="text-right">
                                    <a href="{{ route('customer.quotations.pdf', $quotation->id) }}" class="icon-btn" title="{{ __('Download PDF') }}"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($quotations->hasPages())
                <div class="p-card-body" style="padding-top:6px;padding-bottom:6px;">{{ $quotations->links() }}</div>
            @endif
        @else
            <div class="empty">
                <i class="fa-solid fa-file-signature"></i>
                {{ ($search || $status) ? __('No quotations match your filters.') : __('No quotations yet.') }}
            </div>
        @endif
    </div>
</div>
