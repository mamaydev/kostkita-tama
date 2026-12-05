<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Inertia;
use Inertia\Response;

class PlatformStatisticsController extends Controller
{
    public function __invoke(): Response
    {
        $now = CarbonImmutable::now('Asia/Jakarta');
        $rooms = Room::query()->whereNull('archived_at');
        $rentableRooms = (clone $rooms)->where('operational_status', 'rentable')->count();
        $occupiedRooms = Tenancy::query()->where('status', 'active')->distinct('room_id')->count('room_id');

        $ownerTrend = collect(range(5, 0))->map(function (int $offset) use ($now): array {
            $month = $now->subMonthsNoOverflow($offset)->startOfMonth();
            $month->locale('id');

            return [
                'month' => $month->toDateString(),
                'label' => $month->translatedFormat('M'),
                'count' => User::query()
                    ->where('role', 'owner')
                    ->whereBetween('created_at', [$month->startOfMonth()->utc(), $month->endOfMonth()->utc()])
                    ->count(),
            ];
        });

        $properties = Property::query()
            ->where('status', 'active')
            ->with('tenant.ownerUser:id,name')
            ->withCount(['rooms' => fn ($query) => $query->whereNull('archived_at')])
            ->orderBy('name')
            ->get()
            ->map(function (Property $property): array {
                $active = Tenancy::query()
                    ->where('tenant_id', $property->tenant_id)
                    ->where('property_id', $property->id)
                    ->where('status', 'active')
                    ->distinct('room_id')
                    ->count('room_id');

                return [
                    'id' => $property->id,
                    'name' => $property->name,
                    'owner' => $property->tenant?->ownerUser?->name,
                    'room_count' => (int) $property->rooms_count,
                    'occupied_rooms' => $active,
                    'occupancy_percent' => $property->rooms_count > 0 ? round($active / $property->rooms_count * 100, 1) : 0.0,
                ];
            });

        return Inertia::render('Platform/Statistics', [
            'summary' => [
                'owner_active' => User::query()->where('role', 'owner')->where('account_status', 'active')->count(),
                'owner_suspended' => User::query()->where('role', 'owner')->where('account_status', 'suspended')->count(),
                'property_active' => Property::query()->where('status', 'active')->count(),
                'property_archived' => Property::query()->where('status', 'archived')->count(),
                'room_total' => $rentableRooms,
                'room_occupied' => $occupiedRooms,
                'occupancy_percent' => $rentableRooms > 0 ? round($occupiedRooms / $rentableRooms * 100, 1) : 0.0,
                'tenancy_active' => Tenancy::query()->where('status', 'active')->count(),
                'tenancy_scheduled' => Tenancy::query()->where('status', 'scheduled')->count(),
            ],
            'ownerTrend' => $ownerTrend,
            'properties' => $properties,
        ]);
    }
}
