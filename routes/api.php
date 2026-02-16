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
use App\Http\Controllers\ReservationApprovalController;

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
Route::middleware('auth:sanctum')->post('/test-notification', function (Request $request) {
        $service = new \App\Services\ExpoNotificationService();
        return $service->sendToUser(
            $request->user(),
            "Test Notification",
            "It works! M1, M2, and M3 are operational. 🚀"
        );
});

// booking routes
Route::get('/services', [BookingController::class, 'getServices']);
Route::middleware(['auth:sanctum'])->get('/my-bookings', [BookingController::class, 'myBookings']);
Route::post('/recuperation-horaire-disponible', [JourController::class, 'recuperHoraireDisponible'])->name('recuperation-horaire-disponible');
Route::middleware(['auth:sanctum'])->post('/demander-reservation-user', [DemandeReservationController::class, 'enregistrerDemandeReservationUser'])->name('demander-reservation');
Route::middleware(['auth:sanctum'])->post('/reservations/{reservation}/approve', [ReservationApprovalController::class, 'approve']);

// demande routes
Route::middleware(['auth:sanctum'])->get('/demands', [DemandeController::class, 'index']);
Route::put('/demands/{id}', [DemandeController::class, 'update']);

Route::middleware('auth:sanctum')->post('/push-tokens/register', [PushTokenController::class, 'store']);
