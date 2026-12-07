<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use App\Services\JwtService;
use App\Support\JwtCookie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

class SecurityController extends Controller
{
    /**
     * Show the user's security settings page.
     */
    public function edit(TwoFactorAuthenticationRequest $request): Response
    {
        $props = [
            'canManageTwoFactor' => Features::canManageTwoFactorAuthentication(),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ];

        if (Features::canManageTwoFactorAuthentication()) {
            $request->ensureStateIsValid();

            $props['twoFactorEnabled'] = $request->user()->hasEnabledTwoFactorAuthentication();
            $props['requiresConfirmation'] = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
        }

        return Inertia::render('settings/Security', $props);
    }

    /**
     * Update the user's password.
     */
    public function update(
        PasswordUpdateRequest $request,
        JwtService $jwt,
        JwtCookie $cookies,
    ): RedirectResponse {
        $user = $request->user();

        $user->update([
            'password' => $request->password,
        ]);

        // Revoke every other device, then keep this browser signed in with a
        // freshly issued JWT for the bumped token version.
        $jwt->revokeAllForUser($user);

        $tokens = $jwt->issueSession($user->refresh(), $request);

        $response = back();

        $response->headers->setCookie($cookies->make(
            (string) config('jwt.cookies.access'),
            $tokens['access'],
            (int) config('jwt.access_ttl'),
        ));
        $response->headers->setCookie($cookies->make(
            (string) config('jwt.cookies.refresh'),
            $tokens['refresh'],
            (int) config('jwt.refresh_ttl'),
        ));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Password updated.')]);

        return $response;
    }
}
