<?php

namespace App\Http\Responses;

use App\Models\User;
use App\Services\JwtService;
use App\Support\JwtCookie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\VerifyEmailResponse as VerifyEmailResponseContract;
use Symfony\Component\HttpFoundation\Response;

class VerifyEmailResponse implements VerifyEmailResponseContract
{
    public function __construct(
        private readonly JwtService $jwt,
        private readonly JwtCookie $cookies,
    ) {}

    /**
     * Account verification is also a login: issue the JWT immediately and send
     * the owner to the dashboard instead of asking for a second email link.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        if ($request->wantsJson()) {
            return new JsonResponse('', 204);
        }

        $user = $request->user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->forget('url.intended');
            $request->session()->regenerateToken();
        }

        // The signed link proves email ownership, not that the account may be
        // used. A suspended owner must never trade it for a JWT session.
        if ($user->account_status !== 'active'
            || ! in_array($user->role, ['owner', 'super_admin'], true)) {
            $response = redirect()
                ->route('login')
                ->with('status', 'Akun ini tidak aktif atau tidak memiliki akses. Hubungi administrator KostKita.');

            $response->headers->setCookie($this->cookies->forget(
                (string) config('jwt.cookies.challenge'),
            ));

            return $response;
        }

        $tokens = $this->jwt->issueSession($user, $request);

        $response = redirect()->route('dashboard', ['verified' => 1]);

        $response->headers->setCookie($this->cookies->make(
            (string) config('jwt.cookies.access'),
            $tokens['access'],
            (int) config('jwt.access_ttl'),
        ));
        $response->headers->setCookie($this->cookies->make(
            (string) config('jwt.cookies.refresh'),
            $tokens['refresh'],
            (int) config('jwt.refresh_ttl'),
        ));
        $response->headers->setCookie($this->cookies->forget(
            (string) config('jwt.cookies.challenge'),
        ));

        return $response;
    }
}
