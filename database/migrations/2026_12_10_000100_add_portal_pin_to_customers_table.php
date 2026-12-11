<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Viewable copy of the freight portal PIN (encrypted via the model cast) so
 * the customer Show page can display it blurred, like employee PINs.
 * customers.password stays the hashed copy used for login. PINs generated
 * before this column existed cannot be recovered; regenerate to see them.
 */
class AddPortalPinToCustomersTable extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('customers', 'portal_pin')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->text('portal_pin')->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('customers', 'portal_pin')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('portal_pin');
            });
        }
    }
}
