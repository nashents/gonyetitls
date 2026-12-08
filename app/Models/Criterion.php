<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Criterion extends Model implements Auditable
{
    use HasFactory, \Illuminate\Database\Eloquent\SoftDeletes; // tables have deleted_at; name uniqueness ignores deleted rows
    use \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'name',
        'description',
        'status',
        'user_id',
    ];
}
