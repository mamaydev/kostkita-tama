<?php

namespace App\Http\Responses;

use App\Models\User;
use App\Services\LoginChallengeStarter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse as TwoFactorLoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorLoginResponse implements TwoFactorLoginResponseContract
{
    public function __construct(private readonly LoginChallengeStarter $starter) {}

    /**
     * The password step already proved the first factor. After a valid TOTP or
     * recovery code the owner still has to pass the email challenge.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        $user = Auth::guard(config('fortify.guard'))->user();

        if ($request->wantsJson()) {
            Auth::guard(config('fortify.guard'))->logout();

            return new JsonResponse('', 204);
        }

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        $remember = $request->hasSession()
            && (bool) $request->session()->get('login.remember', false);

        return $this->starter->start($user, $request, $remember);
    }
}
