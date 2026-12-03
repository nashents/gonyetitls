<?php

namespace App\Console\Commands;

use App\Services\Maintenance\MaintenanceReminderService;
use Illuminate\Console\Command;

class SendMaintenanceReminders extends Command
{
    protected $signature = 'maintenance:send-reminders {--company= : Only this company (default: every company)}';

    protected $description = 'Email the daily Maintenance Planner digest (Overdue / Due Soon items) to Workshop heads and Maintenance Reminders watchers. Normally triggered automatically by web traffic; each person is emailed at most once a day.';

    public function handle(MaintenanceReminderService $service): int
    {
        $sent = $service->sendDailyDigests($this->option('company') ? (int) $this->option('company') : null);
        $this->info("Sent {$sent} maintenance reminder digest(s).");

        return self::SUCCESS;
    }
}
