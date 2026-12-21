<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/modules/{module}', [ModulePlaceholderController::class, 'show'])
        ->where('module', '[a-z\-]+')
        ->name('modules.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('/users/{id}/restore', [UserController::class, 'restore'])
            ->whereNumber('id')
            ->name('users.restore');

        // TODO (Orang 2): Mount CRUD kategori & fasilitas lapangan (admin.facilities.*) di sini.
        // TODO (Orang 4): Mount moderasi ulasan & feedback admin di sini.
    });

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');

        // TODO (Orang 3): Mount daftar booking hari ini & verifikasi check-in QR staff di sini.
    });

// Shared admin + staff middleware group ready for Orang 2 schedule & maintenance CRUD.
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    // TODO (Orang 2): Mount CRUD jadwal operasional, peak hour, dan slot maintenance di sini.
});

Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');

        // TODO (Orang 2): Mount daftar & filter fasilitas publik/customer di sini.
        // TODO (Orang 3): Mount CRUD booking, reschedule, Midtrans Snap, dan e-tiket QR di sini.
        // TODO (Orang 4): Mount form ulasan & feedback customer di sini.
    });

require __DIR__.'/auth.php';
