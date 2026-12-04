<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * GRV items can be reversed by quantity (8 of 10), possibly more than once:
 * drop the one-row-per-item limit and flag which rows took the whole item.
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('goods_received_item_reversals', function (Blueprint $table) {
            if (!Schema::hasColumn('goods_received_item_reversals', 'full')) {
                // Rows written before this were whole-item reversals.
                $table->boolean('full')->default(true)->after('amount');
            }
        });

        $unique = collect(DB::select("SHOW INDEX FROM goods_received_item_reversals WHERE Key_name = 'goods_received_item_reversals_item_type_item_id_unique'"));
        if ($unique->isNotEmpty()) {
            Schema::table('goods_received_item_reversals', function (Blueprint $table) {
                $table->index(['item_type', 'item_id'], 'grv_item_reversals_item_index');
                $table->dropUnique('goods_received_item_reversals_item_type_item_id_unique');
            });
        }
    }

    public function down()
    {
        Schema::table('goods_received_item_reversals', function (Blueprint $table) {
            $table->dropColumn('full');
        });
    }
};
