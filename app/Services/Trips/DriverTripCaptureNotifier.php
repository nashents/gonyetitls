<?php

namespace App\Services\Trips;

use App\Mail\DriverTripCapturedMail;
use App\Models\Company;
use App\Models\Department;
use App\Models\DepartmentHead;
use App\Models\DriverTripCapture;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Emails the capture reviewers when a driver captures a trip. Reviewers are
 * the same people who see Trips > Driver Captures: Admin / Super Admin role,
 * is_admin, and the Transport & Logistics department head, in the capture's
 * company. A failed email never blocks the capture.
 *
 * Speed: each SMTP send takes seconds, so all reviewers get ONE message
 * (first in To, the rest in Bcc) instead of one send each, and the caller
 * runs this after the response (queueAfterResponse) so the driver never waits.
 */
class DriverTripCaptureNotifier
{
    /** Send once the driver's request has been answered. */
    public static function queueAfterResponse(int $captureId): void
    {
        dispatch(function () use ($captureId) {
            $capture = DriverTripCapture::withoutGlobalScopes()->find($captureId);
            if ($capture) {
                app(self::class)->notify($capture);
            }
        })->afterResponse();
    }

    public function notify(DriverTripCapture $capture): int
    {
        $company = Company::find($capture->company_id)
            ?? optional(optional($capture->user)->employee)->company;

        $recipients = $this->recipients($capture);
        if ($recipients->isEmpty()) {
            return 0;
        }

        try {
            Mail::to($recipients->first())
                ->bcc($recipients->slice(1)->values()->all())
                ->send(new DriverTripCapturedMail($company, $capture));
            return $recipients->count();
        } catch (\Throwable $e) {
            // One bad address can make the server refuse the whole message:
            // fall back to one send each so the others still hear about it.
            Log::warning("Driver trip capture {$capture->reference}: combined email failed, sending one by one: " . $e->getMessage());
        }

        $sent = 0;
        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(new DriverTripCapturedMail($company, $capture));
                $sent++;
            } catch (\Throwable $e) {
                Log::warning("Driver trip capture {$capture->reference}: email to {$email} failed: " . $e->getMessage());
            }
        }

        return $sent;
    }

    /** @return Collection<int, string> unique lowercase emails */
    public function recipients(DriverTripCapture $capture): Collection
    {
        $companyId = $capture->company_id;

        $tlDeptId = Department::where('name', 'Transport & Logistics')->value('id');
        $tlHeadEmployeeIds = $tlDeptId
            ? DepartmentHead::where('department_id', $tlDeptId)->pluck('employee_id')->filter()->all()
            : [];

        $users = User::query()
            ->with(['employee:id,user_id,company_id,email', 'company:id,user_id'])
            ->where(function ($q) use ($tlHeadEmployeeIds) {
                $q->where('is_admin', true)
                    ->orWhereHas('roles', fn ($r) => $r->whereIn('name', ['Admin', 'Super Admin']));
                if ($tlHeadEmployeeIds) {
                    $q->orWhereHas('employee', fn ($e) => $e->whereIn('id', $tlHeadEmployeeIds));
                }
            })
            ->get();

        return $users
            // Never the driver who captured it; stay inside the capture's company when known.
            ->reject(fn ($u) => (int) $u->id === (int) $capture->user_id)
            // A user's company: their employee's, else the company they own.
            // Users with no company are left out (they could belong to anyone).
            ->filter(function ($u) use ($companyId) {
                if (! $companyId) {
                    return true;
                }
                $userCompany = $u->employee->company_id ?? optional($u->company)->id;
                return $userCompany && (int) $userCompany === (int) $companyId;
            })
            ->filter(fn ($u) => ! (\App\Support\DriverRestrictions::isRestrictedDriver($u)))
            ->map(fn ($u) => strtolower(trim((string) ($u->email ?: ($u->employee->email ?? '')))))
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values();
    }
}
