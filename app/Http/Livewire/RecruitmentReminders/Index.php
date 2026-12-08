<?php

namespace App\Http\Livewire\RecruitmentReminders;

use App\Models\RecruitmentReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

/** Recruitment > Reminders: every recruitment reminder the user can see, with quick filters. */
class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['recruitmentExtrasChanged' => '$refresh'];

    public $search = '';
    public $status = 'open';
    public $type = '';
    public $mine = false;

    public function updating($name)
    {
        if (in_array($name, ['search', 'status', 'type', 'mine'])) {
            $this->resetPage();
        }
    }

    public function setStatus($status)
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function toggleDone($id)
    {
        $user = Auth::user();
        $reminder = RecruitmentReminder::visibleTo($user)->find($id);
        if (!$reminder) {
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

        $this->dispatchBrowserEvent('alert', ['type' => 'success', 'message' => $reminder->isDone() ? 'Reminder marked done.' : 'Reminder reopened.']);
    }

    public function render()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $base = fn () => RecruitmentReminder::visibleTo($user)->whereHas('candidate', fn ($c) => $c->whereNull('deleted_at'));

        $tiles = [
            'overdue' => $base()->open()->where('due_at', '<', $today)->count(),
            'today' => $base()->open()->whereDate('due_at', $today)->count(),
            'week' => $base()->open()->whereBetween('due_at', [$today, $today->copy()->addDays(7)])->count(),
            'open' => $base()->open()->count(),
        ];

        $reminders = RecruitmentReminder::visibleTo($user)
            ->listFilter([
                'search' => $this->search,
                'status' => $this->status,
                'type' => $this->type,
                'mine' => $this->mine ? $user->id : null,
            ])
            ->with(['candidate.application.job_posting.job_title', 'user:id,name,surname'])
            ->paginate(20);

        return view('livewire.recruitment-reminders.index', [
            'reminders' => $reminders,
            'tiles' => $tiles,
            'types' => array_keys(RecruitmentReminder::TYPES),
        ]);
    }
}
