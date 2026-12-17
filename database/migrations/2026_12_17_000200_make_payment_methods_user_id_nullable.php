<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * PaymentMethodSeeder stamps rows with Database\Seeders\Support\SeedUser,
 * which is null on a new instance (no users yet when seeding). Every other
 * seeded lookup table already allows a null user_id; bring payment_methods
 * in line. The foreign key to users is kept.
 */
class MakePaymentMethodsUserIdNullable extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('payment_methods', 'user_id')) {
            DB::statement('ALTER TABLE payment_methods MODIFY user_id BIGINT UNSIGNED NULL');
        }
    }

    public function down()
    {
        // Not reversed: rows seeded without a user would block it.
    }
}
