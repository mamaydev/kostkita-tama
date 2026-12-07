<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\AuditLogger;
use App\Services\TenantContext;
use App\Services\WebpImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PhotoController extends Controller
{
    private const PROPERTY_PHOTO_LIMIT = 4;

    private const ROOM_PHOTO_LIMIT = 3;

    public function storeForProperty(
        Request $request,
        string $property,
        TenantContext $tenantContext,
        WebpImageService $images,
        AuditLogger $audit,
    ): RedirectResponse {
        $tenant = $tenantContext->current();
        $propertyRecord = $tenant->properties()->findOrFail($property);
        $this->authorize('update', $propertyRecord);
        abort_if($propertyRecord->status !== 'active', 404);

        $this->storePhotos($request, $tenant, $propertyRecord, null, self::PROPERTY_PHOTO_LIMIT, $images, $audit);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto properti berhasil diunggah.']);

        return back();
    }

    public function storeForRoom(
        Request $request,
        string $room,
        TenantContext $tenantContext,
        WebpImageService $images,
        AuditLogger $audit,
    ): RedirectResponse {
        $tenant = $tenantContext->current();
        $roomRecord = $this->findRoom($room, $tenant);
        $this->authorize('update', $roomRecord);
        $property = $tenant->properties()->findOrFail($roomRecord->property_id);
        abort_if($property->status !== 'active', 404);

        $this->storePhotos($request, $tenant, $property, $roomRecord, self::ROOM_PHOTO_LIMIT, $images, $audit);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto kamar berhasil diunggah.']);

        return back();
    }

    public function cover(
        Request $request,
        string $photo,
        TenantContext $tenantContext,
        AuditLogger $audit,
    ): RedirectResponse {
        $tenant = $tenantContext->current();
        $record = $this->findPhoto($photo, $tenant);
        $this->authorizePhotoWrite($record, $tenant);

        DB::transaction(function () use ($request, $record, $tenant, $audit): void {
            $this->lockParentProperty($record, $tenant);

            $this->photosForParent($record, $tenant)
                ->where('is_cover', true)
                ->update(['is_cover' => false]);
            $record->forceFill(['is_cover' => true])->save();

            $audit->record(
                actor: $request->user(),
                tenant: $tenant,
                action: 'photo.cover_set',
                subjectType: 'photo',
                subjectId: $record->id,
                oldValues: ['is_cover' => false],
                newValues: ['is_cover' => true],
            );
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Sampul berhasil diubah.']);

        return back();
    }

    public function destroy(
        Request $request,
        string $photo,
        TenantContext $tenantContext,
        AuditLogger $audit,
    ): RedirectResponse {
        $tenant = $tenantContext->current();
        $record = $this->findPhoto($photo, $tenant);
        $this->authorizePhotoWrite($record, $tenant);

        $path = $record->path;

        DB::transaction(function () use ($request, $record, $tenant, $audit): void {
            $this->lockParentProperty($record, $tenant);

            $wasCover = $record->is_cover;
            $parentColumn = $record->property_id !== null ? 'property_id' : 'room_id';
            $parentId = $record->property_id ?? $record->room_id;
            if ($parentId === null) {
                abort(404);
            }

            $audit->record(
                actor: $request->user(),
                tenant: $tenant,
                action: 'photo.deleted',
                subjectType: 'photo',
                subjectId: $record->id,
                oldValues: [
                    'property_id' => $record->property_id,
                    'room_id' => $record->room_id,
                    'mime_type' => $record->mime_type,
                    'size_bytes' => $record->size_bytes,
                    'is_cover' => $record->is_cover,
                ],
            );
            $record->delete();

            if ($wasCover) {
                $next = Photo::query()
                    ->where('tenant_id', $tenant->id)
                    ->where($parentColumn, $parentId)
                    ->ordered()
                    ->first();

                if ($next) {
                    $next->forceFill(['is_cover' => true])->save();
                    $audit->record(
                        actor: $request->user(),
                        tenant: $tenant,
                        action: 'photo.cover_set',
                        subjectType: 'photo',
                        subjectId: $next->id,
                        oldValues: ['is_cover' => false],
                        newValues: ['is_cover' => true],
                    );
                }
            }
        });

        Storage::disk('public')->delete($path);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Foto berhasil dihapus.']);

        return back();
    }

    private function storePhotos(
        Request $request,
        Tenant $tenant,
        Property $property,
        ?Room $room,
        int $limit,
        WebpImageService $images,
        AuditLogger $audit,
    ): void {
        $parentColumn = $room === null ? 'property_id' : 'room_id';
        $parentId = $room === null ? $property->id : $room->id;
        $parentLabel = $room === null ? 'properti' : 'kamar';

        $existing = Photo::query()
            ->where('tenant_id', $tenant->id)
            ->where($parentColumn, $parentId)
            ->count();
        $remaining = $limit - $existing;

        if ($remaining < 1) {
            throw ValidationException::withMessages([
                'photos' => "Maksimal {$limit} foto per {$parentLabel}.",
            ]);
        }

        $validated = $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:'.$remaining],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ], [
            'photos.required' => 'Pilih minimal satu foto.',
            'photos.array' => 'Format foto tidak valid.',
            'photos.min' => 'Pilih minimal satu foto.',
            'photos.max' => "Tersisa {$remaining} slot foto untuk {$parentLabel} ini (maksimal {$limit}).",
            'photos.*.required' => 'Pilih foto yang akan diunggah.',
            'photos.*.file' => 'Foto tidak valid.',
            'photos.*.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'photos.*.dimensions' => 'Dimensi foto maksimal 6000 x 6000 piksel.',
        ]);

        $files = [];
        foreach ($validated['photos'] as $file) {
            if ($file instanceof UploadedFile) {
                $files[] = $file;
            }
        }

        if ($files === []) {
            throw ValidationException::withMessages(['photos' => 'Pilih minimal satu foto.']);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $files, $tenant, $property, $room, $parentColumn, $parentId, $limit, $parentLabel, $images, $audit, &$storedPaths): void {
                Property::query()
                    ->where('tenant_id', $tenant->id)
                    ->whereKey($property->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $currentCount = Photo::query()
                    ->where('tenant_id', $tenant->id)
                    ->where($parentColumn, $parentId)
                    ->count();

                if ($currentCount + count($files) > $limit) {
                    throw ValidationException::withMessages([
                        'photos' => "Maksimal {$limit} foto per {$parentLabel}.",
                    ]);
                }

                $hasCover = Photo::query()
                    ->where('tenant_id', $tenant->id)
                    ->where($parentColumn, $parentId)
                    ->where('is_cover', true)
                    ->exists();

                foreach ($files as $file) {
                    $directory = $room === null
                        ? "property-photos/{$tenant->id}/{$property->id}"
                        : "room-photos/{$tenant->id}/{$room->id}";
                    $stored = $images->store($file, $directory, 'public');
                    $storedPaths[] = $stored['path'];

                    $photo = Photo::query()->create([
                        'tenant_id' => $tenant->id,
                        'property_id' => $room === null ? $property->id : null,
                        'room_id' => $room?->id,
                        'path' => $stored['path'],
                        'mime_type' => $stored['mime_type'],
                        'size_bytes' => $stored['size_bytes'],
                        'width' => $stored['width'],
                        'height' => $stored['height'],
                        'original_filename' => mb_substr(basename($file->getClientOriginalName()), 0, 255),
                        'is_cover' => ! $hasCover,
                    ]);
                    $hasCover = true;

                    $audit->record(
                        actor: $request->user(),
                        tenant: $tenant,
                        action: $room === null ? 'property.photo_uploaded' : 'room.photo_uploaded',
                        subjectType: 'photo',
                        subjectId: $photo->id,
                        newValues: [
                            'property_id' => $photo->property_id,
                            'room_id' => $photo->room_id,
                            'mime_type' => $photo->mime_type,
                            'size_bytes' => $photo->size_bytes,
                            'width' => $photo->width,
                            'height' => $photo->height,
                            'is_cover' => $photo->is_cover,
                        ],
                    );
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);
            throw $exception;
        }
    }

    private function findPhoto(string $id, Tenant $tenant): Photo
    {
        return Photo::query()
            ->where('tenant_id', $tenant->id)
            ->whereKey($id)
            ->firstOrFail();
    }

    private function findRoom(string $id, Tenant $tenant): Room
    {
        return Room::query()
            ->where('tenant_id', $tenant->id)
            ->whereKey($id)
            ->firstOrFail();
    }

    private function authorizePhotoWrite(Photo $photo, Tenant $tenant): void
    {
        $propertyId = $photo->property_id ?? $photo->room()->value('property_id');
        $property = Property::query()
            ->where('tenant_id', $tenant->id)
            ->whereKey($propertyId)
            ->firstOrFail();
        $this->authorize('update', $property);
        abort_if($property->status !== 'active', 404);

        if ($photo->room_id !== null) {
            $room = $photo->room()->firstOrFail();
            abort_if($room->operational_status === 'archived' || $room->archived_at !== null, 404);
        }
    }

    /** @return Builder<Photo> */
    private function photosForParent(Photo $photo, Tenant $tenant): Builder
    {
        return Photo::query()
            ->where('tenant_id', $tenant->id)
            ->where($photo->property_id !== null ? 'property_id' : 'room_id', $photo->property_id ?? $photo->room_id);
    }

    private function lockParentProperty(Photo $photo, Tenant $tenant): Property
    {
        $propertyId = $photo->property_id ?? $photo->room()->value('property_id');
        $property = Property::query()
            ->where('tenant_id', $tenant->id)
            ->whereKey($propertyId)
            ->lockForUpdate()
            ->firstOrFail();
        abort_if($property->status !== 'active' || $property->archived_at !== null, 404);

        return $property;
    }
}
