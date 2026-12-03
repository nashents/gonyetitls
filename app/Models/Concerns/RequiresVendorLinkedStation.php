<?php

namespace App\Models\Concerns;

use App\Models\Container;
use App\Models\Vendor;
use Illuminate\Validation\ValidationException;

/**
 * Fuel orders and top-ups may only use a fueling station that is linked to a
 * vendor (containers.vendor_id): the station's bills, statement and payments
 * all run through that vendor, so an unlinked station leaves the supplier
 * balance nowhere (user request 2026-12-03).
 *
 * Checked when a record is created, when its station changes, and when it is
 * approved, so every form, bulk action and approval path is covered. The
 * forms also show unlinked stations disabled (containers/_station_options).
 * Console runs (migrations, repair commands) are never blocked.
 *
 * The error goes under the usual station field keys and, through the
 * 'failed-validation' listener in AppServiceProvider, as a toast too (some
 * approval screens have no station field to show it under).
 */
trait RequiresVendorLinkedStation
{
    public const STATION_VENDOR_ERROR_KEY = 'station_vendor_link';

    public static function bootRequiresVendorLinkedStation(): void
    {
        static::saving(function ($model) {
            // A top-up naming its own supplier bills that vendor, not the station.
            if (app()->runningInConsole() || ! $model->container_id
                || ($model instanceof \App\Models\TopUp && $model->vendor_id)) {
                return;
            }

            $relevant = ! $model->exists
                || $model->isDirty('container_id')
                || ($model->isDirty('authorization') && $model->authorization === 'approved');
            if (! $relevant) {
                return;
            }

            $message = static::unlinkedStationMessage($model->container_id);
            if ($message === null) {
                return;
            }

            throw ValidationException::withMessages([
                self::STATION_VENDOR_ERROR_KEY => $message,
                'selectedContainer' => $message,
                'container_id' => $message,
            ]);
        });
    }

    /** Null when the station is linked to an existing vendor, else the error to show. */
    public static function unlinkedStationMessage($containerId): ?string
    {
        $container = Container::withoutGlobalScopes()->find($containerId);
        if (! $container) {
            return null;
        }

        if ($container->vendor_id && Vendor::withoutGlobalScopes()->whereKey($container->vendor_id)->exists()) {
            return null;
        }

        return "Fueling station \"{$container->name}\" is not linked to a vendor. "
            . 'Link it first under Fueling Stations (Edit, pick the vendor, or use Sync to Vendor), then try again.';
    }
}
