<?php

namespace App\Support;

/**
 * Drivers (users whose employee has a driver record) are kept out of staff
 * screens (2026-12-08 user rule): Recruitment (RecruitmentAccess) and the
 * Drivers module (BlockDriversFromDriverPages). Super Admins are exempt.
 */
class DriverRestrictions
{
    /**
     * Route-name prefixes drivers may never open (403). Recruitment has its
     * own list (RecruitmentAccess); driver.* own-record pages are handled in
     * BlockDriversFromDriverPages.
     */
    public const BLOCKED_ROUTE_PREFIXES = [
        'drivers.',        // Drivers module
        'routes.',         // Trips > Route Planning (routes, route trips)
        'route_expense.',  // Route Planning costing
        'breakdowns.',     // all Incident/Defect Reports (drivers use their own page, driver.breakdowns)
        'trips.create',    // full trip form has rates/freight; drivers use Trips > Capture Trip (trip_captures.index)
        'trips.import',    // trips import (rates/freight columns)
    ];

    public static function isRestrictedDriver($user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->roles?->pluck('name')->contains('Super Admin')) {
            return false;
        }

        return (bool) $user->employee?->driver;
    }

    /** The signed-in driver's own driver id (null when not a driver). */
    public static function ownDriverId($user): ?int
    {
        return $user?->employee?->driver?->id;
    }
}
