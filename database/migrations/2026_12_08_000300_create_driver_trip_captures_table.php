<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Driver trip captures: a driver given a load directly by a client records
 * the trip with driver-safe data only (no rates, freight, currency or
 * expenses) plus POD numbers/scans. An admin reviews it and either turns it
 * into a full trip (Create Trip opens prefilled, trip_id is linked on save)
 * or rejects it. Kept out of the trips table on purpose: trips is at the
 * MySQL row-size limit and a trip without freight/currency breaks billing.
 */
class CreateDriverTripCapturesTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('driver_trip_captures')) {
            return;
        }

        Schema::create('driver_trip_captures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('driver_id')->nullable()->index();
            $table->string('reference')->nullable();

            $table->unsignedBigInteger('horse_id')->nullable();
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->json('trailer_ids')->nullable();

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();      // when the client is not in the list
            $table->unsignedBigInteger('cargo_id')->nullable();
            $table->string('cargo_description')->nullable();

            $table->unsignedBigInteger('from_destination_id')->nullable();
            $table->unsignedBigInteger('to_destination_id')->nullable();
            $table->unsignedBigInteger('loading_point_id')->nullable();
            $table->unsignedBigInteger('offloading_point_id')->nullable();
            $table->string('loading_place')->nullable();      // free text fallbacks
            $table->string('offloading_place')->nullable();

            $table->date('start_date')->nullable();
            $table->boolean('offloaded')->default(false);
            $table->date('end_date')->nullable();
            $table->decimal('quantity', 15, 3)->nullable();
            $table->decimal('weight', 15, 3)->nullable();
            $table->decimal('offloaded_quantity', 15, 3)->nullable();
            $table->string('pod_numbers')->nullable();
            $table->json('attachments')->nullable();          // filenames in public/myfiles/documents
            $table->text('notes')->nullable();

            $table->string('status')->default('pending')->index(); // pending | converted | rejected
            $table->unsignedBigInteger('trip_id')->nullable()->index();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('driver_trip_captures');
    }
}
