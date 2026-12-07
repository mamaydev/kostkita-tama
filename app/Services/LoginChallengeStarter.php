<?php

namespace App\Services;

use App\Models\User;
use App\Support\JwtCookie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LoginChallengeStarter
{
    public function __construct(
        private readonly LoginChallengeService $challenges,
        private readonly JwtCookie $cookies,
    ) {}

    /**
     * Start the second login factor for a verified owner, or send the account
     * verification email for an owner who has not verified their address yet.
     */
    public function start(User $user, Request $request, bool $remember): Response
    {
        $this->rememberEmail($request, $user, $remember);

        if (! $user->hasVerifiedEmail()) {
            return $this->startVerification($user, $request);
        }

        [$challenge, $token] = $this->challenges->create($user, $request);
        $sent = $this->challenges->send($challenge, $token);

        // The Fortify session only carried the password and 2FA ceremony. It
        // must not survive as an application session after the challenge.
        Auth::guard(config('fortify.guard'))->logout();

        if ($request->hasSession()) {
            $request->session()->forget(['url.intended', 'login.id', 'login.remember']);
            $request->session()->regenerateToken();
        }

        Cookie::queue($this->cookies->make(
            (string) config('jwt.cookies.challenge'),
            (string) $challenge->getKey(),
            60,
        ));

        if (! $sent) {
            return redirect()
                ->route('login.challenge.notice')
                ->withErrors([
                    'email' => 'Email tautan masuk gagal dikirim. Periksa koneksi email server, lalu kirim ulang dari halaman ini.',
                ]);
        }

        return redirect()->route('login.challenge.notice');
    }

    private function startVerification(User $user, Request $request): Response
    {
        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            Log::error('Email verification delivery failed during login.', [
                'user_id' => $user->getKey(),
                'exception' => $exception,
            ]);

            if ($request->hasSession()) {
                $request->session()->flash(
                    'verification_delivery_error',
                    'Email verifikasi belum terkirim. Periksa konfigurasi email server, lalu kirim ulang dari halaman verifikasi.',
                );
            }
        }

        $status = $request->hasSession()
            ? (string) ($request->session()->get('verification_delivery_error')
                ?? 'Kami mengirim tautan verifikasi ke email Anda. Setelah tautan diklik, Anda langsung masuk ke dashboard.')
            : 'Kami mengirim tautan verifikasi ke email Anda. Setelah tautan diklik, Anda langsung masuk ke dashboard.';

        return redirect()->route('verification.notice')->with('status', $status);
    }

    private function rememberEmail(Request $request, User $user, bool $remember): void
    {
        $name = (string) config('jwt.cookies.remember_email');

        Cookie::queue($remember
            ? $this->cookies->make($name, $user->email, 60 * 24 * 365)
            : $this->cookies->forget($name));
    }
}
