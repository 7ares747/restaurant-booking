<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\UserBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');

Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
    Route::get('/bookings', [UserBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [UserBookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [UserBookingController::class, 'myBookings'])->name('bookings.my');


    Route::get('/available-tables', [\App\Http\Controllers\Api\TableController::class, 'available'])->name('api.available');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Дашбоард
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Управление пользователями
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::get('users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('toggle-admin');

    // Управление столиками
    Route::resource('table', App\Http\Controllers\Admin\BookingController::class)->except(['show']);

    // Управление бронями
    Route::get('bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}/approve', [App\Http\Controllers\Admin\BookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('bookings/{booking}/reject', [App\Http\Controllers\Admin\BookingController::class, 'reject'])->name('bookings.reject');
    Route::delete('bookings/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
});
