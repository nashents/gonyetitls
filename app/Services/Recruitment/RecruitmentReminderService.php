<?php

namespace App\Services\Recruitment;

use App\Mail\RecruitmentReminderMail;
use App\Models\Company;
use App\Models\RecruitmentReminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Emails recruitment reminders (Applications > Reminders) on the days the user
 * picked before the due date, plus daily once overdue when ticked. Started by
 * the SendRecruitmentReminders middleware (hourly, no cron) through
 * `recruitment:send-reminders`. Each remind day is claimed under a row lock
 * before sending, so overlapping runs never email twice; a failed send
 * releases the claim for the next run. Mirrors FreightJobReminderService.
 */
class RecruitmentReminderService
{
    public function sendDue(?int $companyId = null): int
    {
        $sent = 0;
        $maxDays = max(array_keys(RecruitmentReminder::REMIND_OPTIONS));

        $ids = RecruitmentReminder::withoutCompanyScope()
            ->open()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereHas('candidate', fn ($q) => $q->withoutGlobalScopes()->whereNull('deleted_at'))
            ->whereDate('due_at', '<=', Carbon::today()->addDays($maxDays))
            ->pluck('id');

        foreach ($ids as $id) {
            try {
                $sent += $this->sendIfDue($id);
            } catch (\Throwable $e) {
                Log::warning("Recruitment reminder {$id} failed: " . $e->getMessage());
            }
        }

        return $sent;
    }

    private function sendIfDue(int $id): int
    {
        $claimed = DB::transaction(function () use ($id) {
            $reminder = RecruitmentReminder::withoutCompanyScope()->whereKey($id)->open()->lockForUpdate()->first();
            if (!$reminder) {
                return null;
            }

            $days = $reminder->dueRemindDays();
            $overdueNag = !$days
                && $reminder->daily_when_overdue
                && $reminder->daysLeft() < 0
                && !($reminder->last_overdue_sent_on && $reminder->last_overdue_sent_on->isToday());

            if (!$days && !$overdueNag) {
                return null;
            }

            $before = ['sent_days' => $reminder->sent_days, 'last_overdue_sent_on' => $reminder->last_overdue_sent_on, 'last_sent_at' => $reminder->last_sent_at];

            $reminder->sent_days = array_values(array_unique(array_merge(array_map('intval', (array) $reminder->sent_days), $days)));
            if ($overdueNag || $reminder->daysLeft() < 0) {
                $reminder->last_overdue_sent_on = Carbon::today();
            }
            $reminder->last_sent_at = now();
            $reminder->save();

            return [$reminder, $before];
        });

        if (!$claimed) {
            return 0;
        }

        [$reminder, $before] = $claimed;

        if (!$this->send($reminder)) {
            $reminder->forceFill($before)->save(); // retry on the next run
            return 0;
        }

        return 1;
    }

    /** Emails the creator and the picked staff. True when it went out. */
    public function send(RecruitmentReminder $reminder): bool
    {
        $reminder->loadMissing('candidate.application.job_posting.job_title', 'user');
        $company = Company::find($reminder->company_id) ?? $reminder->user?->employee?->company;
        if (!$company || !$reminder->candidate) {
            return false;
        }

        $emails = $reminder->staffUsers()
            ->pluck('email')
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->map(fn ($e) => strtolower($e))
            ->unique()
            ->values()
            ->all();

        if (!$emails) {
            return true; // nobody with an email: bell only, nothing to retry
        }

        try {
            Mail::to($emails)->send(new RecruitmentReminderMail($company, $reminder));
        } catch (\Throwable $e) {
            Log::warning("Recruitment reminder {$reminder->id} email failed: " . $e->getMessage());
            return false;
        }

        return true;
    }

    /** Open reminders for the bell: from their first remind day (or 3 days before) until done. */
    public function forUser(?User $user): Collection
    {
        if (!$user || !$user->employee) {
            return collect();
        }

        $maxDays = max(array_keys(RecruitmentReminder::REMIND_OPTIONS));

        return RecruitmentReminder::visibleTo($user)
            ->open()
            ->whereHas('candidate', fn ($q) => $q->whereNull('deleted_at'))
            ->whereDate('due_at', '<=', Carbon::today()->addDays($maxDays))
            ->with('candidate:id,first_name,last_name,application_id')
            ->orderBy('due_at')
            ->limit(50)
            ->get()
            ->filter(fn ($r) => $r->showFrom()->lte(Carbon::today()))
            ->values();
    }
}
