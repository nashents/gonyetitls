<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Conversion rate (fuel currency -> base) for a route's flat Fuel Cost, so route
// totals can be shown in base currency. Route expenses already carry
// exchange_rate / exchange_amount (= amount x rate).
class AddFuelExchangeRateToRoutesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('routes', 'fuel_exchange_rate')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->decimal('fuel_exchange_rate', 18, 6)->nullable()->after('fuel_currency_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('routes', 'fuel_exchange_rate')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->dropColumn('fuel_exchange_rate');
            });
        }
    }
}
