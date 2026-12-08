<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Maintenance Planning: Job Tracker next to the Component Tracker.
 * A job (e.g. SMALL SERVICE @ 250 HRS) is a maintenance_items row with
 * kind = 'job' and its job card job type (service_type_id), so schedules,
 * countdowns, reminders, the planner export and job-card completion all work
 * the same for jobs and components. Existing rows stay kind = 'item'.
 */
class AddKindToMaintenanceItems extends Migration
{
    public function up()
    {
        Schema::table('maintenance_items', function (Blueprint $table) {
            if (! Schema::hasColumn('maintenance_items', 'kind')) {
                $table->string('kind', 10)->default('item')->after('name')->index();
            }
            if (! Schema::hasColumn('maintenance_items', 'service_type_id')) {
                $table->unsignedBigInteger('service_type_id')->nullable()->after('kind');
            }
        });
    }

    public function down()
    {
        Schema::table('maintenance_items', function (Blueprint $table) {
            foreach (['service_type_id', 'kind'] as $column) {
                if (Schema::hasColumn('maintenance_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
