<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Driver trip captures: separate solid and liquid measures, like Create Trip.
 * Solid: quantity, gross weight, net weight (+ offloaded quantity/weight).
 * Liquid: litres ambient, litres at 20 degrees C, temperature
 * (+ offloaded litres ambient / at 20).
 */
class AddCargoMeasuresToDriverTripCaptures extends Migration
{
    private const COLUMNS = [
        'cargo_type' => 'string',
        'net_weight' => 'decimal',
        'litreage' => 'decimal',
        'litreage_at_20' => 'decimal',
        'temperature' => 'decimal',
        'offloaded_weight' => 'decimal',
        'offloaded_litreage' => 'decimal',
        'offloaded_litreage_at_20' => 'decimal',
    ];

    public function up()
    {
        if (! Schema::hasTable('driver_trip_captures')) {
            return;
        }

        Schema::table('driver_trip_captures', function (Blueprint $table) {
            foreach (self::COLUMNS as $column => $type) {
                if (Schema::hasColumn('driver_trip_captures', $column)) {
                    continue;
                }
                if ($type === 'string') {
                    $table->string($column, 20)->nullable()->after('cargo_description');
                } else {
                    $table->decimal($column, 15, 3)->nullable();
                }
            }
        });
    }

    public function down()
    {
        if (! Schema::hasTable('driver_trip_captures')) {
            return;
        }

        Schema::table('driver_trip_captures', function (Blueprint $table) {
            foreach (array_keys(self::COLUMNS) as $column) {
                if (Schema::hasColumn('driver_trip_captures', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
