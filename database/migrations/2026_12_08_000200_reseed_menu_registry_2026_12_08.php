<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Applies the 2026-12-08 menu changes on deploy (MenuRegistrySeeder only
 * upserts, so it is safe to re-run): Fleet Management > Incident/Defect
 * Reports and Workshop > Bookings > Incident/Defect Reports, Recruitment + Drivers hidden from drivers,
 * Trips > My Trips for drivers / Route Planning hidden, My Leaves, My Loans,
 * Requisitions > My Requisitions with Manage Requisitions limited to dept
 * heads, Finance admins and Super Admins.
 */
class ReseedMenuRegistry20261208 extends Migration
{
    public function up()
    {
        try {
            Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\MenuRegistrySeeder', '--force' => true]);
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
