<?php

use App\Http\Controllers\Auth\LoginChallengeController;
use App\Http\Controllers\Catalog\PropertyController as CatalogPropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Media\PhotoController as MediaPhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/health/revision', function () {
    $file = config('app.release_file', base_path('release.sha'));
    $revision = is_file($file) ? trim((string) file_get_contents($file)) : '';
    abort_unless((bool) preg_match('/\A[a-f0-9]{40}\z/', $revision), 503);

    return response($revision, 200, ['Content-Type' => 'text/plain', 'Cache-Control' => 'no-store, private']);
});

Route::get('/', [CatalogPropertyController::class, 'index'])->name('home');

Route::get('/kost/{property}', [CatalogPropertyController::class, 'show'])
    ->whereNumber('property')
    ->name('catalog.show');

Route::get('/media/photos/{photo}', [MediaPhotoController::class, 'show'])
    ->whereNumber('photo')
    ->name('media.photos.show');

Route::inertia('/homepage', 'Welcome')->name('homepage');

Route::get('login/check-email', [LoginChallengeController::class, 'notice'])
    ->name('login.challenge.notice');

Route::post('login/check-email/resend', [LoginChallengeController::class, 'resend'])
    ->middleware('throttle:6,1')
    ->name('login.challenge.resend');

Route::get('login/challenge/{token}', [LoginChallengeController::class, 'confirm'])
    ->name('login.challenge.confirm');

Route::post('login/challenge/{token}', [LoginChallengeController::class, 'consume'])
    ->middleware('throttle:10,1')
    ->name('login.challenge.consume');

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'active', 'role:owner,super_admin'])
    ->name('dashboard');

require __DIR__.'/owner.php';
require __DIR__.'/platform.php';
require __DIR__.'/settings.php';
