<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A custom reminder on a recruitment candidate (contract, follow-up, checks
 * progress...). Emailed by RecruitmentReminderService on the chosen days
 * before the due date (and daily once overdue when ticked), shown in the bell.
 */
class RecruitmentReminder extends Model
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy (docs/multi-tenancy-plan.md)

    use SoftDeletes;

    /** Type => default title (":name" = candidate's name). */
    public const TYPES = [
        'Contract' => 'Contract for :name',
        'Follow-up' => 'Follow up with :name',
        'Checks Progress' => 'Check progress on checks for :name',
        'Interview' => 'Interview with :name',
        'Custom' => '',
    ];

    /** Days-before choices offered on the form => label. */
    public const REMIND_OPTIONS = [
        30 => '30 days before',
        14 => '14 days before',
        7 => '7 days before',
        3 => '3 days before',
        1 => '1 day before',
        0 => 'On the due date',
    ];

    public const DEFAULT_REMIND_DAYS = [1, 0];

    protected $fillable = [
        'company_id', 'candidate_id', 'user_id', 'type', 'title', 'due_at', 'remind_days', 'sent_days',
        'staff_user_ids', 'daily_when_overdue', 'last_overdue_sent_on', 'last_sent_at', 'notes', 'status',
        'completed_at', 'completed_by',
    ];

    protected $casts = [
        'due_at' => 'date',
        'completed_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'last_overdue_sent_on' => 'date',
        'remind_days' => 'array',
        'sent_days' => 'array',
        'staff_user_ids' => 'array',
        'daily_when_overdue' => 'boolean',
    ];

    public function candidate()
    {
        return $this->belongsTo(RecruitmentCandidate::class, 'candidate_id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function completer()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /** HR department and Super Admins see every reminder of their company; others only ones they set or are on. */
    public static function seesAll(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        if ($user->roles->contains('name', 'Super Admin')) {
            return true;
        }

        return (bool) $user->employee?->departments->contains('name', 'Human Resources');
    }

    public function scopeVisibleTo($query, ?User $user)
    {
        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('recruitment_reminders.company_id', $user->employee?->company_id ?? $user->company?->id);

        if (self::seesAll($user)) {
            return $query;
        }

        return $query->involving((int) $user->id);
    }

    public function scopeInvolving($query, int $userId)
    {
        return $query->where(fn ($q) => $q->where('user_id', $userId)->orWhereJsonContains('staff_user_ids', $userId));
    }

    /** Keys: search, status (open|overdue|today|week|done|all), type, mine (user id). */
    public function scopeListFilter($query, array $filters)
    {
        $today = Carbon::today();

        $query->whereHas('candidate', fn ($c) => $c->whereNull('deleted_at'));

        switch ($filters['status'] ?? 'open') {
            case 'overdue':
                $query->open()->where('due_at', '<', $today);
                break;
            case 'today':
                $query->open()->whereDate('due_at', $today);
                break;
            case 'week':
                $query->open()->whereBetween('due_at', [$today, $today->copy()->addDays(7)]);
                break;
            case 'done':
                $query->where('status', 'done');
                break;
            case 'all':
                break;
            default:
                $query->open();
        }

        if (filled($filters['type'] ?? null)) {
            $query->where('type', $filters['type']);
        }

        if (filled($filters['search'] ?? null)) {
            $search = trim($filters['search']);
            $query->where(fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('notes', 'like', "%{$search}%")
                ->orWhereHas('candidate', fn ($c) => $c->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhereHas('application', fn ($a) => $a->where('application_number', 'like', "%{$search}%"))));
        }

        if (!empty($filters['mine'])) {
            $query->involving((int) $filters['mine']);
        }

        return $query->orderByRaw("status = 'done'")->orderBy('due_at')->orderBy('id');
    }

    public function isDone(): bool
    {
        return $this->status === 'done';
    }

    /** Days until due (negative = overdue). */
    public function daysLeft(): int
    {
        return Carbon::today()->diffInDays($this->due_at->copy()->startOfDay(), false);
    }

    /** Remind days whose send date has arrived and that haven't been emailed yet. */
    public function dueRemindDays(): array
    {
        $today = Carbon::today();
        $sent = array_map('intval', (array) $this->sent_days);

        return collect((array) $this->remind_days)
            ->map(fn ($d) => (int) $d)
            ->reject(fn ($d) => in_array($d, $sent, true))
            ->filter(fn ($d) => $this->due_at->copy()->startOfDay()->subDays($d)->lte($today))
            ->values()
            ->all();
    }

    /** Date the reminder starts showing in the bell: first remind day, or 3 days before. */
    public function showFrom(): Carbon
    {
        $max = collect((array) $this->remind_days)->map(fn ($d) => (int) $d)->max();

        return $this->due_at->copy()->startOfDay()->subDays($max ?? 3);
    }

    public function remindLabel(): string
    {
        $days = collect((array) $this->remind_days)->map(fn ($d) => (int) $d)->sortDesc()->values();
        if ($days->isEmpty()) {
            return $this->daily_when_overdue ? 'Daily once overdue' : 'Bell only';
        }

        return $days->map(fn ($d) => $d === 0 ? 'on the day' : "{$d}d before")->implode(', ')
            . ($this->daily_when_overdue ? ', daily when overdue' : '');
    }

    /** Staff to email (creator always included), limited to the reminder's company. */
    public function staffUsers()
    {
        $ids = collect((array) $this->staff_user_ids)->push($this->user_id)->filter()->map(fn ($id) => (int) $id)->unique()->values();

        return User::whereIn('id', $ids)
            ->when($this->company_id, fn ($q) => $q->whereHas('employee', fn ($e) => $e->where('company_id', $this->company_id)))
            ->get();
    }

    public function candidateName(): string
    {
        return trim(($this->candidate?->first_name ?? '') . ' ' . ($this->candidate?->last_name ?? ''));
    }
}
