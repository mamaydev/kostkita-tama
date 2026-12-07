<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class DeviceCookie
{
    public function __construct(private readonly JwtCookie $cookies) {}

    public function id(Request $request): string
    {
        $existing = $request->cookie(config('jwt.cookies.device'));

        if (is_string($existing) && preg_match('/\A[a-f0-9]{64}\z/', $existing) === 1) {
            return $existing;
        }

        $id = bin2hex(random_bytes(32));

        Cookie::queue($this->cookies->make(
            (string) config('jwt.cookies.device'),
            $id,
            60 * 24 * 365,
        ));

        $request->cookies->set((string) config('jwt.cookies.device'), $id);

        return $id;
    }

    public function hash(string $id): string
    {
        return hash('sha256', $id);
    }
}
