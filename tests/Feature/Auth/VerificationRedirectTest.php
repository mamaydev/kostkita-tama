<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class VerificationRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_logged_in_owner_verifies_and_reaches_the_dashboard(): void
    {
        $owner = $this->unverifiedOwner();
        $url = $this->verificationUrl($owner);

        $this->actingAs($owner)
            ->get($url)
            ->assertRedirect('/dashboard?verified=1');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_verification_ignores_a_stale_intended_verification_url(): void
    {
        $owner = $this->unverifiedOwner();
        $url = $this->verificationUrl($owner);

        $this->actingAs($owner)
            ->withSession(['url.intended' => '/email/verify'])
            ->get($url)
            ->assertRedirect('/dashboard?verified=1');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_guest_verification_link_verifies_the_account_and_issues_a_jwt(): void
    {
        $owner = $this->unverifiedOwner();
        $url = $this->verificationUrl($owner);

        $response = $this->get($url);

        $response->assertRedirect('/dashboard?verified=1');
        $response->assertCookie('kk_access_token');
        $response->assertCookie('kk_refresh_token');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_suspended_owner_does_not_receive_a_jwt_from_a_verification_link(): void
    {
        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'suspended',
        ]);
        $url = $this->verificationUrl($owner);

        $response = $this->get($url);

        $response->assertRedirect('/login');
        $response->assertSessionHas('status');
        $response->assertCookieMissing('kk_access_token');
        $response->assertCookieMissing('kk_refresh_token');

        $this->assertNotNull($owner->fresh()->email_verified_at);
    }

    public function test_already_verified_owner_is_sent_to_the_dashboard(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);
        $url = $this->verificationUrl($owner);

        $this->actingAs($owner)
            ->withSession(['url.intended' => '/email/verify'])
            ->get($url)
            ->assertRedirect('/dashboard?verified=1');
    }

    private function unverifiedOwner(): User
    {
        return User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);
    }

    private function verificationUrl(User $owner): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $owner->id, 'hash' => sha1($owner->email)],
        );
    }
}
