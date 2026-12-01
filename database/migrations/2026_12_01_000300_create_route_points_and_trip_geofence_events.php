<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Route geofencing (Trips > Route Planning):
 *  - borders get a location link + coordinates (+ optional alert radius),
 *  - route_points: a route's loading points, offloading points and named
 *    milestones (borders come from border_route),
 *  - trip_geofence_events: one row per trip per point the truck reached,
 *    which drives the navbar alert and the email (sent once).
 */
class CreateRoutePointsAndTripGeofenceEvents extends Migration
{
    public function up()
    {
        Schema::table('borders', function (Blueprint $table) {
            if (!Schema::hasColumn('borders', 'location')) {
                $table->string('location', 1000)->nullable()->after('country_b');
            }
            if (!Schema::hasColumn('borders', 'lat')) {
                $table->string('lat')->nullable()->after('location');
            }
            if (!Schema::hasColumn('borders', 'long')) {
                $table->string('long')->nullable()->after('lat');
            }
            if (!Schema::hasColumn('borders', 'radius_m')) {
                $table->unsignedInteger('radius_m')->nullable()->after('long');
            }
        });

        if (!Schema::hasTable('route_points')) {
            Schema::create('route_points', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('route_id');
                $table->foreign('route_id')->references('id')->on('routes')->onDelete('cascade');
                $table->string('type', 20); // loading | offloading | milestone
                $table->unsignedBigInteger('loading_point_id')->nullable();
                $table->unsignedBigInteger('offloading_point_id')->nullable();
                $table->string('name')->nullable();          // milestones
                $table->string('location', 1000)->nullable(); // milestones
                $table->string('lat')->nullable();            // milestones
                $table->string('long')->nullable();           // milestones
                $table->unsignedInteger('radius_m')->nullable(); // null = default for the type
                $table->boolean('notify')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->index(['route_id', 'type']);
            });
        }

        if (!Schema::hasTable('trip_geofence_events')) {
            Schema::create('trip_geofence_events', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->unsignedBigInteger('trip_id');
                $table->foreign('trip_id')->references('id')->on('trips')->onDelete('cascade');
                $table->unsignedBigInteger('route_point_id')->nullable();
                // lp:{loading_point_id} | op:{offloading_point_id} | b:{border_id} | m:{route_point_id}
                $table->string('point_key', 40);
                $table->string('point_type', 20);
                $table->string('point_name');
                $table->decimal('latitude', 10, 7)->nullable();   // truck position
                $table->decimal('longitude', 10, 7)->nullable();
                $table->unsignedInteger('distance_m')->nullable(); // from the point
                $table->string('source', 30)->nullable();          // tracking provider
                $table->timestamp('arrived_at');
                $table->timestamp('emailed_at')->nullable();
                $table->timestamps();
                $table->unique(['trip_id', 'point_key']);
                $table->index(['company_id', 'arrived_at']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('trip_geofence_events');
        Schema::dropIfExists('route_points');
        Schema::table('borders', function (Blueprint $table) {
            foreach (['radius_m', 'long', 'lat', 'location'] as $column) {
                if (Schema::hasColumn('borders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
