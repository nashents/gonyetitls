<div>
    @php use App\Support\CustomerPortal as CP; @endphp

    <div class="page-title">
        <div>
            <h3>{{ __('Trips') }}</h3>
            <p>{{ __('Every load moved for you, from loading point to delivery.') }}</p>
        </div>
    </div>

    <div class="p-card">
        <div class="p-card-head">
            <div class="p-filters">
                <div class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Trip #, reference, truck reg, place') }}">
                </div>
                <select class="form-control" wire:model="status" style="width:auto;">
                    <option value="">{{ __('All statuses') }}</option>
                    <option value="active">{{ __('In progress') }}</option>
                    @foreach (array_merge(CP::TRIP_STEPS, ['OnHold']) as $s)
                        <option value="{{ $s }}">{{ CP::tripLabel($s) }}</option>
                    @endforeach
                </select>
                <input type="date" class="form-control" wire:model="from" title="{{ __('Start date from') }}" style="width:auto;">
                <input type="date" class="form-control" wire:model="to" title="{{ __('Start date to') }}" style="width:auto;">
                @if ($search || $status || $from || $to)
                    <button type="button" class="btn btn-soft btn-sm" wire:click="clearFilters" style="height:36px;"><i class="fa-solid fa-xmark"></i> {{ __('Clear') }}</button>
                @endif
            </div>
            <span class="text-muted" style="font-size:12px;">{{ $trips->total() }} {{ \Illuminate\Support\Str::plural('trip', $trips->total()) }}</span>
        </div>

        @if ($trips->count())
            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr><th>{{ __('Trip') }}</th><th>{{ __('Route') }}</th><th>{{ __('Cargo') }}</th><th>{{ __('Truck') }}</th><th>{{ __('Dates') }}</th><th>{{ __('Status') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($trips as $trip)
                            @php
                                $unit = $trip->units_of_measure?->abbreviation ?: $trip->measurement;
                                $qty = $trip->quantity ?: $trip->weight ?: $trip->litreage;
                            @endphp
                            <tr wire:key="pt-{{ $trip->id }}">
                                <td>
                                    <a href="{{ route('customer.trips.show', $trip->id) }}" class="p-ref">{{ $trip->trip_number }}</a>
                                    <span class="p-sub">{{ $trip->trip_ref ? 'Ref: ' . $trip->trip_ref : '' }}</span>
                                </td>
                                <td>
                                    <span class="route">{{ CP::place($trip->fromDestination) ?? '-' }} <i class="fa-solid fa-arrow-right"></i> {{ CP::place($trip->toDestination) ?? '-' }}</span>
                                    @if ($trip->loading_point || $trip->offloading_point)
                                        <span class="p-sub">{{ $trip->loading_point?->name }}{{ $trip->offloading_point ? ' to ' . $trip->offloading_point->name : '' }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $trip->cargo?->name ?? '-' }}
                                    @if ($qty)<span class="p-sub">{{ rtrim(rtrim(number_format((float) $qty, 2), '0'), '.') }} {{ $unit }}</span>@endif
                                </td>
                                <td>{{ $trip->horse?->registration_number ?? '-' }}</td>
                                <td>
                                    {{ $trip->start_date ? \Carbon\Carbon::parse($trip->start_date)->format('d M Y') : '-' }}
                                    @if ($trip->end_date)<span class="p-sub">{{ __('to') }} {{ \Carbon\Carbon::parse($trip->end_date)->format('d M Y') }}</span>@endif
                                </td>
                                <td><span class="pill pill-{{ CP::tripTone($trip->trip_status) }}">{{ CP::tripLabel($trip->trip_status) }}</span></td>
                                <td class="text-right"><a href="{{ route('customer.trips.show', $trip->id) }}" class="btn btn-soft btn-sm">{{ __('Track') }} <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($trips->hasPages())
                <div class="p-card-body" style="padding-top:6px;padding-bottom:6px;">{{ $trips->links() }}</div>
            @endif
        @else
            <div class="empty">
                <i class="fa-solid fa-truck"></i>
                {{ ($search || $status || $from || $to) ? 'No trips match your filters.' : 'No trips yet.' }}
            </div>
        @endif
    </div>
</div>
