<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Trips > Capture Trip (drivers) and Trips > Driver Captures (trip approvers,
 * badge trip_captures_pending_count). MenuRegistrySeeder only upserts, so it
 * is safe to re-run.
 */
class SeedDriverTripCapturesMenu extends Migration
{
    public function up()
    {
        try {
            Artisan::call('db:seed', ['--class' => 'Database\Seeders\MenuRegistrySeeder', '--force' => true]);
        } catch (\Throwable $e) {
            // Menu rows are not schema: never block a deploy on them
            Log::warning('MenuRegistrySeeder re-run failed: ' . $e->getMessage());
        }
    }

    public function down()
    {
        // Menu rows stay; the previous seeder version restores them on its next run.
    }
}
