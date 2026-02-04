<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    public function webhook(Request $request)
    {
        try {
            // Цей метод сканує вхідне повідомлення на наявність команд (/start)
            // і автоматично запускає відповідний клас команди
            Telegram::commandsHandler(true);
        } catch (\Throwable $e) {
            Log::error('Telegram Error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
}
