<?php

namespace Tests\Feature\Auth;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_owner_and_tenant_then_redirects_to_login(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Pemilik Baru',
            'email' => 'pemilik@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('status');
        $this->assertGuest();

        $owner = User::query()->where('email', 'pemilik@example.test')->firstOrFail();

        $this->assertSame('owner', $owner->role);
        $this->assertSame('active', $owner->account_status);
        $this->assertNull($owner->email_verified_at);
        $this->assertSame(1, Tenant::query()->where('owner_user_id', $owner->id)->count());
        Notification::assertSentTo($owner, VerifyEmail::class);
    }

    public function test_unverified_owner_reaches_the_verification_notice_after_login(): void
    {
        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
        ])->assertRedirect('/email/verify');

        $this->get('/email/verify')->assertOk();
        $this->assertAuthenticatedAs($owner, 'web');
        $this->assertGuest('jwt');
    }

    public function test_signed_verification_link_marks_the_email_verified(): void
    {
        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $owner->id, 'hash' => sha1($owner->email)],
        );

        $this->actingAs($owner)->get($url)->assertRedirect('/dashboard?verified=1');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_signed_verification_link_stays_valid_when_the_proxy_reports_http(): void
    {
        config(['app.url' => 'https://kostkita.sequein.my.id']);
        URL::forceRootUrl('https://kostkita.sequein.my.id');
        URL::forceScheme('https');

        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $owner->id, 'hash' => sha1($owner->email)],
        );

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.168.0.80',
            'HTTPS' => 'off',
        ])
            ->withHeader('X-Forwarded-Proto', 'http')
            ->actingAs($owner)
            ->get($url)
            ->assertRedirect('/dashboard?verified=1');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_signed_verification_link_stays_valid_when_the_proxy_reports_the_internal_port(): void
    {
        config(['app.url' => 'https://kostkita.sequein.my.id']);
        URL::forceRootUrl('https://kostkita.sequein.my.id');
        URL::forceScheme('https');

        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $owner->id, 'hash' => sha1($owner->email)],
        );

        $this->withServerVariables([
            'REMOTE_ADDR' => '192.168.0.80',
            'HTTPS' => 'off',
            'SERVER_PORT' => '80',
        ])
            ->withHeader('X-Forwarded-Proto', 'http')
            ->withHeader('X-Forwarded-Port', '80')
            ->withHeader('X-Forwarded-Host', 'kostkita.sequein.my.id')
            ->actingAs($owner)
            ->get($url)
            ->assertRedirect('/dashboard?verified=1');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_expired_verification_link_redirects_to_the_notice_with_a_message(): void
    {
        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinute(),
            ['id' => $owner->id, 'hash' => sha1($owner->email)],
        );

        $this->actingAs($owner)
            ->get($url)
            ->assertRedirect('/email/verify')
            ->assertSessionHas('status', 'Tautan verifikasi tidak valid atau sudah kedaluwarsa. Silakan kirim ulang email verifikasi.');

        $this->assertNull($owner->fresh()->email_verified_at);
    }

    public function test_logout_redirects_to_the_login_page(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $this->actingAs($owner)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_resend_keeps_the_delivery_failure_message_visible(): void
    {
        Notification::fake();

        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $this->actingAs($owner)
            ->withSession(['verification_delivery_error' => 'Email verifikasi belum terkirim.'])
            ->post('/email/verification-notification')
            ->assertSessionHas('status', 'Email verifikasi belum terkirim.');
    }

    public function test_verification_link_command_prints_a_valid_signed_url(): void
    {
        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $exitCode = Artisan::call('app:verification-link', ['email' => $owner->email]);
        $url = preg_split('/\R/', trim(Artisan::output()))[0] ?? '';

        $this->assertSame(0, $exitCode);
        $this->assertTrue(URL::hasValidSignature(Request::create($url)));
    }

    public function test_verification_link_command_rejects_unknown_accounts(): void
    {
        $exitCode = Artisan::call('app:verification-link', ['email' => 'missing@example.test']);

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('No account found', Artisan::output());
    }
}
