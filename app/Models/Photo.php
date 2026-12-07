<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int|null $property_id
 * @property int|null $room_id
 * @property string $path
 * @property string $mime_type
 * @property int $size_bytes
 * @property int $width
 * @property int $height
 * @property string $original_filename
 * @property bool $is_cover
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class Photo extends Model
{
    protected $fillable = [
        'tenant_id',
        'property_id',
        'room_id',
        'path',
        'mime_type',
        'size_bytes',
        'width',
        'height',
        'original_filename',
        'is_cover',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'is_cover' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Photo>  $query
     * @return Builder<Photo>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_cover')->orderBy('id');
    }

    /** @return BelongsTo<Tenant, $this> */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** @return BelongsTo<Property, $this> */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /** @return BelongsTo<Room, $this> */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
