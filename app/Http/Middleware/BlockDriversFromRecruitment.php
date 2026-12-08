<?php

namespace App\Http\Middleware;

use App\Support\RecruitmentAccess;
use Closure;
use Illuminate\Http\Request;

/** Drivers cannot open any Recruitment page by URL (menu hiding alone is not enough). */
class BlockDriversFromRecruitment
{
    public function handle(Request $request, Closure $next)
    {
        if (RecruitmentAccess::isRecruitmentRoute($request->route()?->getName())
            && RecruitmentAccess::blockedFor($request->user())) {
            abort(403, 'Recruitment is not available to drivers.');
        }

        return $next($request);
    }
}
