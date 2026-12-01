<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RouteExpense extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory, SoftDeletes;

    public function expense(){
        return $this->belongsTo('App\Models\Expense');
    }
    public function route(){
        return $this->belongsTo('App\Models\Route');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Currency');
    }
    public function payment_method(){
        return $this->belongsTo('App\Models\PaymentMethod');
    }
    public function vendor(){
        return $this->belongsTo('App\Models\Vendor');
    }

    /**
     * Amount in the base (reporting) currency: native when in base / no currency,
     * amount x exchange_rate when foreign, null when foreign with no rate.
     */
    public function getBaseAmountAttribute()
    {
        $amount = (float) $this->amount;

        if (!$this->currency_id || \App\Support\BaseCurrencyRate::isBase($this->currency_id)) {
            return $amount;
        }

        if ((float) $this->exchange_rate > 0) {
            return round($amount * (float) $this->exchange_rate, 2);
        }

        return null;
    }
}
