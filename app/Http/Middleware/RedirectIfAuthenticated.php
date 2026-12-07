<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Send owners with a live JWT straight to the dashboard. A stale session
     * left over from the Fortify ceremony is discarded so it cannot keep a
     * browser on the login or registration pages.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        if (Auth::guard('jwt')->check()) {
            return redirect()->route('dashboard');
        }

        if ($request->hasSession() && Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            Auth::guard('web')->logout();
            $request->session()->regenerateToken();
        }

        return $next($request);
    }
}
