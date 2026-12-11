<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Statement of Account</title>
    @php
        $brand = preg_match('/^#[0-9a-fA-F]{3,8}$/', trim((string) $company?->color)) ? trim($company->color) : '#1f3fbf';
        $code = $statement['currency']?->name;
        $d = fn ($v) => \Carbon\Carbon::parse($v)->format('d M Y');
        $n = fn ($v) => number_format((float) $v, 2);
    @endphp
    <style>
        @page { margin: 28px 30px 40px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #1f2937; }
        .head { width: 100%; border-bottom: 3px solid {{ $brand }}; padding-bottom: 10px; margin-bottom: 14px; }
        .head td { vertical-align: top; }
        .co-name { font-size: 15px; font-weight: bold; color: {{ $brand }}; }
        .muted { color: #6b7280; }
        .title { font-size: 18px; font-weight: bold; text-align: right; color: #1f2937; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { vertical-align: top; width: 50%; }
        .box { border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 10px; }
        .lbl { font-size: 8px; text-transform: uppercase; letter-spacing: .5px; color: #6b7280; font-weight: bold; }
        .totals { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 14px; }
        .totals td { background: #f3f4f6; padding: 8px 10px; border-radius: 6px; width: 25%; }
        .totals td.closing { background: {{ $brand }}; color: #fff; }
        .totals td.closing .lbl { color: #fff; }
        .totals .val { font-size: 13px; font-weight: bold; margin-top: 2px; }
        table.lines { width: 100%; border-collapse: collapse; }
        table.lines th { background: {{ $brand }}; color: #fff; font-size: 8.5px; text-transform: uppercase; letter-spacing: .4px; padding: 6px 6px; text-align: left; }
        table.lines td { padding: 5px 6px; border-bottom: 1px solid #eef0f3; }
        table.lines tr:nth-child(even) td { background: #fafbfc; }
        table.lines .num { text-align: right; white-space: nowrap; }
        table.lines tr.edge td { background: #f3f4f6; font-weight: bold; }
        .foot { position: fixed; bottom: -24px; left: 0; right: 0; text-align: center; font-size: 8px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="foot">Generated from the {{ $company?->name }} Customer Portal on {{ now()->format('d M Y H:i') }} &middot; Powered by Gonyeti ERP</div>

    <table class="head">
        <tr>
            <td style="width:55%;">
                @if ($company?->logo)
                    <img src="{{ asset('images/uploads/' . $company->logo) }}" style="max-height:60px; max-width:170px;" alt=""><br>
                @endif
                <div class="co-name">{{ $company?->name }}</div>
                <div class="muted">
                    {{ trim($company?->street_address . ' ' . $company?->suburb) }}<br>
                    {{ collect([$company?->city, $company?->country])->filter()->implode(', ') }}<br>
                    {{ collect([$company?->phonenumber, $company?->email])->filter()->implode(' | ') }}
                    @if ($company?->vat_number)<br>VAT No.: {{ $company->vat_number }}@endif
                    @if ($company?->tin_number) &nbsp; TIN: {{ $company->tin_number }}@endif
                </div>
            </td>
            <td style="width:45%;">
                <div class="title">Statement of Account</div>
                <div style="text-align:right;" class="muted">
                    {{ $d($statement['from']) }} to {{ $d($statement['to']) }}<br>
                    Currency: <strong style="color:#1f2937;">{{ $code }}</strong>
                </div>
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td style="padding-right:8px;">
                <div class="box">
                    <div class="lbl">Statement for</div>
                    <div style="font-size:12px;font-weight:bold;margin-top:2px;">{{ $customer->name }}</div>
                    <div class="muted">
                        {{ trim($customer->street_address . ' ' . $customer->suburb) }}
                        @if ($customer->city || $customer->country)<br>{{ collect([$customer->city, $customer->country])->filter()->implode(', ') }}@endif
                        @if ($customer->email)<br>{{ $customer->email }}@endif
                    </div>
                </div>
            </td>
            <td style="padding-left:8px;">
                <div class="box">
                    <div class="lbl">Account</div>
                    <div style="margin-top:2px;">
                        @if ($customer->customer_number)Customer #: <strong>{{ $customer->customer_number }}</strong><br>@endif
                        Statement date: <strong>{{ now()->format('d M Y') }}</strong><br>
                        Transactions: <strong>{{ $statement['rows']->count() }}</strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <table class="totals">
        <tr>
            <td><div class="lbl">Opening balance</div><div class="val">{{ $n($statement['opening']) }}</div></td>
            <td><div class="lbl">Invoiced</div><div class="val">{{ $n($statement['debits']) }}</div></td>
            <td><div class="lbl">Paid / credited</div><div class="val">{{ $n($statement['credits']) }}</div></td>
            <td class="closing"><div class="lbl">{{ $statement['closing'] < 0 ? 'In credit' : 'Balance due' }}</div><div class="val">{{ $code }} {{ $n(abs($statement['closing'])) }}</div></td>
        </tr>
    </table>

    <table class="lines">
        <thead>
            <tr><th style="width:13%;">Date</th><th style="width:22%;">Transaction</th><th>Number</th><th class="num" style="width:14%;">Debit</th><th class="num" style="width:14%;">Credit</th><th class="num" style="width:15%;">Balance</th></tr>
        </thead>
        <tbody>
            <tr class="edge"><td>{{ $d($statement['from']) }}</td><td colspan="4">Opening balance</td><td class="num">{{ $n($statement['opening']) }}</td></tr>
            @forelse ($statement['rows'] as $row)
                <tr>
                    <td>{{ $d($row->date) }}</td>
                    <td>{{ $row->label }}</td>
                    <td>{{ $row->number }}</td>
                    <td class="num">{{ $row->debit ? $n($row->debit) : '' }}</td>
                    <td class="num">{{ $row->credit ? $n($row->credit) : '' }}</td>
                    <td class="num">{{ $n($row->balance) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;padding:14px;" class="muted">No transactions in this period.</td></tr>
            @endforelse
            <tr class="edge"><td>{{ $d($statement['to']) }}</td><td colspan="2">Closing balance</td><td class="num">{{ $n($statement['debits']) }}</td><td class="num">{{ $n($statement['credits']) }}</td><td class="num">{{ $n($statement['closing']) }}</td></tr>
        </tbody>
    </table>

    <p class="muted" style="margin-top:14px;">Please contact {{ $company?->name }}{{ $company?->email ? ' at ' . $company->email : '' }} if any entry on this statement does not agree with your records.</p>
</body>
</html>
