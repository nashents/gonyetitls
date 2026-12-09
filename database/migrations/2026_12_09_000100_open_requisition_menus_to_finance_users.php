<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Requisition menu visibility (same rules as MenuRegistrySeeder):
 * - Manage Requisitions: department heads, every Finance user (any role),
 *   Super Admin (Requisition::canManageList).
 * - Pending / Approved / Rejected: Admins in Finance and Super Admin only
 *   (Requisition::canViewAuthorizationLists).
 */
class OpenRequisitionMenusToFinanceUsers extends Migration
{
    private const AUTH_ROUTES = [
        'requisitions.pending',
        'requisitions.approved',
        'requisitions.rejected',
    ];

    public function up()
    {
        $this->setVisibility(['requisitions.index'], ['any' => [
            ['all_flags' => ['hasDeptHead']],
            ['all_flags' => ['inFinance']],
            ['all_flags' => ['isSuperAdmin']],
        ]]);

        $this->setVisibility(self::AUTH_ROUTES, ['any' => [
            ['all_flags' => ['isAdmin', 'inFinance']],
            ['all_flags' => ['isSuperAdmin']],
        ]]);
    }

    public function down()
    {
        // Previous rule for all four: dept head, Admin in Finance, Super Admin
        $this->setVisibility(array_merge(['requisitions.index'], self::AUTH_ROUTES), ['any' => [
            ['all_flags' => ['hasDeptHead']],
            ['all_flags' => ['isAdmin', 'inFinance']],
            ['all_flags' => ['isSuperAdmin']],
        ]]);
    }

    private function setVisibility(array $routes, array $visibility): void
    {
        $moduleId = DB::table('modules')->where('slug', 'requisitions')->value('id');
        if (! $moduleId) {
            return;
        }

        DB::table('sub_modules')
            ->where('module_id', $moduleId)
            ->whereIn('route_name', $routes)
            ->update(['visibility' => json_encode($visibility), 'updated_at' => now()]);
    }
}
