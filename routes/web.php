<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffScheduleController;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Property management routes
    Route::resource('properties', PropertyController::class);

    // Room management routes
    Route::resource('rooms', RoomController::class);

    // Booking management routes
    Route::resource('bookings', BookingController::class);

    // Guest management routes
    Route::resource('guests', GuestController::class);

    // Housekeeping management routes
    Route::resource('housekeeping', HousekeepingController::class);

    // Staff management routes
    Route::resource('staff', StaffController::class);

    // Staff schedule routes (nested under staff)
    Route::post('/staff/{staff}/schedules', [StaffScheduleController::class, 'store'])->name('staff.schedules.store');
    Route::put('/staff/{staff}/schedules/{schedule}', [StaffScheduleController::class, 'update'])->name('staff.schedules.update');
    Route::delete('/staff/{staff}/schedules/{schedule}', [StaffScheduleController::class, 'destroy'])->name('staff.schedules.destroy');
});

require __DIR__.'/settings.php';
