<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\Tenant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Inertia;
use Inertia\Response;

class PlatformDashboardController extends Controller
{
    public function __invoke(): Response
    {
        $since = CarbonImmutable::now('Asia/Jakarta')->subDays(30);

        return Inertia::render('Platform/Dashboard', [
            'ownerCounts' => [
                'active' => User::query()->where('role', 'owner')->where('account_status', 'active')->count(),
                'suspended' => User::query()->where('role', 'owner')->where('account_status', 'suspended')->count(),
            ],
            'propertyCount' => Property::query()->where('status', 'active')->count(),
            'roomCount' => Room::query()->whereNull('archived_at')->count(),
            'tenantCount' => Tenant::query()->count(),
            'activeTenancyCount' => Tenancy::query()->where('status', 'active')->count(),
            'newOwnerCount' => User::query()->where('role', 'owner')->where('created_at', '>=', $since)->count(),
            'recentOwners' => User::query()
                ->where('role', 'owner')
                ->with('tenant:id,owner_user_id,display_name')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
                ->map(fn (User $owner) => [
                    'id' => $owner->id,
                    'name' => $owner->name,
                    'email' => $owner->email,
                    'account_status' => $owner->account_status,
                    'created_at' => $owner->created_at?->toIso8601String(),
                    'tenant_name' => $owner->tenant?->display_name,
                    'property_count' => $owner->tenant === null
                        ? 0
                        : Property::query()->where('tenant_id', $owner->tenant->id)->where('status', 'active')->count(),
                ]),
            'recentAudit' => AuditLog::query()
                ->with('actor:id,name')
                ->where(function ($query): void {
                    $query->where('action', 'like', 'platform.%')
                        ->orWhere('action', 'owner.registered');
                })
                ->orderByDesc('occurred_at')
                ->limit(6)
                ->get()
                ->map(fn (AuditLog $log) => [
                    'id' => $log->id,
                    'action' => $log->action,
                    'actor' => $log->actor?->name,
                    'occurred_at' => $log->occurred_at->toIso8601String(),
                ]),
        ]);
    }
}
