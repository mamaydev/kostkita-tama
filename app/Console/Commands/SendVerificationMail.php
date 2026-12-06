<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Console\Command;
use Throwable;

class SendVerificationMail extends Command
{
    protected $signature = 'app:verification-mail {email}';

    protected $description = 'Send the real email verification notification and report transport errors';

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

        try {
            $user->notify(new VerifyEmail);
        } catch (Throwable $exception) {
            $this->error('Pengiriman gagal untuk '.$user->email.': '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Email verifikasi dikirim ke '.$user->email.' melalui mailer '.config('mail.default').'.');

        return self::SUCCESS;
    }
}
