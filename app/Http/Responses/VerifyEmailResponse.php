<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\VerifyEmailResponse as VerifyEmailResponseContract;
use Symfony\Component\HttpFoundation\Response;

class VerifyEmailResponse implements VerifyEmailResponseContract
{
    /**
     * Send the owner to the dashboard after verification.
     *
     * Fortify's default response honors the session's intended URL. A stale
     * intended URL of /email/verify makes a successful verification look like
     * it failed because the owner lands back on the verification notice.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        if ($request->wantsJson()) {
            return new JsonResponse('', 204);
        }

        if ($request->hasSession()) {
            $request->session()->forget('url.intended');
        }

        return redirect()->route('dashboard', ['verified' => 1]);
    }
}
