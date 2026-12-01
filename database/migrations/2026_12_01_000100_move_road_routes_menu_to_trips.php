<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Road Routes moves from Trip Management > Master to Trip Management > Trips
 * as "Route Planning", above Manage Trips. MenuRegistrySeeder seeds it there
 * too, but the seeder only upserts, so the existing master row is moved here.
 */
class MoveRoadRoutesMenuToTrips extends Migration
{
    public function up()
    {
        $groupId = DB::table('module_groups')->where('slug', 'trip-management')->value('id');
        $masterId = DB::table('modules')->where('slug', 'trip-master')
            ->when($groupId, fn ($q) => $q->where('module_group_id', $groupId))->value('id');
        $tripsId = DB::table('modules')->where('slug', 'trips')
            ->when($groupId, fn ($q) => $q->where('module_group_id', $groupId))->value('id');

        if (!$tripsId) {
            return;
        }

        $masterRows = DB::table('sub_modules')
            ->when($masterId, fn ($q) => $q->where('module_id', $masterId), fn ($q) => $q->whereRaw('1 = 0'))
            ->where('route_name', 'routes.index');

        $alreadyInTrips = DB::table('sub_modules')
            ->where('module_id', $tripsId)
            ->where('route_name', 'routes.index')
            ->exists();

        if ($alreadyInTrips) {
            $masterRows->delete();
            return;
        }

        $values = [
            'module_id'  => $tripsId,
            'name'       => 'Route Planning',
            'slug'       => 'route-planning',
            'icon'       => 'fas fa-road',
            'sort_order' => 15, // Create Trip = 10, Manage Trips = 20
            'visibility' => null, // inherit the Trips module's
            'updated_at' => now(),
        ];

        if ((clone $masterRows)->exists()) {
            $masterRows->update($values);
            return;
        }

        DB::table('sub_modules')->insert($values + [
            'route_name' => 'routes.index',
            'is_active'  => true,
            'created_at' => now(),
        ]);
    }

    public function down()
    {
        $groupId = DB::table('module_groups')->where('slug', 'trip-management')->value('id');
        $masterId = DB::table('modules')->where('slug', 'trip-master')
            ->when($groupId, fn ($q) => $q->where('module_group_id', $groupId))->value('id');
        $tripsId = DB::table('modules')->where('slug', 'trips')
            ->when($groupId, fn ($q) => $q->where('module_group_id', $groupId))->value('id');
        if (!$masterId || !$tripsId) {
            return;
        }

        DB::table('sub_modules')
            ->where('module_id', $tripsId)
            ->where('route_name', 'routes.index')
            ->update([
                'module_id'  => $masterId,
                'name'       => 'Road Routes',
                'slug'       => 'road-routes',
                'sort_order' => 160,
                'updated_at' => now(),
            ]);
    }
}
