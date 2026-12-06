<?php

namespace Tests\Feature\Mail;

use Tests\TestCase;

class TestMailCommandTest extends TestCase
{
    public function test_mail_test_command_reports_success_with_the_configured_transport(): void
    {
        $this->artisan('app:mail-test', ['email' => 'owner@example.test'])
            ->expectsOutputToContain('Mailer: array')
            ->expectsOutputToContain('Email uji dikirim ke owner@example.test')
            ->assertExitCode(0);
    }

    public function test_mail_test_command_rejects_an_invalid_email_address(): void
    {
        $this->artisan('app:mail-test', ['email' => 'not-an-email'])
            ->expectsOutputToContain('Alamat email tidak valid.')
            ->assertExitCode(1);
    }
}
