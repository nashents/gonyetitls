<?php

namespace App\Support;

use App\Models\UserPreference;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Interface language for the current request.
 *
 * Order of precedence:
 *   1. the user's own saved choice (UserPreference "app.locale"),
 *   2. a choice made this session (login page, customer portal, or a user
 *      whose preference could not be saved),
 *   3. the company's default language (companies.locale),
 *   4. config('locales.default') (English).
 *
 * Fail-safe by design: every lookup is wrapped so a missing column, a missing
 * table or a bad value leaves the page in English instead of erroring. Only
 * the translator changes; Carbon stays in English so dates on documents,
 * reports and fiscal output keep their current format.
 */
class Localization
{
    /** UserPreference key holding a user's chosen language. */
    public const PREFERENCE_KEY = 'app.locale';

    /** Session: resolved language cache ['code' => .., 'who' => .., 'at' => ts]. */
    private const SESSION_RESOLVED = 'gonyeti_locale';

    /** Session: language picked this session (guests, portal customers). */
    private const SESSION_CHOICE = 'gonyeti_locale_choice';

    /** @return array<string, array{name:string, native:string, region?:string}> */
    public static function supported(): array
    {
        $list = config('locales.supported');

        return is_array($list) && $list
            ? $list
            : ['en' => ['name' => 'English', 'native' => 'English']];
    }

    public static function isSupported($code): bool
    {
        return is_string($code) && $code !== '' && array_key_exists($code, static::supported());
    }

    /** The system-wide default (not affected by the current request's language). */
    public static function systemDefault(): string
    {
        $code = config('locales.default', 'en');

        return static::isSupported($code) ? $code : 'en';
    }

    /** Native name for display, e.g. "chiShona". */
    public static function nativeName(?string $code): string
    {
        $list = static::supported();

        return $list[$code]['native'] ?? $list[$code]['name'] ?? strtoupper((string) $code);
    }

    /** Language in use on this request. */
    public static function current(): string
    {
        $code = app()->getLocale();

        return static::isSupported($code) ? $code : static::systemDefault();
    }

    /** A company's default language, or null when unset / column missing. */
    public static function companyLocale($company): ?string
    {
        if (!$company) {
            return null;
        }

        try {
            $code = $company->getAttribute('locale');
        } catch (\Throwable $e) {
            return null;
        }

        return static::isSupported($code) ? $code : null;
    }

    /** The user's own saved choice, or null to follow the company default. */
    public static function userChoice(?int $userId = null): ?string
    {
        $userId ??= Auth::guard('web')->id();
        if (!$userId) {
            return null;
        }

        try {
            $code = UserPreference::get(static::PREFERENCE_KEY, null, $userId);
        } catch (\Throwable $e) {
            return null;
        }

        return static::isSupported($code) ? $code : null;
    }

    /** Company of a staff user: via their employee record, else the company they own. */
    public static function companyForUser($user)
    {
        if (!$user) {
            return null;
        }

        try {
            return optional($user->employee)->company ?? $user->company;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Company default for the signed-in staff user (for the switcher label). */
    public static function currentCompanyLocale(): ?string
    {
        try {
            return static::companyLocale(static::companyForUser(Auth::guard('web')->user()));
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Work out the language for this request without touching the cache. */
    public static function resolve(): string
    {
        $sessionChoice = session(static::SESSION_CHOICE);
        $sessionChoice = static::isSupported($sessionChoice) ? $sessionChoice : null;

        $user = Auth::guard('web')->user();
        if ($user) {
            return static::userChoice($user->id)
                ?? $sessionChoice
                ?? static::companyLocale(static::companyForUser($user))
                ?? static::systemDefault();
        }

        if ($sessionChoice) {
            return $sessionChoice;
        }

        try {
            $customer = Auth::guard('customer')->user();
            if ($customer) {
                return static::companyLocale($customer->company) ?? static::systemDefault();
            }
        } catch (\Throwable $e) {
            // customer guard unavailable: fall through to the default
        }

        return static::systemDefault();
    }

    /**
     * Set the language for this request (called by the SetLocale middleware).
     * Any failure leaves the request in the default language.
     */
    public static function boot(): void
    {
        try {
            $who = static::identity();
            $cached = session(static::SESSION_RESOLVED);
            $ttl = max(0, (int) config('locales.cache_minutes', 5)) * 60;

            if (is_array($cached)
                && ($cached['who'] ?? null) === $who
                && static::isSupported($cached['code'] ?? null)
                && (time() - (int) ($cached['at'] ?? 0)) < $ttl) {
                $code = $cached['code'];
            } else {
                $code = static::resolve();
                session([static::SESSION_RESOLVED => ['code' => $code, 'who' => $who, 'at' => time()]]);
            }

            static::apply($code);
        } catch (\Throwable $e) {
            static::logOnce($e);
            try {
                static::apply(static::systemDefault());
            } catch (\Throwable $ignored) {
                // leave the framework default untouched
            }
        }
    }

    /**
     * Switch the translator only. App::setLocale() is avoided on purpose: its
     * LocaleUpdated event would also switch Carbon, changing month/day names
     * and "x ago" text in documents and reports.
     */
    public static function apply(string $code): void
    {
        if (!static::isSupported($code)) {
            $code = static::systemDefault();
        }

        app('translator')->setLocale($code);
        config(['app.locale' => $code]);
    }

    /**
     * Save a language choice. $code null/'default' clears it so the company
     * default applies again. Returns the language now in effect.
     */
    public static function choose(?string $code): string
    {
        $code = static::isSupported($code) ? $code : null;
        $userId = Auth::guard('web')->id();

        session()->forget(static::SESSION_CHOICE);

        if ($userId) {
            try {
                UserPreference::put(static::PREFERENCE_KEY, $code, $userId);
            } catch (\Throwable $e) {
                // Preferences table unavailable on this instance: keep the
                // choice for this session instead.
                static::logOnce($e);
                if ($code) {
                    session([static::SESSION_CHOICE => $code]);
                }
            }
        } elseif ($code) {
            session([static::SESSION_CHOICE => $code]);
        }

        static::forget();
        $resolved = static::resolve();
        static::apply($resolved);

        return $resolved;
    }

    /** Drop the cached language so the next request looks it up again. */
    public static function forget(): void
    {
        try {
            session()->forget(static::SESSION_RESOLVED);
        } catch (\Throwable $e) {
            // no session (console): nothing cached
        }
    }

    /**
     * Translate a label that comes from data (menu names etc.). Returns the
     * original text whenever the translation is not a plain string, e.g.
     * __('Validation') would otherwise return the whole validation.php array.
     */
    public static function label($text)
    {
        if (!is_string($text) || trim($text) === '') {
            return $text;
        }

        try {
            $translated = __($text);
        } catch (\Throwable $e) {
            return $text;
        }

        return is_string($translated) && $translated !== '' ? $translated : $text;
    }

    /**
     * Translate a user-facing message from PHP code (flash messages, alerts,
     * top bar text). Placeholders are written :p1, :p2 ... and filled from
     * $replace, e.g. msg('Posted :p1 of :p2 bill(s).', ['p1' => $a, 'p2' => $b]).
     *
     * Never throws and always returns a string. Values are converted the same
     * way PHP string interpolation would (null and false become '', true '1'),
     * so the English text is identical to what the code produced before.
     */
    public static function msg($text, array $replace = []): string
    {
        $original = is_scalar($text) ? (string) $text : '';

        try {
            $out = static::label($original);
            $out = is_string($out) ? $out : $original;
            if ($out === $original && static::current() !== 'en') {
                $out = static::patternMessage($original) ?? $out;
            }
        } catch (\Throwable $e) {
            $out = $original;
        }

        if ($replace) {
            $pairs = [];
            foreach ($replace as $key => $value) {
                try {
                    if (is_scalar($value) || $value === null) {
                        $value = (string) $value;
                    } elseif (is_object($value) && method_exists($value, '__toString')) {
                        $value = (string) $value;
                    } else {
                        $value = '';
                    }
                } catch (\Throwable $e) {
                    $value = '';
                }
                $pairs[':' . $key] = $value;
            }
            // strtr matches the longest key first, so :p10 is never read as :p1 + "0"
            $out = strtr($out, $pairs);
        }

        return $out;
    }

    /** Verbs recognised in "<subject> <verb> Successfully" messages => canonical verb. */
    private const MESSAGE_VERBS = [
        'updated' => 'Updated', 'refreshed' => 'Refreshed', 'deleted' => 'Deleted', 'created' => 'Created',
        'approved' => 'Approved', 'rejected' => 'Rejected', 'added' => 'Added', 'imported' => 'Imported',
        'uploaded' => 'Uploaded', 'removed' => 'Removed', 'restored' => 'Restored', 'recorded' => 'Recorded',
        'completed' => 'Completed', 'submitted' => 'Submitted', 'closed' => 'Closed', 'saved' => 'Saved',
        'sent' => 'Sent', 'send' => 'Sent', 'cleared' => 'Cleared', 'effected' => 'Effected', 'set' => 'Set',
        'archived' => 'Archived', 'assigned' => 'Assigned', 'disposed' => 'Disposed', 'transfered' => 'Transferred',
        'transferred' => 'Transferred', 'raised' => 'Raised', 'unset' => 'Unset', 'deactivated' => 'Deactivated',
        'activated' => 'Activated', 'reversed' => 'Reversed', 'changed' => 'Changed', 'suspended' => 'Suspended',
        'unsuspended' => 'Unsuspended', 'scored' => 'Scored', 'unassigned' => 'Unassigned', 'dispatched' => 'Dispatched',
        'scheduled' => 'Scheduled', 'evaluated' => 'Evaluated', 'requested' => 'Requested', 'authorized' => 'Authorized',
        'posted' => 'Posted', 'paid' => 'Paid', 'cancelled' => 'Cancelled', 'renewed' => 'Renewed',
    ];

    /**
     * Translate common message shapes that have no translation of their own:
     *   "Customer Created Successfully!!"  => "Created successfully: :subject"
     *   "Branch successfully deleted"       => "Deleted successfully: :subject"
     *   "Fuel Order Approved Already"       => "Already approved: :subject"
     *   "Something went wrong while ..."    => "Something went wrong. Please try again."
     * Returns null when nothing matches or the language has no wording for it,
     * so the original English is kept.
     */
    private static function patternMessage(string $text): ?string
    {
        $text = trim($text);
        if ($text === '' || mb_strlen($text) > 200) {
            return null;
        }

        if (preg_match('/^Something (?:went|goes|has gone) wrong\b/i', $text)) {
            return static::translatedOrNull('Something went wrong. Please try again.');
        }

        $verbs = implode('|', array_keys(static::MESSAGE_VERBS));
        $patterns = [
            // Subject Verb Successfully / Subject has been Verb Successfully
            ['/^(?<s>.+?)\s+(?:has been |have been |was |were |is |are )?(?<v>' . $verbs . ')\s+success\w*\W*$/i', '%s successfully: :subject'],
            // Subject Successfully Verb
            ['/^(?<s>.+?)\s+success\w*\s+(?<v>' . $verbs . ')\W*$/i', '%s successfully: :subject'],
            // Subject Verb Already
            ['/^(?<s>.+?)\s+(?<v>' . $verbs . ')\s+already\W*$/i', 'Already %s: :subject'],
        ];

        foreach ($patterns as [$regex, $shape]) {
            if (!preg_match($regex, $text, $m)) {
                continue;
            }
            $verb = static::MESSAGE_VERBS[strtolower($m['v'])] ?? null;
            if (!$verb) {
                return null;
            }
            $key = sprintf($shape, str_starts_with($shape, 'Already') ? strtolower($verb) : $verb);
            $template = static::translatedOrNull($key);
            if ($template === null) {
                return null;
            }
            $subject = trim($m['s']);
            $subjectText = static::label($subject);

            return str_replace(':subject', is_string($subjectText) ? $subjectText : $subject, $template);
        }

        return null;
    }

    /** The current language's wording for $key, or null if it has none. */
    private static function translatedOrNull(string $key): ?string
    {
        $out = static::label($key);

        return is_string($out) && $out !== $key ? $out : null;
    }

    private static function identity(): string
    {
        $webId = Auth::guard('web')->id();
        if ($webId) {
            return 'u' . $webId;
        }

        try {
            $customerId = Auth::guard('customer')->id();
            if ($customerId) {
                return 'c' . $customerId;
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return 'guest';
    }

    private static function logOnce(\Throwable $e): void
    {
        static $logged = false;
        if ($logged) {
            return;
        }
        $logged = true;

        try {
            Log::warning('Localization fell back to the default language: ' . $e->getMessage());
        } catch (\Throwable $ignored) {
            // logging must never break a request
        }
    }
}
