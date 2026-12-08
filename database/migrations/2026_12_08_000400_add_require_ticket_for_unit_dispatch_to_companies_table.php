<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Company setting (default on): stores issued to a horse, trailer or vehicle
 * must be on a job card (ticket). Dispatches to a department/employee only
 * are not affected.
 */
class AddRequireTicketForUnitDispatchToCompaniesTable extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('companies', 'require_ticket_for_unit_dispatch')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->boolean('require_ticket_for_unit_dispatch')->default(true);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('companies', 'require_ticket_for_unit_dispatch')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('require_ticket_for_unit_dispatch');
            });
        }
    }
}
