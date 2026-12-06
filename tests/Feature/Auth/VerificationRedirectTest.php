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

    public function test_guest_verification_link_returns_to_the_link_after_login_then_reaches_the_dashboard(): void
    {
        $owner = $this->unverifiedOwner();
        $url = $this->verificationUrl($owner);

        $this->get($url)->assertRedirect('/login');

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
        ])->assertRedirect($url);

        $this->get($url)->assertRedirect('/dashboard?verified=1');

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
