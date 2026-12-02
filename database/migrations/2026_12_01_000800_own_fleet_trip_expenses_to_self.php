<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Own-fleet trips' "Transporter" category expenses / fuel orders were posted
 * to Transporter Recoverable, so the horse P&L showed no COGS. Re-label them
 * Self and repost to their expense / Fuel - COGS accounts.
 * See trip-expenses:own-fleet-to-self.
 */
return new class extends Migration
{
    public function up(): void
    {
        Artisan::call('trip-expenses:own-fleet-to-self');
        Log::info('Own-fleet trip expenses to Self: ' . trim(Artisan::output()));
    }

    public function down(): void
    {
        // Data repair - not reversible.
    }
};
