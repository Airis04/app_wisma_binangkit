<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Midtrans callback routes
Route::get('/booking/success', function () {
    return view('booking.success');
})->name('booking.success');

Route::get('/my-bookings', function () {
    return view('booking.my-bookings');
})->name('my-bookings');
