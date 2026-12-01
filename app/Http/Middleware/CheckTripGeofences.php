<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\Trips\TripGeofenceService;

/**
 * Trip location alerts without a cron job: the first signed-in request in each
 * interval (default 5 min, TRIP_GEOFENCE_MINUTES) claims a per-company lock
 * and runs the geofence check without making the user wait - detached process
 * under Apache mod_php, after the response under PHP-FPM (see SyncFleetMileage).
 */
class CheckTripGeofences
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $user = $request->user();
        if (!$user) {
            return $response;
        }

        $companyId = optional($user->employee)->company_id ?? $user->company_id ?? null;
        $service = app(TripGeofenceService::class);

        if (!$service->claim($companyId)) {
            return $response;
        }

        if (!function_exists('fastcgi_finish_request') && $service->launchInBackground($companyId, $user->id)) {
            return $response;
        }

        app()->terminating(function () use ($service, $companyId) {
            try {
                if (!$service->hasActiveTracking($companyId)) {
                    return;
                }
                ignore_user_abort(true);
                @set_time_limit(300);
                $service->check($companyId);
            } catch (\Throwable $e) {
                Log::warning('TripGeofence check failed: ' . $e->getMessage());
            }
        });

        return $response;
    }
}
