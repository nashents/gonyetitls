<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TopUp extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory, SoftDeletes;
    use Concerns\RequiresVendorLinkedStation;
    protected $fillable = [
        'user_id',
        'vendor_id',
        'supplied_by_customer',
        'customer_id',
        'trip_id',
        // Edited on TopUps Index/Manage - were silently dropped before.
        // A station change moves the litres across (TopUpStockService).
        'container_id',
        'date',
        'currency_id',
        'fuel_type',
        'capacity',
        'quantity',
        'rate',
        'amount',
        'balance',
        'name',
        'email',
        'phonenumber',
        'address',
    ];

    public function vendor(){
        return $this->belongsTo('App\Models\Vendor');
    }
    public function customer(){
        return $this->belongsTo('App\Models\Customer');
    }
    public function trip(){
        return $this->belongsTo('App\Models\Trip');
    }
    public function customer_fuel_supply(){
        return $this->hasOne('App\Models\CustomerFuelSupply');
    }
    public function container(){
        return $this->belongsTo('App\Models\Container');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Currency');
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
    public function payments(){
        return $this->hasMany('App\Models\Payment');
    }
    public function bill(){
        return $this->hasOne('App\Models\Bill');
    }

}
