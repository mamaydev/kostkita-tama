<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class FlushQueuedCookies
{
    /**
     * The cookie jar is a singleton. In long-lived test processes a queued
     * cookie would otherwise be attached to every later response, so clear the
     * queue once the response has copied it.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        Cookie::flushQueuedCookies();

        return $response;
    }
}
