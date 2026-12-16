<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Document hand-overs to a client through the Customer Portal, for their
 * comments and review. The client approves the document or requests changes
 * (with comments and an optional marked-up file) from the portal.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('document_movements')) {
            return;
        }

        Schema::table('document_movements', function (Blueprint $table) {
            if (! Schema::hasColumn('document_movements', 'to_customer_id')) {
                $table->bigInteger('to_customer_id')->unsigned()->nullable()->after('to_name');
                $table->index(['to_customer_id', 'status']);
            }
            if (! Schema::hasColumn('document_movements', 'respond_by')) {
                // Date the client is asked to respond by (optional).
                $table->date('respond_by')->nullable()->after('purpose');
            }
            if (! Schema::hasColumn('document_movements', 'review_decision')) {
                // approved | changes_requested (set when the client responds)
                $table->string('review_decision', 30)->nullable()->after('receipt_notes');
            }
            if (! Schema::hasColumn('document_movements', 'customer_viewed_at')) {
                // First time the client opened it in the portal.
                $table->timestamp('customer_viewed_at')->nullable()->after('review_decision');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('document_movements')) {
            return;
        }

        Schema::table('document_movements', function (Blueprint $table) {
            foreach (['to_customer_id', 'respond_by', 'review_decision', 'customer_viewed_at'] as $column) {
                if (Schema::hasColumn('document_movements', $column)) {
                    if ($column === 'to_customer_id') {
                        $table->dropIndex(['to_customer_id', 'status']);
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
};
