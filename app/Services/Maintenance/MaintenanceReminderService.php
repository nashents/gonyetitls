<?php

namespace App\Services\Maintenance;

use App\Mail\MaintenanceRemindersDigestMail;
use App\Models\Company;
use App\Models\DepartmentHead;
use App\Models\Employee;
use App\Models\InspectionSchedule;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Maintenance Planner reminders: every active maintenance schedule that is
 * Overdue or Due Soon, worked out live from the unit's readings (no stored
 * state), shown in the navbar bell and sent as a daily email digest.
 *
 * Who: Workshop department staff, Super Admins and "Maintenance Reminders"
 * notification watchers see the bell; the email goes to the Workshop
 * department heads and the watchers of the company. Each person gets at most
 * one email a day (maintenance_reminder_digests).
 *
 * Fleet units have no company_id yet, so the list itself is install-wide;
 * recipients are filtered to the company being run.
 */
class MaintenanceReminderService
{
    public const NOTIFICATION_CATEGORY = 'Maintenance Reminders';
    public const WORKSHOP_DEPARTMENT = 'Workshop';

    /** Overdue first, then Due Soon; each with what's left. */
    public function collect(): Collection
    {
        return InspectionSchedule::maintenance()->active()
            ->with(['maintenance_item', 'service_type', 'problem_category', 'horse', 'vehicle', 'trailer', 'asset.product'])
            ->get()
            ->map(function (InspectionSchedule $s) {
                $status = $s->dueStatus();
                if (!in_array($status, ['overdue', 'due_soon'], true) || !$s->equipment()) {
                    return null;
                }

                return [
                    'id' => $s->id,
                    'status' => $status,
                    'unit' => $s->equipmentLabel(),
                    'unit_type' => $s->equipmentType(),
                    'item' => $s->scheduleFor(),
                    'remaining' => $s->remainingText(),
                ];
            })
            ->filter()
            ->sortBy(fn ($r) => [$r['status'] === 'overdue' ? 0 : 1, $r['unit'], $r['item']])
            ->values();
    }

    public const CACHE_KEY = 'maintenance-reminders:list';

    /** Cached for 5 minutes (the bell renders on every page); cleared when a schedule is marked done. */
    public function collectCached(): Collection
    {
        return cache()->remember(self::CACHE_KEY, now()->addMinutes(5), fn () => $this->collect());
    }

    public static function forgetCache(): void
    {
        cache()->forget(self::CACHE_KEY);
    }

    public function canSee(User $user): bool
    {
        if ($user->roles()->where('name', 'Super Admin')->exists()) {
            return true;
        }
        if ($user->employee && $user->employee->departments()->where('departments.name', self::WORKSHOP_DEPARTMENT)->exists()) {
            return true;
        }

        return Notification::where('category', self::NOTIFICATION_CATEGORY)->where('status', 1)
            ->where(fn ($q) => $q->where('user_id', $user->id)
                ->orWhereHas('employee', fn ($e) => $e->where('user_id', $user->id)))
            ->exists();
    }

    /** Navbar bell rows for this user (empty when not their concern). */
    public function forUser(User $user): Collection
    {
        if (!$this->canSee($user)) {
            return collect();
        }

        return $this->collectCached();
    }

    /** Emails each recipient one digest per day; safe to call hourly. */
    public function sendDailyDigests(?int $companyId = null): int
    {
        if (!$companyId) {
            return Company::pluck('id')->sum(fn ($id) => $this->sendDailyDigests((int) $id));
        }

        $company = Company::find($companyId);
        if (!$company?->noreply) {
            return 0;
        }

        $reminders = $this->collect();
        if ($reminders->isEmpty()) {
            return 0;
        }

        $sent = 0;
        $today = Carbon::today()->toDateString();
        foreach ($this->recipientEmails($companyId) as $email) {
            try {
                DB::table('maintenance_reminder_digests')->insert([
                    'email' => $email,
                    'sent_on' => $today,
                    'item_count' => $reminders->count(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (QueryException $e) {
                continue; // already sent today
            }

            try {
                Mail::to($email)->send(new MaintenanceRemindersDigestMail($company, $reminders->all()));
                $sent++;
            } catch (\Throwable $e) {
                // Release the claim so the next hourly run retries this recipient.
                DB::table('maintenance_reminder_digests')->where('email', $email)->where('sent_on', $today)->delete();
                Log::warning("Maintenance reminders digest to {$email} failed: " . $e->getMessage());
            }
        }

        return $sent;
    }

    /** Workshop department heads + "Maintenance Reminders" watchers of this company. */
    public function recipientEmails(int $companyId): array
    {
        $emails = [];

        DepartmentHead::whereHas('department', fn ($d) => $d->where('name', self::WORKSHOP_DEPARTMENT))
            ->get()
            ->each(function ($head) use ($companyId, &$emails) {
                $employee = Employee::with('user')->find($head->employee_id);
                if ($employee && (int) $employee->company_id === $companyId) {
                    $email = $employee->email ?: $employee->user?->email;
                    if ($email) {
                        $emails[] = strtolower($email);
                    }
                }
            });

        Notification::where('category', self::NOTIFICATION_CATEGORY)->where('status', 1)
            ->with(['employee', 'user.employee'])->get()
            ->filter(fn ($w) => (int) ($w->employee?->company_id ?? $w->user?->employee?->company_id) === $companyId)
            ->each(function ($w) use (&$emails) {
                $email = $w->email ?? $w->employee?->email ?? $w->user?->email;
                if ($email) {
                    $emails[] = strtolower($email);
                }
            });

        return array_values(array_unique($emails));
    }
}
