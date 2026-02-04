<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramController;

Route::get('/', function () {
    return view('welcome');
});

// Endpoint to register webhook with Telegram (run once after deploy)
Route::get('/telegram/set-webhook', [TelegramController::class, 'setWebhook'])
    ->name('telegram.setWebhook');

Route::post('/telegram/webhook', [TelegramController::class, 'webhook'])
    ->name('telegram.webhook');
