<?php

namespace App\Http\Livewire\Concerns;

use App\Models\Destination;
use App\Models\Route;
use Illuminate\Support\Facades\Auth;

/**
 * "No route for this From/To - create & add it" alert on the trip Create and
 * Edit forms. The host component owns $selectedFrom, $selectedTo,
 * $selectedRoute, $routes, $distance and updatedSelectedRoute().
 *
 * Also pre-fills the trip's Clearing Agent(s) rows ($clearing_agent_id,
 * $clearing_agent_inputs, $ca) from the route's clearing agents.
 */
trait HandlesMissingTripRoute
{
    /**
     * Fill the Clearing Agent(s) rows from the chosen route - only when none
     * are picked yet, so agents already set on the trip are never replaced.
     */
    protected function prefillClearingAgentsFromRoute($routeId): void
    {
        if (empty($routeId) || !empty(array_filter((array) $this->clearing_agent_id))) {
            return;
        }

        $ids = Route::find($routeId)?->clearing_agents()->orderBy('name')->pluck('clearing_agents.id')->all() ?? [];
        if (!$ids) {
            return;
        }

        $this->clearing_agent_id = [];
        $this->clearing_agent_inputs = [];
        foreach (array_values($ids) as $i => $id) {
            if ($i === 0) {
                $this->clearing_agent_id[0] = $id;
                continue;
            }
            $this->ca++;
            $this->clearing_agent_inputs[] = $this->ca;
            $this->clearing_agent_id[$this->ca] = $id;
        }
    }

    /**
     * The From/To pair when no active route covers it - drives the
     * "create this route" alert under the Route picker. Null otherwise.
     */
    public function getMissingRouteProperty(): ?array
    {
        $from = $this->selectedFrom;
        $to = $this->selectedTo;
        if (empty($from) || empty($to) || (string) $from === (string) $to) {
            return null;
        }

        if (Route::where('status', 1)->where('from', $from)->where('to', $to)->exists()) {
            return null;
        }

        $points = Destination::with('country:id,name')->whereIn('id', [$from, $to])->get()->keyBy('id');
        if (!$points->has($from) || !$points->has($to)) {
            return null;
        }

        return [
            'from' => $this->routePointLabel($points[$from]),
            'to'   => $this->routePointLabel($points[$to]),
            'name' => $this->routePointName($points[$from]) . '-' . $this->routePointName($points[$to]),
        ];
    }

    /**
     * Create (or reactivate) the route for the selected From/To and pick it.
     */
    public function createMissingRoute()
    {
        $missing = $this->missingRoute;
        if (!$missing) {
            return;
        }

        try {
            // An inactive route for the same pair is switched back on rather
            // than duplicated.
            $route = Route::where('from', $this->selectedFrom)->where('to', $this->selectedTo)->latest('id')->first();

            if ($route) {
                $route->status = 1;
                if (empty($route->distance) && is_numeric($this->distance) && $this->distance > 0) {
                    $route->distance = $this->distance;
                }
                $route->save();
            } else {
                // Route names are unique - suffix a clash.
                $name = $missing['name'];
                $n = 2;
                while (Route::where('name', $name)->exists()) {
                    $name = $missing['name'] . ' (' . $n++ . ')';
                }

                $route = new Route;
                $route->user_id = Auth::id();
                $route->name = $name;
                $route->from = $this->selectedFrom;
                $route->to = $this->selectedTo;
                $route->distance = is_numeric($this->distance) && $this->distance > 0 ? $this->distance : null;
                $route->description = "Created from trip capture ({$missing['from']} to {$missing['to']})";
                $route->status = 1;
                $route->save();
            }

            $this->routes = Route::where('status', 1)->where('from', $this->selectedFrom)
                ->where('to', $this->selectedTo)->orderBy('name', 'asc')->get();
            $this->selectedRoute = $route->id;
            $this->updatedSelectedRoute($route->id);

            $this->dispatchBrowserEvent('alert', [
                'type' => 'success',
                'message' => \App\Support\Localization::msg('Route :p1 created and selected. Add its expenses, borders and stops under Trips > Route Planning.', ['p1' => $route->name]),
            ]);
        } catch (\Exception $e) {
            report($e);
            $this->dispatchBrowserEvent('alert', [
                'type' => 'error',
                'message' => \App\Support\Localization::msg('Something went wrong while creating the route.'),
            ]);
        }
    }

    private function routePointLabel(Destination $d): string
    {
        return trim(($d->country?->name ? $d->country->name . ' ' : '') . ($d->city ?: $d->point));
    }

    private function routePointName(Destination $d): string
    {
        return trim($d->city ?: ($d->point ?: ($d->country?->name ?? 'Point ' . $d->id)));
    }
}
