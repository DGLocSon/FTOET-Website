<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TournamentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\GameProfileController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/teams', [TeamController::class, 'store']);
});
Route::get('/teams', [TeamController::class, 'index']);
Route::get('/teams/{id}', [TeamController::class, 'show']);

//auth to use
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/teams', [TeamController::class, 'store']);
    Route::post('/teams/{id}/join', [TeamController::class, 'join']);
    Route::post('/teams/{id}/leave', [TeamController::class, 'leave']);
    Route::delete('/teams/{id}', [TeamController::class, 'destroy']);
    Route::get('/me/profiles', [GameProfileController::class, 'index']);
    Route::post('/me/profiles', [GameProfileController::class, 'updateOrCreate']);
});
Route::get('/tournaments', [TournamentController::class, 'index']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
