<div>
    @php
        use App\Support\CustomerPortal as CP;
        $onHold = $trip->trip_status === 'OnHold';
        // On hold: keep the stepper at the last real stage reached.
        $current = CP::tripStep($onHold
            ? optional($statuses->first(fn ($s) => $s->status !== 'OnHold'))->status
            : $trip->trip_status);
        $unit = $trip->units_of_measure?->abbreviation ?: $trip->measurement;
        $fmtQty = fn ($v) => ($v === null || $v === '' || (float) $v == 0) ? null : rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
        $fmtDate = fn ($v, $f = 'd M Y, H:i') => $v ? \Carbon\Carbon::parse($v)->format($f) : null;
        $stepIcons = ['fa-calendar-check', 'fa-warehouse', 'fa-box', 'fa-truck-fast', 'fa-location-dot', 'fa-flag-checkered'];
    @endphp
    <style>
        .hero-trip { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
        .hero-trip .t-num { font-size: 22px; font-weight: 700; margin: 0; }
        .hero-trip .t-route { font-size: 15px; margin-top: 6px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .hero-trip .t-route i { color: var(--accent); }
        .hold-note { margin-top: 14px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 10px; padding: 10px 14px; font-size: 13px; }
        .route-card { display: flex; gap: 16px; align-items: stretch; }
        .route-card .end { flex: 1; background: #f8fafc; border-radius: 10px; padding: 14px; }
        .route-card .end .k { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; }
        .route-card .end .place { font-weight: 600; font-size: 15px; margin-top: 2px; }
        .route-card .end .sub { font-size: 12px; color: var(--muted); }
        .route-card .mid { display: flex; align-items: center; color: var(--accent); font-size: 18px; }
        @media (max-width: 600px) { .route-card { flex-direction: column; } .route-card .mid { justify-content: center; transform: rotate(90deg); } }
    </style>

    <a href="{{ route('customer.trips') }}" class="btn btn-soft btn-sm" style="margin-bottom:16px;"><i class="fa-solid fa-arrow-left"></i> {{ __('All trips') }}</a>

    <div class="p-card">
        <div class="p-card-body">
            <div class="hero-trip">
                <div>
                    <div class="text-muted" style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">{{ __('Trip') }}</div>
                    <h3 class="t-num">{{ $trip->trip_number }}</h3>
                    <div class="t-route">
                        <span>{{ CP::place($trip->fromDestination) ?? '-' }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                        <span>{{ CP::place($trip->toDestination) ?? '-' }}</span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="pill pill-{{ CP::tripTone($trip->trip_status) }}" style="font-size:13px;padding:5px 14px;">{{ CP::tripLabel($trip->trip_status) }}</span>
                    @if ($trip->trip_status_date)
                        <div class="text-muted" style="font-size:12px;margin-top:6px;">{{ __('Updated') }} {{ $fmtDate($trip->trip_status_date) }}</div>
                    @endif
                </div>
            </div>

            <div class="stepper" style="margin-top:26px;">
                @foreach (CP::TRIP_STEPS as $i => $step)
                    @php $cls = $i < $current || ($i === $current && $step === 'Offloaded') ? 'done' : ($i === $current ? 'current' : ''); @endphp
                    <div class="step {{ $cls }}">
                        <span class="dot">
                            @if ($cls === 'done')<i class="fa-solid fa-check"></i>@else<i class="fa-solid {{ $stepIcons[$i] }}"></i>@endif
                        </span>
                        <div>{{ CP::tripLabel($step) }}</div>
                    </div>
                @endforeach
            </div>

            @if ($onHold)
                <div class="hold-note">
                    <i class="fa-solid fa-circle-pause"></i> {{ __('This trip is currently on hold.') }}
                    @if ($trip->trip_status_description) {{ $trip->trip_status_description }} @endif
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="p-card">
                <div class="p-card-head"><h5><i class="fa-solid fa-route"></i> {{ __('Route') }}</h5></div>
                <div class="p-card-body">
                    <div class="route-card">
                        <div class="end">
                            <div class="k">{{ __('Loading') }}</div>
                            <div class="place">{{ $trip->loading_point?->name ?? CP::place($trip->fromDestination) ?? '-' }}</div>
                            <div class="sub">{{ CP::place($trip->fromDestination) }}</div>
                            @if ($d = $fmtDate($trip->arrive_loading_point))<div class="sub"><i class="fa-regular fa-clock"></i> {{ __('Arrived') }} {{ $d }}</div>@endif
                            @if ($d = $fmtDate($trip->depart_loading_point))<div class="sub"><i class="fa-regular fa-clock"></i> {{ __('Departed') }} {{ $d }}</div>@endif
                        </div>
                        <div class="mid"><i class="fa-solid fa-arrow-right-long"></i></div>
                        <div class="end">
                            <div class="k">{{ __('Offloading') }}</div>
                            <div class="place">{{ $trip->offloading_point?->name ?? CP::place($trip->toDestination) ?? '-' }}</div>
                            <div class="sub">{{ CP::place($trip->toDestination) }}</div>
                            @if ($d = $fmtDate($trip->arrive_offloading_point))<div class="sub"><i class="fa-regular fa-clock"></i> {{ __('Arrived') }} {{ $d }}</div>@endif
                            @if ($d = $fmtDate($trip->depart_offloading_point))<div class="sub"><i class="fa-regular fa-clock"></i> {{ __('Departed') }} {{ $d }}</div>@endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-card">
                <div class="p-card-head"><h5><i class="fa-solid fa-circle-info"></i> {{ __('Trip details') }}</h5></div>
                <div class="p-card-body">
                    <div class="kv">
                        @if ($trip->trip_ref)<div><div class="k">{{ __('Reference') }}</div><div class="v">{{ $trip->trip_ref }}</div></div>@endif
                        <div><div class="k">{{ __('Cargo') }}</div><div class="v">{{ $trip->cargo?->name ?? '-' }}</div></div>
                        @if ($q = $fmtQty($trip->quantity))<div><div class="k">{{ __('Quantity') }}</div><div class="v">{{ $q }} {{ $unit }}</div></div>@endif
                        @if ($q = $fmtQty($trip->weight))<div><div class="k">{{ __('Weight') }}</div><div class="v">{{ $q }}{{ !$fmtQty($trip->quantity) && $unit ? ' ' . $unit : '' }}</div></div>@endif
                        @if ($q = $fmtQty($trip->litreage))<div><div class="k">{{ __('Litreage') }}</div><div class="v">{{ $q }} L</div></div>@endif
                        @if ($q = $fmtQty($trip->offloaded_quantity))<div><div class="k">{{ __('Delivered quantity') }}</div><div class="v">{{ $q }} {{ $unit }}</div></div>@endif
                        <div><div class="k">{{ __('Start date') }}</div><div class="v">{{ $fmtDate($trip->start_date, 'd M Y') ?? '-' }}</div></div>
                        <div><div class="k">{{ __('End date') }}</div><div class="v">{{ $fmtDate($trip->end_date, 'd M Y') ?? '-' }}</div></div>
                        @if ($trip->manifest_number)<div><div class="k">{{ __('Manifest #') }}</div><div class="v">{{ $trip->manifest_number }}</div></div>@endif
                        @if ($trip->container_number)<div><div class="k">{{ __('Container #') }}</div><div class="v">{{ $trip->container_number }}</div></div>@endif
                        @if ($trip->seal_number)<div><div class="k">{{ __('Seal #') }}</div><div class="v">{{ $trip->seal_number }}</div></div>@endif
                    </div>
                </div>
            </div>

            <div class="p-card">
                <div class="p-card-head"><h5><i class="fa-solid fa-truck"></i> Vehicle &amp; driver</h5></div>
                <div class="p-card-body">
                    <div class="kv">
                        <div><div class="k">{{ __('Truck') }}</div><div class="v">{{ $trip->horse?->registration_number ?? '-' }}</div></div>
                        @if ($trip->trailers->count())
                            <div><div class="k">{{ \Illuminate\Support\Str::plural('Trailer', $trip->trailers->count()) }}</div><div class="v">{{ $trip->trailers->pluck('registration_number')->filter()->implode(', ') }}</div></div>
                        @endif
                        @if ($trip->driver?->employee)
                            <div><div class="k">{{ __('Driver') }}</div><div class="v">{{ ucwords(strtolower(trim($trip->driver->employee->name . ' ' . $trip->driver->employee->surname))) }}</div></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="p-card">
                <div class="p-card-head"><h5><i class="fa-solid fa-clock-rotate-left"></i> {{ __('Status history') }}</h5></div>
                <div class="p-card-body">
                    @if ($statuses->count())
                        <ul class="timeline">
                            @foreach ($statuses as $s)
                                <li>
                                    <div class="t-title">{{ CP::tripLabel($s->status) }}</div>
                                    <div class="t-date">{{ $fmtDate($s->date) ?? '' }}</div>
                                    @if (trim((string) $s->description, " .") !== '')
                                        <div class="t-desc">{{ $s->description }}</div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="empty" style="padding:20px;"><i class="fa-regular fa-clock"></i>{{ __('No status updates yet.') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
