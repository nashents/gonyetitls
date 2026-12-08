<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Trip documents can be handed over desk to desk like any other document:
 * the chain of custody lives on a linked `documents` row (category trip),
 * created the first time someone opens the trip document's hand-over page.
 */
class AddDocumentIdToTripDocumentsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('trip_documents', 'document_id')) {
            Schema::table('trip_documents', function (Blueprint $table) {
                $table->unsignedBigInteger('document_id')->nullable()->index();
            });
        }

        // Declared by the original documents migration but missing on some
        // instances (schema drift); the custody record links back to the trip.
        if (!Schema::hasColumn('documents', 'trip_id')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->unsignedBigInteger('trip_id')->nullable()->index();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('trip_documents', 'document_id')) {
            Schema::table('trip_documents', function (Blueprint $table) {
                $table->dropColumn('document_id');
            });
        }
    }
}
