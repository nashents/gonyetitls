<?php

namespace App\Console;

use App\Console\Commands\AccrueEmployeeLeave;
use App\Console\Commands\CarryForwardEmployeeLeave;
use Carbon\Carbon;
use App\Console\Commands\SyncChangeLog;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\FitnessReminderCommand;
use App\Console\Commands\GenerateZimbabweHolidays;
use App\Console\Commands\SendDailyReports;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        FitnessReminderCommand::class,
        AccrueEmployeeLeave::class,
        CarryForwardEmployeeLeave::class,
        SendDailyReports::class,
        GenerateZimbabweHolidays::class,
        SyncChangeLog::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // SCHEDULER TIMING RULE: one instance calls `schedule:run` only once a
        // day at 00:00 Harare time, so jobs it must run are due at 00:00.
        // Do not schedule shared jobs at odd times like 23:50.
        //
        // withoutOverlapping(120): a crashed run's lock expires after 2 hours,
        // not the default 24, so a stale lock can't skip the next daily run.

        $schedule->command('reminder:send')
        ->timezone('Africa/Harare');

        // 10:30 is the time the client asked to receive these reports; do not
        // move it. Only the instance whose cron reaches 10:30 sends them.
        $schedule->command('reports:send-daily')
        ->dailyAt('10:30')
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();

        // Must stay ABOVE employees:accrue-leave: both are due at 00:00 on
        // 1 January and the scheduler runs due jobs in this order, so the new
        // year's first accrual builds on the carried-forward balance.
        $schedule->command('employees:carry-forward-leave')
        ->yearlyOn(1, 1, '00:00')
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();

        $schedule->command('employees:accrue-leave')
        ->monthlyOn(1, '00:00')
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();

        $schedule->command('holidays:generate ' . (now()->year + 1))
            ->yearlyOn(12, 1, '00:00')
            ->timezone('Africa/Harare');

        // Housekeeping only - the lock check itself compares unlocked_until to
        // now() directly (Trip::isTemporarilyUnlocked), so a trip already
        // re-locks the instant its window expires even without this running.
        // This just clears the stale timestamp/attribution for a clean UI.
        // Daily (not hourly): this server's Forge cron only invokes
        // `schedule:run` once nightly to save memory, so anything finer than
        // ->daily() here would be misleading - it would still only actually
        // run once a night regardless of the label.
        $schedule->command('trips:relock-expired')
        ->daily()
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();

        // Reminder only - does not touch any figures. Flags Advance invoices
        // whose trip(s) still haven't reached Offloaded (so their revenue is
        // still sitting in Customer Advances) past the configured aging window.
        $schedule->command('trips:flag-stale-advance-invoices')
        ->daily()
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();

        // Feeds the Asset Positions page's "in area since/for" and 24h/48h
        // distance columns, which need a history of points rather than the
        // single latest reading the tracking providers otherwise expose.
        $schedule->command('fleet:log-asset-positions')
        ->everyTenMinutes()
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();

        // Trip location alerts (also triggered by web traffic via the
        // CheckTripGeofences middleware, for installs without a cron).
        $schedule->command('trips:check-geofences')
        ->everyFiveMinutes()
        ->timezone('Africa/Harare')
        ->withoutOverlapping(120)
        ->onOneServer();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
