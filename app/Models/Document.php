<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model implements Auditable
{
    use \App\Models\Concerns\BelongsToCompany; // multi-tenancy (docs/multi-tenancy-plan.md)

    use HasFactory, SoftDeletes;

    use \OwenIt\Auditing\Auditable;

    public function waste_collection(){
        return $this->belongsTo('App\Models\WasteCollection');
    }
    public function waste_disposal(){
        return $this->belongsTo('App\Models\WasteDisposal');
    }
    public function training(){
        return $this->belongsTo('App\Models\Training');
    }
    public function retread(){
        return $this->belongsTo('App\Models\Retread');
    }
    public function payment(){
        return $this->belongsTo('App\Models\Payment');
    }
    public function clearing_agent(){
        return $this->belongsTo('App\Models\ClearingAgent');
    }
    public function incident(){
        return $this->belongsTo('App\Models\Incident');
    }
    public function folder(){
        return $this->belongsTo('App\Models\Folder');
    }
    public function recovery(){
        return $this->belongsTo('App\Models\Recovery');
    }
    public function employee(){
        return $this->belongsTo('App\Models\Employee');
    }
    public function broker(){
        return $this->belongsTo('App\Models\Broker');
    }
    public function vendor(){
        return $this->belongsTo('App\Models\Vendor');
    }
    public function customer(){
        return $this->belongsTo('App\Models\Customer');
    }
    public function transporter(){
        return $this->belongsTo('App\Models\Transporter');
    }
    public function agent(){
        return $this->belongsTo('App\Models\Agent');
    }
    public function bill(){
        return $this->belongsTo('App\Models\Bill');
    }
    public function freight_job(){
        return $this->belongsTo('App\Models\FreightJob');
    }
    public function shipment(){
        return $this->belongsTo('App\Models\Shipment');
    }
    public function shipping_container(){
        return $this->belongsTo('App\Models\ShippingContainer');
    }
    public function customs_declaration(){
        return $this->belongsTo('App\Models\CustomsDeclaration');
    }
    public function breakdown(){
        return $this->belongsTo('App\Models\Breakdown');
    }
    public function freight_cost(){
        return $this->belongsTo('App\Models\FreightCost');
    }
    public function freight_charge(){
        return $this->belongsTo('App\Models\FreightCharge');
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }

    /** Chain of custody (hand-overs). Unordered - callers order explicitly. */
    public function movements(){
        return $this->hasMany(DocumentMovement::class);
    }

    public function latestMovement(){
        return $this->hasOne(DocumentMovement::class)->latestOfMany();
    }

    public function trip(){
        return $this->belongsTo('App\Models\Trip');
    }

    /** Set when this row is the custody record of a trip document. */
    public function tripDocument(){
        return $this->hasOne(TripDocument::class);
    }

    /** Expiry reminder raised for this document (DocumentReminderService). */
    public function reminder(){
        return $this->hasOne(Fitness::class)->latestOfMany();
    }

    /** The version this document renewed. */
    public function renewalOf(){
        return $this->belongsTo(Document::class, 'renewal_of_id')->withTrashed();
    }

    /** The renewal that replaced this document. */
    public function renewedBy(){
        return $this->belongsTo(Document::class, 'renewed_by_id')->withTrashed();
    }

    public function isReplaced(): bool
    {
        return !is_null($this->renewed_by_id);
    }

    public function hasVersions(): bool
    {
        return !is_null($this->renewed_by_id) || !is_null($this->renewal_of_id);
    }

    /**
     * Documents list visibility: Admin / Super Admin and Human Resource staff
     * see everything; others don't see other employees' documents. Shared by
     * the Documents list and the dashboard's "Expired documents" count.
     */
    public function scopeListVisibleTo($query, $user = null)
    {
        $user = $user ?? auth()->user();

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        $roleNames = $user->roles->pluck('name')->toArray();

        if (in_array('Super Admin', $roleNames) || in_array('Admin', $roleNames)) {
            return $query;
        }

        $departmentNames = optional($user->employee)->departments
            ? $user->employee->departments->pluck('name')->toArray()
            : [];

        if (in_array('Human Resource', $departmentNames)) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('category', '!=', 'employee')
                ->orWhere('employee_id', optional($user->employee)->id);
        });
    }
}
