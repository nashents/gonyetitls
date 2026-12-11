<?php

/*
|--------------------------------------------------------------------------
| Interface languages
|--------------------------------------------------------------------------
|
| Languages a company can pick as its default and a user can switch to.
| Each code matches a translation file in resources/lang/<code>.json.
| Any text without a translation falls back to English (app.fallback_locale),
| so a missing or partial file never breaks a page.
|
| Order: English first, then the major Southern African languages.
| "native" is what the switcher shows; "name" is the English name.
|
*/

return [

    // Language used when neither the user nor the company has picked one.
    'default' => 'en',

    'supported' => [
        'en' => ['name' => 'English',    'native' => 'English',    'region' => 'All'],
        'sn' => ['name' => 'Shona',      'native' => 'chiShona',   'region' => 'Zimbabwe'],
        'nd' => ['name' => 'Ndebele',    'native' => 'isiNdebele', 'region' => 'Zimbabwe'],
        'zu' => ['name' => 'Zulu',       'native' => 'isiZulu',    'region' => 'South Africa'],
        'xh' => ['name' => 'Xhosa',      'native' => 'isiXhosa',   'region' => 'South Africa'],
        'af' => ['name' => 'Afrikaans',  'native' => 'Afrikaans',  'region' => 'South Africa, Namibia'],
        'st' => ['name' => 'Sesotho',    'native' => 'Sesotho',    'region' => 'Lesotho, South Africa'],
        'tn' => ['name' => 'Setswana',   'native' => 'Setswana',   'region' => 'Botswana, South Africa'],
        'ny' => ['name' => 'Chichewa',   'native' => 'Chichewa',   'region' => 'Malawi, Zambia'],
        'pt' => ['name' => 'Portuguese', 'native' => 'Português',  'region' => 'Mozambique, Angola'],
    ],

    // Minutes a resolved language is kept in the session before it is looked
    // up again (so a company default change reaches other users quickly
    // without a database lookup on every request).
    'cache_minutes' => 5,

];
