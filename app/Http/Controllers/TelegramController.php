<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wish;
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

                $user = User::firstOrCreate(
                    ['telegram_id' => $chatId],
                    ['name' => $message->getFrom()->getFirstName() ?? 'User']
                );

                if ($text === '➕ Створити бажання') {
                    $user->update(['telegram_step' => 'awaiting_wish_title']);

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => 'Чудово! Напиши назву свого бажання (наприклад: Політ на повітряній кулі):'
                    ]);
                    return response()->json(['ok' => true]);
                }

                if ($text === '📜 Мої бажання') {
                    $wishes = $user->wishes()->latest()->get();

                    if ($wishes->isEmpty()) {
                        $responseText = "Твій список поки порожній. Час додати щось цікаве! ✨";
                    } else {
                        $responseText = "Твої бажання: \n\n";
                        foreach ($wishes as $index => $wish) {
                            $num = $index + 1;
                            $responseText .= "{$num}. {$wish->title}\n";
                        }
                    }

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => $responseText
                    ]);
                    return response()->json(['ok' => true]);
                }

                if ($user->telegram_step === 'awaiting_wish_title') {
                    Wish::create([
                        'user_id' => $user->id,
                        'title' => $text,
                    ]);

                    $user->update(['telegram_step' => null]);

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => "✅ Бажання «{$text}» збережено у твій список!"
                    ]);
                    return response()->json(['ok' => true]);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Telegram Error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
}
