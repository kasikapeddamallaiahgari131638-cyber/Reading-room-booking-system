<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// The home page simply sends people to the dashboard (guests are then sent to the login page).
Route::redirect('/', '/dashboard');

// Login page: only for visitors who are NOT logged in yet. Max 10 attempts per minute.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Everything below needs a logged-in administrator.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource routes create index/create/store/edit/update/destroy automatically.
    Route::resource('users', UserController::class)->except('show');
    Route::resource('seats', SeatController::class)->except('show');

    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::resource('bookings', BookingController::class)->except('show');
});
