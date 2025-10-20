<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/profile', [AuthController::class, 'profile']);
    
    Route::prefix('agendas')->group(function () {
        Route::post('/', [\App\Http\Controllers\AgendaController::class, 'create']);
        Route::get('/', [\App\Http\Controllers\AgendaController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\AgendaController::class, 'show']);
        Route::put('/{id}', [\App\Http\Controllers\AgendaController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\AgendaController::class, 'destroy']);
    });
    
    Route::prefix('tasks')->group(function () {
        Route::post('/', [\App\Http\Controllers\TaskController::class, 'create']);
        Route::get('/', [\App\Http\Controllers\TaskController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\TaskController::class, 'show']);
        Route::put('/{id}', [\App\Http\Controllers\TaskController::class, 'update']);
        Route::delete('/{id}', [\App\Http\Controllers\TaskController::class, 'destroy']);
    });

});



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
