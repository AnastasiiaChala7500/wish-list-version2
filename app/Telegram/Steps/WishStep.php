<?php

namespace App\Telegram\Steps;

use App\Models\TelegramUser;
use App\Services\TelegramUserManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class WishStep implements StepHandlerInterface
{
    public function __construct(
        private readonly TelegramUserManager $tgUserManager,
    ) {}

    public function canHandle(string $step): bool
    {
        return $step === '➕ Створити бажання';
    }

    public function handle(Message $message, TelegramUser $tgUser): void
    {
        $this->tgUserManager->updateStep($tgUser, 'awaiting_wish_title');

        Telegram::sendMessage([
            'chat_id' => $tgUser->telegram_id,
            'text' => '📝 Введи назву бажання:'
        ]);
    }
}
