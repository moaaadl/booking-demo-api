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
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ─── Routes d'Authentification ─────────────────────────────────────
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// ─── Routes Protégées (authentification requise) ───────────────────
Route::middleware(['auth:sanctum'])->group(function () {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/change-password', [ProfileController::class, 'updatePassword']);
    Route::get('/user', function (Request $request) { return $request->user(); });

    // Réservations & Planning
    Route::get('/my-bookings', [BookingController::class, 'myBookings']);
    Route::post('/demander-reservation-user', [DemandeReservationController::class, 'enregistrerDemandeReservationUser'])->name('demander-reservation');
    
    // Gestion des demandes
    Route::get('/demands', [DemandeController::class, 'index']);
    Route::put('/demands/{id}', [DemandeController::class, 'update']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAllRead']);
    
    // Token Push Notifications
    Route::post('/push-tokens/register', [PushTokenController::class, 'store']);
});

// ─── Routes Publiques ──────────────────────────────────────────────
Route::get('/services', [BookingController::class, 'getServices']);
Route::post('/recuperation-horaire-disponible', [JourController::class, 'recuperHoraireDisponible'])->name('recuperation-horaire-disponible');

Route::get('/test', function () { return "API en ligne"; });
