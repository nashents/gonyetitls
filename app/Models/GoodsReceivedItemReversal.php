<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A quantity of one GRV item (inventory / tyre / asset row) taken back on its own.
 * full = the whole item went (it is off the GRV); otherwise the item's qty and
 * value were reduced and it stays on the GRV.
 */
class GoodsReceivedItemReversal extends Model
{
    protected $guarded = [];

    protected $casts = [
        'full' => 'boolean',
    ];

    public function goods_received(){
        return $this->belongsTo(GoodsReceived::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    public static function isReversed(string $table, int $id): bool
    {
        return static::where('item_type', $table)->where('item_id', $id)->where('full', true)->exists();
    }

    /** Total quantity reversed off this item, whole or in parts. */
    public static function reversedQty(string $table, int $id): float
    {
        return (float) static::where('item_type', $table)->where('item_id', $id)->sum('qty');
    }
}
