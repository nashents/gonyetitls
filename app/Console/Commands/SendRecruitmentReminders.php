<?php

namespace App\Console\Commands;

use App\Services\Recruitment\RecruitmentReminderService;
use Illuminate\Console\Command;

class SendRecruitmentReminders extends Command
{
    protected $signature = 'recruitment:send-reminders {--company= : Only this company (default: every company)}';

    protected $description = 'Email due recruitment reminders (Applications > Reminders). Normally triggered automatically by web traffic; each remind day is emailed once.';

    public function handle(RecruitmentReminderService $service): int
    {
        $sent = $service->sendDue($this->option('company') ? (int) $this->option('company') : null);
        $this->info("Sent {$sent} recruitment reminder email(s).");

        return self::SUCCESS;
    }
}
