<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Symfony\Component\HttpFoundation\Response;

class RegisterResponse implements RegisterResponseContract
{
    /**
     * Log the owner out after registration so they can verify their email and
     * then sign in through the login page.
     */
    public function toResponse($request): Response
    {
        /** @var Request $request */
        if ($request->wantsJson()) {
            return new JsonResponse('', 201);
        }

        $status = $request->hasSession()
            ? (string) ($request->session()->get('verification_delivery_error')
                ?? $request->session()->get('status', ''))
            : '';

        Auth::guard(config('fortify.guard'))->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()
            ->route('login')
            ->with('status', $status !== ''
                ? $status
                : 'Akun berhasil dibuat. Cek email Anda dan klik tautan verifikasi. Setelah diklik, Anda langsung masuk ke dashboard.');
    }
}
