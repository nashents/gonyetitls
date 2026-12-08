<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Contracts\Auditable;

/**
 * Incident/Defect Report (table `breakdowns`, kept for history). One module
 * for everyone (2026-12-08): drivers report from their own page
 * (driver.breakdowns), trip staff from the trip's Incidents tab, fleet
 * managers from Fleet Management > Incident/Defect Reports (breakdowns.index).
 *
 * Workflow (report_status): open -> booked (workshop booking raised,
 * bookings.breakdown_id) -> resolved (booking closed, or closed without a
 * booking), or cancelled. BookingObserver keeps it in step with the booking.
 * The legacy `status` (1 open / 0 closed) follows report_status on save.
 */
class Breakdown extends Model implements Auditable
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy
    use \OwenIt\Auditing\Auditable;
    use HasFactory, SoftDeletes;

    public const CATEGORIES = ['Breakdown', 'Defect', 'Accident', 'Other Incident'];

    public const OPEN = 'open';
    public const BOOKED = 'booked';
    public const RESOLVED = 'resolved';
    public const CANCELLED = 'cancelled';

    public const STATUSES = [
        self::OPEN => 'Open',
        self::BOOKED => 'Booked In',
        self::RESOLVED => 'Resolved',
        self::CANCELLED => 'Cancelled',
    ];

    protected $casts = [
        'booked_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::saving(function (Breakdown $report) {
            $report->report_status = $report->report_status ?: self::OPEN;
            // Legacy open/closed flag used by older screens and reports
            $report->status = in_array($report->report_status, [self::RESOLVED, self::CANCELLED], true) ? 0 : 1;

            if (! $report->unit_type) {
                $report->unit_type = $report->horse_id ? 'Horse' : ($report->vehicle_id ? 'Vehicle' : ($report->trailer_id ? 'Trailer' : null));
            }
        });
    }

    public function trip(){
        return $this->belongsTo('App\Models\Trip');
    }
    public function breakdown_assignment(){
        return $this->hasOne('App\Models\BreakdownAssignment');
    }
    public function transporter(){
        return $this->belongsTo('App\Models\Transporter');
    }
    public function driver(){
        return $this->belongsTo('App\Models\Driver');
    }
    public function booking(){
        return $this->hasOne('App\Models\Booking');
    }
    public function horse(){
        return $this->belongsTo('App\Models\Horse');
    }
    public function trailer(){
        return $this->belongsTo('App\Models\Trailer');
    }
    public function vehicle(){
        return $this->belongsTo('App\Models\Vehicle');
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
    public function closed_by(){
        return $this->belongsTo('App\Models\User', 'closed_by_id');
    }
    public function trailers(){
        return $this->belongsToMany('App\Models\Trailer');
    }
    public function problem_category(){
        return $this->belongsTo('App\Models\ProblemCategory');
    }
    /** Photos / files attached to the report (Documents, category 'breakdown'). */
    public function attachments(){
        return $this->hasMany('App\Models\Document')->where('category', 'breakdown')->orderBy('id');
    }

    public function scopeOpen($query)
    {
        return $query->where('report_status', self::OPEN);
    }

    /** Open or booked in: still needs attention. */
    public function scopeOutstanding($query)
    {
        return $query->whereIn('report_status', [self::OPEN, self::BOOKED]);
    }

    /**
     * Incident/Defect Reports list filters, shared by the screen and the Excel.
     * $status: 'active' (open + booked), 'all', or one of STATUSES.
     */
    public function scopeListFilter($query, $status = 'active', $category = null, $unitType = null, $search = null)
    {
        return $query
            ->when($status === 'active' || blank($status), fn ($q) => $q->outstanding())
            ->when(filled($status) && ! in_array($status, ['active', 'all'], true), fn ($q) => $q->where('report_status', $status))
            ->when(filled($category), fn ($q) => $q->where('category', $category))
            ->when(filled($unitType), fn ($q) => $q->where('unit_type', $unitType))
            ->when(filled($search), function ($q) use ($search) {
                $term = '%' . $search . '%';
                $q->where(function ($q) use ($term) {
                    $q->where('breakdown_number', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('location', 'like', $term);
                    foreach (['horse', 'trailer', 'vehicle'] as $relation) {
                        $q->orWhereHas($relation, fn ($u) => $u->where('registration_number', 'like', $term)->orWhere('fleet_number', 'like', $term));
                    }
                    $q->orWhereHas('driver.employee', fn ($e) => $e->where('name', 'like', $term)->orWhere('surname', 'like', $term));
                });
            })
            ->orderByRaw("CASE report_status WHEN 'open' THEN 0 WHEN 'booked' THEN 1 ELSE 2 END")
            ->orderByDesc('date')
            ->orderByDesc('id');
    }

    /** The reported unit (horse, trailer or vehicle). */
    public function equipment()
    {
        return match ($this->unit_type) {
            'Trailer' => $this->trailer,
            'Vehicle' => $this->vehicle,
            'Horse' => $this->horse,
            default => $this->horse ?? $this->vehicle ?? $this->trailer,
        };
    }

    public function getEquipmentLabelAttribute(): string
    {
        return (string) ($this->equipment()?->identifier_label ?? '');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->report_status] ?? 'Open';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->report_status) {
            self::OPEN => 'danger',
            self::BOOKED => 'warning',
            self::RESOLVED => 'success',
            default => 'default',
        };
    }

    /** Name of the login that reported it (driver, trip staff or fleet manager). */
    public function getReporterLabelAttribute(): string
    {
        $name = trim(($this->user?->name ?? '') . ' ' . ($this->user?->surname ?? ''));

        return $name !== '' ? $name : 'Unknown';
    }

    /** Company initials + TI + id-based sequence, e.g. FPTI00006 (same format as before). */
    public static function nextNumber(): string
    {
        $company = Auth::user()?->company ?? Auth::user()?->employee?->company;
        $words = explode(' ', (string) ($company?->name ?? 'X'));
        $initials = ($words[0][0] ?? 'X') . ($words[1][0] ?? '');

        $last = static::withoutCompanyScope()->withTrashed()->max('id') ?? 0;

        return $initials . 'TI' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }

    /** Close without a workshop booking (e.g. an incident handled elsewhere). */
    public function close(string $status, ?string $comment): void
    {
        $this->report_status = $status;
        $this->closed_by_id = Auth::id();
        $this->closed_on = now()->format('Y-m-d H:i');
        $this->closed_comment = $comment;
        $this->save();
    }
}
