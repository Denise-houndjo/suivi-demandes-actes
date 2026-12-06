<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemandeController;

Route::post('/demandes', [DemandeController::class, 'store']);
