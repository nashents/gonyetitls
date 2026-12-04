<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-line dispatch reversal, cancelling a dispatch reversal, and per-item
 * GRV reversal (DispatchLineReversalService / GoodsReceivedItemReversalService).
 */
return new class extends Migration
{
    public function up()
    {
        Schema::table('dispatch_items', function (Blueprint $table) {
            if (!Schema::hasColumn('dispatch_items', 'reversed_at')) {
                $table->timestamp('reversed_at')->nullable();
                $table->unsignedBigInteger('reversed_by_id')->nullable();
                $table->text('reversal_comments')->nullable();
            }
        });

        Schema::table('dispatches', function (Blueprint $table) {
            if (!Schema::hasColumn('dispatches', 'reversal_cancelled_at')) {
                $table->timestamp('reversal_cancelled_at')->nullable();
                $table->unsignedBigInteger('reversal_cancelled_by_id')->nullable();
                $table->text('reversal_cancel_comments')->nullable();
            }
        });

        if (!Schema::hasTable('goods_received_item_reversals')) {
            Schema::create('goods_received_item_reversals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('goods_received_id')->index();
                $table->string('item_type');                 // inventories | tyres | assets
                $table->unsignedBigInteger('item_id');
                $table->decimal('qty', 15, 4)->default(0);
                $table->decimal('amount', 15, 2)->default(0);  // the item's GRV value taken off the bill
                $table->unsignedBigInteger('user_id')->nullable();
                $table->text('comments')->nullable();
                $table->timestamps();
                $table->unique(['item_type', 'item_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('goods_received_item_reversals');

        Schema::table('dispatches', function (Blueprint $table) {
            $table->dropColumn(['reversal_cancelled_at', 'reversal_cancelled_by_id', 'reversal_cancel_comments']);
        });

        Schema::table('dispatch_items', function (Blueprint $table) {
            $table->dropColumn(['reversed_at', 'reversed_by_id', 'reversal_comments']);
        });
    }
};
