<?php

namespace App\Http\Responses;

use App\Models\User;
use App\Services\LoginChallengeStarter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function __construct(private readonly LoginChallengeStarter $starter) {}

    /**
     * Send a verified owner to the email challenge, and an unverified owner to
     * the account verification notice.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        $user = Auth::guard(config('fortify.guard'))->user();

        if ($request->wantsJson()) {
            Auth::guard(config('fortify.guard'))->logout();

            return new JsonResponse(['two_factor' => false]);
        }

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        return $this->starter->start($user, $request, $request->boolean('remember'));
    }
}
