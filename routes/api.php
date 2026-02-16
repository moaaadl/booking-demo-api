<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\JourController;
use App\Http\Controllers\DemandeReservationController;
use App\Http\Controllers\PushTokenController;
use App\Http\Controllers\NotificationController;

// auth routes
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

// profile routes
Route::middleware(['auth:sanctum'])->get('/profile', [ProfileController::class, 'show']);
Route::middleware(['auth:sanctum'])->post('/change-password', [ProfileController::class, 'updatePassword']);
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function () {
    return "salaam";
});

// booking routes
Route::get('/services', [BookingController::class, 'getServices']);
Route::middleware(['auth:sanctum'])->get('/my-bookings', [BookingController::class, 'myBookings']);
Route::post('/recuperation-horaire-disponible', [JourController::class, 'recuperHoraireDisponible'])->name('recuperation-horaire-disponible');
Route::middleware(['auth:sanctum'])->post('/demander-reservation-user', [DemandeReservationController::class, 'enregistrerDemandeReservationUser'])->name('demander-reservation');

// demande routes
Route::middleware(['auth:sanctum'])->get('/demands', [DemandeController::class, 'index']);
Route::middleware(['auth:sanctum'])->put('/demands/{id}', [DemandeController::class, 'update']);

// notification routes
Route::middleware(['auth:sanctum'])->get('/notifications', [NotificationController::class, 'index']);
Route::middleware(['auth:sanctum'])->post('/notifications/mark-read', [NotificationController::class, 'markAllRead']);

// push token routes
Route::middleware('auth:sanctum')->post('/push-tokens/register', [PushTokenController::class, 'store']);
