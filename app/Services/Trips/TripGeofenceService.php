<?php

namespace App\Services\Trips;

use App\Mail\TripGeofenceAlertMail;
use App\Models\Border;
use App\Models\Company;
use App\Models\CompanyIntegration;
use App\Models\LoadingPoint;
use App\Models\Notification;
use App\Models\OffloadingPoint;
use App\Models\RoutePoint;
use App\Models\Trip;
use App\Models\TripGeofenceEvent;
use App\Models\TripStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Services\Fleet\FleetPositionResolver;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Process\PhpExecutableFinder;

/**
 * Route geofence alerts: when a truck on an active trip comes within radius
 * of one of its points - the route's loading/offloading points, borders and
 * milestones, plus the trip's own loading/offloading point - record a
 * TripGeofenceEvent (once per trip per point), which shows in the navbar
 * bell, and email the trip's creator + "Trip Location Alerts" watchers.
 *
 * Runs without cron: the CheckTripGeofences middleware claims a per-company
 * lock every few minutes and starts `trips:check-geofences` in the background
 * (same approach as FleetMileageSyncService). Also scheduled in the Kernel.
 */
class TripGeofenceService
{
    public const NOTIFICATION_CATEGORY = 'Trip Location Alerts';

    /** Default "in the area" radius per point type, metres. */
    public const DEFAULT_RADIUS = [
        'loading'    => 1000,
        'offloading' => 1000,
        'border'     => 2000,
        'milestone'  => 1000,
    ];

    /** Positions older than this are ignored (a tracker that stopped reporting). */
    public const MAX_POSITION_AGE_HOURS = 6;

    public function __construct(protected FleetPositionResolver $resolver)
    {
    }

    public static function intervalMinutes(): int
    {
        return max(1, (int) config('services.trip_geofence.interval_minutes', 5));
    }

    public function claim(?int $companyId): bool
    {
        if (!config('services.trip_geofence.enabled', true) || !$companyId) {
            return false;
        }

        return Cache::add('trip-geofence:' . $companyId, now()->toDateTimeString(), now()->addMinutes(self::intervalMinutes()));
    }

    public function hasActiveTracking(?int $companyId): bool
    {
        return $companyId && CompanyIntegration::whereHas('integration_provider', fn ($q) => $q->where('type', 'tracking'))
            ->where('status', 'active')
            ->where('company_id', $companyId)
            ->exists();
    }

    /** Detached `php artisan trips:check-geofences` (see FleetMileageSyncService::launchInBackground). */
    public function launchInBackground(int $companyId, ?int $userId): bool
    {
        $php = config('services.fleet_mileage_sync.php_binary') ?: (new PhpExecutableFinder)->find(false);
        if (!$php || !preg_match('/php[\d.]*(\.exe)?$/i', basename($php))) {
            return false;
        }

        $command = escapeshellarg($php) . ' ' . escapeshellarg(base_path('artisan'))
            . ' trips:check-geofences --company=' . (int) $companyId
            . ($userId ? ' --user=' . (int) $userId : '');

        try {
            if (PHP_OS_FAMILY === 'Windows') {
                if (!function_exists('popen') || !function_exists('pclose')) {
                    return false;
                }
                pclose(popen('start "" /B ' . $command . ' > NUL 2>&1', 'r'));
            } else {
                if (!function_exists('exec')) {
                    return false;
                }
                exec($command . ' > /dev/null 2>&1 &');
            }
        } catch (\Throwable $e) {
            Log::warning('TripGeofence: could not start background check: ' . $e->getMessage());
            return false;
        }

        return true;
    }

    /**
     * Check every active trip of the company against its points.
     *
     * @return array{trips:int, positioned:int, events:int, status_changes:int, emailed:int}
     */
    public function check(int $companyId): array
    {
        $result = ['trips' => 0, 'positioned' => 0, 'events' => 0, 'status_changes' => 0, 'emailed' => 0];

        $trips = Trip::where('company_id', $companyId)
            ->whereIn('trip_status', Trip::CURRENTLY_MOVING_STATUSES)
            ->where(fn ($q) => $q->whereNotNull('horse_id')->orWhereNotNull('vehicle_id'))
            ->get(['id', 'company_id', 'user_id', 'route_id', 'horse_id', 'vehicle_id', 'loading_point_id', 'offloading_point_id', 'trip_number', 'trip_status']);

        $result['trips'] = $trips->count();
        if ($trips->isEmpty()) {
            return $result;
        }

        $positions = $this->resolver->resolve($companyId);
        if ($positions->isEmpty()) {
            return $result;
        }

        $pointsByRoute = $this->routePoints($trips->pluck('route_id')->filter()->unique()->all());
        $loadingPoints = LoadingPoint::whereIn('id', $trips->pluck('loading_point_id')->filter()->unique())->get()->keyBy('id');
        $offloadingPoints = OffloadingPoint::whereIn('id', $trips->pluck('offloading_point_id')->filter()->unique())->get()->keyBy('id');
        $alreadyHit = TripGeofenceEvent::whereIn('trip_id', $trips->pluck('id'))->get(['trip_id', 'point_key'])
            ->groupBy('trip_id')->map(fn ($rows) => $rows->pluck('point_key')->flip());

        foreach ($trips as $trip) {
            $position = $positions->get($trip->horse_id ? 'horse:' . $trip->horse_id : 'vehicle:' . $trip->vehicle_id);
            if (!$position || !$this->isFresh($position['observed_at'] ?? null)) {
                continue;
            }
            $result['positioned']++;

            $points = $this->pointsForTrip($trip, $pointsByRoute->get($trip->route_id, collect()), $loadingPoints, $offloadingPoints);
            $hit = $alreadyHit->get($trip->id, collect());

            foreach ($points as $point) {
                if ($hit->has($point['key'])) {
                    continue;
                }

                $distance = self::distanceMetres($position['lat'], $position['lng'], $point['lat'], $point['lng']);
                if ($distance > $point['radius']) {
                    continue;
                }

                $event = $this->record($trip, $point, $position, $distance);
                if (!$event) {
                    continue;
                }
                $result['events']++;
                if ($this->advanceStatus($trip, $event, $position)) {
                    $result['status_changes']++;
                }
                if ($this->email($event)) {
                    $result['emailed']++;
                }
            }
        }

        return $result;
    }

    /** route_id => [point arrays] for loading/offloading/milestone route points + route borders. */
    protected function routePoints(array $routeIds): Collection
    {
        if (!$routeIds) {
            return collect();
        }

        $byRoute = collect();

        RoutePoint::with(['loading_point', 'offloading_point', 'milestone_location'])
            ->whereIn('route_id', $routeIds)->where('notify', true)->get()
            ->each(function (RoutePoint $rp) use ($byRoute) {
                $coords = $rp->coordinates();
                if (!$coords) {
                    return;
                }
                $byRoute->put($rp->route_id, $byRoute->get($rp->route_id, collect())->push([
                    'key'            => $rp->pointKey(),
                    'type'           => $rp->type,
                    'name'           => $rp->display_name,
                    'route_point_id' => $rp->id,
                    'lat'            => $coords[0],
                    'lng'            => $coords[1],
                    'radius'         => $rp->radius_m ?: self::DEFAULT_RADIUS[$rp->type],
                ]));
            });

        Border::whereHas('routes', fn ($q) => $q->whereIn('routes.id', $routeIds))
            ->with(['routes' => fn ($q) => $q->whereIn('routes.id', $routeIds)->select('routes.id')])
            ->get()
            ->each(function (Border $border) use ($byRoute) {
                if (!$border->hasCoordinates()) {
                    return;
                }
                foreach ($border->routes as $route) {
                    $byRoute->put($route->id, $byRoute->get($route->id, collect())->push([
                        'key'            => 'b:' . $border->id,
                        'type'           => 'border',
                        'name'           => $border->name,
                        'route_point_id' => null,
                        'lat'            => (float) $border->lat,
                        'lng'            => (float) $border->long,
                        'radius'         => $border->radius_m ?: self::DEFAULT_RADIUS['border'],
                    ]));
                }
            });

        return $byRoute;
    }

    /** Route points plus the trip's own loading/offloading point, de-duplicated by key. */
    protected function pointsForTrip(Trip $trip, Collection $routePoints, Collection $loadingPoints, Collection $offloadingPoints): Collection
    {
        $points = $routePoints->keyBy('key');

        foreach ([
            ['loading', $loadingPoints->get($trip->loading_point_id), 'lp:'],
            ['offloading', $offloadingPoints->get($trip->offloading_point_id), 'op:'],
        ] as [$type, $model, $prefix]) {
            if (!$model || !is_numeric($model->lat) || !is_numeric($model->long) || $points->has($prefix . $model->id)) {
                continue;
            }
            $points->put($prefix . $model->id, [
                'key'            => $prefix . $model->id,
                'type'           => $type,
                'name'           => $model->name,
                'route_point_id' => null,
                'lat'            => (float) $model->lat,
                'lng'            => (float) $model->long,
                'radius'         => self::DEFAULT_RADIUS[$type],
            ]);
        }

        return $points->values();
    }

    protected function record(Trip $trip, array $point, array $position, float $distance): ?TripGeofenceEvent
    {
        try {
            return TripGeofenceEvent::create([
                'company_id'     => $trip->company_id,
                'trip_id'        => $trip->id,
                'route_point_id' => $point['route_point_id'],
                'point_key'      => $point['key'],
                'point_type'     => $point['type'],
                'point_name'     => mb_substr((string) $point['name'], 0, 250),
                'latitude'       => $position['lat'],
                'longitude'      => $position['lng'],
                'distance_m'     => (int) round($distance),
                'source'         => $position['source'] ?? null,
                'arrived_at'     => now(),
            ]);
        } catch (QueryException $e) {
            return null; // unique (trip, point): a parallel run already recorded it
        }
    }

    /**
     * Move the trip forward when the truck reaches a point. Forward only, and
     * never to Loaded/Offloaded (those need delivery-note quantities, so they
     * stay a manual update):
     *   loading point          Started            -> Loading Point
     *   border / milestone     Loaded             -> InTransit
     *   offloading point       Loaded, InTransit  -> Offloading Point
     */
    public const AUTO_STATUS_RULES = [
        'loading'    => ['from' => ['Started'], 'to' => 'Loading Point'],
        'border'     => ['from' => ['Loaded'], 'to' => 'InTransit'],
        'milestone'  => ['from' => ['Loaded'], 'to' => 'InTransit'],
        'offloading' => ['from' => ['Loaded', 'InTransit'], 'to' => 'Offloading Point'],
    ];

    public function advanceStatus(Trip $trip, TripGeofenceEvent $event, array $position = []): bool
    {
        if (!config('services.trip_geofence.auto_status', true)) {
            return false;
        }

        $rule = self::AUTO_STATUS_RULES[$event->point_type] ?? null;
        $full = Trip::find($trip->id);
        if (!$rule || !$full || !in_array($full->trip_status, $rule['from'], true)) {
            return false;
        }

        $from = $full->trip_status;
        $to = $rule['to'];
        $when = $event->arrived_at ?? now();
        $description = "Automatic: truck reached {$event->type_label} {$event->point_name}"
            . ($event->distance_m !== null ? " ({$event->distance_m} m from the point, " . ($event->source ?: 'tracker') . ')' : '');

        try {
            DB::transaction(function () use ($full, $to, $when, $description, $position) {
                // Plain save: TripObserver side effects (Gonyeti Link progress
                // etc.) run exactly as for a manual status update.
                $full->trip_status = $to;
                $full->trip_status_date = $when->format('Y-m-d\TH:i');
                $full->trip_status_description = $description;
                $full->save();

                $horse = $full->horse_id ? \App\Models\Horse::find($full->horse_id) : null;
                $vehicle = !$horse && $full->vehicle_id ? \App\Models\Vehicle::find($full->vehicle_id) : null;
                $odometer = $position['odometer'] ?? null;

                TripStatus::create([
                    'user_id'          => null, // system (tracking), not a person
                    'trip_id'          => $full->id,
                    'status'           => $to,
                    'date'             => $when->format('Y-m-d\TH:i'),
                    'description'      => $description,
                    'is_custom_update' => false,
                    'truck_mileage'    => is_numeric($odometer) ? $odometer : ($horse ?? $vehicle)?->mileage,
                    'mileage_source'   => is_numeric($odometer) ? ($position['source'] ?? null) : null,
                ]);
            });
        } catch (\Throwable $e) {
            Log::warning("TripGeofence: auto status {$from} -> {$to} for trip {$full->id} failed: " . $e->getMessage());
            return false;
        }

        $event->forceFill(['status_from' => $from, 'status_to' => $to])->save();
        $trip->trip_status = $to; // later points in this same run see the new status

        $this->sendCustomerUpdate($full->fresh());

        return true;
    }

    /** Same customer email a manual update sends when the trip has "customer updates" on. */
    protected function sendCustomerUpdate(Trip $trip): void
    {
        if (!$trip->customer_updates || !$trip->customer?->email) {
            return;
        }
        $company = Company::find($trip->company_id);
        if (!$company?->noreply) {
            return;
        }
        try {
            Mail::to($trip->customer->email)->send(new \App\Mail\TripUpdatesMail($trip, $company));
        } catch (\Throwable $e) {
            Log::warning("TripGeofence: customer update email for trip {$trip->id} failed: " . $e->getMessage());
        }
    }

    /** Email the trip creator + this company's "Trip Location Alerts" watchers. */
    public function email(TripGeofenceEvent $event): bool
    {
        $trip = $event->trip()->with(['user', 'horse', 'vehicle', 'driver.employee', 'customer'])->first();
        $company = Company::find($event->company_id);
        if (!$trip || !$company?->noreply) {
            return false;
        }

        $emails = $this->recipientEmails($trip, (int) $event->company_id);
        if (!$emails) {
            return false;
        }

        $sent = false;
        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new TripGeofenceAlertMail($company, $event, $trip));
                $sent = true;
            } catch (\Throwable $e) {
                Log::warning("Trip location alert email to {$email} failed: " . $e->getMessage());
            }
        }

        if ($sent) {
            $event->forceFill(['emailed_at' => now()])->save();
        }

        return $sent;
    }

    protected function recipientEmails(Trip $trip, int $companyId): array
    {
        $emails = [];
        if ($trip->user?->email) {
            $emails[] = strtolower($trip->user->email);
        }

        Notification::where('category', self::NOTIFICATION_CATEGORY)->where('status', 1)
            ->with(['employee', 'user.employee'])->get()
            ->filter(fn ($w) => (int) ($w->employee?->company_id ?? $w->user?->employee?->company_id) === $companyId)
            ->each(function ($w) use (&$emails) {
                $email = $w->email ?? $w->employee?->email ?? $w->user?->email;
                if ($email) {
                    $emails[] = strtolower($email);
                }
            });

        return array_values(array_unique($emails));
    }

    /**
     * Recent alerts for the navbar bell: trips the user created, or every trip
     * of the company for "Trip Location Alerts" watchers and Super Admins.
     */
    public function forUser(User $user, ?int $companyId, int $hours = 24): Collection
    {
        if (!$companyId) {
            return collect();
        }

        $seesAll = $user->roles()->where('name', 'Super Admin')->exists()
            || Notification::where('category', self::NOTIFICATION_CATEGORY)->where('status', 1)
                ->where(fn ($q) => $q->where('user_id', $user->id)
                    ->orWhereHas('employee', fn ($e) => $e->where('user_id', $user->id)))
                ->exists();

        return TripGeofenceEvent::with(['trip:id,trip_number,horse_id,vehicle_id', 'trip.horse:id,registration_number', 'trip.vehicle:id,registration_number'])
            ->where('company_id', $companyId)
            ->where('arrived_at', '>=', now()->subHours($hours))
            ->when(!$seesAll, fn ($q) => $q->whereHas('trip', fn ($t) => $t->where('user_id', $user->id)))
            ->latest('arrived_at')
            ->limit(30)
            ->get();
    }

    protected function isFresh($observedAt): bool
    {
        if (!$observedAt) {
            return true; // provider gave no timestamp - trust it
        }
        try {
            return Carbon::parse($observedAt)->greaterThanOrEqualTo(now()->subHours(self::MAX_POSITION_AGE_HOURS));
        } catch (\Throwable $e) {
            return true;
        }
    }

    /** Great-circle distance in metres (haversine). */
    public static function distanceMetres(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(min(1, sqrt($a)));
    }
}
