<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Preset vendor for a route expense, pre-selected on the trip's expense line
// when the route is picked on Trip Create.
class AddVendorIdToRouteExpensesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('route_expenses', 'vendor_id')) {
            Schema::table('route_expenses', function (Blueprint $table) {
                $table->bigInteger('vendor_id')->unsigned()->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('route_expenses', 'vendor_id')) {
            Schema::table('route_expenses', function (Blueprint $table) {
                $table->dropColumn('vendor_id');
            });
        }
    }
}
