<?php

namespace App\Http\Middleware;

use App\Services\Maintenance\MaintenanceReminderService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\PhpExecutableFinder;

/**
 * Sends the daily Maintenance Planner digest without a cron job (same approach
 * as SendFreightReminders): the first signed-in request each hour, from
 * MAINTENANCE_REMINDERS_FROM_HOUR (default 07:00), claims a per-company lock
 * and starts `maintenance:send-reminders` in the background. Each person is
 * emailed at most once a day (enforced in MaintenanceReminderService).
 */
class SendMaintenanceReminders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            $this->maybeSend($request);
        } catch (\Throwable $e) {
            Log::warning('Maintenance reminders trigger failed: ' . $e->getMessage());
        }

        return $response;
    }

    private function maybeSend(Request $request): void
    {
        $user = $request->user();
        if (!$user || !config('services.maintenance_reminders.enabled', true)) {
            return;
        }
        if (now()->hour < (int) config('services.maintenance_reminders.from_hour', 7)) {
            return;
        }

        $company = $user->employee?->company ?? $user->company;
        if (!$company) {
            return;
        }

        if (!Cache::add('maintenance-reminders-run:' . $company->id, now()->toDateTimeString(), now()->addHour())) {
            return;
        }

        if (!function_exists('fastcgi_finish_request') && $this->launchInBackground($company->id)) {
            return;
        }

        app()->terminating(function () use ($company) {
            try {
                ignore_user_abort(true);
                @set_time_limit(300);
                app(MaintenanceReminderService::class)->sendDailyDigests($company->id);
            } catch (\Throwable $e) {
                Log::warning('Maintenance reminders failed: ' . $e->getMessage());
            }
        });
    }

    /** Mirrors FleetMileageSyncService::launchInBackground (Apache mod_php can't run after the response). */
    private function launchInBackground(int $companyId): bool
    {
        $php = config('services.fleet_mileage_sync.php_binary') ?: (new PhpExecutableFinder)->find(false);
        if (!$php || !preg_match('/php[\d.]*(\.exe)?$/i', basename($php))) {
            return false;
        }

        $command = escapeshellarg($php) . ' ' . escapeshellarg(base_path('artisan')) . ' maintenance:send-reminders --company=' . $companyId;

        try {
            if (PHP_OS_FAMILY === 'Windows') {
                if (!function_exists('popen') || !function_exists('pclose')) {
                    return false;
                }
                pclose(popen('start "" /B ' . $command . ' > NUL 2>&1', 'r'));
            } else {
                if (!function_exists('exec')) {
                    return false;
                }
                exec($command . ' > /dev/null 2>&1 &');
            }
        } catch (\Throwable $e) {
            Log::warning('Maintenance reminders: could not start background send: ' . $e->getMessage());
            return false;
        }

        return true;
    }
}
