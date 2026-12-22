<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\FacilityController as CustomerFacilityController;
use App\Http\Controllers\Customer\FeedbackController as CustomerFeedbackController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MaintenanceSlotController;
use App\Http\Controllers\ModulePlaceholderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Models\Category;
use App\Models\Facility;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $categories = collect();
    $facilities = collect();
    $activeFacilityCount = 0;
    $lowestHourlyRate = null;

    if (Schema::hasTable('categories') && Schema::hasTable('facilities')) {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['facilities' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $activeFacilityCount = Facility::query()->where('is_active', true)->count();
        $lowestHourlyRate = Facility::query()->where('is_active', true)->min('price_per_hour');

        $facilities = Facility::query()
            ->where('is_active', true)
            ->with(['category', 'schedules'])
            ->orderBy('price_per_hour')
            ->take(6)
            ->get();
    }

    return view('welcome', [
        'categories' => $categories,
        'facilities' => $facilities,
        'activeFacilityCount' => $activeFacilityCount,
        'lowestHourlyRate' => $lowestHourlyRate,
    ]);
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

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::patch('/categories/{id}/restore', [CategoryController::class, 'restore'])
            ->whereNumber('id')
            ->name('categories.restore');
        Route::resource('facilities', FacilityController::class);
        Route::patch('/facilities/{id}/restore', [FacilityController::class, 'restore'])
            ->whereNumber('id')
            ->name('facilities.restore');
        Route::get('/feedbacks', [AdminFeedbackController::class, 'index'])->name('feedbacks.index');
        Route::patch('/feedbacks/{feedback}', [AdminFeedbackController::class, 'update'])->name('feedbacks.update');
        Route::delete('/feedbacks/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedbacks.destroy');
    });

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');

        // TODO (Orang 3): Mount daftar booking hari ini & verifikasi check-in QR staff di sini.
    });

// Shared admin + staff middleware group for schedule & maintenance CRUD.
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::resource('maintenance-slots', MaintenanceSlotController::class)
        ->parameters(['maintenance-slots' => 'maintenance_slot'])
        ->except(['show']);
});

Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');

        Route::get('/facilities', [CustomerFacilityController::class, 'index'])->name('facilities.index');
        Route::get('/facilities/{facility}', [CustomerFacilityController::class, 'show'])->name('facilities.show');
        // TODO (Orang 3): Mount CRUD booking, reschedule, Midtrans Snap, dan e-tiket QR di sini.
        Route::resource('feedbacks', CustomerFeedbackController::class)->except(['show']);
    });

require __DIR__.'/auth.php';