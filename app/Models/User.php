<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

/**
 * @property int $id
 * @property string $role
 * @property string $account_status
 */

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property CarbonImmutable|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property CarbonImmutable|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property int $jwt_version
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * Retry a few times because the application container can briefly lose DNS
     * resolution for the mail API; a transient failure should not force the
     * owner to request the verification email manually.
     */
    public function sendEmailVerificationNotification(): void
    {
        $attempts = 3;

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            try {
                parent::sendEmailVerificationNotification();

                return;
            } catch (TransportExceptionInterface $exception) {
                if ($attempt < $attempts) {
                    usleep(250000 * $attempt);

                    continue;
                }

                Log::error('Email verification delivery failed.', [
                    'user_id' => $this->getKey(),
                    'exception' => $exception,
                ]);

                if (app()->bound('session')) {
                    session()->flash('verification_delivery_error', 'Email verifikasi belum terkirim. Periksa konfigurasi email server, lalu kirim ulang dari halaman verifikasi.');
                }
            }
        }
    }

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $normalizedEmail = strtolower(trim($user->email));
            $user->email = $normalizedEmail;
            $user->email_normalized = $normalizedEmail;
        });
    }

    /** @return HasOne<Tenant, $this> */
    public function tenant(): HasOne
    {
        return $this->hasOne(Tenant::class, 'owner_user_id');
    }

    /** @return HasMany<AuditLog, $this> */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_user_id');
    }

    /** @return HasMany<RefreshToken, $this> */
    public function refreshTokens(): HasMany
    {
        return $this->hasMany(RefreshToken::class);
    }

    /** @return HasMany<LoginChallenge, $this> */
    public function loginChallenges(): HasMany
    {
        return $this->hasMany(LoginChallenge::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'jwt_version' => 'integer',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
}
