<?php

namespace App\Http\Middleware;

use App\Support\Localization;
use Closure;
use Illuminate\Http\Request;

/**
 * Applies the interface language (user choice > session choice > company
 * default > English). Never blocks a request: Localization::boot() falls back
 * to the default language on any error.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        try {
            Localization::boot();
        } catch (\Throwable $e) {
            // boot() already guards itself; this is a last line of defence.
        }

        return $next($request);
    }
}
