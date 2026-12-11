{{-- Dashboard drill-down banner; see App\Http\Livewire\Concerns\DashboardDrillDown --}}
@if ($this->dashboardMetricActive())
    <div class="alert alert-info" style="clear:both;display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;padding:8px 12px;">
        <span>
            <i class="fa fa-dashboard"></i>
            <strong>{{ __('From the dashboard:') }}</strong> {{ $this->dashboardMetricLabel() }}
            ({{ number_format(\App\Support\Dashboard\DashboardMetrics::count($this->dashboard)) }} record(s)).
            The list's other filters are switched off while this is on.
        </span>
        <button type="button" class="btn btn-default btn-sm" wire:click="clearDashboardMetric">
            <i class="fa fa-times"></i> {{ __('Show all records') }}
        </button>
    </div>
@endif
