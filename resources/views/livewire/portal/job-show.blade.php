<div>
    @php
        use App\Support\CustomerPortal as CP;
        $current = CP::jobStep($job->status);
        $cancelled = $job->status === 'cancelled';
        $stepIcons = ['fa-clipboard-check', 'fa-gears', 'fa-stamp', 'fa-truck-ramp-box', 'fa-flag-checkered'];
        $fmt = fn ($v, $f = 'd M Y') => $v ? \Carbon\Carbon::parse($v)->format($f) : null;
    @endphp
    <style>
        .hero-job { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
        .hero-job .j-num { font-size: 22px; font-weight: 700; margin: 0; }
        .hero-job .j-route { font-size: 15px; margin-top: 6px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .hero-job .j-route i { color: var(--accent); }
        .ship-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ship-dates { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; margin: 4px 0 18px; }
        .ship-dates > div { background: #f8fafc; border-radius: 10px; padding: 10px 12px; }
        .ship-dates .k { font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 600; }
        .ship-dates .v { font-weight: 600; font-size: 14px; margin-top: 2px; }
        .sec-title { font-size: 12px; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); font-weight: 600; margin: 6px 0 12px; }
        .container-chip { display: inline-flex; gap: 10px; align-items: center; border: 1px solid var(--line); border-radius: 10px; padding: 8px 12px; margin: 0 8px 8px 0; font-size: 13px; }
        .container-chip i { color: var(--brand); }
        .doc-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f0f1f3; }
        .doc-row:last-child { border-bottom: 0; }
        .doc-row .d-ico { width: 36px; height: 36px; border-radius: 9px; background: #eef2ff; color: var(--brand); display: flex; align-items: center; justify-content: center; }
        .doc-row .d-title { font-weight: 500; font-size: 13px; }
        .doc-row .d-date { font-size: 11px; color: var(--muted); }
    </style>

    <a href="{{ route('customer.jobs') }}" class="btn btn-soft btn-sm" style="margin-bottom:16px;"><i class="fa-solid fa-arrow-left"></i> {{ __('All freight jobs') }}</a>

    <div class="p-card">
        <div class="p-card-body">
            <div class="hero-job">
                <div>
                    <div class="text-muted" style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">
                        <i class="fa-solid {{ CP::modeIcon($job->primary_transport_mode) }}" style="color:var(--accent);"></i>
                        {{ ucfirst($job->primary_transport_mode ?? 'Freight') }} job
                    </div>
                    <h3 class="j-num">{{ $job->job_number }}</h3>
                    <div class="j-route">
                        <span>{{ $job->origin ?: '-' }}</span><i class="fa-solid fa-arrow-right"></i><span>{{ $job->destination ?: '-' }}</span>
                    </div>
                    @if ($job->customer_reference)
                        <div class="text-muted" style="font-size:13px;margin-top:4px;">{{ __('Your reference:') }} <strong style="color:var(--ink);">{{ $job->customer_reference }}</strong></div>
                    @endif
                </div>
                <div class="text-right">
                    <span class="pill pill-{{ CP::jobTone($job->status) }}" style="font-size:13px;padding:5px 14px;">{{ CP::jobLabel($job->status) }}</span>
                    <div class="text-muted" style="font-size:12px;margin-top:6px;">{{ __('Opened') }} {{ $fmt($job->opened_at) ?? '-' }}</div>
                    @if ($job->completed_at)
                        <div class="text-muted" style="font-size:12px;">{{ __('Delivered') }} {{ $fmt($job->completed_at) }}</div>
                    @endif
                </div>
            </div>

            @if ($cancelled)
                <div class="alert alert-danger" style="margin:20px 0 0;border-radius:10px;"><i class="fa-solid fa-ban"></i> {{ __('This job was cancelled.') }}</div>
            @else
                <div class="stepper" style="margin-top:26px;">
                    @foreach (array_values(CP::JOB_STEPS) as $i => $label)
                        @php $cls = $i < $current || ($i === $current && $i === count(CP::JOB_STEPS) - 1) ? 'done' : ($i === $current ? 'current' : ''); @endphp
                        <div class="step {{ $cls }}">
                            <span class="dot">
                                @if ($cls === 'done')<i class="fa-solid fa-check"></i>@else<i class="fa-solid {{ $stepIcons[$i] }}"></i>@endif
                            </span>
                            <div>{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
                @if ($job->status === 'port_storage')
                    <div class="text-center text-muted" style="font-size:12px;margin-top:8px;"><i class="fa-solid fa-warehouse" style="color:var(--hold);"></i> {{ __('Cargo is currently in port storage.') }}</div>
                @endif
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            @forelse ($job->shipments as $shipment)
                @php
                    $masters = $shipment->consolidations->pluck('master_shipment')->filter();
                    $containers = $masters->flatMap->containers;
                    $timeline = $shipment->milestones
                        ->concat($masters->flatMap->milestones)
                        ->sortByDesc(fn ($m) => $m->actual_at ?? $m->planned_at ?? $m->estimated_at ?? $m->created_at);
                @endphp
                <div class="p-card" wire:key="ps-{{ $shipment->id }}">
                    <div class="p-card-head">
                        <h5><i class="fa-solid {{ CP::modeIcon($shipment->mode) }}"></i> {{ __('Shipment') }} {{ $shipment->shipment_number }}</h5>
                        @if ($shipment->status)
                            <span class="pill pill-pending">{{ CP::jobLabel($shipment->status) }}</span>
                        @endif
                    </div>
                    <div class="p-card-body">
                        <div class="ship-dates">
                            <div><div class="k">{{ __('Mode') }}</div><div class="v">{{ ucfirst($shipment->mode ?? '-') }}</div></div>
                            <div><div class="k">{{ __('ETD') }}</div><div class="v">{{ $fmt($shipment->etd) ?? '-' }}</div></div>
                            <div><div class="k">{{ __('ETA') }}</div><div class="v">{{ $fmt($shipment->eta) ?? '-' }}</div></div>
                            @if ($shipment->actual_arrival)
                                <div><div class="k">{{ __('Arrived') }}</div><div class="v">{{ $fmt($shipment->actual_arrival) }}</div></div>
                            @endif
                        </div>

                        @if ($containers->count())
                            <div class="sec-title">{{ __('Container') }}</div>
                            <div style="margin-bottom:10px;">
                                @foreach ($containers as $container)
                                    <span class="container-chip">
                                        <i class="fa-solid fa-box"></i>
                                        <strong>{{ $container->container_number }}</strong>
                                        <span class="text-muted">{{ $container->container_type }}</span>
                                        <span class="pill pill-active">{{ \App\Models\ContainerStage::label($container->status) ?? '-' }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="sec-title">{{ __('Tracking updates') }}</div>
                        @if ($timeline->count())
                            <ul class="timeline">
                                @foreach ($timeline as $milestone)
                                    <li>
                                        <div class="t-title">{{ $milestone->milestone_name }}</div>
                                        <div class="t-date">
                                            {{ optional($milestone->actual_at ?? $milestone->planned_at ?? $milestone->estimated_at)->format('d M Y, H:i') }}
                                            @if ($milestone->status) &middot; {{ ucfirst($milestone->status) }} @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-muted" style="font-size:13px;">{{ __('No updates recorded yet.') }}</div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-card"><div class="empty"><i class="fa-solid fa-ship"></i>{{ __('Shipment details will appear here once booked.') }}</div></div>
            @endforelse
        </div>

        <div class="col-md-4">
            <div class="p-card">
                <div class="p-card-head"><h5><i class="fa-solid fa-circle-info"></i> {{ __('Job details') }}</h5></div>
                <div class="p-card-body">
                    <div class="kv" style="grid-template-columns:1fr 1fr;">
                        <div><div class="k">{{ __('Type') }}</div><div class="v">{{ ucfirst($job->import_export_type ?? '-') }}</div></div>
                        <div><div class="k">{{ __('Shipment') }}</div><div class="v">{{ strtoupper($job->shipment_type ?? '-') }}</div></div>
                        <div><div class="k">{{ __('Incoterm') }}</div><div class="v">{{ $job->incoterm ?: '-' }}</div></div>
                        <div><div class="k">{{ __('Shipments') }}</div><div class="v">{{ $job->shipments->count() }}</div></div>
                    </div>
                </div>
            </div>

            <div class="p-card">
                <div class="p-card-head"><h5><i class="fa-solid fa-file-lines"></i> {{ __('Documents') }}</h5></div>
                <div class="p-card-body">
                    @forelse ($documents as $document)
                        <div class="doc-row">
                            <span class="d-ico"><i class="fa-regular fa-file"></i></span>
                            <span>
                                <div class="d-title">{{ $document->title ?: $document->filename }}</div>
                                <div class="d-date">{{ __('Added') }} {{ $document->created_at->format('d M Y') }}</div>
                            </span>
                        </div>
                    @empty
                        <div class="text-muted" style="font-size:13px;">{{ __('No documents shared yet.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
