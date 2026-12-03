<?php

namespace App\Services\Maintenance;

use App\Models\Asset;
use App\Models\InspectionSchedule;
use App\Models\MaintenanceCompletion;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Marks Maintenance Planner schedules done - from a closed job card or the
 * planner's own Mark Done - and logs each completion (maintenance_completions).
 *
 * Job card link: a ticket shares its unit (horse/vehicle/trailer/asset) with
 * the unit's schedules. The close window lists them to tick; items whose
 * tracked item is covered by the job card's job type (service_type) are
 * pre-ticked, and are the only ones a bulk close marks.
 */
class MaintenanceCompletionService
{
    /** The job card unit's active maintenance schedules, Overdue/Due Soon first. */
    public function schedulesForTicket(Ticket $ticket): Collection
    {
        $column = $this->unitColumn($ticket);
        if (!$column) {
            return collect();
        }

        return InspectionSchedule::maintenance()->active()
            ->with(['maintenance_item.service_types:id', 'horse', 'vehicle', 'trailer', 'asset'])
            ->where($column, $ticket->{$column})
            ->get()
            ->sortBy(fn ($s) => [
                ['overdue' => 0, 'due_soon' => 1, 'no_reading' => 2, 'ok' => 3][$s->dueStatus()] ?? 9,
                $s->scheduleFor(),
            ])
            ->values();
    }

    /** Schedule ids covered by the job card's job type - pre-ticked / used by bulk close. */
    public function matchingIds(Ticket $ticket, ?Collection $schedules = null): array
    {
        if (!$ticket->service_type_id) {
            return [];
        }

        return ($schedules ?? $this->schedulesForTicket($ticket))
            ->filter(fn ($s) => $s->maintenance_item
                && $s->maintenance_item->service_types->contains('id', (int) $ticket->service_type_id))
            ->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
    }

    /**
     * Mark the given schedules done for a closed job card. Reading: the job
     * card's hours / odometer when captured (and not lower than what is on
     * record), else the unit's current meter. Date: the close date.
     *
     * @return int schedules marked done
     */
    public function completeFromTicket(Ticket $ticket, array $scheduleIds): int
    {
        $scheduleIds = array_values(array_unique(array_map('intval', array_filter($scheduleIds))));
        if (!$scheduleIds) {
            return 0;
        }

        // Only this unit's schedules, whatever ids were posted.
        $allowed = $this->schedulesForTicket($ticket)->whereIn('id', $scheduleIds);
        $date = Carbon::parse($ticket->closed_on ?: now())->toDateString();
        $count = 0;

        DB::transaction(function () use ($allowed, $ticket, $date, &$count) {
            foreach ($allowed as $schedule) {
                $equipment = $schedule->equipment();
                $hours = $this->reading($ticket->hours) ?? InspectionSchedule::currentReading($equipment, 'hours');
                $km = $this->reading($ticket->odometer) ?? InspectionSchedule::currentReading($equipment, 'km');

                $this->markDone($schedule, $date, $hours, $km,
                    "Job card {$ticket->ticket_number}", $ticket->id, 'job_card');
                $count++;
            }
        });

        return $count;
    }

    /** Close the loop on one schedule (shared with the planner's Mark Done). */
    public function markDone(InspectionSchedule $schedule, string $date, $hours, $km, ?string $notes = null, ?int $ticketId = null, string $source = 'manual'): void
    {
        $dims = $schedule->dimensions();

        $schedule->last_inspection_date = $date;
        if (in_array('hours', $dims) && is_numeric($hours)) {
            $schedule->last_inspection_hours = $hours;
        }
        if (in_array('km', $dims) && is_numeric($km)) {
            $schedule->last_inspection_km = (int) round((float) $km);
        }
        if (filled($notes)) {
            $schedule->notes = trim(($schedule->notes ? $schedule->notes . "\n" : '')
                . Carbon::parse($date)->format('d/m/Y') . ': ' . $notes);
        }
        $schedule->recalculateNextDue();
        $schedule->save();

        MaintenanceCompletion::create([
            'inspection_schedule_id' => $schedule->id,
            'ticket_id' => $ticketId,
            'source' => $source,
            'done_date' => $date,
            'reading_hours' => is_numeric($hours) ? $hours : null,
            'reading_km' => is_numeric($km) ? (int) round((float) $km) : null,
            'notes' => $notes,
            'user_id' => Auth::id(),
        ]);

        $this->raiseReadings($schedule->equipment(), $hours, $km);

        MaintenanceReminderService::forgetCache(); // the bell should drop it now
    }

    /** A higher reading than the unit's meter moves the meter up (increase-only, like the tracker sync). */
    public function raiseReadings($equipment, $hours, $km): void
    {
        if (!$equipment || $equipment instanceof Asset) {
            return;
        }

        $changes = [];
        if (is_numeric($hours) && (float) $hours > (InspectionSchedule::currentReading($equipment, 'hours') ?? 0)) {
            $changes['hours'] = (string) (float) $hours;
        }
        if (is_numeric($km) && (float) $km > (InspectionSchedule::currentReading($equipment, 'km') ?? 0)) {
            $changes['mileage'] = (string) (int) round((float) $km);
        }
        if ($changes) {
            $equipment->forceFill($changes)->save();
        }
    }

    protected function unitColumn(Ticket $ticket): ?string
    {
        foreach (['horse_id', 'vehicle_id', 'trailer_id', 'asset_id'] as $column) {
            if ($ticket->{$column}) {
                return $column;
            }
        }

        return null;
    }

    protected function reading($value): ?float
    {
        $value = is_string($value) ? str_replace([',', ' '], '', $value) : $value;

        return is_numeric($value) && (float) $value > 0 ? (float) $value : null;
    }
}
