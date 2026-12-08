<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Applications: per-candidate custom reminders (contract, follow-up, checks progress...). Reminders
 * are emailed by RecruitmentReminderService (recruitment:send-reminders,
 * triggered by the SendRecruitmentReminders middleware, no cron).
 * Also adds Recruitment > Reminders to the menu (same row MenuRegistrySeeder upserts).
 */
class CreateRecruitmentAttachmentsAndReminders extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('recruitment_reminders')) {
            Schema::create('recruitment_reminders', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->foreignId('candidate_id')->constrained('recruitment_candidates')->cascadeOnDelete();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('type')->default('Custom');
                $table->string('title');
                $table->date('due_at');
                $table->json('remind_days')->nullable();
                $table->json('sent_days')->nullable();
                $table->json('staff_user_ids')->nullable();
                $table->boolean('daily_when_overdue')->default(false);
                $table->date('last_overdue_sent_on')->nullable();
                $table->dateTime('last_sent_at')->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('open');
                $table->dateTime('completed_at')->nullable();
                $table->unsignedBigInteger('completed_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index(['status', 'due_at']);
            });
        }

        $groupId = DB::table('module_groups')->where('slug', 'human-resource')->value('id');
        $moduleId = $groupId
            ? DB::table('modules')->where('module_group_id', $groupId)->where('slug', 'recruitment')->value('id')
            : null;
        if (!$moduleId) {
            return;
        }

        $exists = DB::table('sub_modules')->where('module_id', $moduleId)->where('slug', 'recruitment-reminders')->exists();
        DB::table('sub_modules')->updateOrInsert(
            ['module_id' => $moduleId, 'slug' => 'recruitment-reminders'],
            [
                'name' => 'Reminders',
                'icon' => 'fas fa-bell',
                'route_name' => 'recruitment-reminders.index',
                'sort_order' => 30,
                'is_active' => true,
                'visibility' => null,
                'updated_at' => now(),
            ] + ($exists ? [] : ['created_at' => now()])
        );
    }

    public function down()
    {
        DB::table('sub_modules')->where('slug', 'recruitment-reminders')->where('route_name', 'recruitment-reminders.index')->delete();
        Schema::dropIfExists('recruitment_reminders');
    }
}
