<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\ClasseApiController;
use App\Http\Controllers\api\DepartementApiController;
use App\Http\Controllers\api\FiliereApiController;
use App\Http\Controllers\api\JwtAuthController;
use App\Http\Controllers\api\NiveauApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Authentification
|--------------------------------------------------------------------------
| throttle:5,1 = 5 tentatives de connexion par minute au maximum (anti force brute)
*/
// Sanctum
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});

// JWT
Route::post('/jwt/login', [JwtAuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/jwt/refresh', [JwtAuthController::class, 'refresh']);
Route::middleware('auth:api')->group(function () {
    Route::get('/jwt/me', [JwtAuthController::class, 'me']);
    Route::post('/jwt/logout', [JwtAuthController::class, 'logout']);
});

/*
|--------------------------------------------------------------------------
| 2. Lecture : publique
|--------------------------------------------------------------------------
*/
Route::apiResource('departements', DepartementApiController::class)->only(['index', 'show']);
Route::apiResource('filieres', FiliereApiController::class)->only(['index', 'show']);
Route::apiResource('niveaux', NiveauApiController::class)->only(['index', 'show'])
    ->parameters(['niveaux' => 'niveau']);
Route::apiResource('classes', ClasseApiController::class)->only(['index', 'show'])
    ->parameters(['classes' => 'classe']);

/*
|--------------------------------------------------------------------------
| 3. Écriture (ajout, modification, suppression) : jeton obligatoire
|--------------------------------------------------------------------------
| auth:sanctum,api = accepte un jeton Sanctum OU un JWT
*/
Route::middleware('auth:sanctum,api')->group(function () {
    Route::apiResource('departements', DepartementApiController::class)->except(['index', 'show']);
    Route::apiResource('filieres', FiliereApiController::class)->except(['index', 'show']);
    Route::apiResource('niveaux', NiveauApiController::class)->except(['index', 'show'])
        ->parameters(['niveaux' => 'niveau']);
    Route::apiResource('classes', ClasseApiController::class)->except(['index', 'show'])
        ->parameters(['classes' => 'classe']);
});
