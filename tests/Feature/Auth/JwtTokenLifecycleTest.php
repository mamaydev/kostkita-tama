<?php

namespace Tests\Feature\Auth;

use App\Models\LoginChallenge;
use App\Models\RefreshToken;
use App\Models\User;
use App\Services\JwtService;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class JwtTokenLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_access_token_expires_after_eight_hours(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, $this->request());

        try {
            JWT::$timestamp = time() + (9 * 3600);

            $this->assertNull($jwt->userFromAccessToken($tokens['access']));
        } finally {
            JWT::$timestamp = null;
        }
    }

    public function test_refresh_token_rotates_and_slides_for_twelve_hours(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $request = $this->request();
        $tokens = $jwt->issueSession($owner, $request);

        $this->travel(7)->hours();

        $first = $jwt->refresh($tokens['refresh'], $request);

        $this->assertNotNull($first);
        $this->assertNotSame($tokens['refresh'], $first['refresh']);
        $this->assertSame($owner->id, $first['user']->id);

        $this->travel(11)->hours();

        $second = $jwt->refresh($first['refresh'], $request);

        $this->assertNotNull($second);
        $this->assertSame($owner->id, $second['user']->id);

        $this->travel(13)->hours();

        $this->assertNull($jwt->refresh($second['refresh'], $request));
    }

    public function test_refresh_reuse_inside_the_grace_window_returns_access_without_rotating(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $request = $this->request();
        $tokens = $jwt->issueSession($owner, $request);

        $first = $jwt->refresh($tokens['refresh'], $request);

        $this->assertNotNull($first);

        $reuse = $jwt->refresh($tokens['refresh'], $request);

        $this->assertNotNull($reuse);
        $this->assertNull($reuse['refresh']);
        $this->assertSame($owner->id, $reuse['user']->id);

        $this->assertSame($owner->id, $jwt->refresh($first['refresh'], $request)['user']->id);
    }

    public function test_refresh_reuse_outside_the_grace_window_revokes_the_device_chain(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $request = $this->request();
        $tokens = $jwt->issueSession($owner, $request);

        $first = $jwt->refresh($tokens['refresh'], $request);

        $this->assertNotNull($first);

        $this->travel(2)->minutes();

        $this->assertNull($jwt->refresh($tokens['refresh'], $request));
        $this->assertNull($jwt->refresh($first['refresh'], $request));
        $this->assertSame(0, RefreshToken::query()->whereNull('revoked_at')->count());
    }

    public function test_expired_access_token_is_refreshed_silently_on_the_next_request(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $request = $this->request();

        // Issue an already-expired access token while keeping the refresh
        // token valid, mirroring a browser that opens after eight hours.
        config(['jwt.access_ttl' => -1]);
        $tokens = $jwt->issueSession($owner, $request);
        config(['jwt.access_ttl' => 480]);

        $device = (string) $request->cookie('kk_device');

        $response = $this->withCookie('kk_access_token', $tokens['access'])
            ->withCookie('kk_refresh_token', $tokens['refresh'])
            ->withCookie('kk_device', $device)
            ->get('/dashboard');

        $response->assertRedirect('/owner');
        $response->assertCookie('kk_access_token');
        $response->assertCookie('kk_refresh_token');

        $newAccess = $this->cookieValue($response, 'kk_access_token');
        $newRefresh = $this->cookieValue($response, 'kk_refresh_token');

        $this->assertSame($owner->id, $jwt->userFromAccessToken($newAccess)?->id);
        $this->assertNotSame($tokens['refresh'], $newRefresh);
        $this->assertDatabaseHas('refresh_tokens', [
            'user_id' => $owner->id,
            'revoked_at' => null,
        ]);
        $this->assertDatabaseMissing('refresh_tokens', [
            'token_hash' => $jwt->hashToken($tokens['refresh']),
            'revoked_at' => null,
        ]);
    }

    public function test_expired_refresh_token_requires_a_new_login_challenge(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $request = $this->request();
        $tokens = $jwt->issueSession($owner, $request);
        $device = (string) $request->cookie('kk_device');

        $this->travel(13)->hours();

        try {
            JWT::$timestamp = time() + (13 * 3600);

            $response = $this->withCookie('kk_access_token', $tokens['access'])
                ->withCookie('kk_refresh_token', $tokens['refresh'])
                ->withCookie('kk_device', $device)
                ->get('/dashboard');
        } finally {
            JWT::$timestamp = null;
        }

        $response->assertRedirect('/login');
        $response->assertCookieExpired('kk_access_token');
        $response->assertCookieExpired('kk_refresh_token');
    }

    public function test_access_token_with_a_wrong_audience_is_rejected(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, $this->request());

        config(['jwt.audience' => 'another-app']);

        $this->assertNull($jwt->userFromAccessToken($tokens['access']));
    }

    public function test_access_token_with_a_wrong_issuer_is_rejected(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, $this->request());

        config(['jwt.issuer' => 'https://another.example.test']);

        $this->assertNull($jwt->userFromAccessToken($tokens['access']));
    }

    public function test_tampered_access_token_is_rejected(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, $this->request());

        $tampered = ($tokens['access'][0] === 'a' ? 'b' : 'a').substr($tokens['access'], 1);

        $this->assertNull($jwt->userFromAccessToken($tampered));
    }

    public function test_access_token_from_an_older_token_version_is_rejected(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, $this->request());

        $owner->increment('jwt_version');

        $this->assertNull($jwt->userFromAccessToken($tokens['access']));
    }

    public function test_prune_deletes_only_stale_tokens_and_challenges(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);

        $staleRefresh = RefreshToken::query()->create([
            'user_id' => $owner->id,
            'token_hash' => str_repeat('a', 64),
            'jwt_version' => 0,
            'device_hash' => str_repeat('b', 64),
            'expires_at' => now()->subDays(8),
        ]);
        $freshRefresh = RefreshToken::query()->create([
            'user_id' => $owner->id,
            'token_hash' => str_repeat('c', 64),
            'jwt_version' => 0,
            'device_hash' => str_repeat('d', 64),
            'expires_at' => now()->addHour(),
        ]);
        $staleChallenge = LoginChallenge::query()->create([
            'user_id' => $owner->id,
            'token_hash' => str_repeat('e', 64),
            'jwt_version' => 0,
            'device_hash' => str_repeat('f', 64),
            'email' => $owner->email,
            'expires_at' => now()->subDays(8),
        ]);
        $freshChallenge = LoginChallenge::query()->create([
            'user_id' => $owner->id,
            'token_hash' => str_repeat('g', 64),
            'jwt_version' => 0,
            'device_hash' => str_repeat('h', 64),
            'email' => $owner->email,
            'expires_at' => now()->addHour(),
        ]);

        $jwt->prune();

        $this->assertModelMissing($staleRefresh);
        $this->assertModelExists($freshRefresh);
        $this->assertModelMissing($staleChallenge);
        $this->assertModelExists($freshChallenge);
    }

    private function verifiedOwner(): User
    {
        return User::factory()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);
    }

    private function request(): Request
    {
        /** @var Request $request */
        $request = app('request');

        return $request;
    }

    private function cookieValue(TestResponse $response, string $name): string
    {
        $cookie = $response->getCookie($name, true);

        $this->assertNotNull($cookie, "Missing cookie [{$name}].");

        return (string) $cookie->getValue();
    }
}
