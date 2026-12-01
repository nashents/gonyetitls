<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Route milestones are picked from the Locations master (added once, reused on
// any route) instead of being typed per route. The milestone takes its name and
// coordinates from the location, like loading/offloading points do from theirs.
// Existing typed milestones are linked to a location of the same name (created
// from the milestone's own coordinates when none exists).
class AddLocationIdToRoutePointsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('route_points')) {
            return;
        }

        if (!Schema::hasColumn('route_points', 'location_id')) {
            Schema::table('route_points', function (Blueprint $table) {
                $table->unsignedBigInteger('location_id')->nullable()->after('offloading_point_id')->index();
            });
        }

        $milestones = DB::table('route_points')->where('type', 'milestone')->whereNull('location_id')->get();
        foreach ($milestones as $point) {
            $name = trim((string) $point->name);
            if ($name === '') {
                continue;
            }

            $locationId = DB::table('locations')->whereNull('deleted_at')->where('name', $name)->value('id');
            if (!$locationId) {
                $locationId = DB::table('locations')->insertGetId([
                    'user_id' => $point->user_id,
                    'name' => $name,
                    'lat' => $point->lat,
                    'long' => $point->long,
                    'location_pin' => $point->location,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('route_points')->where('id', $point->id)->update(['location_id' => $locationId]);
        }
    }

    public function down()
    {
        if (Schema::hasColumn('route_points', 'location_id')) {
            Schema::table('route_points', function (Blueprint $table) {
                $table->dropIndex(['location_id']);
                $table->dropColumn('location_id');
            });
        }
    }
}
