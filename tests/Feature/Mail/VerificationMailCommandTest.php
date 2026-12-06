<?php

namespace Tests\Feature\Mail;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class VerificationMailCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_sends_the_real_verification_notification(): void
    {
        Notification::fake();

        $owner = User::factory()->unverified()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $this->artisan('app:verification-mail', ['email' => $owner->email])
            ->expectsOutputToContain('Email verifikasi dikirim ke '.$owner->email)
            ->assertExitCode(0);

        Notification::assertSentTo($owner, VerifyEmail::class);
    }

    public function test_command_reports_already_verified_accounts(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'account_status' => 'active',
        ]);

        $this->artisan('app:verification-mail', ['email' => $owner->email])
            ->expectsOutputToContain('Email is already verified')
            ->assertExitCode(0);
    }

    public function test_command_rejects_unknown_accounts(): void
    {
        $this->artisan('app:verification-mail', ['email' => 'missing@example.test'])
            ->expectsOutputToContain('No account found')
            ->assertExitCode(1);
    }
}
