<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttpsScheme
{
    /**
     * Treat incoming requests as HTTPS when the public application URL is HTTPS.
     *
     * TLS terminates at Cloudflare, but the internal proxy chain may report
     * "http" to Laravel. Signed links and redirects must use the public HTTPS
     * origin or every verification link is rejected as an invalid signature.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            $request->server->set('HTTPS', 'on');
            $request->headers->set('X-Forwarded-Proto', 'https');
        }

        return $next($request);
    }
}
