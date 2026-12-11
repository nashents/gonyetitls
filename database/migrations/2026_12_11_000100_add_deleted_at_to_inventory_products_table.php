<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * App\Models\InventoryProduct uses SoftDeletes but the table was created
 * without deleted_at, so every query on the model failed with "Unknown column
 * inventory_products.deleted_at". Additive and nullable: no data changes.
 */
class AddDeletedAtToInventoryProductsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('inventory_products') && !Schema::hasColumn('inventory_products', 'deleted_at')) {
            Schema::table('inventory_products', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('inventory_products') && Schema::hasColumn('inventory_products', 'deleted_at')) {
            Schema::table('inventory_products', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}
