<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\JwtService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PlatformOwnerController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['active', 'suspended'])],
        ]);

        $owners = User::query()
            ->where('role', 'owner')
            ->when($filters['q'] ?? null, function ($query, string $search): void {
                $search = '%'.trim($search).'%';
                $query->where(fn ($inner) => $inner->where('name', 'like', $search)->orWhere('email', 'like', $search));
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('account_status', $status))
            ->with('tenant:id,owner_user_id,display_name')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString()
            ->through(fn (User $owner) => [
                'id' => $owner->id,
                'name' => $owner->name,
                'email' => $owner->email,
                'account_status' => $owner->account_status,
                'email_verified_at' => $owner->email_verified_at?->toIso8601String(),
                'created_at' => $owner->created_at?->toIso8601String(),
                'tenant_name' => $owner->tenant?->display_name,
                'property_count' => $owner->tenant === null ? 0 : Property::query()->where('tenant_id', $owner->tenant->id)->where('status', 'active')->count(),
                'room_count' => $owner->tenant === null ? 0 : Room::query()->where('tenant_id', $owner->tenant->id)->whereNull('archived_at')->count(),
            ]);

        return Inertia::render('Platform/Owners/Index', [
            'owners' => $owners,
            'filters' => ['q' => $filters['q'] ?? '', 'status' => $filters['status'] ?? ''],
        ]);
    }

    public function show(string $owner): Response
    {
        $record = User::query()
            ->where('role', 'owner')
            ->with('tenant')
            ->findOrFail((int) $owner);

        $properties = $record->tenant === null
            ? collect()
            : Property::query()
                ->where('tenant_id', $record->tenant->id)
                ->withCount(['rooms' => fn ($query) => $query->whereNull('archived_at')])
                ->orderBy('name')
                ->get()
                ->map(fn (Property $property) => [
                    'id' => $property->id,
                    'name' => $property->name,
                    'status' => $property->status,
                    'room_count' => (int) $property->rooms_count,
                ]);

        return Inertia::render('Platform/Owners/Show', [
            'owner' => [
                'id' => $record->id,
                'name' => $record->name,
                'email' => $record->email,
                'account_status' => $record->account_status,
                'email_verified_at' => $record->email_verified_at?->toIso8601String(),
                'created_at' => $record->created_at?->toIso8601String(),
                'tenant_name' => $record->tenant?->display_name,
                'property_count' => $properties->count(),
                'room_count' => $properties->sum('room_count'),
            ],
            'properties' => $properties,
        ]);
    }

    public function activate(Request $request, string $owner, AuditLogger $audit): RedirectResponse
    {
        return $this->changeStatus($request, (int) $owner, 'active', 'platform.owner_activated', $audit);
    }

    public function suspend(Request $request, string $owner, AuditLogger $audit, JwtService $jwt): RedirectResponse
    {
        return $this->changeStatus($request, (int) $owner, 'suspended', 'platform.owner_suspended', $audit, $jwt);
    }

    private function changeStatus(
        Request $request,
        int $ownerId,
        string $status,
        string $action,
        AuditLogger $audit,
        ?JwtService $jwt = null,
    ): RedirectResponse {
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
            'confirmation' => ['accepted'],
        ]);
        $record = User::query()->where('role', 'owner')->findOrFail($ownerId);

        DB::transaction(function () use ($request, $record, $status, $action, $data, $audit): void {
            $oldStatus = $record->account_status;
            $record->forceFill(['account_status' => $status])->save();
            $audit->record(
                actor: $request->user(),
                tenant: $record->tenant,
                action: $action,
                subjectType: 'user',
                subjectId: $record->id,
                oldValues: ['account_status' => $oldStatus],
                newValues: ['account_status' => $status, 'reason' => $data['reason']],
            );
        });

        if ($status === 'suspended' && $jwt !== null) {
            $jwt->revokeAllForUser($record);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $status === 'active' ? 'Akun pemilik diaktifkan kembali.' : 'Akun pemilik ditangguhkan.',
        ]);

        return back();
    }
}
