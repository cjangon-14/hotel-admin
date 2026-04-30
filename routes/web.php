<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\RoomController;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Room management routes
    Route::resource('rooms', RoomController::class);

    // Booking management routes
    Route::resource('bookings', BookingController::class);

    // Guest management routes
    Route::resource('guests', GuestController::class);

    // Housekeeping management routes
    Route::resource('housekeeping', HousekeepingController::class);
});

require __DIR__.'/settings.php';
