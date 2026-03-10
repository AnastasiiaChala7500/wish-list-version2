<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    public function webhook(Request $request)
    {
        try {
            $update = Telegram::commandsHandler(true);

            $message = $update->getMessage();
            if ($message && $message->has('text')) {
                $text = $message->getText();
                $chatId = $message->getChat()->getId();

                if ($text === '➕ Створити бажання') {
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => 'Чудово! Напиши назву свого бажання (наприклад: Політ на повітряній кулі):'
                    ]);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Telegram Error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
}
