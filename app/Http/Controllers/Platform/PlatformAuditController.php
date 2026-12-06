<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PlatformAuditController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $filters = $request->validate([
            'action' => ['nullable', 'string', 'max:120'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $logs = AuditLog::query()
            ->with('actor:id,name,email')
            ->where(function ($query): void {
                $query->where('action', 'like', 'platform.%')
                    ->orWhere('action', 'owner.registered');
            })
            ->when($filters['action'] ?? null, fn ($query, string $action) => $query->where('action', $action))
            ->when($filters['from'] ?? null, fn ($query, string $date) => $query->whereDate('occurred_at', '>=', $date))
            ->when($filters['to'] ?? null, fn ($query, string $date) => $query->whereDate('occurred_at', '<=', $date))
            ->orderByDesc('occurred_at')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (AuditLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'subject_type' => $log->subject_type,
                'subject_id' => $log->subject_id,
                'actor' => $log->actor?->only(['name', 'email']),
                'reason' => $log->reason,
                'occurred_at' => $log->occurred_at->toIso8601String(),
            ]);

        return Inertia::render('Platform/Audit', [
            'logs' => $logs,
            'filters' => [
                'action' => $filters['action'] ?? '',
                'from' => $filters['from'] ?? '',
                'to' => $filters['to'] ?? '',
            ],
            'actions' => AuditLog::query()
                ->where(fn ($query) => $query->where('action', 'like', 'platform.%')->orWhere('action', 'owner.registered'))
                ->distinct()
                ->orderBy('action')
                ->pluck('action'),
        ]);
    }
}
