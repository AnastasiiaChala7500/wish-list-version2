<?php

namespace App\Telegram\Steps;

use App\Models\TelegramUser;
use App\Services\TelegramUserManager;
use App\Services\WishManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class LinkStep implements StepHandlerInterface
{
    public function __construct(
        private TelegramUserManager $telegramUserManager,
        private WishManager $wishManager
    )
    {
    }

    public function canHandle(string $step): bool
    {
        return $step === 'awaiting_link';
    }

    public function handle(Message $message, TelegramUser $telegramUser): void
    {
        $text = $message->getText();
        $wishId = $telegramUser->data['current_wish_id'] ?? null;

        $url = filter_var($text, FILTER_VALIDATE_URL) ? $text : null;

        if (!$wishId) {
            $this->wishManager->updateWish($wishId, ['source_url' => $url]);
        }

        $this->telegramUserManager->updateStep($telegramUser, null,[]);

        $telegramUser->update(['data' => null]);

        Telegram::sendMessage([
            'chat_id' => $telegramUser->telegram_id,
            'text' => "✅ Бажання додано до вулика!"
        ]);
    }
}
