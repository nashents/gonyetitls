{{-- Third-party transporter: what was billed on their payment bills for the
     period's trips, what has been paid and what is still owed to them.
     Data: ProfitLossLineItems::transporterSettlement(). --}}
@if (!empty($settlement) && (!empty($settlement['rows']) || ($settlement['awaiting_count'] ?? 0) > 0 || !empty($settlement['brought_forward_rows'])))
    @php $cur = trim(($default_currency?->name ?? '') . ' ' . ($default_currency?->symbol ?? '')); @endphp
    <div class="col-xs-12 p-n" style="background-color:#D3D3D3">
        <div class="col-xs-12 p-n">
            <strong><span style="margin-left:5px">{{ __('Transporter Account: Billed, Paid and Owed') }}</span></strong>
        </div>
    </div>
    <hr style="width:100%;" size="3" color="black">

    <div class="table-responsive" style="clear:both;">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Bill #') }}</th>
                    <th>{{ __('Trip') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Original Amount') }}</th>
                    <th class="text-right">{{ __('Gross Freight') }}</th>
                    <th class="text-right">{{ __('Less Deductions') }}</th>
                    <th class="text-right">{{ __('Billed') }}</th>
                    <th class="text-right">{{ __('Paid') }}</th>
                    <th class="text-right">{{ __('Owed') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($settlement['rows'] as $row)
                    <tr>
                        <td>{{ $row['date'] }}</td>
                        <td>{{ $row['bill_number'] }}</td>
                        <td>{{ $row['trip_ref'] }}</td>
                        <td>{{ $row['status'] }}</td>
                        <td>{{ $row['currency'] }}</td>
                        <td class="text-right">{{ number_format((float) $row['gross'], 2) }}</td>
                        <td class="text-right">{{ number_format((float) $row['deductions'], 2) }}</td>
                        <td class="text-right">{{ number_format((float) $row['billed'], 2) }}</td>
                        <td class="text-right">{{ number_format((float) $row['paid'], 2) }}</td>
                        <td class="text-right">{{ number_format((float) $row['owed'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center">{{ __('No posted transporter payment bills for these trips yet.') }}</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-right">{{ __('Total (') }}{{ $cur }})</th>
                    <th class="text-right">{{ number_format((float) $settlement['gross'], 2) }}</th>
                    <th class="text-right">{{ number_format((float) $settlement['deductions'], 2) }}</th>
                    <th class="text-right">{{ number_format((float) $settlement['billed'], 2) }}</th>
                    <th class="text-right">{{ number_format((float) $settlement['paid'], 2) }}</th>
                    <th class="text-right">{{ number_format((float) $settlement['owed'], 2) }}</th>
                </tr>
                @if (!empty($settlement['brought_forward_rows']))
                    <tr>
                        <th colspan="9" class="text-right">{{ __('Brought forward: still owed from before') }} {{ !empty($from) ? \Carbon\Carbon::parse($from)->format('j M Y') : '' }} ({{ $cur }})</th>
                        <th class="text-right">{{ number_format((float) $settlement['brought_forward'], 2) }}</th>
                    </tr>
                    <tr>
                        <th colspan="9" class="text-right">{{ __('Total owed to transporter') }} ({{ $cur }})</th>
                        <th class="text-right">{{ number_format((float) $settlement['total_owed'], 2) }}</th>
                    </tr>
                @endif
            </tfoot>
        </table>
    </div>

    @if (!empty($settlement['brought_forward_rows']))
        <p style="margin-left:5px;"><strong>{{ __('Brought forward detail') }}</strong></p>
        <div class="table-responsive" style="clear:both;">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Reference') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Original Amount') }}</th>
                        <th class="text-right">{{ __('Owed') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($settlement['brought_forward_rows'] as $row)
                        <tr>
                            <td>{{ $row['date'] }}</td>
                            <td>{{ $row['reference'] }}</td>
                            <td>{{ $row['type'] }}</td>
                            <td>{{ $row['currency'] }}</td>
                            <td class="text-right">{{ number_format((float) $row['owed'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if (($settlement['awaiting_count'] ?? 0) > 0)
        <p style="margin-left:5px;">
            <em>{{ __('Not yet billed:') }} {{ $settlement['awaiting_count'] }} trip(s) awaiting offload,
            {{ $cur }} {{ number_format((float) $settlement['awaiting'], 2) }} (posted once the trip is Offloaded).</em>
        </p>
    @endif

    <br>
    <hr style="width:100%;" size="3" color="black">
@endif
