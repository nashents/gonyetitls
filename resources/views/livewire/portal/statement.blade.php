<div>
    @include('portal.partials.account-styles')
    <style>
        .stmt-form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
        .stmt-form .fld label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; margin-bottom: 4px; }
        .stmt-form .form-control { border-radius: 8px; border-color: var(--line); box-shadow: none; height: 38px; font-size: 13px; }
        .presets { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 14px; }
        .presets button { border: 1px solid var(--line); background: #fff; border-radius: 999px; padding: 4px 12px; font-size: 12px; color: var(--ink); }
        .presets button:hover { border-color: var(--brand); color: var(--brand); }
        .stmt-head { display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .stmt-head .who { font-size: 13px; color: var(--muted); }
        .stmt-head .who strong { color: var(--ink); font-size: 15px; display: block; }
        .stmt-totals { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin: 18px 0 4px; }
        .stmt-totals > div { background: #f8fafc; border-radius: 10px; padding: 12px 14px; }
        .stmt-totals .k { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; }
        .stmt-totals .v { font-size: 17px; font-weight: 700; margin-top: 2px; }
        .stmt-totals .closing { background: var(--brand); }
        .stmt-totals .closing .k, .stmt-totals .closing .v { color: #fff; }
        .p-table tr.opening td, .p-table tr.closing td { background: #fafbfc; font-weight: 600; }
        .type-ico { width: 26px; height: 26px; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; margin-right: 8px; }
        .t-invoice { background: #dbeafe; color: #2563eb; } .t-payment { background: #dcfce7; color: #16a34a; }
        .t-credit_note { background: #fef3c7; color: #d97706; } .t-other { background: #f3f4f6; color: #4b5563; }
    </style>

    <div class="page-title">
        <div>
            <h3>{{ __('Account Statement') }}</h3>
            <p>{{ __('Generate a statement of your account for any period and download it as a PDF.') }}</p>
        </div>
    </div>

    <div class="p-card">
        <div class="p-card-body">
            <div class="stmt-form">
                <div class="fld">
                    <label>{{ __('Currency') }}</label>
                    <select class="form-control" wire:model="currency" style="min-width:120px;">
                        @foreach ($currencies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}{{ $c->fullname ? ' - ' . $c->fullname : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fld">
                    <label>{{ __('From') }}</label>
                    <input type="date" class="form-control" wire:model="from">
                </div>
                <div class="fld">
                    <label>{{ __('To') }}</label>
                    <input type="date" class="form-control" wire:model="to">
                </div>
                @if ($statement)
                    <a href="{{ route('customer.statement.pdf', ['currency' => $currency, 'from' => $from, 'to' => $to]) }}" class="btn btn-brand" style="height:38px;line-height:24px;">
                        <i class="fa-solid fa-file-arrow-down"></i> {{ __('Download PDF') }}
                    </a>
                @endif
                <span wire:loading class="text-muted" style="font-size:12px;padding-bottom:10px;"><i class="fa-solid fa-spinner fa-spin"></i> {{ __('Updating...') }}</span>
            </div>
            <div class="presets">
                <button type="button" wire:click="preset('month')">{{ __('This month') }}</button>
                <button type="button" wire:click="preset('last_month')">{{ __('Last month') }}</button>
                <button type="button" wire:click="preset('3months')">{{ __('Last 3 months') }}</button>
                <button type="button" wire:click="preset('year')">{{ __('This year') }}</button>
                <button type="button" wire:click="preset('last_year')">{{ __('Last year') }}</button>
            </div>
        </div>
    </div>

    @if ($error)
        <div class="p-card"><div class="empty"><i class="fa-solid fa-circle-info"></i>{{ $error }}</div></div>
    @elseif ($statement)
        @php $code = $statement['currency']?->name; @endphp
        <div class="p-card">
            <div class="p-card-body">
                <div class="stmt-head">
                    <div class="who">
                        {{ __('Statement for') }}
                        <strong>{{ $customer->name }}</strong>
                        {{ \Carbon\Carbon::parse($statement['from'])->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($statement['to'])->format('d M Y') }} &middot; {{ $code }}
                    </div>
                </div>
                <div class="stmt-totals">
                    <div><div class="k">{{ __('Opening balance') }}</div><div class="v">{{ number_format($statement['opening'], 2) }}</div></div>
                    <div><div class="k">{{ __('Invoiced') }}</div><div class="v">{{ number_format($statement['debits'], 2) }}</div></div>
                    <div><div class="k">{{ __('Paid / credited') }}</div><div class="v">{{ number_format($statement['credits'], 2) }}</div></div>
                    <div class="closing"><div class="k">{{ $statement['closing'] < 0 ? __('In credit') : __('Balance due') }}</div><div class="v">{{ $code }} {{ number_format(abs($statement['closing']), 2) }}</div></div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr><th>{{ __('Date') }}</th><th>{{ __('Transaction') }}</th><th>{{ __('Number') }}</th><th class="num">{{ __('Debit') }}</th><th class="num">{{ __('Credit') }}</th><th class="num">{{ __('Balance') }}</th></tr>
                    </thead>
                    <tbody>
                        <tr class="opening">
                            <td>{{ \Carbon\Carbon::parse($statement['from'])->format('d M Y') }}</td>
                            <td colspan="4">{{ __('Opening balance') }}</td>
                            <td class="num">{{ number_format($statement['opening'], 2) }}</td>
                        </tr>
                        @forelse ($statement['rows'] as $i => $row)
                            @php
                                $ico = ['invoice' => 'fa-file-invoice', 'payment' => 'fa-money-bill-wave', 'credit_note' => 'fa-receipt'][$row->type] ?? 'fa-right-left';
                                $cls = in_array($row->type, ['invoice', 'payment', 'credit_note'], true) ? 't-' . $row->type : 't-other';
                            @endphp
                            <tr wire:key="st-{{ $row->type }}-{{ $row->id }}-{{ $i }}">
                                <td>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</td>
                                <td><span class="type-ico {{ $cls }}"><i class="fa-solid {{ $ico }}"></i></span>{{ __($row->label) }}</td>
                                <td>
                                    @if ($row->type === 'invoice')
                                        <a href="{{ route('customer.invoices.pdf', $row->id) }}" title="{{ __('Download PDF') }}">{{ $row->number }}</a>
                                    @else
                                        {{ $row->number }}
                                    @endif
                                </td>
                                <td class="num">{{ $row->debit ? number_format($row->debit, 2) : '' }}</td>
                                <td class="num">{{ $row->credit ? number_format($row->credit, 2) : '' }}</td>
                                <td class="num">{{ number_format($row->balance, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted" style="padding:24px;">{{ __('No transactions in this period.') }}</td></tr>
                        @endforelse
                        <tr class="closing">
                            <td>{{ \Carbon\Carbon::parse($statement['to'])->format('d M Y') }}</td>
                            <td colspan="2">{{ __('Closing balance') }}</td>
                            <td class="num">{{ number_format($statement['debits'], 2) }}</td>
                            <td class="num">{{ number_format($statement['credits'], 2) }}</td>
                            <td class="num">{{ number_format($statement['closing'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
