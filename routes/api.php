<?php

use App\Http\Controllers\Api\SalleApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DepartementApiController;
use App\Http\Controllers\Api\FiliereApiController;
use App\Http\Controllers\Api\NiveauApiController;

// Toutes les routes de ce fichier sont automatiquement préfixées par /api
// et reçoivent le groupe de middlewares "api" (pas de session, pas de CSRF).

Route::get('/ping', fn () => response()->json([
    'application' => config('app.name'),
    'statut'      => 'ok',
    'date'        => now()->toIso8601String(),
]));

// Salles : les 5 routes REST (index, store, show, update, destroy)
Route::apiResource('salles', SalleApiController::class);

// Départements : les 5 routes REST (index, store, show, update, destroy)
Route::apiResource('departements', DepartementApiController::class);

// Filières : les 5 routes REST (index, store, show, update, destroy)
Route::apiResource('filieres', FiliereApiController::class);

// Niveaux : les 5 routes REST (index, store, show, update, destroy)
Route::apiResource('niveaux', NiveauApiController::class)
    ->parameters(['niveaux' => 'niveau']);
