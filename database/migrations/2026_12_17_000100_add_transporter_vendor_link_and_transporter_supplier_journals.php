<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Transporter <-> vendor link and transporter suppliers journals.
 *
 *  - transporters.vendor_id: the vendor record a subcontracted transporter is
 *    paid as. Bills and outgoing payments that carry the transporter get this
 *    vendor_id filled in (TransporterVendorLinkService), so they show on the
 *    vendor statement and in aged payables under one name.
 *  - supplier_journals.transporter_id (+ vendor_id nullable): a suppliers
 *    journal can now be posted to a transporter - typically the opening
 *    balance owed to them when the client goes live - and it feeds the
 *    transporter statement (VendorLedgerService party "transporter").
 */
class AddTransporterVendorLinkAndTransporterSupplierJournals extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('transporters', 'vendor_id')) {
            Schema::table('transporters', function (Blueprint $table) {
                $table->bigInteger('vendor_id')->unsigned()->nullable()->after('customer_id');
                $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
            });
        }

        if (Schema::hasTable('supplier_journals')) {
            DB::statement('ALTER TABLE supplier_journals MODIFY vendor_id BIGINT UNSIGNED NULL');

            if (! Schema::hasColumn('supplier_journals', 'transporter_id')) {
                Schema::table('supplier_journals', function (Blueprint $table) {
                    $table->bigInteger('transporter_id')->unsigned()->nullable()->after('vendor_id');
                    $table->foreign('transporter_id')->references('id')->on('transporters')->onDelete('cascade');
                    $table->index(['transporter_id', 'currency_id']);
                });
            }
        }
    }

    public function down()
    {
        if (Schema::hasColumn('supplier_journals', 'transporter_id')) {
            Schema::table('supplier_journals', function (Blueprint $table) {
                $table->dropForeign(['transporter_id']);
                $table->dropIndex(['transporter_id', 'currency_id']);
                $table->dropColumn('transporter_id');
            });
        }

        if (Schema::hasColumn('transporters', 'vendor_id')) {
            Schema::table('transporters', function (Blueprint $table) {
                $table->dropForeign(['vendor_id']);
                $table->dropColumn('vendor_id');
            });
        }
    }
}
