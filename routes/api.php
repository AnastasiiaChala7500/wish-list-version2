<?php

use App\Http\Controllers\Api\WishController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;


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
