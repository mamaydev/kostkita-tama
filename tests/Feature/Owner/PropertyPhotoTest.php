<?php

namespace Tests\Feature\Owner;

use App\Models\Photo;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Support\OwnerTestData;
use Tests\TestCase;

class PropertyPhotoTest extends TestCase
{
    use OwnerTestData;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_owner_uploads_property_photo_as_compressed_webp_and_first_photo_becomes_cover(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $this->from("/owner/properties/{$property->id}")
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => [UploadedFile::fake()->image('tampak-depan.jpg', 2400, 1600)],
            ])
            ->assertRedirect("/owner/properties/{$property->id}");

        $photo = Photo::query()->where('property_id', $property->id)->firstOrFail();

        $this->assertSame('image/webp', $photo->mime_type);
        $this->assertSame('tampak-depan.jpg', $photo->original_filename);
        $this->assertTrue($photo->is_cover);
        $this->assertSame(1600, max($photo->width, $photo->height));
        $this->assertStringEndsWith('.webp', $photo->path);
        $this->assertGreaterThan(0, $photo->size_bytes);
        Storage::disk('public')->assertExists($photo->path);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'property.photo_uploaded',
            'subject_type' => 'photo',
            'subject_id' => $photo->id,
        ]);
    }

    public function test_owner_uploads_room_photo_as_webp_and_first_photo_becomes_cover(): void
    {
        ['room' => $room] = $this->createOwnerWithRoom();

        $this->from("/owner/rooms/{$room->id}")
            ->post("/owner/rooms/{$room->id}/photos", [
                'photos' => [UploadedFile::fake()->image('kamar.png', 800, 600)],
            ])
            ->assertRedirect("/owner/rooms/{$room->id}");

        $photo = Photo::query()->where('room_id', $room->id)->firstOrFail();

        $this->assertSame('image/webp', $photo->mime_type);
        $this->assertTrue($photo->is_cover);
        $this->assertSame(800, $photo->width);
        $this->assertSame(600, $photo->height);
        $this->assertStringStartsWith("room-photos/{$room->tenant_id}/{$room->id}/", $photo->path);
        Storage::disk('public')->assertExists($photo->path);
    }

    public function test_property_photo_limit_is_four(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $this->post("/owner/properties/{$property->id}/photos", [
            'photos' => $this->fakeImages('property', 4),
        ])->assertSessionHasNoErrors();

        $this->assertSame(4, Photo::query()->where('property_id', $property->id)->count());

        $this->from("/owner/properties/{$property->id}")
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => $this->fakeImages('extra', 1),
            ])
            ->assertSessionHasErrors('photos');

        $this->assertSame(4, Photo::query()->where('property_id', $property->id)->count());
        $this->assertCount(4, Storage::disk('public')->allFiles());
    }

    public function test_room_photo_limit_is_three(): void
    {
        ['room' => $room] = $this->createOwnerWithRoom();

        $this->post("/owner/rooms/{$room->id}/photos", [
            'photos' => $this->fakeImages('room', 3),
        ])->assertSessionHasNoErrors();

        $this->assertSame(3, Photo::query()->where('room_id', $room->id)->count());

        $this->from("/owner/rooms/{$room->id}")
            ->post("/owner/rooms/{$room->id}/photos", [
                'photos' => $this->fakeImages('extra', 1),
            ])
            ->assertSessionHasErrors('photos');

        $this->assertSame(3, Photo::query()->where('room_id', $room->id)->count());
    }

    public function test_cover_can_be_switched_without_creating_multiple_covers(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $first = $this->uploadPropertyPhoto($property->id, 'first.jpg');
        $second = $this->uploadPropertyPhoto($property->id, 'second.jpg');

        $this->assertTrue($first->is_cover);
        $this->assertFalse($second->is_cover);

        $this->post("/owner/photos/{$second->id}/cover")->assertRedirect();

        $this->assertTrue($second->fresh()->is_cover);
        $this->assertFalse($first->fresh()->is_cover);
        $this->assertSame(1, Photo::query()->where('property_id', $property->id)->where('is_cover', true)->count());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'photo.cover_set',
            'subject_id' => $second->id,
        ]);
    }

    public function test_deleting_cover_promotes_the_next_photo_and_removes_the_file(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $first = $this->uploadPropertyPhoto($property->id, 'first.jpg');
        $second = $this->uploadPropertyPhoto($property->id, 'second.jpg');
        $firstPath = $first->path;

        $this->delete("/owner/photos/{$first->id}")->assertRedirect();

        $this->assertDatabaseMissing('photos', ['id' => $first->id]);
        $this->assertTrue($second->fresh()->is_cover);
        Storage::disk('public')->assertMissing($firstPath);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'photo.cover_set',
            'subject_id' => $second->id,
        ]);
    }

    public function test_deleting_non_cover_photo_keeps_the_existing_cover(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $first = $this->uploadPropertyPhoto($property->id, 'first.jpg');
        $second = $this->uploadPropertyPhoto($property->id, 'second.jpg');

        $this->delete("/owner/photos/{$second->id}")->assertRedirect();

        $this->assertTrue($first->fresh()->is_cover);
        $this->assertSame(1, Photo::query()->where('property_id', $property->id)->count());
    }

    public function test_owner_cannot_manage_photos_of_another_tenant(): void
    {
        ['property' => $property, 'room' => $room] = $this->createOwnerWithRoom();
        $photo = $this->uploadPropertyPhoto($property->id, 'mine.jpg');

        $other = $this->createOtherOwnerWithRoom();

        $this->actingAs($other['owner'])
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => $this->fakeImages('intruder', 1),
            ])
            ->assertNotFound();

        $this->actingAs($other['owner'])
            ->post("/owner/rooms/{$room->id}/photos", [
                'photos' => $this->fakeImages('intruder', 1),
            ])
            ->assertNotFound();

        $this->actingAs($other['owner'])
            ->post("/owner/photos/{$photo->id}/cover")
            ->assertNotFound();

        $this->actingAs($other['owner'])
            ->delete("/owner/photos/{$photo->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('photos', ['id' => $photo->id, 'is_cover' => true]);
    }

    public function test_archived_property_and_archived_room_reject_photo_changes(): void
    {
        ['property' => $property, 'room' => $room] = $this->createOwnerWithRoom();
        $photo = $this->uploadPropertyPhoto($property->id, 'mine.jpg');

        $property->forceFill(['status' => 'archived', 'archived_at' => now()])->save();

        $this->post("/owner/properties/{$property->id}/photos", [
            'photos' => $this->fakeImages('archived', 1),
        ])->assertForbidden();

        $this->post("/owner/photos/{$photo->id}/cover")->assertForbidden();
        $this->delete("/owner/photos/{$photo->id}")->assertForbidden();

        $property->forceFill(['status' => 'active', 'archived_at' => null])->save();
        $room->forceFill(['operational_status' => 'archived', 'archived_at' => now()])->save();

        $this->post("/owner/rooms/{$room->id}/photos", [
            'photos' => $this->fakeImages('archived-room', 1),
        ])->assertForbidden();
    }

    public function test_archived_property_rejects_room_photo_uploads(): void
    {
        ['property' => $property, 'room' => $room] = $this->createOwnerWithRoom();
        $property->forceFill(['status' => 'archived', 'archived_at' => now()])->save();

        $this->post("/owner/rooms/{$room->id}/photos", [
            'photos' => $this->fakeImages('archived-property', 1),
        ])->assertNotFound();
    }

    public function test_invalid_files_are_rejected_without_storing_anything(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $this->from("/owner/properties/{$property->id}")
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => [UploadedFile::fake()->createWithContent('catatan.pdf', '%PDF-1.4 not an image')],
            ])
            ->assertSessionHasErrors('photos.0');

        $this->from("/owner/properties/{$property->id}")
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => [UploadedFile::fake()->create('dokumen.txt', 1, 'text/plain')],
            ])
            ->assertSessionHasErrors('photos.0');

        $this->from("/owner/properties/{$property->id}")
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => [UploadedFile::fake()->image('terlalu-besar.jpg')->size(6000)],
            ])
            ->assertSessionHasErrors('photos.0');

        $this->assertSame(0, Photo::query()->count());
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_oversized_image_dimensions_are_rejected(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();

        $this->from("/owner/properties/{$property->id}")
            ->post("/owner/properties/{$property->id}/photos", [
                'photos' => [UploadedFile::fake()->image('panorama.png', 6001, 10)],
            ])
            ->assertSessionHasErrors('photos.0');

        $this->assertSame(0, Photo::query()->count());
    }

    public function test_owner_property_page_exposes_photos_and_limit(): void
    {
        ['property' => $property] = $this->createOwnerWithRoom();
        $photo = $this->uploadPropertyPhoto($property->id, 'cover.jpg');
        $this->uploadPropertyPhoto($property->id, 'second.jpg');

        $this->get("/owner/properties/{$property->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Owner/Properties/Show')
                ->where('photoLimit', 4)
                ->has('photos', 2)
                ->where('photos.0.id', $photo->id)
                ->where('photos.0.is_cover', true)
                ->where('photos.0.url', route('media.photos.show', $photo)));
    }

    public function test_owner_room_page_exposes_photos_and_limit(): void
    {
        ['room' => $room] = $this->createOwnerWithRoom();
        $photo = $this->uploadRoomPhoto($room, 'kamar.jpg');

        $this->get("/owner/rooms/{$room->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Owner/Rooms/Show')
                ->where('photoLimit', 3)
                ->has('photos', 1)
                ->where('photos.0.id', $photo->id)
                ->where('photos.0.is_cover', true)
                ->where('photos.0.url', route('media.photos.show', $photo)));
    }

    /** @return list<UploadedFile> */
    private function fakeImages(string $prefix, int $count): array
    {
        $files = [];
        for ($index = 1; $index <= $count; $index++) {
            $files[] = UploadedFile::fake()->image("{$prefix}-{$index}.jpg", 320, 240);
        }

        return $files;
    }

    private function uploadPropertyPhoto(int $propertyId, string $name): Photo
    {
        $this->post("/owner/properties/{$propertyId}/photos", [
            'photos' => [UploadedFile::fake()->image($name, 320, 240)],
        ])->assertSessionHasNoErrors();

        return Photo::query()->where('property_id', $propertyId)->latest('id')->firstOrFail();
    }

    private function uploadRoomPhoto(Room $room, string $name): Photo
    {
        $this->post("/owner/rooms/{$room->id}/photos", [
            'photos' => [UploadedFile::fake()->image($name, 320, 240)],
        ])->assertSessionHasNoErrors();

        return Photo::query()->where('room_id', $room->id)->latest('id')->firstOrFail();
    }

    /** @return array{owner:User,tenant:Tenant,property:Property,room:Room} */
    private function createOtherOwnerWithRoom(): array
    {
        $owner = User::factory()->create()->refresh();
        $tenant = Tenant::query()->create([
            'owner_user_id' => $owner->id,
            'display_name' => 'Other Owner',
        ]);
        $property = $tenant->properties()->create(['name' => 'Other Kost']);
        $room = $property->rooms()->create([
            'tenant_id' => $tenant->id,
            'code' => 'B-01',
            'operational_status' => 'rentable',
        ]);

        return compact('owner', 'tenant', 'property', 'room');
    }
}
