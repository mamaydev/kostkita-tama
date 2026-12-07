<?php

namespace Tests\Feature\Auth;

use App\Actions\Fortify\ResetUserPassword;
use App\Models\LoginChallenge;
use App\Models\RefreshToken;
use App\Models\User;
use App\Notifications\LoginChallengeNotification;
use App\Services\JwtService;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Notifications\Dispatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use RuntimeException;
use Tests\TestCase;

class JwtLoginFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_starts_an_email_challenge_without_issuing_a_jwt(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();

        $response = $this->login($owner, remember: true);

        $response->assertRedirect('/login/check-email');
        $response->assertCookieMissing('kk_access_token');
        $response->assertCookieMissing('kk_refresh_token');
        $response->assertCookie('kk_device');
        $response->assertCookie('kk_remember_email', $owner->email);
        $this->assertGuest('web');
        $this->assertDatabaseCount('refresh_tokens', 0);
        $this->assertDatabaseCount('login_challenges', 1);
        Notification::assertSentTo($owner, LoginChallengeNotification::class);

        $this->withCookie('kk_remember_email', $owner->email)
            ->get('/login')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/Login')
                ->where('rememberedEmail', $owner->email));
    }

    public function test_challenge_link_requires_confirmation_before_issuing_a_jwt(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();
        $login = $this->login($owner);
        $token = $this->notificationToken($owner);
        $device = $this->cookieValue($login, 'kk_device');

        $this->withCookie('kk_device', $device)
            ->get('/login/challenge/'.$token)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/ConfirmLogin')
                ->where('valid', true)
                ->where('email', $owner->email)
                ->where('token', $token));

        $this->assertNull(LoginChallenge::query()->firstOrFail()->consumed_at);
        $this->assertDatabaseCount('refresh_tokens', 0);
    }

    public function test_confirming_the_challenge_issues_jwt_cookies_and_reaches_the_dashboard(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();
        $login = $this->login($owner);
        $token = $this->notificationToken($owner);
        $device = $this->cookieValue($login, 'kk_device');

        $response = $this->withCookie('kk_device', $device)
            ->post('/login/challenge/'.$token);

        $response->assertRedirect('/dashboard');
        $response->assertCookie('kk_access_token');
        $response->assertCookie('kk_refresh_token');
        $response->assertCookieExpired('kk_login_challenge');

        $access = $this->cookieValue($response, 'kk_access_token');
        $refresh = $this->cookieValue($response, 'kk_refresh_token');

        $this->assertSame($owner->id, app(JwtService::class)->userFromAccessToken($access)?->id);
        $this->assertDatabaseHas('refresh_tokens', [
            'user_id' => $owner->id,
            'revoked_at' => null,
        ]);
        $this->assertNotNull(LoginChallenge::query()->firstOrFail()->consumed_at);

        $this->withCookie('kk_access_token', $access)
            ->withCookie('kk_refresh_token', $refresh)
            ->withCookie('kk_device', $device)
            ->get('/dashboard')
            ->assertRedirect('/owner');
    }

    public function test_challenge_is_bound_to_the_originating_device(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();
        $login = $this->login($owner);
        $token = $this->notificationToken($owner);
        $device = $this->cookieValue($login, 'kk_device');
        $otherDevice = str_repeat('a', 64);

        $this->withCookie('kk_device', $otherDevice)
            ->get('/login/challenge/'.$token)
            ->assertStatus(410)
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/ConfirmLogin')
                ->where('valid', false));

        $this->withCookie('kk_device', $otherDevice)
            ->post('/login/challenge/'.$token)
            ->assertRedirect('/login/challenge/'.$token)
            ->assertCookieMissing('kk_access_token');

        $this->assertNull(LoginChallenge::query()->firstOrFail()->consumed_at);

        $this->withCookie('kk_device', $device)
            ->post('/login/challenge/'.$token)
            ->assertRedirect('/dashboard')
            ->assertCookie('kk_access_token');
    }

    public function test_challenge_link_is_single_use(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();
        $login = $this->login($owner);
        $token = $this->notificationToken($owner);
        $device = $this->cookieValue($login, 'kk_device');

        $this->withCookie('kk_device', $device)
            ->post('/login/challenge/'.$token)
            ->assertRedirect('/dashboard');

        $this->withCookie('kk_device', $device)
            ->post('/login/challenge/'.$token)
            ->assertRedirect('/login/challenge/'.$token)
            ->assertCookieMissing('kk_access_token');
    }

    public function test_challenge_link_expires_after_fifteen_minutes(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();
        $login = $this->login($owner);
        $token = $this->notificationToken($owner);
        $device = $this->cookieValue($login, 'kk_device');

        $this->travel(16)->minutes();

        $this->withCookie('kk_device', $device)
            ->get('/login/challenge/'.$token)
            ->assertStatus(410)
            ->assertInertia(fn (Assert $page) => $page->where('valid', false));

        $this->withCookie('kk_device', $device)
            ->post('/login/challenge/'.$token)
            ->assertRedirect('/login/challenge/'.$token)
            ->assertCookieMissing('kk_access_token');
    }

    public function test_resend_rotates_the_token_and_enforces_the_cooldown(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();
        $login = $this->login($owner);
        $token = $this->notificationToken($owner);
        $device = $this->cookieValue($login, 'kk_device');
        $challengeCookie = $this->cookieValue($login, 'kk_login_challenge');

        $this->withCookie('kk_device', $device)
            ->withCookie('kk_login_challenge', $challengeCookie)
            ->post('/login/check-email/resend')
            ->assertRedirect('/login/check-email')
            ->assertSessionHasErrors('email');

        $this->travel(61)->seconds();

        $this->withCookie('kk_device', $device)
            ->withCookie('kk_login_challenge', $challengeCookie)
            ->post('/login/check-email/resend')
            ->assertRedirect('/login/check-email')
            ->assertSessionHas('status');

        $newToken = Notification::sent($owner, LoginChallengeNotification::class)->last()->token;

        $this->assertNotSame($token, $newToken);

        $this->withCookie('kk_device', $device)
            ->get('/login/challenge/'.$token)
            ->assertStatus(410);

        $this->withCookie('kk_device', $device)
            ->get('/login/challenge/'.$newToken)
            ->assertOk();
    }

    public function test_email_delivery_failure_blocks_login_and_allows_resend(): void
    {
        $this->swapNotificationDispatcherThatFails();
        $owner = $this->verifiedOwner();

        $response = $this->login($owner);

        $response->assertRedirect('/login/check-email');
        $response->assertSessionHasErrors('email');
        $response->assertCookieMissing('kk_access_token');
        $this->assertNotNull(LoginChallenge::query()->firstOrFail()->delivery_failed_at);

        $challenge = LoginChallenge::query()->firstOrFail();
        $device = $this->cookieValue($response, 'kk_device');
        $challengeCookie = $this->cookieValue($response, 'kk_login_challenge');

        $this->withCookie('kk_device', $device)
            ->withCookie('kk_login_challenge', $challengeCookie)
            ->get('/login/check-email')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/CheckEmail')
                ->where('deliveryFailed', true)
                ->where('email', $owner->email));

        $this->travel(61)->seconds();
        Notification::fake();

        $this->withCookie('kk_device', $device)
            ->withCookie('kk_login_challenge', $challengeCookie)
            ->post('/login/check-email/resend')
            ->assertRedirect('/login/check-email')
            ->assertSessionHas('status');

        $this->assertNull($challenge->fresh()->delivery_failed_at);
        Notification::assertSentTo($owner, LoginChallengeNotification::class);
    }

    public function test_remember_email_is_controlled_by_the_checkbox(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();

        $this->login($owner, remember: false)
            ->assertCookieExpired('kk_remember_email');

        $this->login($owner, remember: true)
            ->assertCookie('kk_remember_email', $owner->email);
    }

    public function test_active_jwt_redirects_the_login_and_register_pages_to_the_dashboard(): void
    {
        $owner = $this->verifiedOwner();
        $tokens = app(JwtService::class)->issueSession($owner, app('request'));

        $this->withCookie('kk_access_token', $tokens['access'])
            ->get('/login')
            ->assertRedirect('/dashboard');

        $this->withCookie('kk_access_token', $tokens['access'])
            ->get('/register')
            ->assertRedirect('/dashboard');
    }

    public function test_logout_revokes_every_device_and_keeps_the_remembered_email(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);

        $first = $jwt->issueSession($owner, app('request'));
        $second = $jwt->issueSession($owner, app('request'));

        $response = $this->withCookie('kk_access_token', $first['access'])
            ->withCookie('kk_refresh_token', $first['refresh'])
            ->withCookie('kk_remember_email', $owner->email)
            ->post('/logout');

        $response->assertRedirect('/login');
        $response->assertCookieExpired('kk_access_token');
        $response->assertCookieExpired('kk_refresh_token');
        $response->assertCookieExpired('kk_login_challenge');
        $this->assertNull($response->getCookie('kk_remember_email', false));

        $this->assertSame(1, $owner->fresh()->jwt_version);
        $this->assertSame(0, RefreshToken::query()->whereNull('revoked_at')->count());
        $this->assertNull($jwt->userFromAccessToken($first['access']));
        $this->assertNull($jwt->userFromAccessToken($second['access']));
        $this->assertNull($jwt->refresh($second['refresh'], app('request')));
    }

    public function test_password_reset_revokes_every_session(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, app('request'));

        app(ResetUserPassword::class)->reset($owner, [
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $this->assertSame(1, $owner->fresh()->jwt_version);
        $this->assertSame(0, RefreshToken::query()->whereNull('revoked_at')->count());
        $this->assertNull($jwt->userFromAccessToken($tokens['access']));
        $this->assertNull($jwt->refresh($tokens['refresh'], app('request')));
    }

    public function test_suspending_an_owner_revokes_every_session(): void
    {
        $owner = $this->verifiedOwner();
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'account_status' => 'active',
        ]);
        $jwt = app(JwtService::class);
        $tokens = $jwt->issueSession($owner, app('request'));

        $this->actingAs($admin)
            ->post(route('platform.owners.suspend', $owner), [
                'reason' => 'Pelanggaran ketentuan',
                'confirmation' => '1',
            ])
            ->assertRedirect();

        $this->assertSame('suspended', $owner->fresh()->account_status);
        $this->assertSame(1, $owner->fresh()->jwt_version);
        $this->assertSame(0, RefreshToken::query()->whereNull('revoked_at')->count());
        $this->assertNull($jwt->userFromAccessToken($tokens['access']));
    }

    public function test_settings_password_change_keeps_only_the_current_browser_signed_in(): void
    {
        $owner = $this->verifiedOwner();
        $jwt = app(JwtService::class);
        $current = $jwt->issueSession($owner, app('request'));
        $other = $jwt->issueSession($owner, app('request'));

        $response = $this->withCookie('kk_access_token', $current['access'])
            ->withCookie('kk_refresh_token', $current['refresh'])
            ->put('/settings/password', [
                'current_password' => 'password',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ]);

        $response->assertRedirect();
        $response->assertCookie('kk_access_token');
        $response->assertCookie('kk_refresh_token');

        $newAccess = $this->cookieValue($response, 'kk_access_token');
        $newRefresh = $this->cookieValue($response, 'kk_refresh_token');

        $this->assertSame($owner->id, $jwt->userFromAccessToken($newAccess)?->id);
        $this->assertNull($jwt->userFromAccessToken($current['access']));
        $this->assertNull($jwt->userFromAccessToken($other['access']));
        $this->assertSame(1, RefreshToken::query()->whereNull('revoked_at')->count());
        $this->assertDatabaseHas('refresh_tokens', [
            'user_id' => $owner->id,
            'revoked_at' => null,
        ]);
        $this->assertNotNull($newRefresh);
    }

    public function test_json_login_does_not_issue_a_jwt_or_a_login_challenge(): void
    {
        Notification::fake();
        $owner = $this->verifiedOwner();

        $this->postJson('/login', [
            'email' => $owner->email,
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJson(['two_factor' => false])
            ->assertCookieMissing('kk_access_token')
            ->assertCookieMissing('kk_refresh_token');

        $this->assertDatabaseCount('login_challenges', 0);
        $this->assertGuest('web');
    }

    public function test_two_factor_login_still_requires_the_email_challenge(): void
    {
        Notification::fake();
        $owner = User::factory()->withTwoFactor()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
        ])->assertRedirect('/two-factor-challenge');

        $this->assertDatabaseCount('login_challenges', 0);

        $this->post('/two-factor-challenge', [
            'recovery_code' => 'recovery-code-1',
        ])->assertRedirect('/login/check-email');

        $this->assertDatabaseCount('login_challenges', 1);
        Notification::assertSentTo($owner, LoginChallengeNotification::class);
    }

    public function test_unverified_login_sends_verification_instead_of_a_login_challenge(): void
    {
        Notification::fake();
        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $response = $this->login($owner);

        $response->assertRedirect('/email/verify');
        $response->assertCookieMissing('kk_access_token');
        $this->assertAuthenticatedAs($owner, 'web');
        $this->assertDatabaseCount('login_challenges', 0);
        Notification::assertSentTo($owner, VerifyEmail::class);
    }

    private function verifiedOwner(): User
    {
        return User::factory()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);
    }

    private function login(User $owner, bool $remember = false): TestResponse
    {
        return $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
            'remember' => $remember ? '1' : '0',
        ]);
    }

    private function cookieValue(TestResponse $response, string $name): string
    {
        $cookie = $response->getCookie($name, true);

        $this->assertNotNull($cookie, "Missing cookie [{$name}].");

        return (string) $cookie->getValue();
    }

    private function notificationToken(User $owner): string
    {
        $token = null;

        Notification::assertSentTo(
            $owner,
            LoginChallengeNotification::class,
            function (LoginChallengeNotification $notification) use (&$token): bool {
                $token = $notification->token;

                return true;
            },
        );

        $this->assertIsString($token);

        return $token;
    }

    private function swapNotificationDispatcherThatFails(): void
    {
        Notification::swap(new class implements Dispatcher
        {
            public function send($notifiables, $notification)
            {
                throw new RuntimeException('SMTP is down.');
            }

            public function sendNow($notifiables, $notification, ?array $channels = null)
            {
                throw new RuntimeException('SMTP is down.');
            }
        });
    }
}
