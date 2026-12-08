<?php

namespace App\Http\Middleware;

use App\Models\Driver;
use App\Support\DriverRestrictions;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Drivers cannot open the pages in DriverRestrictions::BLOCKED_ROUTE_PREFIXES
 * (Drivers module, Route Planning). The personal pages linked from the driver
 * dashboard (driver.trips / inspections / breakdowns / recoveries) stay
 * open for the driver's OWN record only.
 */
class BlockDriversFromDriverPages
{
    public function handle(Request $request, Closure $next)
    {
        $route = $request->route();
        $name = $route?->getName();

        $blocked = Str::startsWith((string) $name, DriverRestrictions::BLOCKED_ROUTE_PREFIXES);

        if (! $name || (! $blocked && ! Str::startsWith($name, 'driver.'))) {
            return $next($request);
        }

        $user = $request->user();
        if (! DriverRestrictions::isRestrictedDriver($user)) {
            return $next($request);
        }

        if ($blocked) {
            abort(403, 'This page is not available to drivers.');
        }

        // driver.* personal pages: own record only
        $param = $route->parameter('driver');
        $driverId = $param instanceof Driver ? $param->id : (int) $param;
        if ($driverId !== DriverRestrictions::ownDriverId($user)) {
            abort(403, 'You can only view your own records.');
        }

        return $next($request);
    }
}
