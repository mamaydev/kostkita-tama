<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Property;
use App\Models\Room;
use App\Services\RoomPriceService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PropertyController extends Controller
{
    private const PER_PAGE = 8;

    public function index(Request $request, RoomPriceService $priceService): Response
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
        ]);

        $search = isset($filters['q']) ? trim((string) $filters['q']) : '';
        $minPrice = isset($filters['min_price']) ? (int) $filters['min_price'] : null;
        $maxPrice = isset($filters['max_price']) ? (int) $filters['max_price'] : null;

        if ($minPrice !== null && $maxPrice !== null && $maxPrice < $minPrice) {
            throw ValidationException::withMessages([
                'max_price' => 'Harga maksimum harus lebih besar atau sama dengan harga minimum.',
            ]);
        }

        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();

        $properties = Property::query()
            ->where('status', 'active')
            ->whereNull('archived_at')
            ->whereHas('tenant.ownerUser', function ($query): void {
                $query->where('role', 'owner')->where('account_status', 'active');
            })
            ->whereHas('rooms', function ($query) use ($today): void {
                $query->availableOn($today);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('address', 'like', '%'.$search.'%');
                });
            })
            ->with([
                'photos' => function ($query): void {
                    $query->ordered();
                },
                'rooms' => function ($query) use ($today): void {
                    $query->availableOn($today)
                        ->with([
                            'roomType:id,name,status,description',
                            'roomType.prices' => function ($query) use ($today): void {
                                $query->effectiveOn($today)->orderByDesc('effective_from');
                            },
                            'prices' => function ($query) use ($today): void {
                                $query->effectiveOn($today)->orderByDesc('effective_from');
                            },
                        ])
                        ->orderBy('code');
                },
            ])
            ->orderBy('name')
            ->get();

        $cards = $properties
            ->map(function (Property $property) use ($priceService, $today): array {
                $roomPrices = $property->rooms
                    ->map(fn (Room $room): ?array => $priceService->resolveForRoomUsingLoadedRelations($room, $today))
                    ->filter()
                    ->values();

                $minimum = $roomPrices->min('monthly_rent_rupiah');
                $maximum = $roomPrices->max('monthly_rent_rupiah');

                return [
                    'id' => $property->id,
                    'name' => $property->name,
                    'address' => $property->address,
                    'available_rooms_count' => $property->rooms->count(),
                    'min_monthly_rent_rupiah' => is_int($minimum) ? $minimum : null,
                    'max_monthly_rent_rupiah' => is_int($maximum) ? $maximum : null,
                    'cover_photo_url' => $this->coverPhotoUrl($property->photos),
                ];
            })
            ->filter(function (array $card) use ($minPrice, $maxPrice): bool {
                if ($minPrice === null && $maxPrice === null) {
                    return true;
                }

                $price = $card['min_monthly_rent_rupiah'];
                if (! is_int($price)) {
                    return false;
                }

                if ($minPrice !== null && $price < $minPrice) {
                    return false;
                }

                return $maxPrice === null || $price <= $maxPrice;
            })
            ->values();

        $page = Paginator::resolveCurrentPage();
        $items = $cards->slice(($page - 1) * self::PER_PAGE, self::PER_PAGE)->values();

        $paginator = new LengthAwarePaginator(
            $items,
            $cards->count(),
            self::PER_PAGE,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ],
        );

        $paginator->fragment('hasil');

        // Pertahankan #hasil saat pagination/filter berubah; Symfony
        // menormalkan urutan query sehingga Inertia tidak dapat
        // membandingkan URL request dan respons secara langsung.
        Inertia::preserveFragment();

        return Inertia::render('Public/Catalog', [
            'properties' => $paginator,
            'filters' => [
                'q' => $search,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
            ],
        ]);
    }

    public function show(string $property, RoomPriceService $priceService): Response
    {
        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();

        $property = Property::query()
            ->where('status', 'active')
            ->whereNull('archived_at')
            ->whereHas('tenant.ownerUser', function ($query): void {
                $query->where('role', 'owner')->where('account_status', 'active');
            })
            ->with([
                'tenant:id,display_name,whatsapp_number',
                'photos' => function ($query): void {
                    $query->ordered();
                },
            ])
            ->findOrFail($property);

        $rooms = $property->rooms()
            ->availableOn($today)
            ->with([
                'roomType:id,name,status,description',
                'roomType.prices' => function ($query) use ($today): void {
                    $query->effectiveOn($today)->orderByDesc('effective_from');
                },
                'prices' => function ($query) use ($today): void {
                    $query->effectiveOn($today)->orderByDesc('effective_from');
                },
                'facilities:id,room_id,label',
                'photos' => function ($query): void {
                    $query->ordered();
                },
            ])
            ->orderBy('code')
            ->get();

        $roomCards = $rooms->map(function (Room $room) use ($priceService, $today): array {
            $price = $priceService->resolveForRoomUsingLoadedRelations($room, $today);
            $name = 'Kamar '.$room->code;
            $description = $room->description;

            if ($room->room_type_id !== null) {
                $name = $room->roomType->name;
                $description ??= $room->roomType->description;
            }

            return [
                'id' => $room->id,
                'code' => $room->code,
                'name' => $name,
                'description' => $description,
                'monthly_rent_rupiah' => $price['monthly_rent_rupiah'] ?? null,
                'facilities' => $room->facilities->pluck('label')->values()->all(),
                'photos' => $this->photoPayload($room->photos),
                'cover_photo_url' => $this->coverPhotoUrl($room->photos),
            ];
        });

        return Inertia::render('Public/Property', [
            'property' => [
                'id' => $property->id,
                'name' => $property->name,
                'address' => $property->address,
                'whatsapp_number' => $property->tenant?->whatsapp_number,
                'available_rooms_count' => $roomCards->count(),
                'photos' => $this->photoPayload($property->photos),
            ],
            'rooms' => $roomCards,
        ]);
    }

    /**
     * @param  Collection<int, Photo>  $photos
     * @return list<array{id:int,url:string,is_cover:bool}>
     */
    private function photoPayload(Collection $photos): array
    {
        return array_values($photos
            ->map(fn (Photo $photo): array => [
                'id' => $photo->id,
                'url' => route('media.photos.show', $photo),
                'is_cover' => $photo->is_cover,
            ])
            ->all());
    }

    /** @param Collection<int, Photo> $photos */
    private function coverPhotoUrl(Collection $photos): ?string
    {
        $cover = $photos->firstWhere('is_cover', true) ?? $photos->first();

        return $cover instanceof Photo ? route('media.photos.show', $cover) : null;
    }
}
