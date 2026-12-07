<?php

namespace App\Notifications;

use App\Models\LoginChallenge;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginChallengeNotification extends Notification
{
    public function __construct(
        public readonly LoginChallenge $challenge,
        public readonly string $token,
    ) {}

    /**
     * @param  User  $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * @param  User  $notifiable
     */
    public function toMail(object $notifiable): MailMessage
    {
        $minutes = (int) config('jwt.challenge_ttl');

        return (new MailMessage)
            ->subject('Tautan masuk KostKita')
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Kami menerima permintaan untuk masuk ke akun KostKita Anda.')
            ->action('Masuk ke KostKita', route('login.challenge.confirm', ['token' => $this->token]))
            ->line('Tautan ini berlaku '.$minutes.' menit dan hanya bisa dibuka di browser tempat Anda memulai login.')
            ->line('Jika Anda tidak merasa meminta tautan ini, abaikan email ini.')
            ->salutation('Salam, KostKita');
    }
}
