<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One GRV item (inventory / tyre / asset row) taken back on its own. */
class GoodsReceivedItemReversal extends Model
{
    protected $guarded = [];

    public function goods_received(){
        return $this->belongsTo(GoodsReceived::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    public static function isReversed(string $table, int $id): bool
    {
        return static::where('item_type', $table)->where('item_id', $id)->exists();
    }
}
