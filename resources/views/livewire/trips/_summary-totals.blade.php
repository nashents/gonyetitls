{{-- Trip Summary money rows, in the reporting currency (App\Support\Reports\TripSummaryTotals). --}}
@php
    $sumTotals = \App\Support\Reports\TripSummaryTotals::for($trips);
    $sumSymbol = Auth::user()->employee->company->currency->symbol ?? '';
    $sumRows = [
        'Total Revenue' => $sumTotals['revenue'],
        'Total Commission' => $sumTotals['commission'],
        'Transporter Freight' => $sumTotals['transporterCost'],
        'Total Expenses (company cost)' => $sumTotals['expenses'],
        'Gross Profit' => $sumTotals['grossProfit'],
        'Net Profit' => $sumTotals['netProfit'],
    ];
@endphp
@foreach ($sumRows as $sumLabel => $sumValue)
    <tr>
        <th class="text-center"><strong>{{ $sumLabel }}</strong></th>
        <td class="unit text-center"><center>{{ $sumSymbol }}{{ number_format($sumValue, 2) }}</center></td>
    </tr>
@endforeach
@if ($sumTotals['missingRates'] > 0)
    <tr>
        <td colspan="2" class="text-center" style="color:#a94442">
            {{ $sumTotals['missingRates'] }} foreign-currency figure(s) have no exchange rate and are left out of these totals.
        </td>
    </tr>
@endif
<tr>
    <td colspan="2" class="text-center" style="font-size:11px;color:#777">
        Gross Profit = revenue less transporter freight on subcontracted trips. Net Profit = Gross Profit less the company's own trip expenses (Transporter and Customer expenses are recovered, so not counted).
    </td>
</tr>
