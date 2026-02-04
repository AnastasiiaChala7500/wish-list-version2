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
            $update = Telegram::commandsHandler(true);

            $message = $update->getMessage();
            Log::info('Telegram message: ' . $update->getMessage());
            if (!$message) return response()->json(['ok' => true]);

            $chatId = $message->getChat()->getId();
            $text = $message->getText();

            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => "Чудово! Напиши назву свого бажання (наприклад: Політ на кулі):"
            ]);

            $user = User::firstOrCreate(
                ['telegram_id' => $chatId],
                ['name' => $message->getFrom()->getFirstName() ?? 'User']
            );

            if ($text === '➕ Створити бажання') {
                $this->handleCreateWish($chatId, $user);
            }

        } catch (\Throwable $e) {
            Log::error('Telegram Error asfddasd: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }
    protected function handleCreateWish($chatId, $user)
    {
        $user->update(['telegram_step' => 'awaiting_wish_title']);

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => "Чудово! Напиши назву свого бажання (наприклад: Політ на кулі):"
        ]);
    }
    /**
     * Register (or update) the Telegram webhook to point to our public URL.
     */
    public function setWebhook()
    {
        // Prefer explicit webhook URL from config if provided, else build from APP_URL
        $configured = config('telegram.bots.mybot.webhook_url');
        if (!empty($configured) && $configured !== 'YOUR-BOT-WEBHOOK-URL') {
            $url = rtrim($configured, '/');
        } else {
            $baseUrl = rtrim(config('app.url'), '/');
            $path = '/api/telegram/webhook';
            $url = $baseUrl . $path;
        }

        $params = [
            'url' => $url,
        ];

        // If configured, forward allowed_updates
        $allowed = config('telegram.bots.mybot.allowed_updates');
        if (!empty($allowed)) {
            $params['allowed_updates'] = $allowed;
        }

        $response = Telegram::setWebhook($params);

        return response()->json([
            'set' => true,
            'url' => $url,
            'telegram_response' => $response,
        ]);
    }
}
