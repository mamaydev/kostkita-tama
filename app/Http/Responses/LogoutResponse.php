<?php

namespace App\Http\Responses;

use App\Models\User;
use App\Services\JwtService;
use App\Support\JwtCookie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LogoutResponse implements LogoutResponseContract
{
    public function __construct(
        private readonly JwtService $jwt,
        private readonly JwtCookie $cookies,
    ) {}

    /**
     * Log out every device: bump the account token version and revoke all
     * refresh tokens and pending login challenges.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        $user = Auth::guard('jwt')->user();

        if ($user instanceof User) {
            $this->jwt->revokeAllForUser($user);
        }

        Auth::forgetGuards();

        $response = $request->wantsJson()
            ? new JsonResponse('', 204)
            : redirect()->route('login');

        $response->headers->setCookie($this->cookies->forget(
            (string) config('jwt.cookies.access'),
        ));
        $response->headers->setCookie($this->cookies->forget(
            (string) config('jwt.cookies.refresh'),
        ));
        $response->headers->setCookie($this->cookies->forget(
            (string) config('jwt.cookies.challenge'),
        ));

        return $response;
    }
}
