<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTestMail extends Command
{
    protected $signature = 'app:mail-test {email}';

    protected $description = 'Send a test email using the configured mail transport';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Alamat email tidak valid.');

            return self::FAILURE;
        }

        $mailer = (string) config('mail.default');
        $from = (string) config('mail.from.address');

        $this->line('Mailer: '.$mailer);
        $this->line('Pengirim: '.$from);

        if ($mailer === 'log') {
            $this->warn('MAIL_MAILER=log: email hanya ditulis ke storage/logs/laravel.log, tidak dikirim.');
        }

        try {
            Mail::raw(
                'Ini adalah email uji dari KostKita. Jika Anda menerimanya, konfigurasi email sudah benar.',
                fn ($message) => $message->to($email)->subject('Uji pengiriman email KostKita'),
            );
        } catch (Throwable $exception) {
            $this->error('Pengiriman gagal: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Email uji dikirim ke '.$email.' melalui mailer '.$mailer.'.');

        return self::SUCCESS;
    }
}
