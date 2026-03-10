<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Telegram\TelegramController;
use App\Http\Controllers\Telegram\WishWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/telegram/my-wishes', [WishWebController::class, 'index'])->name('telegram.wishes');
Route::post('/telegram/webhook', [TelegramController::class, 'webhook'])
    ->name('telegram.webhook');

// Endpoint to register webhook with Telegram (run once after deploy)
Route::get('/telegram/set-webhook', [TelegramController::class, 'setWebhook'])
    ->name('telegram.setWebhook');

require __DIR__.'/auth.php';
