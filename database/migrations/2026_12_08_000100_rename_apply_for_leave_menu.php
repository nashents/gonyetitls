<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Leave menu item "Apply for leave" is now "My Applications" (list icon) for every
 * user. MenuRegistrySeeder seeds the new name; this renames existing rows.
 * The slug stays apply-for-leave so the seeder still matches the row.
 */
class RenameApplyForLeaveMenu extends Migration
{
    public function up()
    {
        DB::table('sub_modules')->where('slug', 'apply-for-leave')->update(['name' => 'My Applications', 'icon' => 'fas fa-list']);
    }

    public function down()
    {
        DB::table('sub_modules')->where('slug', 'apply-for-leave')->update(['name' => 'Apply for leave', 'icon' => 'fas fa-plus']);
    }
}
