<?php

namespace App\Auth;

use App\Services\JwtService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;

class JwtGuard implements Guard
{
    private ?Authenticatable $user = null;

    private bool $explicitUser = false;

    private ?int $resolvedForRequest = null;

    public function __construct(
        private readonly Application $app,
        private readonly UserProvider $provider,
        private readonly JwtService $jwt,
    ) {}

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function guest(): bool
    {
        return ! $this->check();
    }

    public function user(): ?Authenticatable
    {
        if ($this->explicitUser) {
            return $this->user;
        }

        $request = $this->request();
        $requestId = spl_object_id($request);

        if ($this->resolvedForRequest === $requestId) {
            return $this->user;
        }

        $this->resolvedForRequest = $requestId;
        $this->user = null;

        $token = $request->cookie(config('jwt.cookies.access'));

        if (is_string($token) && $token !== '') {
            $this->user = $this->jwt->userFromAccessToken($token);
        }

        return $this->user;
    }

    public function id(): int|string|null
    {
        return $this->user()?->getAuthIdentifier();
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function validate(array $credentials = []): bool
    {
        $user = $this->provider->retrieveByCredentials($credentials);

        return $user !== null && $this->provider->validateCredentials($user, $credentials);
    }

    public function setUser(Authenticatable $user): static
    {
        $this->user = $user;
        $this->explicitUser = true;
        $this->resolvedForRequest = null;

        return $this;
    }

    public function forgetUser(): static
    {
        $this->user = null;
        $this->explicitUser = false;
        $this->resolvedForRequest = null;

        return $this;
    }

    /**
     * Clear the in-memory identity. Cookie and token revocation is handled by
     * the logout response, which has access to the HTTP response.
     */
    public function logout(): void
    {
        $this->forgetUser();
    }

    public function hasUser(): bool
    {
        return $this->user !== null;
    }

    public function getProvider(): UserProvider
    {
        return $this->provider;
    }

    private function request(): Request
    {
        return $this->app->make('request');
    }
}
