<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Maintenance Planner <-> job cards, and planner reminders:
 *  - maintenance_item_service_type: job types (service_types) that cover a
 *    tracked item; closing a job card of that type pre-ticks the item,
 *  - maintenance_completions: every time a schedule is marked done (from a
 *    job card or by hand), with the reading used,
 *  - maintenance_reminder_digests: one reminder email per person per day.
 */
class MaintenanceJobCardLinkAndReminders extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('maintenance_item_service_type')) {
            Schema::create('maintenance_item_service_type', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('maintenance_item_id');
                $table->unsignedBigInteger('service_type_id');
                $table->timestamps();
                $table->unique(['maintenance_item_id', 'service_type_id'], 'mi_st_unique');
                $table->index('service_type_id');
            });
        }

        if (!Schema::hasTable('maintenance_completions')) {
            Schema::create('maintenance_completions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('inspection_schedule_id')->index();
                $table->unsignedBigInteger('ticket_id')->nullable()->index();
                $table->string('source', 20)->default('manual'); // job_card | manual
                $table->date('done_date');
                $table->decimal('reading_hours', 12, 1)->nullable();
                $table->unsignedBigInteger('reading_km')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('maintenance_reminder_digests')) {
            Schema::create('maintenance_reminder_digests', function (Blueprint $table) {
                $table->id();
                $table->string('email');
                $table->date('sent_on');
                $table->unsignedInteger('item_count')->default(0);
                $table->timestamps();
                $table->unique(['email', 'sent_on']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('maintenance_reminder_digests');
        Schema::dropIfExists('maintenance_completions');
        Schema::dropIfExists('maintenance_item_service_type');
    }
}
