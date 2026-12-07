<?php

namespace App\Services;

use App\Models\LoginChallenge;
use App\Models\User;
use App\Notifications\LoginChallengeNotification;
use App\Support\DeviceCookie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Throwable;

class LoginChallengeService
{
    public function __construct(
        private readonly JwtService $jwt,
        private readonly DeviceCookie $devices,
    ) {}

    /**
     * @return array{0: LoginChallenge, 1: string}
     */
    public function create(User $user, Request $request): array
    {
        $deviceHash = $this->devices->hash($this->devices->id($request));

        return DB::transaction(function () use ($user, $deviceHash, $request): array {
            LoginChallenge::query()
                ->where('user_id', $user->getKey())
                ->where('device_hash', $deviceHash)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            $plain = $this->jwt->randomToken();

            $challenge = LoginChallenge::query()->create([
                'user_id' => $user->getKey(),
                'token_hash' => $this->jwt->hashToken($plain),
                'jwt_version' => (int) $user->jwt_version,
                'device_hash' => $deviceHash,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
                'expires_at' => now()->addMinutes((int) config('jwt.challenge_ttl')),
                'last_sent_at' => now(),
            ]);

            return [$challenge, $plain];
        });
    }

    public function send(LoginChallenge $challenge, string $plainToken): bool
    {
        try {
            Notification::send($challenge->user, new LoginChallengeNotification($challenge, $plainToken));

            $challenge->forceFill(['delivery_failed_at' => null])->save();

            return true;
        } catch (Throwable $exception) {
            Log::error('Login challenge email delivery failed.', [
                'user_id' => $challenge->user_id,
                'challenge_id' => $challenge->getKey(),
                'exception' => $exception,
            ]);

            $challenge->forceFill(['delivery_failed_at' => now()])->save();

            return false;
        }
    }

    public function findForRequest(Request $request): ?LoginChallenge
    {
        $id = $request->cookie(config('jwt.cookies.challenge'));

        if (! is_numeric($id)) {
            return null;
        }

        $challenge = LoginChallenge::query()->find((int) $id);

        if ($challenge === null) {
            return null;
        }

        $deviceHash = $this->devices->hash($this->devices->id($request));

        return hash_equals($challenge->device_hash, $deviceHash) ? $challenge : null;
    }

    public function canResend(LoginChallenge $challenge): bool
    {
        return $challenge->consumed_at === null
            && ($challenge->last_sent_at === null
                || $challenge->last_sent_at->lte(now()->subSeconds(60)));
    }

    public function resend(LoginChallenge $challenge, Request $request): bool
    {
        if (! $this->canResend($challenge)) {
            return false;
        }

        $plain = $this->jwt->randomToken();

        $challenge->forceFill([
            'token_hash' => $this->jwt->hashToken($plain),
            'jwt_version' => (int) $challenge->user->jwt_version,
            'email' => $challenge->user->email,
            'expires_at' => now()->addMinutes((int) config('jwt.challenge_ttl')),
            'last_sent_at' => now(),
            'delivery_failed_at' => null,
        ])->save();

        return $this->send($challenge, $plain);
    }

    public function confirm(string $plainToken, Request $request): ?LoginChallenge
    {
        $challenge = LoginChallenge::query()
            ->where('token_hash', $this->jwt->hashToken($plainToken))
            ->first();

        if (! $challenge || ! $this->isUsable($challenge, $request)) {
            return null;
        }

        return $challenge;
    }

    public function consume(string $plainToken, Request $request): ?User
    {
        return DB::transaction(function () use ($plainToken, $request): ?User {
            $challenge = LoginChallenge::query()
                ->where('token_hash', $this->jwt->hashToken($plainToken))
                ->lockForUpdate()
                ->first();

            if (! $challenge || ! $this->isUsable($challenge, $request)) {
                return null;
            }

            $user = $challenge->user;

            if ($user->account_status !== 'active') {
                return null;
            }

            $challenge->forceFill(['consumed_at' => now()])->save();

            return $user;
        });
    }

    private function isUsable(LoginChallenge $challenge, Request $request): bool
    {
        if ($challenge->consumed_at !== null || $challenge->expires_at->isPast()) {
            return false;
        }

        $deviceHash = $this->devices->hash($this->devices->id($request));

        if (! hash_equals($challenge->device_hash, $deviceHash)) {
            return false;
        }

        $user = $challenge->user;

        if ($challenge->email !== $user->email) {
            return false;
        }

        return (int) $challenge->jwt_version === (int) $user->jwt_version;
    }
}
