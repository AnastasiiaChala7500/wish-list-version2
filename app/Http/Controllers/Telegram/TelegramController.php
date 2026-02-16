<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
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

            // 1. Inline-button (Delete)
            $callbackQuery = $update->getCallbackQuery();
            if ($callbackQuery) {
                $data = $callbackQuery->getData();
                $chatId = $callbackQuery->getMessage()->getChat()->getId();

                if (str_starts_with($data, 'delete_wish_')) {
                    $wishId = str_replace('delete_wish_', '', $data);
                    Wish::where('id', $wishId)->delete();

                    Telegram::answerCallbackQuery([
                        'callback_query_id' => $callbackQuery->getId(),
                        'text' => '🗑 Бажання видалено!'
                    ]);

                    Telegram::deleteMessage([
                        'chat_id' => $chatId,
                        'message_id' => $callbackQuery->getMessage()->getMessageId()
                    ]);
                }
                return response()->json(['ok' => true]);
            }

            $message = $update->getMessage();
            if ($message && $message->has('text')) {
                $text = $message->getText();
                $chatId = $message->getChat()->getId();

                $user = User::firstOrCreate(
                    ['telegram_id' => $chatId],
                    ['name' => $message->getFrom()->getFirstName() ?? 'User']
                );

                // 2. Button "📜 Мої бажання"
                if ($text === '📜 Мої бажання') {
                    $url = config('app.url') . "/telegram/my-wishes?tg_id=" . $chatId;

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => "Натисни кнопку нижче, щоб відкрити свій список бажань:",
                        'reply_markup' => json_encode([
                            'inline_keyboard' => [[
                                ['text' => '🚀 Відкрити вішліст', 'web_app' => ['url' => $url]]
                            ]]
                        ])
                    ]);
                    return response()->json(['ok' => true]);
                }

                // 3. Creating a wish
                if ($text === '➕ Створити бажання') {
                    $user->update(['telegram_step' => 'awaiting_wish_title']);
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => 'Напиши назву свого бажання:'
                    ]);
                    return response()->json(['ok' => true]);
                }

                // 4. Steps (Title -> Price -> Link)
                if ($user->telegram_step === 'awaiting_wish_title') {
                    $wish = Wish::create(['user_id' => $user->id, 'title' => $text]);
                    $user->update(['telegram_step' => 'awaiting_wish_price_' . $wish->id]);

                    Telegram::sendMessage(['chat_id' => $chatId, 'text' => "Супер! Яка орієнтовна ціна? (напиши число або '0')"]);
                    return response()->json(['ok' => true]);
                }

                if (str_starts_with($user->telegram_step, 'awaiting_wish_price_')) {
                    $wishId = str_replace('awaiting_wish_price_', '', $user->telegram_step);
                    Wish::where('id', $wishId)->update(['price' => (float)$text, 'currency' => 'UAH']);

                    $user->update(['telegram_step' => 'awaiting_wish_link_' . $wishId]);
                    Telegram::sendMessage(['chat_id' => $chatId, 'text' => "Додай посилання на товар або напиши 'ні':"]);
                    return response()->json(['ok' => true]);
                }

                if (str_starts_with($user->telegram_step, 'awaiting_wish_link_')) {
                    $wishId = str_replace('awaiting_wish_link_', '', $user->telegram_step);
                    $url = filter_var($text, FILTER_VALIDATE_URL) ? $text : null;

                    Wish::where('id', $wishId)->update(['source_url' => $url]);
                    $user->update(['telegram_step' => null]);

                    Telegram::sendMessage(['chat_id' => $chatId, 'text' => "✅ Бажання повністю збережено!"]);
                    return response()->json(['ok' => true]);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Telegram Error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
}
