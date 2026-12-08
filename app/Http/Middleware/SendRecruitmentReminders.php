<?php

namespace App\Http\Middleware;

use App\Services\Recruitment\RecruitmentReminderService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\PhpExecutableFinder;

/**
 * Emails due recruitment reminders without a cron job (same approach as
 * SendMaintenanceReminders): the first signed-in request each hour, from
 * RECRUITMENT_REMINDERS_FROM_HOUR (default 07:00), claims a per-company lock
 * and, when the company has open reminders coming due, starts
 * `recruitment:send-reminders` in the background. Each remind day is emailed
 * once (enforced in RecruitmentReminderService).
 */
class SendRecruitmentReminders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            $this->maybeSend($request);
        } catch (\Throwable $e) {
            Log::warning('Recruitment reminders trigger failed: ' . $e->getMessage());
        }

        return $response;
    }

    private function maybeSend(Request $request): void
    {
        $user = $request->user();
        if (!$user || !config('services.recruitment_reminders.enabled', true)) {
            return;
        }
        if (now()->hour < (int) config('services.recruitment_reminders.from_hour', 7)) {
            return;
        }

        $company = $user->employee?->company ?? $user->company;
        if (!$company) {
            return;
        }

        if (!Cache::add('recruitment-reminders-run:' . $company->id, now()->toDateTimeString(), now()->addHour())) {
            return;
        }

        // Nothing coming due: don't start a process.
        $hasDue = \App\Models\RecruitmentReminder::withoutCompanyScope()->open()
            ->where('company_id', $company->id)
            ->whereDate('due_at', '<=', now()->addDays(max(array_keys(\App\Models\RecruitmentReminder::REMIND_OPTIONS))))
            ->exists();
        if (!$hasDue) {
            return;
        }

        if (!function_exists('fastcgi_finish_request') && $this->launchInBackground($company->id)) {
            return;
        }

        app()->terminating(function () use ($company) {
            try {
                ignore_user_abort(true);
                @set_time_limit(300);
                app(RecruitmentReminderService::class)->sendDue($company->id);
            } catch (\Throwable $e) {
                Log::warning('Recruitment reminders failed: ' . $e->getMessage());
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

        $command = escapeshellarg($php) . ' ' . escapeshellarg(base_path('artisan')) . ' recruitment:send-reminders --company=' . $companyId;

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
            Log::warning('Recruitment reminders: could not start background send: ' . $e->getMessage());
            return false;
        }

        return true;
    }
}
