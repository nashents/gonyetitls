<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\DB;

/**
 * The user that seeded lookup rows (account types, payment methods...) are
 * stamped with. Historically hard-coded to user 3, which does not exist on a
 * new instance when these seeders run before any user is created: the
 * user_id foreign key then fails the deployment. Returns 3 only when that
 * user exists, else null (every one of these user_id columns is nullable).
 */
class SeedUser
{
    public const DEFAULT_ID = 3;

    public static function id(): ?int
    {
        return DB::table('users')->where('id', self::DEFAULT_ID)->exists() ? self::DEFAULT_ID : null;
    }
}
