<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [GameController::class, 'dashboard'])->name('dashboard');
    Route::get('/leaderboard', [GameController::class, 'leaderboard'])->name('leaderboard');
    Route::post('/game/start', [GameController::class, 'start']);
    Route::get('/game/{id}/round/{number}', [GameController::class, 'showRound']);
    Route::post('/game/{id}/round/{number}', [GameController::class, 'submitGuess']);
    Route::get('/game/{id}/results', [GameController::class, 'results']);
});

Route::get('/', function () {
    return redirect('/dashboard');
});
