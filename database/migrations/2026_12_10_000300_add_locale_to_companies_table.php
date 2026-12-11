<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Company default interface language (config/locales.php codes).
 * Null means English, so existing companies see no change.
 */
class AddLocaleToCompaniesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('companies') && !Schema::hasColumn('companies', 'locale')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->string('locale', 10)->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('companies') && Schema::hasColumn('companies', 'locale')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('locale');
            });
        }
    }
}
