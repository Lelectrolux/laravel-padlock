<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Enable or disable the padlock middleware
    |--------------------------------------------------------------------------
    |
    | If you set it to false, the middleware will be skipped.
    | It will ALWAYS be skipped in production.
    |
    */

    'enabled' => env('PADLOCK_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | What is the padlock password ?
    |--------------------------------------------------------------------------
    |
    | While a default is set, please change it...
    | It should be a plain string IN YOUR .ENV, not here
    |
    */

    'password' => env('PADLOCK_PASSWORD', 'padlock'),

    /*
    |--------------------------------------------------------------------------
    | Whitelisting
    |--------------------------------------------------------------------------
    |
    | What ips should proceed through unimpeded ?
    | $request->ip() is used, so set your trusted proxies accordingly
    |
    */

    'whitelist' => explode(',', (string) env('PADLOCK_WHITELIST')),

    /*
    |--------------------------------------------------------------------------
    | Cookie name
    |--------------------------------------------------------------------------
    |
    | For regular visitor, a hash of the password will be added as a cookie.
    | If for some reason you already have a cookie named padlock, you can
    | choose a different name here.
    |
    */

    'cookieName' => env('PADLOCK_COOKIE_NAME', 'padlock'),

    /*
    |--------------------------------------------------------------------------
    | Domain
    |--------------------------------------------------------------------------
    |
    | Which domain should the cookie be set to ?
    | Falls back to Laravel SESSION_DOMAIN (config/sessions.domain) by default
    | .rootdomain.test for all subdomains
    |
    */

    'cookieDomain' => env('PADLOCK_COOKIE_DOMAIN'),
];
