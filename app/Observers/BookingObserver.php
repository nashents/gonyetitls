<?php

namespace App\Observers;

use App\Models\Booking;
use App\Models\Breakdown;
use App\Services\Sage\SageSyncService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Job-card sync is driven by the booking's AUTHORIZATION:
 *   • approved → push/refresh the Sage job card (with whatever items are
 *     dispatched so far; later dispatches append idempotently).
 *   • rejected → reverse the job card (internal job cards only).
 * Both are guarded + idempotent (a missing/inactive integration no-ops; nothing
 * to reverse if not yet synced). Syncing never happens while a booking is still
 * pending — the service itself refuses any non-approved booking.
 */
class BookingObserver
{
    public function updated(Booking $booking): void
    {
        $this->syncIncidentReports($booking);

        if (! $booking->isDirty('authorization')) {
            return;
        }

        $ticket = $booking->ticket;
        if (! $ticket) {
            return;
        }

        if ($booking->authorization === 'approved') {
            try {
                app(SageSyncService::class)->syncJobCard($ticket);
            } catch (\Throwable $e) {
                Log::warning('Sage job-card sync on authorization failed: ' . $e->getMessage());
            }
            return;
        }

        if ($booking->authorization === 'rejected') {
            try {
                app(SageSyncService::class)->reverseJobCard($ticket);
            } catch (\Throwable $e) {
                Log::warning('Sage job-card reversal failed: ' . $e->getMessage());
            }
        }
    }

    /** A booking raised for an Incident/Defect Report books that report in. */
    public function created(Booking $booking): void
    {
        if ($booking->breakdown_id) {
            $this->bookReport($booking->breakdown_id, $booking);
        }
    }

    /** A deleted booking hands its report back to the workshop queue. */
    public function deleted(Booking $booking): void
    {
        if ($booking->breakdown_id) {
            $this->reopenReport($booking->breakdown_id);
        }
    }

    /**
     * Incident/Defect Reports (breakdowns) follow the booking raised for them
     * (bookings.breakdown_id): report changed on the booking moves the link,
     * closed booking (status 0) resolves it, re-opened booking puts it back to
     * booked, rejected booking unlinks it and puts it back to open.
     */
    protected function syncIncidentReports(Booking $booking): void
    {
        try {
            if ($booking->isDirty('authorization') && $booking->authorization === 'rejected') {
                if ($booking->breakdown_id) {
                    $this->reopenReport($booking->breakdown_id);
                    // unlink without re-firing observers, so the report can be booked again
                    DB::table('bookings')->where('id', $booking->id)->update(['breakdown_id' => null]);
                }
                return;
            }

            if ($booking->isDirty('breakdown_id')) {
                if ($old = $booking->getOriginal('breakdown_id')) {
                    $this->reopenReport($old, $booking->id);
                }
                if ($booking->breakdown_id) {
                    $this->bookReport($booking->breakdown_id, $booking);
                }
            }

            if ($booking->isDirty('status') && $booking->breakdown_id) {
                $report = Breakdown::find($booking->breakdown_id);
                if ($report && in_array($report->report_status, [Breakdown::BOOKED, Breakdown::RESOLVED], true)) {
                    if ((string) $booking->status === '0') {
                        $report->close(Breakdown::RESOLVED, 'Booking ' . $booking->booking_number . ' closed');
                    } else {
                        $report->report_status = Breakdown::BOOKED;
                        $report->closed_by_id = $report->closed_on = $report->closed_comment = null;
                        $report->save();
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Incident report sync for booking ' . $booking->id . ' failed: ' . $e->getMessage());
        }
    }

    protected function bookReport($reportId, Booking $booking): void
    {
        try {
            $report = Breakdown::find($reportId);
            if (! $report || $report->report_status !== Breakdown::OPEN) {
                return;
            }
            $report->report_status = Breakdown::BOOKED;
            $report->booked_at = now();
            $report->save();

            if ((string) $booking->status === '0') {
                $report->close(Breakdown::RESOLVED, 'Booking ' . $booking->booking_number . ' closed');
            }
        } catch (\Throwable $e) {
            Log::warning('Booking in report ' . $reportId . ' failed: ' . $e->getMessage());
        }
    }

    /** Back to open, unless another live booking still holds the report. */
    protected function reopenReport($reportId, $exceptBookingId = null): void
    {
        try {
            $report = Breakdown::find($reportId);
            if (! $report || ! in_array($report->report_status, [Breakdown::BOOKED, Breakdown::RESOLVED], true)) {
                return;
            }
            $stillBooked = Booking::where('breakdown_id', $reportId)
                ->when($exceptBookingId, fn ($q) => $q->where('id', '!=', $exceptBookingId))
                ->where(fn ($q) => $q->whereNull('authorization')->orWhere('authorization', '!=', 'rejected'))
                ->exists();
            if ($stillBooked) {
                return;
            }
            $report->report_status = Breakdown::OPEN;
            $report->booked_at = null;
            $report->closed_by_id = $report->closed_on = $report->closed_comment = null;
            $report->save();
        } catch (\Throwable $e) {
            Log::warning('Re-opening report ' . $reportId . ' failed: ' . $e->getMessage());
        }
    }
}
