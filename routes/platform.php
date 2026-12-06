<?php

use App\Http\Controllers\Platform\PlatformAuditController;
use App\Http\Controllers\Platform\PlatformDashboardController;
use App\Http\Controllers\Platform\PlatformOwnerController;
use App\Http\Controllers\Platform\PlatformStatisticsController;
use Illuminate\Support\Facades\Route;

Route::prefix('platform')
    ->name('platform.')
    ->middleware(['auth', 'verified', 'active', 'role:super_admin'])
    ->group(function (): void {
        Route::get('/', PlatformDashboardController::class)->name('dashboard');
        Route::get('owners', [PlatformOwnerController::class, 'index'])->name('owners.index');
        Route::get('owners/{owner}', [PlatformOwnerController::class, 'show'])->name('owners.show');
        Route::post('owners/{owner}/activate', [PlatformOwnerController::class, 'activate'])->name('owners.activate');
        Route::post('owners/{owner}/suspend', [PlatformOwnerController::class, 'suspend'])->name('owners.suspend');
        Route::get('statistics', PlatformStatisticsController::class)->name('statistics.index');
        Route::get('audit', PlatformAuditController::class)->name('audit.index');
    });
