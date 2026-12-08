<?php

namespace App\Models;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class RecruitmentCandidate extends Model implements Auditable
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy (docs/multi-tenancy-plan.md)

    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'company_id',
        'created_by',
        'employee_id',
        'department_id',
        'position_id',
        'applied_at',
        'first_name',
        'last_name',
        'dob',
        'age',
        'national_id',
        'drivers_license_number',
        'phone',
        'email',
        'years_experience',
        'source',
        'status',
        'screening_impression',
        'next_step',
        'notes',
        'screening_score',
        'road_test_score',
        'overall_score',
    ];

    protected $casts = [
        'applied_at' => 'date',
        'dob'        => 'date',
        'age'        => 'integer',
        'years_experience' => 'integer',
        'screening_score'  => 'integer',
        'road_test_score'  => 'integer',
        'overall_score'    => 'integer',
    ];

    // --- Relations ---

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function job_posting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function qualifications()
    {
        return $this->hasMany(RecruitmentQualification::class, 'candidate_id');
    }
    public function checks()
    {
        return $this->hasMany(RecruitmentCheck::class, 'candidate_id');
    }

    public function scores()
    {
        return $this->hasMany(RecruitmentScore::class, 'candidate_id');
    }

    public function decisions()
    {
        return $this->hasMany(RecruitmentDecision::class, 'candidate_id')->latest('decided_at');
    }

    public function reminders()
    {
        return $this->hasMany(RecruitmentReminder::class, 'candidate_id');
    }

    /** The overall management decision: one per candidate (latest row wins). */
    public function latestDecision(): ?RecruitmentDecision
    {
        return $this->relationLoaded('decisions')
            ? $this->decisions->sortByDesc('id')->first()
            : $this->decisions()->reorder()->orderByDesc('id')->first();
    }

    /** Plain average of the interview scores that have a % entered, or null if none. */
    public function averageInterviewScore(): ?float
    {
        $values = $this->scores
            ->pluck('score_percent')
            ->filter(fn ($v) => $v !== null && $v !== '')
            ->map(fn ($v) => (float) $v);

        return $values->isEmpty() ? null : round($values->avg(), 2);
    }

    /** Average a candidate needs before the Management Decision unlocks (HR Config). */
    public function interviewPassScore(): float
    {
        $company = $this->company ?? \Illuminate\Support\Facades\Auth::user()?->employee?->company;
        $score = $company?->recruitment_pass_score;
        return $score === null ? 75.0 : (float) $score;
    }

    public function passesInterviews(): bool
    {
        $avg = $this->averageInterviewScore();
        return $avg !== null && $avg >= $this->interviewPassScore();
    }

    // handy accessor
    public function getFullNameAttribute(): string
    {
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
    }
}
