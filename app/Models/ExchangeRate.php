<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExchangeRate extends Model implements Auditable
{
    use HasFactory, SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    public function user(){
        return $this->belongsTo('App\Models\User');
    }
    public function currency(){
        return $this->belongsTo('App\Models\Currency');
    }

    protected $fillable=[
        'currency_id'
    ];

    /** Business Settings > Exchange Rates Frequency options. */
    public const FREQUENCIES = [
        'daily'    => 'Daily',
        'weekly'   => 'Weekly',
        'monthly'  => 'Monthly',
        'standing' => 'Standing (no expiry)',
    ];

    /**
     * Expiry stored for a standing rate. A far-future date rather than NULL so
     * every existing "where('expiry', '>', today)" lookup keeps finding it.
     */
    public const NO_EXPIRY = '9999-12-31';

    /** Expiry date (Y-m-d) for a rate captured today under $frequency. */
    public static function expiryFor(?string $frequency): string
    {
        $today = \Carbon\Carbon::today();

        return match ($frequency) {
            'standing' => self::NO_EXPIRY,
            'weekly'   => $today->addWeek()->format('Y-m-d'),
            'monthly'  => $today->addMonth()->format('Y-m-d'),
            default    => $today->addDay()->format('Y-m-d'),
        };
    }

    public function hasNoExpiry(): bool
    {
        return $this->expiry === self::NO_EXPIRY;
    }

    /**
     * Business Settings frequency changed: switching TO standing makes the
     * still-valid rates standing; switching AWAY from standing gives the
     * standing rates a normal expiry from today. Expired rates are left alone
     * so a stale rate is never revived.
     */
    public static function applyFrequencyChange(?string $from, ?string $to): void
    {
        if ($from === $to) {
            return;
        }

        if ($to === 'standing') {
            static::where('expiry', '>', \Carbon\Carbon::today()->format('Y-m-d'))
                ->update(['frequency' => 'standing', 'expiry' => self::NO_EXPIRY]);
        } elseif ($from === 'standing') {
            static::where('expiry', self::NO_EXPIRY)
                ->update(['frequency' => $to, 'expiry' => static::expiryFor($to)]);
        }
    }

}
