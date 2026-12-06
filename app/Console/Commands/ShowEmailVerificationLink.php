<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

class ShowEmailVerificationLink extends Command
{
    protected $signature = 'app:verification-link {email}';

    protected $description = 'Print a fresh signed email verification link for an unverified account';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $user = User::query()->where('email_normalized', $email)->first();

        if (! $user) {
            $this->error('No account found for '.$email.'.');

            return self::FAILURE;
        }

        if ($user->hasVerifiedEmail()) {
            $this->info('Email is already verified for '.$user->email.'.');

            return self::SUCCESS;
        }

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)],
        );

        $this->line($url);
        $this->newLine();
        $this->comment('The link expires in 60 minutes. Sign in with this account if prompted.');

        return self::SUCCESS;
    }
}
