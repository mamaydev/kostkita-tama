<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UseWebGuardForEmailVerification
{
    /**
     * Verification links are signed for a specific user, so they may be opened
     * in a browser that does not hold a session yet. Resolve that user for the
     * request so Fortify's auth:web middleware can process the signed link.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $resolved = false;

        if ($request->routeIs('verification.verify')
            && Auth::guard('web')->guest()
            && is_numeric($request->route('id'))) {
            $user = User::query()->find((int) $request->route('id'));

            if ($user !== null) {
                Auth::guard('web')->setUser($user);
                $resolved = true;
            }
        }

        $response = $next($request);

        if ($resolved) {
            Auth::guard('web')->forgetUser();
        }

        return $response;
    }
}
