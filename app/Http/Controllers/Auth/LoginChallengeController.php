<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\JwtService;
use App\Services\LoginChallengeService;
use App\Support\JwtCookie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\Response;

class LoginChallengeController extends Controller
{
    public function __construct(
        private readonly LoginChallengeService $challenges,
        private readonly JwtService $jwt,
        private readonly JwtCookie $cookies,
    ) {}

    public function notice(Request $request): InertiaResponse|RedirectResponse
    {
        $challenge = $this->challenges->findForRequest($request);

        if ($challenge === null) {
            return redirect()->route('login');
        }

        $resendAt = $challenge->last_sent_at?->addSeconds(60);
        $waitSeconds = $resendAt !== null && $resendAt->isFuture()
            ? (int) now()->diffInSeconds($resendAt, true)
            : 0;

        return Inertia::render('auth/CheckEmail', [
            'email' => $challenge->email,
            'expiresAt' => $challenge->expires_at->toIso8601String(),
            'deliveryFailed' => $challenge->delivery_failed_at !== null,
            'canResend' => $waitSeconds === 0,
            'resendWaitSeconds' => $waitSeconds,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function resend(Request $request): RedirectResponse
    {
        $challenge = $this->challenges->findForRequest($request);

        if ($challenge === null) {
            return redirect()->route('login');
        }

        if (! $this->challenges->canResend($challenge)) {
            return redirect()
                ->route('login.challenge.notice')
                ->withErrors([
                    'email' => 'Tunggu 60 detik sebelum mengirim ulang tautan masuk.',
                ]);
        }

        if (! $this->challenges->resend($challenge, $request)) {
            return redirect()
                ->route('login.challenge.notice')
                ->withErrors([
                    'email' => 'Email tautan masuk gagal dikirim. Periksa koneksi email server, lalu coba lagi.',
                ]);
        }

        return redirect()
            ->route('login.challenge.notice')
            ->with('status', 'Tautan masuk baru telah dikirim ke email Anda.');
    }

    public function confirm(string $token, Request $request): Response
    {
        $challenge = $this->challenges->confirm($token, $request);

        $response = Inertia::render('auth/ConfirmLogin', [
            'valid' => $challenge !== null,
            'email' => $challenge?->email,
            'token' => $token,
            'message' => $challenge === null
                ? 'Tautan masuk tidak valid, sudah dipakai, atau dibuka di perangkat yang berbeda. Kembali ke halaman masuk untuk memulai lagi.'
                : null,
        ])->toResponse($request);

        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Cache-Control', 'no-store, private');

        if ($challenge === null) {
            $response->setStatusCode(410);
        }

        return $response;
    }

    public function consume(string $token, Request $request): RedirectResponse|Response
    {
        $user = $this->challenges->consume($token, $request);

        if ($user === null) {
            return redirect()
                ->route('login.challenge.confirm', ['token' => $token])
                ->withErrors([
                    'token' => 'Tautan masuk tidak valid atau sudah kedaluwarsa.',
                ]);
        }

        $tokens = $this->jwt->issueSession($user, $request);

        $response = redirect()->route('dashboard');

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
