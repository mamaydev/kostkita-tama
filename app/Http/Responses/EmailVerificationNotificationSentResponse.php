<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\EmailVerificationNotificationSentResponse as EmailVerificationNotificationSentResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

class EmailVerificationNotificationSentResponse implements EmailVerificationNotificationSentResponseContract
{
    /**
     * Keep the delivery failure message visible instead of always reporting
     * that a new verification link was sent.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        if ($request->wantsJson()) {
            return new JsonResponse('', 202);
        }

        $failure = $request->hasSession()
            ? $request->session()->get('verification_delivery_error')
            : null;

        return back()->with('status', $failure ?? Fortify::VERIFICATION_LINK_SENT);
    }
}
