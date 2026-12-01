<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Trip status moved automatically when the truck reached the point
 * (TripGeofenceService::advanceStatus) - shown on the alert and email.
 */
class AddStatusChangeToTripGeofenceEvents extends Migration
{
    public function up()
    {
        Schema::table('trip_geofence_events', function (Blueprint $table) {
            if (!Schema::hasColumn('trip_geofence_events', 'status_from')) {
                $table->string('status_from', 40)->nullable()->after('source');
            }
            if (!Schema::hasColumn('trip_geofence_events', 'status_to')) {
                $table->string('status_to', 40)->nullable()->after('status_from');
            }
        });
    }

    public function down()
    {
        Schema::table('trip_geofence_events', function (Blueprint $table) {
            foreach (['status_to', 'status_from'] as $column) {
                if (Schema::hasColumn('trip_geofence_events', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
