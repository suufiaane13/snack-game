<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ScoreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Routes d'authentification (publiques)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Routes publiques pour les classements
Route::prefix('scores')->group(function () {
    Route::get('/', [ScoreController::class, 'index']); // Classement global
    Route::get('/best', [ScoreController::class, 'bestScores']); // Meilleurs scores par utilisateur
});

// Routes protégées par authentification
Route::middleware('auth:sanctum')->group(function () {
    // Authentification
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::get('/best-score', [AuthController::class, 'bestScore']);
    });

    // Scores protégés
    Route::prefix('scores')->group(function () {
        Route::post('/', [ScoreController::class, 'store']); // Sauvegarder un score
        Route::get('/my-scores', [ScoreController::class, 'userScores']); // Mes scores
        Route::get('/my-best', [ScoreController::class, 'bestScore']); // Mon meilleur score
    });
});

// Route de test
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Snack Game is running!',
        'timestamp' => now()
    ]);
});
