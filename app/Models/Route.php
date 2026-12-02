<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Route extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory, SoftDeletes;

    public function trips(){
        return $this->hasMany('App\Models\Trip');
    }
    public function route_expenses(){
        return $this->hasMany('App\Models\RouteExpense');
    }
    public function truck_stops(){
        return $this->hasMany('App\Models\TruckStop');
    }
    public function borders(){
        return $this->belongsToMany('App\Models\Border');
    }
    // Loading/offloading points and milestones - geofence alerts on active trips.
    public function points(){
        return $this->hasMany('App\Models\RoutePoint')->orderBy('sort_order')->orderBy('id');
    }
    // Clearing agents used on this route - pre-filled on trips that pick it.
    public function clearing_agents(){
        return $this->belongsToMany('App\Models\ClearingAgent')->withTimestamps();
    }
    public function compliances(){
        return $this->hasMany('App\Models\Compliance');
    }
    public function fuel_currency(){
        return $this->belongsTo('App\Models\Currency', 'fuel_currency_id');
    }

    protected $fillable=[
        'user_id',
        'name',
        'from',
        'to',
        'rank',
        'description',
        'tollgates',
        'status',
        'distance',
        'expiry_date',
        'fuel_quantity',
        'fuel_cost',
        'fuel_currency_id',
        'fuel_exchange_rate',
    ];

    // Fuel estimate is entered flat per route (fuel_quantity litres, fuel_cost total),
    // no consumption rate, since different trucks run the same route.
    // fuel_consumption_rate / fuel_price_per_litre columns are legacy and unused.

    /** Implied price per litre (fuel_cost / fuel_quantity), for the breakdown. */
    public function getFuelUnitPriceAttribute()
    {
        if (!(float) $this->fuel_quantity || is_null($this->fuel_cost)) {
            return null;
        }

        return round((float) $this->fuel_cost / (float) $this->fuel_quantity, 2);
    }

    // ---- Base-currency totals ----
    // Every figure below is in the base (reporting) currency: foreign costs are
    // converted at their own rate (RouteExpense::base_amount). A foreign cost with
    // no rate can't be converted, so it's left out and flagged via *_unconverted.

    public function fuelIsForeign(): bool
    {
        return $this->fuel_currency_id && !\App\Support\BaseCurrencyRate::isBase($this->fuel_currency_id);
    }

    /** Fuel cost in base currency; null when foreign with no rate, or not set. */
    public function getFuelCostBaseAttribute()
    {
        if (is_null($this->fuel_cost)) {
            return null;
        }
        if (!$this->fuelIsForeign()) {
            return round((float) $this->fuel_cost, 2);
        }

        return (float) $this->fuel_exchange_rate > 0
            ? round((float) $this->fuel_cost * (float) $this->fuel_exchange_rate, 2)
            : null;
    }

    private function nonFuelExpenses()
    {
        return $this->route_expenses->where('source', '!=', 'fuel');
    }

    /** Preset non-fuel expenses total, in base currency. */
    public function getOtherExpenseTotalAttribute()
    {
        return round($this->nonFuelExpenses()->sum(fn ($e) => $e->base_amount ?? 0), 2);
    }

    /** Count of costs (fuel + others) that are foreign with no conversion rate. */
    public function getUnconvertedCostCountAttribute()
    {
        $count = $this->nonFuelExpenses()->filter(fn ($e) => is_null($e->base_amount))->count();

        if (!is_null($this->fuel_cost) && is_null($this->fuel_cost_base)) {
            $count++;
        }

        return $count;
    }

    /** Fuel + other preset expenses, in base currency. */
    public function getEstimatedExpenseTotalAttribute()
    {
        return round((float) $this->fuel_cost_base + $this->other_expense_total, 2);
    }

    /**
     * Cost per kilometre (CPK) - the standard freight/logistics KPI for comparing route economics.
     */
    public function getCostPerKmAttribute()
    {
        $distance = (float) $this->distance;

        if ($distance <= 0) {
            return null;
        }

        return round($this->estimated_expense_total / $distance, 2);
    }
}
