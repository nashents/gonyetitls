<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Recruitment is hidden from drivers entirely (2026-12-08 user rule): sidebar
 * (MenuRegistrySeeder isNotDriver), navbar reminders (NavbarComposer) and
 * every recruitment URL (BlockDriversFromRecruitment middleware).
 * Super Admins are exempt, matching the menu's isSuperAdmin clause.
 */
class RecruitmentAccess
{
    /** Route-name prefixes of the whole Recruitment section, incl. its HR Master lists. */
    public const ROUTE_PREFIXES = [
        'job_postings.',
        'applications.',
        'recruitment-reminders.',
        'recruitment-checks.',
        'recruitment-stages.',
        'recruitment-criterions.',
    ];

    public static function blockedFor($user): bool
    {
        return DriverRestrictions::isRestrictedDriver($user);
    }

    public static function isRecruitmentRoute(?string $name): bool
    {
        return $name !== null && Str::startsWith($name, self::ROUTE_PREFIXES);
    }
}
