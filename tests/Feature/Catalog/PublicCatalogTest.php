<?php

namespace Tests\Feature\Catalog;

use App\Models\Booking;
use App\Models\MaintenanceJob;
use App\Models\Property;
use App\Models\Resident;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\Tenant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->tenant = Tenant::query()->create([
            'owner_user_id' => $this->owner->id,
            'display_name' => 'Pemilik Melati',
            'whatsapp_number' => '6281234567890',
        ]);
    }

    public function test_catalog_lists_active_properties_with_available_rooms_and_current_prices(): void
    {
        [$property, $room] = $this->createPropertyWithRoom();
        $this->createPrice($room, 1_500_000);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 1)
                ->where('properties.data.0.id', $property->id)
                ->where('properties.data.0.name', 'Kost Melati')
                ->where('properties.data.0.available_rooms_count', 1)
                ->where('properties.data.0.min_monthly_rent_rupiah', 1_500_000)
                ->where('properties.data.0.max_monthly_rent_rupiah', 1_500_000));
    }

    public function test_room_specific_price_overrides_room_type_price(): void
    {
        [$property, $room] = $this->createPropertyWithRoom();

        $roomType = $property->roomTypes()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Deluxe',
            'status' => 'active',
        ]);
        $room->update(['room_type_id' => $roomType->id]);

        $roomType->prices()->create([
            'tenant_id' => $this->tenant->id,
            'property_id' => $property->id,
            'monthly_rent_rupiah' => 2_000_000,
            'effective_from' => $this->today()->subMonth()->toDateString(),
            'created_by' => $this->owner->id,
        ]);
        $this->createPrice($room, 1_500_000);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('properties.data.0.min_monthly_rent_rupiah', 1_500_000));
    }

    public function test_archived_or_suspended_owners_are_hidden_from_the_catalog(): void
    {
        [$archived] = $this->createPropertyWithRoom(['name' => 'Kost Arsip']);
        $archived->forceFill(['status' => 'archived', 'archived_at' => now()])->save();

        [$suspended] = $this->createPropertyWithRoom(['name' => 'Kost Suspend']);

        $this->owner->forceFill(['account_status' => 'suspended'])->save();

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 0));

        $this->assertNotNull($archived->id);
        $this->assertNotNull($suspended->id);
    }

    public function test_property_without_an_available_room_is_hidden(): void
    {
        [$property, $room] = $this->createPropertyWithRoom();
        $this->occupyRoom($room);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 0));

        $this->get('/kost/'.$property->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Property')
                ->has('rooms', 0)
                ->where('property.available_rooms_count', 0));
    }

    public function test_pending_booking_does_not_hide_a_room_but_confirmed_booking_does(): void
    {
        [, $room] = $this->createPropertyWithRoom();
        $booking = $this->bookRoom($room, 'pending');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 1));

        $booking->forceFill([
            'status' => 'confirmed',
            'confirmed_at' => now(),
            'check_in_deadline_at' => $this->today()->addDay(),
        ])->save();

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 0));
    }

    public function test_expired_confirmed_booking_does_not_hide_a_room(): void
    {
        [, $room] = $this->createPropertyWithRoom();
        $this->bookRoom($room, 'confirmed', now('UTC')->subHour());

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 1));
    }

    public function test_room_with_scheduled_maintenance_is_hidden(): void
    {
        [, $room] = $this->createPropertyWithRoom();

        MaintenanceJob::query()->create([
            'tenant_id' => $this->tenant->id,
            'property_id' => $room->property_id,
            'room_id' => $room->id,
            'category' => 'Perbaikan',
            'description' => 'Perbaikan atap',
            'status' => 'scheduled',
            'blocks_room' => true,
            'scheduled_start_date' => $this->today()->toDateString(),
            'scheduled_end_exclusive' => $this->today()->addDay()->toDateString(),
            'created_by' => $this->owner->id,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('properties.data', 0));
    }

    public function test_catalog_searches_by_name_or_address_and_filters_by_price(): void
    {
        [$melati, $melatiRoom] = $this->createPropertyWithRoom(['name' => 'Kost Melati', 'address' => 'Jakarta Selatan']);
        $this->createPrice($melatiRoom, 1_500_000);

        [$anggrek, $anggrekRoom] = $this->createPropertyWithRoom(['name' => 'Kost Anggrek', 'address' => 'Bandung']);
        $this->createPrice($anggrekRoom, 2_500_000);

        $this->get('/?q=Bandung')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('properties.data', 1)
                ->where('properties.data.0.id', $anggrek->id));

        $this->get('/?min_price=2000000&max_price=3000000')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('properties.data', 1)
                ->where('properties.data.0.id', $anggrek->id));

        $this->assertNotSame($melati->id, $anggrek->id);
    }

    public function test_detail_page_lists_only_available_rooms_and_exposes_owner_whatsapp(): void
    {
        [$property, $availableRoom] = $this->createPropertyWithRoom(['name' => 'Kost Melati']);
        $this->createPrice($availableRoom, 1_500_000);
        $availableRoom->facilities()->create([
            'tenant_id' => $this->tenant->id,
            'label' => 'AC',
        ]);

        [, $occupiedRoom] = $this->createPropertyWithRoom(['name' => 'Kost Melati'], ['code' => 'A-02']);
        $this->occupyRoom($occupiedRoom);

        $this->get('/kost/'.$property->id)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Property')
                ->where('property.id', $property->id)
                ->where('property.name', 'Kost Melati')
                ->where('property.whatsapp_number', '6281234567890')
                ->where('property.available_rooms_count', 1)
                ->has('rooms', 1)
                ->where('rooms.0.code', 'A-01')
                ->where('rooms.0.monthly_rent_rupiah', 1_500_000)
                ->where('rooms.0.facilities', ['AC'])
                ->missing('rooms.1'));
    }

    public function test_owner_marketing_page_is_available_at_homepage(): void
    {
        $this->get('/homepage')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Welcome'));
    }

    /** @return array{0: Property, 1: Room} */
    private function createPropertyWithRoom(array $propertyAttributes = [], array $roomAttributes = []): array
    {
        $property = $this->tenant->properties()->create([
            'name' => 'Kost Melati',
            'address' => 'Jakarta',
            ...$propertyAttributes,
        ]);

        $room = $property->rooms()->create([
            'tenant_id' => $this->tenant->id,
            'code' => 'A-01',
            'operational_status' => 'rentable',
            ...$roomAttributes,
        ]);

        return [$property, $room];
    }

    private function createPrice(Room $room, int $amount): void
    {
        $room->prices()->create([
            'tenant_id' => $room->tenant_id,
            'property_id' => $room->property_id,
            'monthly_rent_rupiah' => $amount,
            'effective_from' => $this->today()->subMonth()->toDateString(),
            'created_by' => $this->owner->id,
        ]);
    }

    private function bookRoom(Room $room, string $status, ?\DateTimeInterface $deadline = null): Booking
    {
        $resident = Resident::query()->create([
            'tenant_id' => $this->tenant->id,
            'full_name' => 'Calon Penyewa '.$room->code,
            'whatsapp_number' => '6281111111111',
        ]);

        return Booking::query()->create([
            'tenant_id' => $this->tenant->id,
            'property_id' => $room->property_id,
            'room_id' => $room->id,
            'resident_id' => $resident->id,
            'status' => $status,
            'planned_start_date' => $this->today()->toDateString(),
            'planned_end_exclusive' => $this->today()->addMonth()->toDateString(),
            'agreed_monthly_rent_rupiah' => 1_500_000,
            'check_in_deadline_at' => $deadline,
            'created_by' => $this->owner->id,
        ]);
    }

    private function occupyRoom(Room $room): void
    {
        $resident = Resident::query()->create([
            'tenant_id' => $this->tenant->id,
            'full_name' => 'Penyewa '.$room->code,
            'whatsapp_number' => '6281111111111',
        ]);

        Tenancy::query()->create([
            'tenant_id' => $this->tenant->id,
            'property_id' => $room->property_id,
            'room_id' => $room->id,
            'resident_id' => $resident->id,
            'status' => 'active',
            'planned_start_date' => $this->today()->subMonth()->toDateString(),
            'planned_end_exclusive' => $this->today()->addMonth()->toDateString(),
            'actual_start_date' => $this->today()->subMonth()->toDateString(),
            'agreed_monthly_rent_rupiah' => 1_500_000,
            'created_by' => $this->owner->id,
        ]);
    }

    private function today(): CarbonImmutable
    {
        return CarbonImmutable::now('Asia/Jakarta')->startOfDay();
    }
}
