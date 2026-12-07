<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PhotoController extends Controller
{
    public function show(string $photo): StreamedResponse
    {
        $record = Photo::query()
            ->with(['property.tenant.ownerUser', 'room.property.tenant.ownerUser'])
            ->findOrFail($photo);

        $property = $record->property ?? $record->room?->property;
        abort_unless($property !== null, 404);
        abort_unless($property->status === 'active' && $property->archived_at === null, 404);
        abort_unless($property->tenant?->ownerUser?->account_status === 'active', 404);

        if ($record->room !== null) {
            abort_if($record->room->operational_status === 'archived' || $record->room->archived_at !== null, 404);
        }

        abort_unless(Storage::disk('public')->exists($record->path), 404);

        return Storage::disk('public')->response($record->path, null, [
            'Content-Type' => $record->mime_type,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
