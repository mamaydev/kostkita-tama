<?php

namespace App\Http\Middleware;

use App\Auth\JwtGuard;
use App\Services\JwtService;
use App\Support\JwtCookie;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RefreshJwtToken
{
    public function __construct(
        private readonly JwtService $jwt,
        private readonly JwtCookie $cookies,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $refresh = $request->cookie(config('jwt.cookies.refresh'));

        if (! is_string($refresh) || $refresh === '') {
            return $next($request);
        }

        if (Auth::guard('jwt')->check()) {
            return $next($request);
        }

        $result = $this->jwt->refresh($refresh, $request);

        if ($result === null) {
            $response = $next($request);
            $this->forgetAuthCookies($response);

            return $response;
        }

        // The access cookie is replaced for the rest of this request so the
        // JWT guard can resolve the refreshed identity without caching it for
        // a later request.
        $request->cookies->set((string) config('jwt.cookies.access'), $result['access']);

        $guard = Auth::guard('jwt');

        if ($guard instanceof JwtGuard) {
            $guard->forgetUser();
        }

        $response = $next($request);

        $response->headers->setCookie($this->cookies->make(
            (string) config('jwt.cookies.access'),
            $result['access'],
            (int) config('jwt.access_ttl'),
        ));

        if ($result['refresh'] !== null) {
            $response->headers->setCookie($this->cookies->make(
                (string) config('jwt.cookies.refresh'),
                $result['refresh'],
                (int) config('jwt.refresh_ttl'),
            ));
        }

        return $response;
    }

    private function forgetAuthCookies(Response $response): void
    {
        $response->headers->setCookie($this->cookies->forget(
            (string) config('jwt.cookies.access'),
        ));

        $response->headers->setCookie($this->cookies->forget(
            (string) config('jwt.cookies.refresh'),
        ));
    }
}
