<?php

namespace App\Http\Livewire\Concerns;

use App\Support\Dashboard\DashboardMetrics;

/**
 * Opens a list on the exact rows behind a dashboard number
 * (?dashboard=<metric key>, see App\Support\Dashboard\DashboardMetrics).
 *
 * While a metric is active the list ignores its own default filters (date
 * window, status tabs ...) so the row count matches the dashboard; search
 * still narrows it. Use:
 *   - in the query: if ($this->dashboardMetricActive()) { $this->applyDashboardMetric($query); } else { ...normal filters... }
 *   - in the view: @include('partials.dashboard-drilldown')
 */
trait DashboardDrillDown
{
    public $dashboard = '';

    /** Merged into the component's $queryString by Livewire (queryString{Trait}). */
    public function queryStringDashboardDrillDown(): array
    {
        return ['dashboard' => ['except' => '']];
    }

    /** True when ?dashboard= names a metric whose rows are this list's model. */
    public function dashboardMetricActive(?string $model = null): bool
    {
        if (!DashboardMetrics::has($this->dashboard)) {
            return false;
        }

        return $model === null || DashboardMetrics::model($this->dashboard) === $model;
    }

    /** Limit $query to the metric's rows (no-op when the metric is for another model). */
    protected function applyDashboardMetric($query)
    {
        $model = $query->getModel();

        if (!$this->dashboardMetricActive(get_class($model))) {
            return $query;
        }

        return $query->whereIn($model->getQualifiedKeyName(), DashboardMetrics::idQuery($this->dashboard));
    }

    public function dashboardMetricLabel(): string
    {
        return DashboardMetrics::label($this->dashboard);
    }

    public function clearDashboardMetric(): void
    {
        $this->dashboard = '';

        if (method_exists($this, 'resetPage')) {
            $this->resetPage();
        }
    }
}
