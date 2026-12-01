<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A truck on an active trip reached a route point (loading/offloading point,
 * border or milestone). One row per trip per point - see TripGeofenceService.
 */
class TripGeofenceEvent extends Model
{
    public const TYPE_LABELS = [
        'loading'    => 'Loading Point',
        'offloading' => 'Offloading Point',
        'border'     => 'Border',
        'milestone'  => 'Milestone',
    ];

    public const TYPE_ICONS = [
        'loading'    => 'fa-arrow-circle-up',
        'offloading' => 'fa-arrow-circle-down',
        'border'     => 'fa-flag',
        'milestone'  => 'fa-map-marker',
    ];

    protected $fillable = [
        'company_id', 'trip_id', 'route_point_id', 'point_key', 'point_type', 'point_name',
        'latitude', 'longitude', 'distance_m', 'source', 'status_from', 'status_to', 'arrived_at', 'emailed_at',
    ];

    protected $casts = [
        'arrived_at' => 'datetime',
        'emailed_at' => 'datetime',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->point_type] ?? ucfirst($this->point_type);
    }

    public function getIconAttribute(): string
    {
        return self::TYPE_ICONS[$this->point_type] ?? 'fa-map-marker';
    }
}
