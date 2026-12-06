<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttpsScheme
{
    /**
     * Present the request as the public HTTPS origin.
     *
     * TLS terminates at Cloudflare, but the internal proxy chain reaches
     * Laravel over HTTP on port 80 and reports that port in forwarded headers.
     * Signed links are generated for the public origin without that port, so
     * the scheme, host, and port all have to match before validation.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $appUrl = parse_url((string) config('app.url'));

        if (is_array($appUrl) && ($appUrl['scheme'] ?? null) === 'https' && isset($appUrl['host'])) {
            $port = isset($appUrl['port']) ? (int) $appUrl['port'] : 443;
            $authority = $appUrl['host'].($port === 443 ? '' : ':'.$port);

            $request->server->set('HTTPS', 'on');
            $request->server->set('SERVER_PORT', (string) $port);
            $request->headers->set('Host', $authority);
            $request->headers->set('X-Forwarded-Host', $authority);
            $request->headers->set('X-Forwarded-Port', (string) $port);
            $request->headers->set('X-Forwarded-Proto', 'https');
        }

        return $next($request);
    }
}
