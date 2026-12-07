<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $token_hash
 * @property int $jwt_version
 * @property string $device_hash
 * @property string $email
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property CarbonImmutable $expires_at
 * @property CarbonImmutable|null $last_sent_at
 * @property CarbonImmutable|null $consumed_at
 * @property CarbonImmutable|null $delivery_failed_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read User $user
 */
#[Fillable([
    'user_id',
    'token_hash',
    'jwt_version',
    'device_hash',
    'email',
    'ip_address',
    'user_agent',
    'expires_at',
    'last_sent_at',
    'consumed_at',
    'delivery_failed_at',
])]
#[Hidden(['token_hash'])]
class LoginChallenge extends Model
{
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jwt_version' => 'integer',
            'expires_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'consumed_at' => 'datetime',
            'delivery_failed_at' => 'datetime',
        ];
    }
}
