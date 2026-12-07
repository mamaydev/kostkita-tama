<?php

namespace App\Services;

use App\Models\LoginChallenge;
use App\Models\RefreshToken;
use App\Models\User;
use App\Support\DeviceCookie;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use stdClass;
use Throwable;

class JwtService
{
    private ?string $cachedSecret = null;

    public function __construct(private readonly DeviceCookie $devices) {}

    /**
     * Issue a fresh access token and a fresh refresh token.
     *
     * @return array{access: string, refresh: string}
     */
    public function issueSession(User $user, Request $request): array
    {
        return [
            'access' => $this->issueAccessToken($user),
            'refresh' => $this->issueRefreshToken($user, $request),
        ];
    }

    public function issueAccessToken(User $user): string
    {
        $now = time();

        return JWT::encode([
            'iss' => (string) config('jwt.issuer'),
            'aud' => (string) config('jwt.audience'),
            'sub' => (string) $user->getKey(),
            'ver' => (int) $user->jwt_version,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + ((int) config('jwt.access_ttl') * 60),
            'jti' => (string) Str::uuid(),
        ], $this->secret(), 'HS256');
    }

    public function issueRefreshToken(User $user, Request $request): string
    {
        $plain = $this->randomToken();

        RefreshToken::query()->create([
            'user_id' => $user->getKey(),
            'token_hash' => $this->hashToken($plain),
            'jwt_version' => (int) $user->jwt_version,
            'device_hash' => $this->deviceHash($request),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
            'expires_at' => now()->addMinutes((int) config('jwt.refresh_ttl')),
        ]);

        return $plain;
    }

    /**
     * Validate an access token and return its claims.
     */
    public function validateAccessToken(string $token): ?stdClass
    {
        try {
            JWT::$leeway = (int) config('jwt.leeway');
            $claims = JWT::decode($token, new Key($this->secret(), 'HS256'));

            $issuer = $claims->iss ?? null;
            $audience = $claims->aud ?? null;

            if (! is_string($issuer) || ! is_string($audience)) {
                return null;
            }

            if (! hash_equals((string) config('jwt.issuer'), $issuer)) {
                return null;
            }

            if (! hash_equals((string) config('jwt.audience'), $audience)) {
                return null;
            }

            if (! isset($claims->sub, $claims->ver) || ! is_numeric($claims->ver)) {
                return null;
            }

            return $claims;
        } catch (ExpiredException) {
            return null;
        } catch (Throwable $exception) {
            Log::warning('JWT access token rejected.', [
                'reason' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    public function userFromAccessToken(string $token): ?User
    {
        $claims = $this->validateAccessToken($token);

        if ($claims === null || ! is_numeric($claims->sub)) {
            return null;
        }

        $user = User::query()->find((int) $claims->sub);

        if (! $user || (int) $user->jwt_version !== (int) $claims->ver) {
            return null;
        }

        return $user;
    }

    /**
     * Rotate a refresh token and issue a new access token.
     *
     * @return array{user: User, access: string, refresh: string|null}|null
     */
    public function refresh(string $plainRefreshToken, Request $request): ?array
    {
        $hash = $this->hashToken($plainRefreshToken);

        return DB::transaction(function () use ($hash, $request): ?array {
            $token = RefreshToken::query()
                ->where('token_hash', $hash)
                ->lockForUpdate()
                ->first();

            if (! $token) {
                return null;
            }

            $user = User::query()->find($token->user_id);

            if (! $user
                || (int) $user->jwt_version !== (int) $token->jwt_version
                || $user->account_status !== 'active'
                || $token->expires_at->isPast()) {
                return null;
            }

            if ($token->device_hash !== null
                && ! hash_equals($token->device_hash, $this->deviceHash($request))) {
                return null;
            }

            if ($token->revoked_at !== null) {
                return $this->handleRevokedRefresh($token, $user, $request);
            }

            return $this->rotateRefresh($token, $user, $request);
        });
    }

    /**
     * Revoke every access and refresh token for the account.
     */
    public function revokeAllForUser(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $user->increment('jwt_version');
            $user->refresh();

            RefreshToken::query()
                ->where('user_id', $user->getKey())
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

            LoginChallenge::query()
                ->where('user_id', $user->getKey())
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);
        });
    }

    public function prune(): void
    {
        RefreshToken::query()
            ->where('expires_at', '<', now()->subDays(7))
            ->delete();

        LoginChallenge::query()
            ->where('expires_at', '<', now()->subDays(7))
            ->delete();
    }

    public function randomToken(): string
    {
        return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
    }

    public function hashToken(string $plain): string
    {
        return hash('sha256', $plain);
    }

    /**
     * @return array{user: User, access: string, refresh: string}
     */
    private function rotateRefresh(RefreshToken $token, User $user, Request $request): array
    {
        $plain = $this->randomToken();

        $replacement = RefreshToken::query()->create([
            'user_id' => $user->getKey(),
            'token_hash' => $this->hashToken($plain),
            'jwt_version' => (int) $user->jwt_version,
            'device_hash' => $token->device_hash ?? $this->deviceHash($request),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
            'expires_at' => now()->addMinutes((int) config('jwt.refresh_ttl')),
        ]);

        $token->forceFill([
            'revoked_at' => now(),
            'replaced_by_id' => $replacement->getKey(),
        ])->save();

        return [
            'user' => $user,
            'access' => $this->issueAccessToken($user),
            'refresh' => $plain,
        ];
    }

    /**
     * Accept a concurrent refresh inside the grace window. A reuse outside
     * that window revokes the whole device chain.
     *
     * @return array{user: User, access: string, refresh: null}|null
     */
    private function handleRevokedRefresh(RefreshToken $token, User $user, Request $request): ?array
    {
        $withinGrace = $token->revoked_at !== null
            && $token->revoked_at->gt(now()->subSeconds((int) config('jwt.refresh_grace')));

        if ($withinGrace && $token->replaced_by_id !== null) {
            $replacement = RefreshToken::query()->find($token->replaced_by_id);

            if ($replacement
                && $replacement->revoked_at === null
                && ! $replacement->expires_at->isPast()
                && (int) $replacement->jwt_version === (int) $user->jwt_version) {
                return [
                    'user' => $user,
                    'access' => $this->issueAccessToken($user),
                    'refresh' => null,
                ];
            }
        }

        RefreshToken::query()
            ->where('user_id', $user->getKey())
            ->where('device_hash', $token->device_hash)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        Log::warning('JWT refresh token reuse detected.', [
            'user_id' => $user->getKey(),
            'device_hash' => $token->device_hash,
            'ip_address' => $request->ip(),
        ]);

        return null;
    }

    private function deviceHash(Request $request): string
    {
        return $this->devices->hash($this->devices->id($request));
    }

    private function secret(): string
    {
        if ($this->cachedSecret !== null) {
            return $this->cachedSecret;
        }

        $configured = config('jwt.secret');

        if (is_string($configured) && trim($configured) !== '') {
            $secret = str_starts_with($configured, 'base64:')
                ? base64_decode(substr($configured, 7), true)
                : $configured;

            if (! is_string($secret) || strlen($secret) < 32) {
                throw new RuntimeException('JWT_SECRET must be at least 32 bytes.');
            }

            return $this->cachedSecret = $secret;
        }

        $appKey = (string) config('app.key');

        if (str_starts_with($appKey, 'base64:')) {
            $appKey = (string) base64_decode(substr($appKey, 7), true);
        }

        if ($appKey === '') {
            throw new RuntimeException('APP_KEY is required to derive the JWT secret.');
        }

        return $this->cachedSecret = hash_hkdf('sha256', $appKey, 32, 'kostkita-jwt-v1');
    }
}
