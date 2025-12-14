<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Admin\StudioController;

// --- 1. HALAMAN PUBLIK ---
Route::get('/', [FrontController::class, 'index'])->name('welcome');
Route::get('/film/{id}', [FrontController::class, 'show'])->name('film.show');

// --- 2. AUTHENTICATION ---
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

// --- 3. USER LOGGED IN (User Biasa) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/booking/seat/{schedule_id}', [BookingController::class, 'showSeatSelection'])->name('booking.seat');
    Route::post('/booking/seat', [BookingController::class, 'storeSeat'])->name('booking.storeSeat');
    Route::get('/history', [BookingController::class, 'history'])->name('bookings.history');
    Route::get('/booking/ticket/{id}', [BookingController::class, 'showTicket'])->name('bookings.ticket');
});

// --- 4. ADMIN ROUTES ---
// Group ini otomatis menambahkan awalan URL '/admin' dan awalan nama route 'admin.'
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
        
    // URL: /admin/dashboard
    // Name: admin.dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Films
    Route::resource('films', FilmController::class);

    // CRUD Schedules
    Route::resource('schedules', ScheduleController::class);

    Route::resource('studios', StudioController::class);

    Route::get('/export-csv', [DashboardController::class, 'export'])->name('export');
});

Route::get('/refresh-captcha', function () {
    return response()->json(['captcha' => captcha_src()]);
})->name('captcha.refresh');

