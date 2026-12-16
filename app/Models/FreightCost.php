<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FreightCost extends Model implements Auditable
{
    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    const VERIFICATION_STATUSES = [
        'received' => 'Received',
        'pending_verification' => 'Pending Verification',
        'verified' => 'Verified',
        'disputed' => 'Disputed',
        'approved' => 'Approved',
        'posted' => 'Posted',
        'rejected' => 'Rejected',
    ];

    /** Badge colour per verification status (7 statuses > Bootstrap's 6 label classes, so hex). */
    const VERIFICATION_COLORS = [
        'received' => '#777777',             // grey
        'pending_verification' => '#f0ad4e', // amber
        'verified' => '#5bc0de',             // light blue
        'disputed' => '#8e44ad',             // purple
        'approved' => '#5cb85c',             // green
        'posted' => '#337ab7',               // blue
        'rejected' => '#d9534f',             // red
    ];

    /** Statuses that need a reason (stored in dispute_reason). */
    const REASON_STATUSES = ['disputed', 'rejected'];

    public function statusLabel(): string
    {
        return self::VERIFICATION_STATUSES[$this->verification_status] ?? ucwords(str_replace('_', ' ', (string) $this->verification_status));
    }

    public function statusColor(): string
    {
        return self::VERIFICATION_COLORS[$this->verification_status] ?? '#777777';
    }

    /** Once on a bill the status follows the bill, so it is locked here. */
    public function statusLocked(): bool
    {
        return $this->bill_id !== null;
    }

    /**
     * The bill this line is on, while that bill still exists (a deleted bill
     * frees the line). Removing the line then would leave the bill charging a
     * cost the job no longer has.
     */
    /** Columns that must match the bill line: frozen while blockingBill() exists. */
    const BILLED_LOCKED_FIELDS = [
        'vendor_id', 'charge_type_id', 'freight_rate_card_id', 'currency_id', 'quantity',
        'chargeable_days', 'rate', 'amount', 'exchange_rate', 'exchange_amount',
        'tax_id', 'tax_rate', 'tax_amount',
    ];

    public function blockingBill(): ?Bill
    {
        return $this->bill_id ? $this->bill : null;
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
    public function vendor(){
        return $this->belongsTo('App\Models\Vendor');
    }
    public function charge_type(){
        // withTrashed: a deleted charge type keeps its name + expense account on the line (Generate Bills skips lines without one).
        return $this->belongsTo('App\Models\ChargeType')->withTrashed();
    }
    public function freight_rate_card(){
        return $this->belongsTo('App\Models\FreightRateCard');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Currency');
    }
    public function tax(){
        return $this->belongsTo('App\Models\Tax');
    }
    public function verified_by(){
        return $this->belongsTo('App\Models\User', 'verified_by_id');
    }
    public function bill(){
        return $this->belongsTo('App\Models\Bill');
    }
    public function documents(){
        return $this->hasMany('App\Models\Document');
    }

    protected $casts = [
        'date_received' => 'date',
        'verified_at' => 'datetime',
        'amount' => 'float',
        'exchange_rate' => 'float',
        'exchange_amount' => 'float',
        'tax_rate' => 'float',
        'tax_amount' => 'float',
        'recoverable' => 'boolean',
        'customer_billable' => 'boolean',
    ];

    protected $fillable = [
        'user_id',
        'freight_job_id',
        'shipment_id',
        'shipping_container_id',
        'customs_declaration_id',
        'vendor_id',
        'charge_type_id',
        'freight_rate_card_id',
        'supplier_invoice_reference',
        'date_received',
        'currency_id',
        'quantity',
        'chargeable_days',
        'rate',
        'amount',
        'exchange_rate',
        'exchange_amount',
        'tax_id',
        'tax_rate',
        'tax_amount',
        'recoverable',
        'customer_billable',
        'verification_status',
        'verified_by_id',
        'verified_at',
        'dispute_reason',
        'accounting_status',
        'bill_id',
        'notes',
    ];
}
