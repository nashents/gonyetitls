<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A loading point, offloading point or named milestone on a route. Trucks on
 * active trips using the route raise an alert when they get within radius.
 * Loading/offloading points take their coordinates from the master record;
 * milestones from their Location (Locations module, added once and reused on
 * any route) - name/lat/long on the row are only a fallback for milestones
 * not linked to a location. Borders come from the route's border_route.
 */
class RoutePoint extends Model
{
    public const TYPE_LOADING = 'loading';
    public const TYPE_OFFLOADING = 'offloading';
    public const TYPE_MILESTONE = 'milestone';

    public const TYPES = [
        self::TYPE_LOADING    => 'Loading Point',
        self::TYPE_OFFLOADING => 'Offloading Point',
        self::TYPE_MILESTONE  => 'Milestone',
    ];

    protected $fillable = [
        'user_id', 'route_id', 'type', 'loading_point_id', 'offloading_point_id', 'location_id',
        'name', 'location', 'lat', 'long', 'radius_m', 'notify', 'sort_order',
    ];

    protected $casts = [
        'notify' => 'boolean',
        'radius_m' => 'integer',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function loading_point()
    {
        return $this->belongsTo(LoadingPoint::class);
    }

    public function offloading_point()
    {
        return $this->belongsTo(OffloadingPoint::class);
    }

    /** Milestone's place (Locations module). */
    public function milestone_location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_LOADING    => $this->loading_point?->name ?? 'Loading point (deleted)',
            self::TYPE_OFFLOADING => $this->offloading_point?->name ?? 'Offloading point (deleted)',
            default               => (string) ($this->milestone_location?->name ?? $this->name),
        };
    }

    /** [lat, long] as floats, or null when the point has no usable coordinates. */
    public function coordinates(): ?array
    {
        $source = match ($this->type) {
            self::TYPE_LOADING    => $this->loading_point,
            self::TYPE_OFFLOADING => $this->offloading_point,
            default               => $this->location_id ? $this->milestone_location : $this,
        };

        if (!$source || !is_numeric($source->lat) || !is_numeric($source->long)) {
            return null;
        }

        return [(float) $source->lat, (float) $source->long];
    }

    /** Key shared with a trip's own loading/offloading point, so one place alerts once per trip. */
    public function pointKey(): string
    {
        return match ($this->type) {
            self::TYPE_LOADING    => 'lp:' . $this->loading_point_id,
            self::TYPE_OFFLOADING => 'op:' . $this->offloading_point_id,
            default               => 'm:' . $this->id,
        };
    }
}
