<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pending / Approved / Rejected Requisitions: department heads again (rows
 * limited to their departments in the Livewire lists), plus Admins in
 * Finance and Super Admin. Same rule as Requisition::canViewAuthorizationLists.
 */
class OpenRequisitionAuthorizationMenusToDeptHeads extends Migration
{
    private const AUTH_ROUTES = [
        'requisitions.pending',
        'requisitions.approved',
        'requisitions.rejected',
    ];

    public function up()
    {
        $this->setVisibility(['any' => [
            ['all_flags' => ['hasDeptHead']],
            ['all_flags' => ['isAdmin', 'inFinance']],
            ['all_flags' => ['isSuperAdmin']],
        ]]);
    }

    public function down()
    {
        $this->setVisibility(['any' => [
            ['all_flags' => ['isAdmin', 'inFinance']],
            ['all_flags' => ['isSuperAdmin']],
        ]]);
    }

    private function setVisibility(array $visibility): void
    {
        $moduleId = DB::table('modules')->where('slug', 'requisitions')->value('id');
        if (! $moduleId) {
            return;
        }

        DB::table('sub_modules')
            ->where('module_id', $moduleId)
            ->whereIn('route_name', self::AUTH_ROUTES)
            ->update(['visibility' => json_encode($visibility), 'updated_at' => now()]);
    }
}
