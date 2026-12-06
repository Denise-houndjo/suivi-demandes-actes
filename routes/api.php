<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\AuthController;

Route::post('/demandes', [DemandeController::class, 'store']);
Route::get('/demandes', [DemandeController::class, 'index']);
Route::patch('/demandes/{id}/statut', [DemandeController::class, 'updateStatut']);
Route::get('/demandes/{id}', [DemandeController::class, 'show']);
Route::patch('/demandes/{id}/annuler', [DemandeController::class, 'annuler']);
Route::post('/register', [AuthController::class, 'register']);

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes nécessitant une authentification
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
