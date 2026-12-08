<?php

namespace App\Services\Auth;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * One live session per user account, to discourage people sharing a login.
 *
 * Uses the database session store (SESSION_DRIVER=database): a session counts as
 * live while its last_activity is within the session lifetime. Ending a session
 * deletes its row, which logs that browser out on its next request; the login page
 * then tells it why (a short-lived cache note keyed by its session id).
 */
class ActiveSessionService
{
    private const NOTICE_KEY = 'session_ended_by_login:';

    public function enabled(): bool
    {
        return config('session.driver') === 'database';
    }

    /** The user's other sessions still within the session lifetime, newest first. */
    public function others(User $user, string $currentSessionId): Collection
    {
        if (!$this->enabled()) {
            return collect();
        }

        $since = now()->subMinutes((int) config('session.lifetime', 120))->getTimestamp();

        return DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->where('last_activity', '>=', $since)
            ->orderByDesc('last_activity')
            ->get(['id', 'ip_address', 'user_agent', 'last_activity']);
    }

    /** Short description of a session for the warning: "Chrome on Windows, 10.0.0.5, active 14:32". */
    public function describe(object $session): string
    {
        $parts = array_filter([
            $this->device((string) $session->user_agent),
            $session->ip_address,
            'last active ' . Carbon::createFromTimestamp($session->last_activity)->timezone(config('app.timezone'))->format('d M H:i'),
        ]);

        return implode(', ', $parts);
    }

    /** End every other session of this user (the new login takes over). */
    public function endOthers(User $user, string $currentSessionId, ?string $byIp = null): int
    {
        if (!$this->enabled()) {
            return 0;
        }

        $ids = DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->pluck('id');

        foreach ($ids as $id) {
            Cache::put(self::NOTICE_KEY . $id, [
                'at' => now()->format('d M H:i'),
                'ip' => $byIp,
            ], now()->addDay());
        }

        return DB::table(config('session.table', 'sessions'))->whereIn('id', $ids)->delete();
    }

    /** For the login page: was this browser signed out because someone else logged in? */
    public function pullEndedNotice(string $sessionId): ?array
    {
        return Cache::pull(self::NOTICE_KEY . $sessionId);
    }

    private function device(string $agent): string
    {
        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/') || str_contains($agent, 'Opera') => 'Opera',
            str_contains($agent, 'Chrome/') => 'Chrome',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'a browser',
        };
        $os = match (true) {
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'iPhone') || str_contains($agent, 'iPad') => 'iOS',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Mac OS') => 'Mac',
            str_contains($agent, 'Linux') => 'Linux',
            default => null,
        };

        return $os ? "{$browser} on {$os}" : $browser;
    }
}
