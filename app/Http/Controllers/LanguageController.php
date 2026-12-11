<?php

namespace App\Http\Controllers;

use App\Support\Localization;
use Illuminate\Http\Request;

/**
 * Language switcher (navbar, login page, customer portal).
 * "default" clears the user's choice so the company default applies.
 */
class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if ($locale !== 'default' && !Localization::isSupported($locale)) {
            return $this->back($request);
        }

        Localization::choose($locale === 'default' ? null : $locale);

        return $this->back($request);
    }

    /** Back to the page the switch was made from, on this site only. */
    private function back(Request $request)
    {
        $previous = url()->previous();
        $root = rtrim(url('/'), '/');

        $sameSite = $previous === $root || str_starts_with((string) $previous, $root . '/') || str_starts_with((string) $previous, $root . '?');

        if ($previous && $sameSite && $previous !== $request->fullUrl()) {
            return redirect()->to($previous);
        }

        return redirect()->to($root);
    }
}
