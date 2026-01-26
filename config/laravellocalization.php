<?php

return [
    'supportedLocales' => [
        'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
        'fr' => ['name' => 'French', 'script' => 'Latn', 'native' => 'Français', 'regional' => 'fr_FR'],
        'ar' => ['name' => 'Arabic', 'script' => 'Arab', 'native' => 'العربية', 'regional' => 'ar_AR'],
    ],
    'useAcceptLanguageHeader' => false,
    'hideDefaultLocaleInURL' => false,
    'localesMapping' => [],
    'redirectToLocalizedUrl' => true,
    'localeSessionRedirect' => true,
    'localeCookieDuration' => 365 * 24 * 60,
    'middleware' => [
        'before' => [],
        'after' => [],
    ],
];