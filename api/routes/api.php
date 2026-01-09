<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\HomestayController;
use App\Http\Controllers\RecentlyViewedController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Homestay routes (public, but with optional auth for bookmark status)
Route::get('/homestays', [HomestayController::class, 'index']);
Route::get('/homestays/featured', [HomestayController::class, 'featured']);
Route::get('/homestays/category/{category}', [HomestayController::class, 'byCategory']);
Route::get('/homestays/{homestay}', [HomestayController::class, 'show']);

// Reviews (public - anyone can view reviews)
Route::get('/reviews', [ReviewController::class, 'index']);

// Midtrans callback (public - called by Midtrans server)
Route::post('/bookings/notification', [BookingController::class, 'handleNotification']);
Route::post('/payment/notification', [BookingController::class, 'handleNotification']); // Alias for Midtrans

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::post('/user/profile', [AuthController::class, 'updateProfile']);

    // Bookmarks
    Route::get('/bookmarks', [BookmarkController::class, 'index']);
    Route::post('/bookmarks/{homestay}', [BookmarkController::class, 'store']);
    Route::delete('/bookmarks/{homestay}', [BookmarkController::class, 'destroy']);
    Route::post('/bookmarks/{homestay}/toggle', [BookmarkController::class, 'toggle']);

    // Recently Viewed
    Route::get('/recently-viewed', [RecentlyViewedController::class, 'index']);
    Route::delete('/recently-viewed', [RecentlyViewedController::class, 'clear']);

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
    Route::get('/bookings/{booking}/status', [BookingController::class, 'checkStatus']);
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    Route::get('/payment/config', [BookingController::class, 'getPaymentConfig']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::get('/bookings/{booking}/can-review', [ReviewController::class, 'canReview']);
    Route::get('/bookings/{booking}/review', [ReviewController::class, 'getBookingReview']);
});

