<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BridgeJwtToSessionGuard
{
    /**
     * Make the JWT identity available to Fortify routes that still resolve the
     * session guard. The bridge is request-scoped: it never writes the user to
     * the session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bridged = false;

        if (Auth::guard('web')->guest()) {
            $user = Auth::guard('jwt')->user();

            if ($user !== null) {
                Auth::guard('web')->setUser($user);
                $bridged = true;
            }
        }

        $response = $next($request);

        if ($bridged) {
            Auth::guard('web')->forgetUser();
        }

        return $response;
    }
}
