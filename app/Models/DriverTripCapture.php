<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

/**
 * A trip recorded by a driver with driver-safe data only (no rates, freight,
 * currency or expenses), e.g. a load a client gave the driver directly.
 * Admins turn it into a full trip (Trips > Create opens prefilled with
 * ?capture=<id>; the capture is linked on save) or reject it.
 */
class DriverTripCapture extends Model implements Auditable
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy (docs/multi-tenancy-plan.md)
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    const PENDING = 'pending';
    const CONVERTED = 'converted';
    const REJECTED = 'rejected';

    const STATUSES = [
        self::PENDING => 'Pending',
        self::CONVERTED => 'Trip Created',
        self::REJECTED => 'Rejected',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'trailer_ids' => 'array',
        'attachments' => 'array',
        'offloaded' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function horse()
    {
        return $this->belongsTo(Horse::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class);
    }

    public function fromDestination()
    {
        return $this->belongsTo(Destination::class, 'from_destination_id');
    }

    public function toDestination()
    {
        return $this->belongsTo(Destination::class, 'to_destination_id');
    }

    public function loadingPoint()
    {
        return $this->belongsTo(LoadingPoint::class);
    }

    public function offloadingPoint()
    {
        return $this->belongsTo(OffloadingPoint::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function trailers()
    {
        return Trailer::whereIn('id', $this->trailer_ids ?: [])->get();
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function customerLabel(): string
    {
        return $this->customer->name ?? ($this->customer_name ?: 'Not given');
    }

    public function cargoLabel(): string
    {
        return trim(($this->cargo->name ?? '') . ' ' . ($this->cargo_description ?? '')) ?: 'Not given';
    }

    /** Solid or Liquid: the picked cargo's type wins, else what the driver chose. */
    public function cargoTypeLabel(): ?string
    {
        $type = $this->cargo->type ?? null;
        return in_array($type, ['Solid', 'Liquid'], true) ? $type : ($this->cargo_type ?: null);
    }

    private static function num($value): ?string
    {
        return $value === null || $value === '' ? null : rtrim(rtrim(number_format((float) $value, 3, '.', ','), '0'), '.');
    }

    /**
     * Label => value for the measures captured, by cargo type. Used by the
     * list, the view modal and the reviewer email so they always agree.
     *
     * @return array<string, string|null>
     */
    public function measureRows(): array
    {
        if ($this->cargoTypeLabel() === 'Liquid') {
            $rows = [
                'Litres loaded (ambient)' => self::num($this->litreage),
                'Litres loaded at 20°C' => self::num($this->litreage_at_20),
                'Temperature (°C)' => self::num($this->temperature),
            ];
            if ($this->offloaded) {
                $rows += [
                    'Litres offloaded (ambient)' => self::num($this->offloaded_litreage),
                    'Litres offloaded at 20°C' => self::num($this->offloaded_litreage_at_20),
                ];
            }
            return $rows;
        }

        $rows = [
            'Quantity loaded' => self::num($this->quantity),
            'Gross weight' => self::num($this->weight),
            'Net weight' => self::num($this->net_weight),
        ];
        if ($this->offloaded) {
            $rows += [
                'Quantity offloaded' => self::num($this->offloaded_quantity),
                'Weight offloaded' => self::num($this->offloaded_weight),
            ];
        }
        return $rows;
    }

    /** Short "loaded" figure for the list. */
    public function loadedSummary(): string
    {
        if ($this->cargoTypeLabel() === 'Liquid') {
            $l = self::num($this->litreage_at_20) ?? self::num($this->litreage);
            return $l ? $l . ' L' . ($this->litreage_at_20 !== null ? ' @20°C' : '') : '';
        }
        return implode(' / ', array_filter([
            self::num($this->quantity) ? 'Qty ' . self::num($this->quantity) : null,
            self::num($this->weight) ? 'Wt ' . self::num($this->weight) : null,
        ]));
    }

    public static function destinationLabel(?Destination $d): string
    {
        if (! $d) {
            return '';
        }
        return trim(($d->city ?? '') . ($d->country ? ', ' . $d->country->name : ''));
    }

    public function fromLabel(): string
    {
        return trim(implode(' / ', array_filter([
            self::destinationLabel($this->fromDestination),
            $this->loadingPoint->name ?? null,
            $this->loading_place,
        ]))) ?: 'Not given';
    }

    public function toLabel(): string
    {
        return trim(implode(' / ', array_filter([
            self::destinationLabel($this->toDestination),
            $this->offloadingPoint->name ?? null,
            $this->offloading_place,
        ]))) ?: 'Not given';
    }

    public static function referenceFor(int $id): string
    {
        return 'DTC' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }
}
