<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Models\TelegramUser;
use App\Services\TelegramUserManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;
use App\Services\TelegramStepRouter;

class TelegramController extends Controller
{

    public function __construct(
        private readonly TelegramUserManager $telegramUserManager,
        private readonly TelegramStepRouter $stepRouter
    ) {}

    public function webhook(): JsonResponse
    {
        $message = Telegram::getWebhookUpdate()->getMessage();

        if (!$message instanceof Message) {
            return $this->ok();
        }

        if ($this->isCommand($message)) {
            Telegram::commandsHandler(true);
            return $this->ok();
        }

        $telegramUser = $this->resolveUser($message);

        $this->stepRouter->handle($message, $telegramUser);

        return $this->ok();

    }

    private function resolveUser(Message $message): TelegramUser
    {
        Log::info('Resolving user', ['message' => $message]);;
        return $this->telegramUserManager->getOrCreate(
            $message->getChat()->getId(),
            [
                'first_name' => $message->getFrom()->getFirstName() ?? 'Unknown',
                'username'   => $message->getFrom()->getUsername() ?? 'Unknown',
            ]
        );
    }

    private function isCommand(Message $message): bool
    {
        $text = $message->getText();

        return $text && str_starts_with($text, '/');
    }

    private function ok(): JsonResponse
    {
        return response()->json(['ok' => true]);
    }
}
