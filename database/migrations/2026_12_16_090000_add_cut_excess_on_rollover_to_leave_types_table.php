<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCutExcessOnRolloverToLeaveTypesTable extends Migration
{
    /**
     * When on, the year-end rollover cuts any balance above the Maximum Leave
     * Days back down to it. Defaults to on, which is what the 1 January
     * accrual already did before this setting existed.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasColumn('leave_types', 'cut_excess_on_rollover')) {
            Schema::table('leave_types', function (Blueprint $table) {
                $table->boolean('cut_excess_on_rollover')->default(true);
            });
        }
    }

    /**
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('leave_types', 'cut_excess_on_rollover')) {
            Schema::table('leave_types', function (Blueprint $table) {
                $table->dropColumn('cut_excess_on_rollover');
            });
        }
    }
}
