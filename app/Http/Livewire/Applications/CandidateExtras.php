<?php

namespace App\Http\Livewire\Applications;

use App\Models\Employee;
use App\Models\RecruitmentCandidate;
use App\Models\RecruitmentReminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Reminders pop-up for a recruitment candidate, opened from the Applications
 * list, the application's View page and Recruitment > Reminders (rendered once
 * per page, not per row). Attachments use the shared Documents module. Emits
 * recruitmentExtrasChanged so the list refreshes its counts.
 */
class CandidateExtras extends Component
{
    protected $listeners = [
        'openCandidateReminders' => 'openReminders',
    ];

    public $candidate_id;
    public $candidate_name;

    // Reminder form
    public $reminder_id;
    public $reminder_type = 'Follow-up';
    public $reminder_title;
    public $reminder_due_at;
    public $reminder_days = [];
    public $reminder_daily_when_overdue = false;
    public $reminder_staff_ids = [];
    public $reminder_notes;
    public $showReminderForm = false;

    /* ----------------------------- shared ----------------------------- */

    private function candidate(): ?RecruitmentCandidate
    {
        return $this->candidate_id ? RecruitmentCandidate::find($this->candidate_id) : null;
    }

    private function setCandidate($id): bool
    {
        $candidate = RecruitmentCandidate::find($id);
        if (!$candidate) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Candidate not found.')]);
            return false;
        }
        $this->candidate_id = $candidate->id;
        $this->candidate_name = $candidate->full_name;
        $this->resetErrorBag();
        return true;
    }

    private function changed(string $message): void
    {
        $this->emit('recruitmentExtrasChanged');
        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => $message]);
    }

    private function canManage($record): bool
    {
        $user = Auth::user();
        return $record && ((int) $record->user_id === (int) $user->id || RecruitmentReminder::seesAll($user));
    }

    /* ---------------------------- reminders --------------------------- */

    public function openReminders($id)
    {
        if (!$this->setCandidate($id)) {
            return;
        }
        $this->resetReminderForm();
        $this->showReminderForm = false;
        $this->dispatchBrowserEvent('show-candidateRemindersModal');
    }

    private function resetReminderForm(): void
    {
        $this->reminder_id = null;
        $this->reminder_type = 'Follow-up';
        $this->reminder_title = $this->defaultTitle('Follow-up');
        $this->reminder_due_at = Carbon::today()->addDays(3)->toDateString();
        $this->reminder_days = array_map('strval', RecruitmentReminder::DEFAULT_REMIND_DAYS);
        $this->reminder_daily_when_overdue = false;
        $this->reminder_staff_ids = [];
        $this->reminder_notes = null;
        $this->resetErrorBag();
    }

    private function defaultTitle(string $type): string
    {
        return str_replace(':name', (string) $this->candidate_name, RecruitmentReminder::TYPES[$type] ?? '');
    }

    public function newReminder()
    {
        $this->resetReminderForm();
        $this->showReminderForm = true;
    }

    public function cancelReminder()
    {
        $this->resetReminderForm();
        $this->showReminderForm = false;
    }

    // Changing the type swaps the title when it was still the default one, and
    // for Contract pre-fills the due date from the employee's contract end date.
    public function updatingReminderType($value)
    {
        $previousDefault = $this->defaultTitle((string) $this->reminder_type);
        if (blank($this->reminder_title) || $this->reminder_title === $previousDefault) {
            $this->reminder_title = $this->defaultTitle((string) $value);
        }

        if ($value === 'Contract' && !$this->reminder_id) {
            $endDate = optional(optional($this->candidate())->employee)->end_date;
            if ($endDate) {
                $this->reminder_title = 'Contract ends for ' . $this->candidate_name;
                $this->reminder_due_at = Carbon::parse($endDate)->toDateString();
                $this->reminder_days = ['30', '7', '1'];
            }
        }
    }

    public function editReminder($id)
    {
        $reminder = RecruitmentReminder::where('candidate_id', $this->candidate_id)->find($id);
        if (!$this->canManage($reminder)) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Only the person who set it or HR can edit this reminder.')]);
            return;
        }

        $this->reminder_id = $reminder->id;
        $this->reminder_type = $reminder->type;
        $this->reminder_title = $reminder->title;
        $this->reminder_due_at = $reminder->due_at->toDateString();
        $this->reminder_days = array_map('strval', (array) $reminder->remind_days);
        $this->reminder_daily_when_overdue = (bool) $reminder->daily_when_overdue;
        $this->reminder_staff_ids = array_map('strval', (array) $reminder->staff_user_ids);
        $this->reminder_notes = $reminder->notes;
        $this->resetErrorBag();
        $this->showReminderForm = true;
    }

    public function saveReminder()
    {
        $this->validate([
            'reminder_type' => 'required|in:' . implode(',', array_keys(RecruitmentReminder::TYPES)),
            'reminder_title' => 'required|string|max:255',
            'reminder_due_at' => 'required|date',
            'reminder_days' => 'array',
            'reminder_days.*' => 'in:' . implode(',', array_keys(RecruitmentReminder::REMIND_OPTIONS)),
            'reminder_staff_ids' => 'array',
            'reminder_notes' => 'nullable|string',
        ], [
            'reminder_title.required' => 'Enter what the reminder is for.',
            'reminder_due_at.required' => 'Pick the due date.',
        ]);

        $candidate = $this->candidate();
        if (!$candidate) {
            return;
        }

        $reminder = $this->reminder_id
            ? RecruitmentReminder::where('candidate_id', $candidate->id)->find($this->reminder_id)
            : new RecruitmentReminder(['candidate_id' => $candidate->id, 'company_id' => $candidate->company_id, 'user_id' => Auth::id(), 'status' => 'open']);

        if ($this->reminder_id && !$this->canManage($reminder)) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Only the person who set it or HR can edit this reminder.')]);
            return;
        }

        $days = collect($this->reminder_days)->map(fn ($d) => (int) $d)->unique()->sortDesc()->values()->all();
        $staff = collect($this->reminder_staff_ids)->map(fn ($id) => (int) $id)->filter()->unique()
            ->intersect($this->staffOptions()->pluck('id'))->values()->all();

        // A new due date or schedule starts the emails afresh.
        $scheduleChanged = !$reminder->exists
            || $reminder->due_at?->toDateString() !== Carbon::parse($this->reminder_due_at)->toDateString()
            || collect((array) $reminder->remind_days)->map(fn ($d) => (int) $d)->sort()->values()->all() !== collect($days)->sort()->values()->all();

        $reminder->type = $this->reminder_type;
        $reminder->title = $this->reminder_title;
        $reminder->due_at = Carbon::parse($this->reminder_due_at)->toDateString();
        $reminder->remind_days = $days;
        $reminder->daily_when_overdue = (bool) $this->reminder_daily_when_overdue;
        $reminder->staff_user_ids = $staff;
        $reminder->notes = $this->reminder_notes ?: null;
        if ($scheduleChanged) {
            $reminder->sent_days = [];
            $reminder->last_overdue_sent_on = null;
        }
        $reminder->save();

        $wasNew = !$this->reminder_id;
        $this->resetReminderForm();
        $this->showReminderForm = false;
        $this->changed($wasNew ? 'Reminder set.' : 'Reminder updated.');
    }

    public function toggleReminderDone($id)
    {
        $reminder = RecruitmentReminder::where('candidate_id', $this->candidate_id)->find($id);
        if (!$reminder) {
            return;
        }
        $user = Auth::user();
        $involved = (int) $reminder->user_id === (int) $user->id || in_array((int) $user->id, array_map('intval', (array) $reminder->staff_user_ids), true);
        if (!$involved && !RecruitmentReminder::seesAll($user)) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('You are not on this reminder.')]);
            return;
        }

        if ($reminder->isDone()) {
            $reminder->status = 'open';
            $reminder->completed_at = null;
            $reminder->completed_by = null;
        } else {
            $reminder->status = 'done';
            $reminder->completed_at = now();
            $reminder->completed_by = $user->id;
        }
        $reminder->save();

        $this->changed($reminder->isDone() ? 'Reminder marked done.' : 'Reminder reopened.');
    }

    public function deleteReminder($id)
    {
        $reminder = RecruitmentReminder::where('candidate_id', $this->candidate_id)->find($id);
        if (!$this->canManage($reminder)) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => \App\Support\Localization::msg('Only the person who set it or HR can delete this reminder.')]);
            return;
        }
        $reminder->delete();
        if ((int) $this->reminder_id === (int) $id) {
            $this->cancelReminder();
        }
        $this->changed('Reminder deleted.');
    }

    /** Active, non-driver staff with a login in the user's company. */
    private function staffOptions()
    {
        $companyId = Auth::user()?->employee?->company_id ?? Auth::user()?->company?->id;

        return User::query()
            ->whereHas('employee', fn ($e) => $e->where('company_id', $companyId)->activeStaff()->ofStaffType('admin'))
            ->orderBy('name')->orderBy('surname')
            ->get(['id', 'name', 'surname', 'email']);
    }

    public function render()
    {
        $reminders = collect();
        if ($this->candidate_id) {
            $reminders = RecruitmentReminder::where('candidate_id', $this->candidate_id)->with('user:id,name,surname')
                ->orderByRaw("status = 'done'")->orderBy('due_at')->get();
        }

        return view('livewire.applications.candidate-extras', [
            'reminders' => $reminders,
            'staffOptions' => $staffOptions = ($this->candidate_id ? $this->staffOptions() : collect()),
            'staffById' => $staffOptions->keyBy('id'),
            'types' => array_keys(RecruitmentReminder::TYPES),
            'remindOptions' => RecruitmentReminder::REMIND_OPTIONS,
        ]);
    }
}
