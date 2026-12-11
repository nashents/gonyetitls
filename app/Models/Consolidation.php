<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consolidation extends Model implements Auditable
{
    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    public function master_shipment(){
        return $this->belongsTo('App\Models\Shipment', 'master_shipment_id');
    }
    public function master_transport_document(){
        return $this->belongsTo('App\Models\TransportDocument', 'master_transport_document_id');
    }
    /** Lifecycle of the consolidated container, in order. */
    public const STATUSES = [
        'draft' => 'Draft',
        'open' => 'Open',
        'closed' => 'Closed',
        'in_transit' => 'In Transit',
        'arrived' => 'Arrived',
        'deconsolidated' => 'Deconsolidated',
        'cancelled' => 'Cancelled',
    ];

    public const STATUS_HINTS = [
        'draft' => 'Being set up',
        'open' => 'Accepting client cargo',
        'closed' => 'Cut-off reached, container packed - no more clients',
        'in_transit' => 'Container on its way',
        'arrived' => 'Container at destination',
        'deconsolidated' => 'Unpacked and released to each client - complete',
        'cancelled' => 'Not going ahead',
    ];

    public const STATUS_BADGES = [
        'draft' => 'default',
        'open' => 'primary',
        'closed' => 'warning',
        'in_transit' => 'info',
        'arrived' => 'info',
        'deconsolidated' => 'success',
        'cancelled' => 'danger',
    ];

    /** Statuses in which house shipments may still be added or removed. */
    public const MEMBERSHIP_OPEN_STATUSES = ['draft', 'open'];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function statusBadge(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'info';
    }

    /** Why house shipments can't be added/removed right now, or null when they can. */
    public function membershipLockedReason(): ?string
    {
        return in_array($this->status, self::MEMBERSHIP_OPEN_STATUSES, true)
            ? null
            : 'This consolidation is ' . $this->statusLabel() . ' - set it back to Open to add or remove house shipments.';
    }

    public function house_shipments(){
        return $this->belongsToMany('App\Models\Shipment', 'consolidation_shipments')
            ->withPivot(['allocation_value', 'notes'])
            ->withTimestamps();
    }

    protected $fillable = [
        'consolidation_number',
        'master_shipment_id',
        'master_transport_document_id',
        'cost_allocation_basis',
        'status',
        'notes',
    ];
}
