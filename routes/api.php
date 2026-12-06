<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeController;

Route::post('/demandes', [DemandeController::class, 'store']);
Route::get('/demandes', [DemandeController::class, 'index']);
Route::patch('/demandes/{id}/statut', [DemandeController::class, 'updateStatut']);
Route::get('/demandes/{id}', [DemandeController::class, 'show']);
Route::patch('/demandes/{id}/annuler', [DemandeController::class, 'annuler']);
