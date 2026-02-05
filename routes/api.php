<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;

// auth routes
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

Route::middleware(['auth:sanctum'])->get('/profile', [ProfileController::class, 'show']);

// booking routes
Route::get('/services', [BookingController::class, 'getServices']);
Route::get('/availability', [BookingController::class, 'checkAvailability']);
Route::post('/demande-reservation', [BookingController::class, 'store']);
Route::middleware(['auth:sanctum'])->get('/my-bookings', [BookingController::class, 'myBookings']);
