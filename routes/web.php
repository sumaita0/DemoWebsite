<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/search', [ServiceController::class, 'search'])->name('services.search');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Booking
Route::get('/bookings/create/{service}', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings/store/{service}', [BookingController::class, 'store'])->name('bookings.store');
// Booking success page
Route::get('/bookings/success', [BookingController::class, 'success'])->name('bookings.success');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{serviceId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
