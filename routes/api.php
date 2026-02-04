<?php

use App\Http\Controllers\Api\WishController;
use App\Http\Controllers\TelegramController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\WishWebController;


Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::apiResource('users', UserController::class);

    Route::post('/wishes', [WishController::class, 'store']);
    Route::post('/wishes/from-url', [WishController::class, 'storeFromUrl']);

    Route::get('/wishes', [WishController::class, 'index']);
});

// Telegram webhook endpoint (no auth, Telegram posts here)
Route::post('/telegram/webhook', [TelegramController::class, 'webhook'])
    ->name('telegram.webhook');
Route::get('/telegram/my-wishes', [WishWebController::class, 'index'])->name('telegram.wishes');
