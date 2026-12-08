<?php

use App\Support\TenancyBackfill;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Driver Breakdowns become the single Incident/Defect Reports module
 * (2026-12-08): drivers, trip staff and fleet managers all report here and
 * the workshop books reports in (bookings.breakdown_id).
 *
 * - category: Breakdown / Defect / Accident / Other Incident (existing rows = Breakdown)
 * - unit_type, problem_category_id, mileage
 * - report_status: open -> booked -> resolved, or cancelled. The legacy
 *   `status` (1 open / 0 closed) is kept in step by the Breakdown model.
 * - company_id (multi-tenancy, BelongsToCompany)
 */
class MakeBreakdownsIncidentDefectReports extends Migration
{
    public function up()
    {
        Schema::table('breakdowns', function (Blueprint $table) {
            if (! Schema::hasColumn('breakdowns', 'category')) {
                $table->string('category')->default('Breakdown')->after('breakdown_number');
            }
            if (! Schema::hasColumn('breakdowns', 'unit_type')) {
                $table->string('unit_type')->nullable()->after('category');
            }
            if (! Schema::hasColumn('breakdowns', 'problem_category_id')) {
                $table->unsignedBigInteger('problem_category_id')->nullable();
            }
            if (! Schema::hasColumn('breakdowns', 'mileage')) {
                $table->decimal('mileage', 15, 2)->nullable();
            }
            if (! Schema::hasColumn('breakdowns', 'report_status')) {
                $table->string('report_status')->default('open')->index();
            }
            if (! Schema::hasColumn('breakdowns', 'booked_at')) {
                $table->dateTime('booked_at')->nullable();
            }
        });

        // Backfill: unit type from the unit columns
        DB::table('breakdowns')->whereNull('unit_type')->whereNotNull('horse_id')->update(['unit_type' => 'Horse']);
        DB::table('breakdowns')->whereNull('unit_type')->whereNotNull('vehicle_id')->update(['unit_type' => 'Vehicle']);
        DB::table('breakdowns')->whereNull('unit_type')->whereNotNull('trailer_id')->update(['unit_type' => 'Trailer']);

        // Backfill: workflow from the legacy open/closed flag and any booking
        DB::table('breakdowns')->where('status', '0')->update(['report_status' => 'resolved']);
        DB::table('breakdowns')->where('status', '<>', '0')
            ->whereIn('id', DB::table('bookings')->whereNotNull('breakdown_id')->whereNull('deleted_at')->select('breakdown_id'))
            ->update(['report_status' => 'booked']);

        // Multi-tenancy: trip's company, else the creator's, else the operating company
        TenancyBackfill::fill('breakdowns', ['trip_id' => 'trips'], 'user_id');
    }

    public function down()
    {
        Schema::table('breakdowns', function (Blueprint $table) {
            foreach (['category', 'unit_type', 'problem_category_id', 'mileage', 'report_status', 'booked_at'] as $column) {
                if (Schema::hasColumn('breakdowns', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
