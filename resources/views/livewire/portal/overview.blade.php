<div>
    @php use App\Support\CustomerPortal as CP; @endphp
    <style>
        .welcome { border-radius: 16px; padding: 26px 28px; color: #fff; margin-bottom: 24px; position: relative; overflow: hidden;
            background: radial-gradient(circle at 90% 10%, rgba(244,123,32,.45), transparent 42%), linear-gradient(135deg, var(--brand), #0f1f66); }
        .welcome::after { content: ""; position: absolute; right: -70px; bottom: -90px; width: 260px; height: 260px; border-radius: 50%; border: 36px solid rgba(255,255,255,.07); }
        .welcome h3 { color: #fff; margin: 0 0 6px; font-weight: 600; font-size: 22px; }
        .welcome p { color: rgba(255,255,255,.8); margin: 0; font-size: 13px; position: relative; z-index: 1; }
        .welcome .actions { margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap; position: relative; z-index: 1; }
        .welcome .actions a { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.25); border-radius: 8px; padding: 7px 14px; font-size: 13px; font-weight: 500; }
        .welcome .actions a:hover { background: rgba(255,255,255,.25); opacity: 1; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat { background: #fff; border-radius: 12px; padding: 18px; display: flex; gap: 14px; align-items: center; box-shadow: 0 1px 3px rgba(16,24,40,.06); text-decoration: none !important; color: var(--ink); border: 1px solid transparent; transition: .15s; }
        .stat:hover { border-color: var(--brand); transform: translateY(-1px); color: var(--ink); opacity: 1; }
        .stat .s-ico { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex: 0 0 46px; }
        .stat .s-num { font-size: 26px; font-weight: 700; line-height: 1; }
        .stat .s-lbl { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .ico-blue { background: #dbeafe; color: #2563eb; } .ico-amber { background: #fef3c7; color: #d97706; }
        .ico-green { background: #dcfce7; color: #16a34a; } .ico-gray { background: #f3f4f6; color: #4b5563; }
        .ico-orange { background: #ffedd5; color: #ea580c; } .ico-indigo { background: #e0e7ff; color: #4338ca; }
        .section-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin: 4px 0 14px; }
        .section-head h4 { margin: 0; font-weight: 600; font-size: 17px; }
        .section-head h4 i { color: var(--brand); margin-right: 6px; }
        .section-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .mini-progress { height: 5px; background: var(--line); border-radius: 99px; overflow: hidden; width: 110px; margin-top: 6px; }
        .mini-progress span { display: block; height: 100%; background: var(--brand); border-radius: 99px; }
    </style>

    <div class="welcome">
        <h3>{{ $greeting }}, {{ $customer->contact_name ?: $customer->name }}</h3>
        <p>{{ __('Here is the latest on your') }}
            @if ($sections['jobs'] && $sections['trips']) freight jobs and trips
            @elseif ($sections['jobs']) freight jobs
            @else trips @endif
            as of {{ now()->format('d M Y, H:i') }}.</p>
        <div class="actions">
            @if ($sections['jobs'])<a href="{{ route('customer.jobs') }}"><i class="fa-solid fa-ship"></i> {{ __('View freight jobs') }}</a>@endif
            @if ($sections['trips'])<a href="{{ route('customer.trips') }}"><i class="fa-solid fa-truck-fast"></i> {{ __('View trips') }}</a>@endif
        </div>
    </div>

    @php $awaitingReviews = ($sections['documents'] ?? false) ? CP::pendingDocumentReviews() : 0; @endphp
    @if ($awaitingReviews)
        <a href="{{ route('customer.documents', ['status' => 'awaiting']) }}" class="stat" style="margin-bottom:24px;border-color:var(--accent);">
            <div class="s-ico ico-orange"><i class="fa-solid fa-file-pen"></i></div>
            <div>
                <div class="s-num">{{ $awaitingReviews }}</div>
                <div class="s-lbl">{{ $awaitingReviews === 1 ? __('document is waiting for your review') : __('documents are waiting for your review') }}</div>
            </div>
        </a>
    @endif

    @if ($sections['billing'] ?? false)
        @include('portal.partials.account-styles')
        <div class="section-head">
            <h4><i class="fa-solid fa-wallet"></i> {{ __('Your account') }}</h4>
            <div class="section-actions">
                <a href="{{ route('customer.invoices') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-file-invoice"></i> {{ __('My invoices') }}</a>
                <a href="{{ route('customer.payments') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-money-bill-wave"></i> {{ __('Payments') }}</a>
                <a href="{{ route('customer.statement') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-file-invoice-dollar"></i> {{ __('Account statement') }}</a>
            </div>
        </div>
        <div class="acct-cards">
            @forelse ($account as $row)
                <a href="{{ route('customer.invoices', ['status' => 'open', 'currency' => $row->currency_id]) }}" class="acct-card due" style="color:inherit;text-decoration:none;">
                    <div class="a-lbl">{{ __('Amount due') }}</div>
                    <div class="a-amt"><small>{{ $row->currency?->name }}</small>{{ number_format((float) $row->due, 2) }}</div>
                    <div class="a-sub">{{ trans_choice(':count invoice to pay|:count invoices to pay', $row->open_count, ['count' => $row->open_count]) }}</div>
                </a>
                <a href="{{ route('customer.invoices', ['status' => 'overdue', 'currency' => $row->currency_id]) }}" class="acct-card {{ (float) $row->overdue > 0 ? 'overdue' : 'ok' }}" style="color:inherit;text-decoration:none;">
                    <div class="a-lbl">{{ __('Overdue') }}</div>
                    <div class="a-amt"><small>{{ $row->currency?->name }}</small>{{ number_format((float) $row->overdue, 2) }}</div>
                    <div class="a-sub">{{ (float) $row->overdue > 0 ? __('Past the due date') : __('Nothing overdue') }}</div>
                </a>
            @empty
                <div class="acct-card ok">
                    <div class="a-lbl">{{ __('Amount due') }}</div>
                    <div class="a-amt">0.00</div>
                    <div class="a-sub">{{ __('You are all paid up. Thank you!') }}</div>
                </div>
            @endforelse
            @if ($latestUnpaid)
                <div class="acct-card latest">
                    <div class="a-lbl">{{ __('Latest unpaid invoice') }}</div>
                    <div class="a-amt" style="font-size:19px;">{{ __('Invoice') }} {{ $latestUnpaid->invoice_number }}</div>
                    <div class="a-sub">
                        {{ $latestUnpaid->date ? \Carbon\Carbon::parse($latestUnpaid->date)->format('d M Y') : '' }}
                        &middot; {{ $latestUnpaid->currency?->name }} {{ number_format((float) $latestUnpaid->balance, 2) }}
                    </div>
                    <a href="{{ route('customer.invoices.pdf', $latestUnpaid->id) }}" class="a-link"><i class="fa-solid fa-file-pdf" style="color:#dc2626;"></i> {{ __('Download PDF') }}</a>
                </div>
            @endif
        </div>

        @if ($sections['jobs'] || $sections['trips'])
            <div class="section-head"><h4><i class="fa-solid fa-route"></i> {{ __('Your shipments') }}</h4></div>
        @endif
    @endif

    <div class="stats">
        @if ($sections['jobs'])
            <a href="{{ route('customer.jobs', ['status' => 'open']) }}" class="stat">
                <span class="s-ico ico-blue"><i class="fa-solid fa-ship"></i></span>
                <span><div class="s-num">{{ $stats['jobs_active'] }}</div><div class="s-lbl">{{ __('Open freight jobs') }}</div></span>
            </a>
            <a href="{{ route('customer.jobs', ['status' => 'customs']) }}" class="stat">
                <span class="s-ico ico-amber"><i class="fa-solid fa-stamp"></i></span>
                <span><div class="s-num">{{ $stats['jobs_customs'] }}</div><div class="s-lbl">{{ __('At customs / port') }}</div></span>
            </a>
            <a href="{{ route('customer.jobs', ['status' => 'delivered']) }}" class="stat">
                <span class="s-ico ico-green"><i class="fa-solid fa-box-open"></i></span>
                <span><div class="s-num">{{ $stats['jobs_delivered'] }}</div><div class="s-lbl">{{ __('Jobs delivered') }}</div></span>
            </a>
        @endif
        @if ($sections['trips'])
            <a href="{{ route('customer.trips', ['status' => 'active']) }}" class="stat">
                <span class="s-ico ico-orange"><i class="fa-solid fa-truck-fast"></i></span>
                <span><div class="s-num">{{ $stats['trips_active'] }}</div><div class="s-lbl">{{ __('Trips in progress') }}</div></span>
            </a>
            <a href="{{ route('customer.trips', ['status' => 'Scheduled']) }}" class="stat">
                <span class="s-ico ico-indigo"><i class="fa-regular fa-calendar"></i></span>
                <span><div class="s-num">{{ $stats['trips_scheduled'] }}</div><div class="s-lbl">{{ __('Scheduled trips') }}</div></span>
            </a>
            <a href="{{ route('customer.trips', ['status' => 'Offloaded']) }}" class="stat">
                <span class="s-ico ico-green"><i class="fa-solid fa-flag-checkered"></i></span>
                <span><div class="s-num">{{ $stats['trips_delivered_month'] }}</div><div class="s-lbl">{{ __('Delivered this month') }}</div></span>
            </a>
        @endif
    </div>

    <div class="row">
        @if ($sections['trips'])
            <div class="{{ $sections['jobs'] ? 'col-lg-7' : 'col-md-12' }}">
                <div class="p-card">
                    <div class="p-card-head">
                        <h5><i class="fa-solid fa-truck-fast"></i> {{ __('Latest trips') }}</h5>
                        <a href="{{ route('customer.trips') }}" class="btn btn-soft btn-sm">{{ __('View all') }}</a>
                    </div>
                    @if ($recentTrips->count())
                        <div class="table-responsive">
                            <table class="p-table">
                                <thead><tr><th>{{ __('Trip') }}</th><th>{{ __('Route') }}</th><th>{{ __('Progress') }}</th><th>{{ __('Status') }}</th></tr></thead>
                                <tbody>
                                    @foreach ($recentTrips as $trip)
                                        @php $step = CP::tripStep($trip->trip_status); @endphp
                                        <tr wire:key="ot-{{ $trip->id }}" style="cursor:pointer" onclick="window.location='{{ route('customer.trips.show', $trip->id) }}'">
                                            <td>
                                                <a href="{{ route('customer.trips.show', $trip->id) }}" class="p-ref">{{ $trip->trip_number }}</a>
                                                <span class="p-sub">{{ $trip->cargo?->name }}{{ $trip->horse ? ' · ' . $trip->horse->registration_number : '' }}</span>
                                            </td>
                                            <td>
                                                <span class="route">{{ CP::place($trip->fromDestination) ?? '-' }} <i class="fa-solid fa-arrow-right"></i> {{ CP::place($trip->toDestination) ?? '-' }}</span>
                                                <span class="p-sub">{{ $trip->start_date ? \Carbon\Carbon::parse($trip->start_date)->format('d M Y') : '' }}</span>
                                            </td>
                                            <td>
                                                <div class="mini-progress"><span style="width: {{ $step < 0 ? 0 : round(($step + 1) / count(CP::TRIP_STEPS) * 100) }}%"></span></div>
                                            </td>
                                            <td><span class="pill pill-{{ CP::tripTone($trip->trip_status) }}">{{ CP::tripLabel($trip->trip_status) }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty"><i class="fa-solid fa-truck"></i>{{ __('No trips yet.') }}</div>
                    @endif
                </div>
            </div>
        @endif

        @if ($sections['jobs'])
            <div class="{{ $sections['trips'] ? 'col-lg-5' : 'col-md-12' }}">
                <div class="p-card">
                    <div class="p-card-head">
                        <h5><i class="fa-solid fa-ship"></i> {{ __('Latest freight jobs') }}</h5>
                        <a href="{{ route('customer.jobs') }}" class="btn btn-soft btn-sm">{{ __('View all') }}</a>
                    </div>
                    @if ($recentJobs->count())
                        <div class="table-responsive">
                            <table class="p-table">
                                <thead><tr><th>{{ __('Job') }}</th><th>{{ __('Route') }}</th><th>{{ __('Status') }}</th></tr></thead>
                                <tbody>
                                    @foreach ($recentJobs as $job)
                                        <tr wire:key="oj-{{ $job->id }}" style="cursor:pointer" onclick="window.location='{{ route('customer.jobs.show', $job->id) }}'">
                                            <td>
                                                <a href="{{ route('customer.jobs.show', $job->id) }}" class="p-ref"><i class="fa-solid {{ CP::modeIcon($job->primary_transport_mode) }}" style="color:var(--accent);margin-right:4px;"></i>{{ $job->job_number }}</a>
                                                <span class="p-sub">{{ $job->customer_reference ? 'Ref: ' . $job->customer_reference : '' }}</span>
                                            </td>
                                            <td><span class="route">{{ $job->origin ?: '-' }} <i class="fa-solid fa-arrow-right"></i> {{ $job->destination ?: '-' }}</span></td>
                                            <td><span class="pill pill-{{ CP::jobTone($job->status) }}">{{ CP::jobLabel($job->status) }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty"><i class="fa-solid fa-box"></i>{{ __('No freight jobs yet.') }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
