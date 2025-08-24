<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SessionController;

// ✅ Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ✅ API dilindungi Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // ✅ Chat
    Route::post('/chat', [ChatController::class, 'send']);
    Route::post('/chat/reset', [SessionController::class, 'reset']);
    Route::delete('/chat/{session}', [SessionController::class, 'destroy']);

    // ✅ History
    Route::get('/chat/sessions', [SessionController::class, 'index']);
    Route::get('/chat/sessions/{session}', [SessionController::class, 'show']);
});
