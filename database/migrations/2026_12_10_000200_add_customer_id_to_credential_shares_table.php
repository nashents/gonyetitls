<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer freight-portal credential sends (email / WhatsApp) are logged in
 * the same credential_shares table as employee sends; employee_id is null
 * for those rows.
 */
class AddCustomerIdToCredentialSharesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('credential_shares') && ! Schema::hasColumn('credential_shares', 'customer_id')) {
            Schema::table('credential_shares', function (Blueprint $table) {
                $table->foreignId('customer_id')->nullable()->index()->after('employee_id');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('credential_shares', 'customer_id')) {
            Schema::table('credential_shares', function (Blueprint $table) {
                $table->dropIndex(['customer_id']);
                $table->dropColumn('customer_id');
            });
        }
    }
}
