<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Company setting: record where staff log in from (browser GPS, once per login).
 * Defaults on so existing companies keep the current behaviour.
 */
class AddRecordLoginLocationToCompaniesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('companies', 'record_login_location')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->boolean('record_login_location')->default(true);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('companies', 'record_login_location')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('record_login_location');
            });
        }
    }
}
