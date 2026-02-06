<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\ProfileController;


Route::post('/register', [RegisteredUserController::class, 'store']);

Route::middleware(['auth:sanctum'])->get('/profile', [ProfileController::class, 'show']);
Route::middleware(['auth:sanctum'])->post('/change-password', [ProfileController::class, 'updatePassword']);
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

Route::get('/demands', [DemandeController::class, 'index']);
Route::put('/demands/{id}', [DemandeController::class, 'update']);



