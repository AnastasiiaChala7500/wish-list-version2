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
        private TelegramUserManager $tgUserManager,
        private WishManager $wishManager
    )
    {
    }

    public function canHandle(string $step): bool
    {
        return $step === 'awaiting_link';
    }

    public function handle(Message $message, TelegramUser $tgUser): void
    {
        $text = $message->getText();
        $wishId = $tgUser->data['current_wish_id'] ?? null;

        $url = filter_var($text, FILTER_VALIDATE_URL) ? $text : null;

        if (!$wishId) {
            $this->wishManager->updateWish($wishId, ['source_url' => $url]);
        }

        $this->tgUserManager->updateStep($tgUser, null,[]);

        $tgUser->update(['data' => null]);

        Telegram::sendMessage([
            'chat_id' => $tgUser->telegram_id,
            'text' => "✅ Бажання додано до вулика!"
        ]);
    }
}
