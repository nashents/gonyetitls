<div>
    @php use App\Support\CustomerPortal as CP; @endphp
    @include('portal.partials.account-styles')

    <div class="page-title">
        <div>
            <h3>{{ __('Invoices') }}</h3>
            <p>{{ __('All invoices issued to you, with what has been paid and what is still due.') }}</p>
        </div>
        <a href="{{ route('customer.statement') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-file-invoice-dollar"></i> {{ __('Account statement') }}</a>
    </div>

    <div class="acct-cards">
        @forelse ($summary as $row)
            @php $cur = $currencies->firstWhere('id', $row->currency_id); @endphp
            <div class="acct-card due">
                <div class="a-lbl">{{ __('Amount due') }}</div>
                <div class="a-amt"><small>{{ $cur?->name }}</small>{{ number_format((float) $row->due, 2) }}</div>
                <div class="a-sub">{{ trans_choice(':count invoice to pay|:count invoices to pay', $row->open_count, ['count' => $row->open_count]) }}</div>
            </div>
            <div class="acct-card {{ (float) $row->overdue > 0 ? 'overdue' : 'ok' }}">
                <div class="a-lbl">{{ __('Overdue') }}</div>
                <div class="a-amt"><small>{{ $cur?->name }}</small>{{ number_format((float) $row->overdue, 2) }}</div>
                <div class="a-sub">{{ (float) $row->overdue > 0 ? __('Past the due date') : __('Nothing overdue') }}</div>
            </div>
        @empty
            <div class="acct-card ok">
                <div class="a-lbl">{{ __('Amount due') }}</div>
                <div class="a-amt">0.00</div>
                <div class="a-sub">{{ __('You are all paid up. Thank you!') }}</div>
            </div>
        @endforelse
    </div>

    <div class="p-card">
        <div class="p-card-head">
            <div class="p-filters">
                <div class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Invoice #, order #, reference') }}">
                </div>
                <select class="form-control" wire:model="status" style="width:auto;">
                    <option value="">{{ __('All invoices') }}</option>
                    <option value="open">{{ __('To pay') }}</option>
                    <option value="overdue">{{ __('Overdue') }}</option>
                    <option value="Unpaid">{{ __('Unpaid') }}</option>
                    <option value="Partial">{{ __('Partly paid') }}</option>
                    <option value="Paid">{{ __('Paid') }}</option>
                </select>
                @if ($currencies->count() > 1)
                    <select class="form-control" wire:model="currency" style="width:auto;">
                        <option value="">{{ __('All currencies') }}</option>
                        @foreach ($currencies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <span class="text-muted" style="font-size:12px;">{{ $invoices->total() }} {{ __('invoices') }}</span>
        </div>

        @if ($invoices->count())
            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr>
                            <th>{{ __('Invoice') }}</th><th>{{ __('Date') }}</th><th>{{ __('Due date') }}</th>
                            <th class="num">{{ __('Total') }}</th><th class="num">{{ __('Paid') }}</th><th class="num">{{ __('Balance') }}</th>
                            <th>{{ __('Status') }}</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            @php
                                $overdue = CP::isOverdue($invoice);
                                $tone = $invoice->status === 'Paid' ? 'done' : ($overdue ? 'cancelled' : ($invoice->status === 'Partial' ? 'hold' : 'active'));
                                $label = $invoice->status === 'Paid' ? __('Paid') : ($overdue ? __('Overdue') : ($invoice->status === 'Partial' ? __('Partly paid') : __('Unpaid')));
                                $code = $invoice->currency?->name;
                            @endphp
                            <tr wire:key="inv-{{ $invoice->id }}">
                                <td>
                                    <span class="p-ref">{{ $invoice->invoice_number }}</span>
                                    @if ($invoice->purchase_order_number)<span class="p-sub">{{ __('Order #') }} {{ $invoice->purchase_order_number }}</span>@endif
                                </td>
                                <td>{{ $invoice->date ? \Carbon\Carbon::parse($invoice->date)->format('d M Y') : '-' }}</td>
                                <td class="{{ $overdue ? 'overdue-text' : '' }}">{{ $invoice->expiry ? \Carbon\Carbon::parse($invoice->expiry)->format('d M Y') : '-' }}</td>
                                <td class="num"><span class="p-sub" style="display:inline;">{{ $code }}</span> {{ number_format((float) $invoice->total, 2) }}</td>
                                <td class="num">{{ number_format((float) $invoice->paid, 2) }}</td>
                                <td class="num" style="font-weight:600;">{{ number_format((float) $invoice->balance, 2) }}</td>
                                <td><span class="pill pill-{{ $tone }}">{{ $label }}</span></td>
                                <td class="text-right">
                                    <a href="{{ route('customer.invoices.pdf', $invoice->id) }}" class="icon-btn" title="{{ __('Download PDF') }}"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($invoices->hasPages())
                <div class="p-card-body" style="padding-top:6px;padding-bottom:6px;">{{ $invoices->links() }}</div>
            @endif
        @else
            <div class="empty">
                <i class="fa-solid fa-file-invoice"></i>
                {{ ($search || $status || $currency) ? __('No invoices match your filters.') : __('No invoices yet.') }}
            </div>
        @endif
    </div>
</div>
