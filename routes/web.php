<?php

use App\Http\Controllers\Admin\ApartmentController as AdminApartmentController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ContactSettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [ApartmentController::class, 'index'])->name('home');
Route::get('/apartments/{apartment}', [ApartmentController::class, 'show'])->name('apartments.show');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

// Authenticated user dashboard & profile
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (request()->user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('apartments', AdminApartmentController::class);
    Route::patch('apartments/{apartment}/status', [AdminApartmentController::class, 'updateStatus'])->name('apartments.updateStatus');
    Route::delete('apartments/{apartment}/images/{image}', [AdminApartmentController::class, 'destroyImage'])->name('apartments.images.destroy');

    // Bookings management & export
    Route::get('bookings/export', [AdminBookingController::class, 'export'])->name('bookings.export');
    Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'update', 'destroy']);

    // Admin and Staff accounts management (Kepala & Admin can access)
    Route::resource('users', UserController::class)->middleware('manage_users');

    // Contact & Footer settings (Kepala & Admin can edit)
    Route::get('contact-settings', [ContactSettingController::class, 'edit'])->name('contact.edit')->middleware('manage_users');
    Route::put('contact-settings', [ContactSettingController::class, 'update'])->name('contact.update')->middleware('manage_users');
});

require __DIR__.'/auth.php';
