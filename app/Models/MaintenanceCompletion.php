<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A Maintenance Planner schedule marked done - from a job card close or by hand. */
class MaintenanceCompletion extends Model
{
    protected $fillable = [
        'inspection_schedule_id', 'ticket_id', 'source', 'done_date',
        'reading_hours', 'reading_km', 'notes', 'user_id',
    ];

    protected $casts = [
        'done_date' => 'date',
    ];

    public function schedule()
    {
        return $this->belongsTo(InspectionSchedule::class, 'inspection_schedule_id');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
