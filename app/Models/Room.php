<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $property_id
 * @property int|null $room_type_id
 * @property string $code
 * @property string $operational_status
 * @property CarbonImmutable|null $archived_at
 * @property-read RoomType|null $roomType
 */
class Room extends Model
{
    protected $fillable = ['tenant_id', 'code', 'code_normalized', 'room_type_id', 'operational_status', 'description', 'archived_at'];

    protected static function booted(): void
    {
        static::saving(function (Room $room): void {
            $room->code = trim($room->code);
            $room->code_normalized = Str::lower($room->code);
        });
    }

    protected function casts(): array
    {
        return ['archived_at' => 'immutable_datetime'];
    }

    /**
     * Limit rooms to those that are rentable and have no blocking tenancy,
     * confirmed booking, or scheduled maintenance on the requested day.
     *
     * @param  Builder<Room>  $query
     * @return Builder<Room>
     */
    public function scopeAvailableOn(Builder $query, CarbonImmutable $date): Builder
    {
        $start = $date->startOfDay();
        $endExclusive = $start->addDay();
        $today = $start->toDateString();
        $now = CarbonImmutable::now('UTC');

        return $query
            ->where('operational_status', 'rentable')
            ->whereNull('archived_at')
            ->whereDoesntHave('bookings', function ($query) use ($start, $endExclusive, $now): void {
                $query->where('status', 'confirmed')
                    ->whereDate('planned_start_date', '<', $endExclusive->toDateString())
                    ->whereDate('planned_end_exclusive', '>', $start->toDateString())
                    ->where(function ($query) use ($now): void {
                        $query->whereNull('check_in_deadline_at')
                            ->orWhere('check_in_deadline_at', '>', $now);
                    });
            })
            ->whereDoesntHave('tenancies', function ($query) use ($start, $endExclusive, $today): void {
                $query->where(function ($query) use ($today): void {
                    $query->where('status', 'active')
                        ->where(function ($query) use ($today): void {
                            $query->where(function ($query) use ($today): void {
                                $query->whereDate('actual_start_date', '<=', $today)
                                    ->orWhere(function ($query) use ($today): void {
                                        $query->whereNull('actual_start_date')
                                            ->whereDate('planned_start_date', '<=', $today);
                                    });
                            })->where(function ($query) use ($today): void {
                                $query->whereNull('actual_checkout_date')
                                    ->orWhereDate('actual_checkout_date', '>=', $today);
                            });
                        });
                })->orWhere(function ($query) use ($start, $endExclusive): void {
                    $query->where('status', 'scheduled')
                        ->whereDate('planned_start_date', '<', $endExclusive->toDateString())
                        ->whereDate('planned_end_exclusive', '>', $start->toDateString());
                });
            })
            ->whereDoesntHave('maintenanceJobs', function ($query) use ($start, $endExclusive): void {
                $query->where('status', 'scheduled')
                    ->where('blocks_room', true)
                    ->whereDate('scheduled_start_date', '<', $endExclusive->toDateString())
                    ->whereDate('scheduled_end_exclusive', '>', $start->toDateString());
            });
    }

    /** @return BelongsTo<Property, $this> */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /** @return BelongsTo<RoomType, $this> */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /** @return HasMany<RoomFacility, $this> */
    public function facilities(): HasMany
    {
        return $this->hasMany(RoomFacility::class);
    }

    /** @return HasMany<RoomPrice, $this> */
    public function prices(): HasMany
    {
        return $this->hasMany(RoomPrice::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** @return HasMany<Tenancy, $this> */
    public function tenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class);
    }

    /** @return HasMany<MaintenanceJob, $this> */
    public function maintenanceJobs(): HasMany
    {
        return $this->hasMany(MaintenanceJob::class);
    }

    /** @return HasMany<Photo, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}
