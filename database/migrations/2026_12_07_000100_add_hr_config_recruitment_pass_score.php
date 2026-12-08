<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Human Resources Config (HR > Master > Human Resources Config).
 *
 * - companies.recruitment_pass_score: average interview score (%) a candidate
 *   needs before the Management Decision unlocks. Defaults to 75.
 * - recruitment_decisions.stage becomes nullable: the management decision is
 *   now one overall decision per candidate, not one per stage. Old per-stage
 *   rows are kept as history.
 * - Menu row under HR Master, same row MenuRegistrySeeder upserts.
 */
class AddHrConfigRecruitmentPassScore extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('companies', 'recruitment_pass_score')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->decimal('recruitment_pass_score', 5, 2)->default(75);
            });
        }

        if (Schema::hasTable('recruitment_decisions')) {
            DB::statement('ALTER TABLE recruitment_decisions MODIFY stage VARCHAR(255) NULL');
        }

        $groupId = DB::table('module_groups')->where('slug', 'human-resource')->value('id')
            ?? DB::table('modules')->where('slug', 'hr-master')->value('module_group_id');
        $moduleId = $groupId
            ? DB::table('modules')->where('module_group_id', $groupId)->where('slug', 'hr-master')->value('id')
            : DB::table('modules')->where('slug', 'hr-master')->value('id');
        if (!$moduleId) {
            return;
        }

        $values = [
            'name' => 'Human Resources Config',
            'icon' => 'fas fa-cog',
            'route_name' => 'hr-config.index',
            'sort_order' => 100,
            'is_active' => true,
            'visibility' => null, // inherits HR Master (Admin + HR, or Super Admin)
            'updated_at' => now(),
        ];

        $exists = DB::table('sub_modules')->where('module_id', $moduleId)->where('slug', 'human-resources-config')->exists();
        DB::table('sub_modules')->updateOrInsert(
            ['module_id' => $moduleId, 'slug' => 'human-resources-config'],
            $values + ($exists ? [] : ['created_at' => now()])
        );
    }

    public function down()
    {
        DB::table('sub_modules')->where('slug', 'human-resources-config')->where('route_name', 'hr-config.index')->delete();

        if (Schema::hasColumn('companies', 'recruitment_pass_score')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('recruitment_pass_score');
            });
        }
    }
}
