<div>
    @php use App\Support\CustomerPortal as CP; @endphp

    <div class="page-title">
        <div>
            <h3>{{ __('Freight Jobs') }}</h3>
            <p>{{ __('Follow each job from booking through customs to delivery.') }}</p>
        </div>
    </div>

    <div class="p-card">
        <div class="p-card-head">
            <div class="p-filters">
                <div class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control" wire:model.debounce.400ms="search" placeholder="{{ __('Job #, your reference, origin, destination') }}">
                </div>
                <select class="form-control" wire:model="status" style="width:auto;">
                    <option value="">{{ __('All jobs') }}</option>
                    <option value="open">{{ __('Open') }}</option>
                    <option value="customs">{{ __('At customs / port') }}</option>
                    <option value="delivered">{{ __('Delivered') }}</option>
                    <option value="cancelled">{{ __('Cancelled') }}</option>
                </select>
            </div>
            <span class="text-muted" style="font-size:12px;">{{ $jobs->total() }} {{ \Illuminate\Support\Str::plural('job', $jobs->total()) }}</span>
        </div>

        @if ($jobs->count())
            <div class="table-responsive">
                <table class="p-table">
                    <thead>
                        <tr><th>{{ __('Job') }}</th><th>{{ __('Mode') }}</th><th>{{ __('Route') }}</th><th>{{ __('ETD / ETA') }}</th><th>{{ __('Opened') }}</th><th>{{ __('Status') }}</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($jobs as $job)
                            @php
                                $etd = $job->shipments->pluck('etd')->filter()->min();
                                $eta = $job->shipments->pluck('eta')->filter()->max();
                            @endphp
                            <tr wire:key="pj-{{ $job->id }}">
                                <td>
                                    <a href="{{ route('customer.jobs.show', $job->id) }}" class="p-ref">{{ $job->job_number }}</a>
                                    <span class="p-sub">{{ $job->customer_reference ? 'Your ref: ' . $job->customer_reference : '' }}</span>
                                </td>
                                <td><i class="fa-solid {{ CP::modeIcon($job->primary_transport_mode) }}" style="color:var(--accent);"></i> {{ ucfirst($job->primary_transport_mode ?? '-') }}</td>
                                <td><span class="route">{{ $job->origin ?: '-' }} <i class="fa-solid fa-arrow-right"></i> {{ $job->destination ?: '-' }}</span></td>
                                <td>
                                    <span class="p-sub" style="display:inline;">{{ __('ETD') }}</span> {{ $etd ? \Carbon\Carbon::parse($etd)->format('d M') : '-' }}
                                    <br><span class="p-sub" style="display:inline;">{{ __('ETA') }}</span> {{ $eta ? \Carbon\Carbon::parse($eta)->format('d M Y') : '-' }}
                                </td>
                                <td>{{ optional($job->opened_at)->format('d M Y') }}</td>
                                <td><span class="pill pill-{{ CP::jobTone($job->status) }}">{{ CP::jobLabel($job->status) }}</span></td>
                                <td class="text-right"><a href="{{ route('customer.jobs.show', $job->id) }}" class="btn btn-soft btn-sm">{{ __('Track') }} <i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($jobs->hasPages())
                <div class="p-card-body" style="padding-top:6px;padding-bottom:6px;">{{ $jobs->links() }}</div>
            @endif
        @else
            <div class="empty">
                <i class="fa-solid fa-box"></i>
                {{ $search || $status ? 'No freight jobs match your filters.' : 'No freight jobs yet.' }}
            </div>
        @endif
    </div>
</div>
