<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DemandeController;

// auth routes
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

// profile routes
Route::middleware(['auth:sanctum'])->get('/profile', [ProfileController::class, 'show']);
Route::middleware(['auth:sanctum'])->post('/change-password', [ProfileController::class, 'updatePassword']);
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// booking routes
Route::get('/services', [BookingController::class, 'getServices']);
Route::get('/availability', [BookingController::class, 'checkAvailability']);
Route::middleware(['auth:sanctum'])->post('/demande-reservation', [BookingController::class, 'store']);
Route::middleware(['auth:sanctum'])->get('/my-bookings', [BookingController::class, 'myBookings']);

// demande routes
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/demands', [DemandeController::class, 'index']);
    Route::put('/demands/{id}', [DemandeController::class, 'update']);
});



