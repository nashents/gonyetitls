<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Incident/Defect Report attachments (photos, PDFs) are Documents with
 * category 'breakdown' and breakdown_id, like the other modules' documents.
 */
class AddBreakdownIdToDocumentsTable extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('documents', 'breakdown_id')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->bigInteger('breakdown_id')->unsigned()->nullable()->index();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('documents', 'breakdown_id')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropIndex(['breakdown_id']);
                $table->dropColumn('breakdown_id');
            });
        }
    }
}
