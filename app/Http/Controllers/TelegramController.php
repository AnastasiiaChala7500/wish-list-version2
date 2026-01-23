<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    /**
     * Telegram webhook endpoint.
     * Telegram will POST updates here.
     */
    public function webhook(Request $request)
    {
        try {
            // Handle commands and regular updates via SDK
            Telegram::commandsHandler(true);
        } catch (\Throwable $e) {
            Log::error('Telegram webhook error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return response()->json(['ok' => true]);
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
