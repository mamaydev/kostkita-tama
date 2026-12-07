<?php

namespace App\Support;

use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

class JwtCookie
{
    public function make(string $name, string $value, int $minutes, ?string $path = null): SymfonyCookie
    {
        return Cookie::make(
            $name,
            $value,
            $minutes,
            $path ?? (string) config('jwt.cookie.path'),
            config('jwt.cookie.domain'),
            $this->secure(),
            true,
            false,
            (string) config('jwt.cookie.same_site'),
        );
    }

    public function forget(string $name, ?string $path = null): SymfonyCookie
    {
        return Cookie::forget(
            $name,
            $path ?? (string) config('jwt.cookie.path'),
            config('jwt.cookie.domain'),
        );
    }

    public function secure(): bool
    {
        $configured = config('jwt.cookie.secure');

        if ($configured !== null) {
            return (bool) $configured;
        }

        return app()->isProduction() || str_starts_with((string) config('app.url'), 'https://');
    }
}
