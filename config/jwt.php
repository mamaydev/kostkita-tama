<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Signing Secret
    |--------------------------------------------------------------------------
    |
    | When this value is empty, the JWT signing secret is derived from APP_KEY
    | with HKDF. Set JWT_SECRET to keep the signing key independent from the
    | application encryption key. The effective secret must be at least 32
    | bytes; a base64: prefix is supported.
    |
    */

    'secret' => env('JWT_SECRET'),

    'issuer' => env('JWT_ISSUER', config('app.url')),

    'audience' => env('JWT_AUDIENCE', 'kostkita-web'),

    /*
    |--------------------------------------------------------------------------
    | Token Lifetimes (minutes)
    |--------------------------------------------------------------------------
    |
    | The access token lives for eight hours. The refresh token slides for
    | twelve hours: every successful refresh starts a new twelve-hour window.
    | A login challenge link is valid for fifteen minutes.
    |
    */

    'access_ttl' => (int) env('JWT_ACCESS_TTL', 480),

    'refresh_ttl' => (int) env('JWT_REFRESH_TTL', 720),

    'challenge_ttl' => (int) env('JWT_CHALLENGE_TTL', 15),

    'leeway' => (int) env('JWT_LEEWAY', 30),

    /*
    |--------------------------------------------------------------------------
    | Refresh Grace Period (seconds)
    |--------------------------------------------------------------------------
    |
    | Two requests can arrive with the same refresh token at the same time.
    | The first rotates the token; the second is accepted for this many seconds
    | and receives a new access token without rotating the refresh token again.
    |
    */

    'refresh_grace' => (int) env('JWT_REFRESH_GRACE', 60),

    'cookies' => [
        'access' => env('JWT_ACCESS_COOKIE', 'kk_access_token'),
        'refresh' => env('JWT_REFRESH_COOKIE', 'kk_refresh_token'),
        'device' => env('JWT_DEVICE_COOKIE', 'kk_device'),
        'challenge' => env('JWT_CHALLENGE_COOKIE', 'kk_login_challenge'),
        'remember_email' => env('JWT_REMEMBER_EMAIL_COOKIE', 'kk_remember_email'),
    ],

    'cookie' => [
        'secure' => env('JWT_COOKIE_SECURE'),
        'same_site' => env('JWT_COOKIE_SAME_SITE', 'lax'),
        'domain' => env('JWT_COOKIE_DOMAIN'),
        'path' => '/',
    ],

];
