<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Routes now carry a flat fuel estimate (litres + total cost) instead of a
// consumption rate, since a route is run by trucks with different consumptions.
// Backfills from the old distance x L/100km x price formula; old columns kept, unused.
class AddFuelQuantityAndCostToRoutesTable extends Migration
{
    public function up()
    {
        Schema::table('routes', function (Blueprint $table) {
            if (!Schema::hasColumn('routes', 'fuel_quantity')) {
                $table->decimal('fuel_quantity', 12, 2)->nullable()->after('distance');
            }
            if (!Schema::hasColumn('routes', 'fuel_cost')) {
                $table->decimal('fuel_cost', 14, 2)->nullable()->after('fuel_quantity');
            }
        });

        DB::table('routes')
            ->whereNull('fuel_quantity')
            ->whereNotNull('fuel_consumption_rate')
            ->where('distance', '>', 0)
            ->update([
                'fuel_quantity' => DB::raw('ROUND(distance / 100 * fuel_consumption_rate, 2)'),
                'fuel_cost' => DB::raw('CASE WHEN fuel_price_per_litre IS NULL THEN NULL ELSE ROUND(distance / 100 * fuel_consumption_rate * fuel_price_per_litre, 2) END'),
            ]);
    }

    public function down()
    {
        Schema::table('routes', function (Blueprint $table) {
            $table->dropColumn(['fuel_quantity', 'fuel_cost']);
        });
    }
}
