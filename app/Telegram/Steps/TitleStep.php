<?php

namespace App\Telegram\Steps;

use App\Models\TelegramUser;
use App\Services\TelegramUserManager;
use App\Services\WishManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class TitleStep implements StepHandlerInterface
{
    const STEP = 'awaiting_wish_title';

    public function __construct(
        private readonly TelegramUserManager $telegramUserManager,
        private readonly WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return $step === self::STEP;
    }

    public function handle(Message $message, TelegramUser $telegramUser): void
    {
        $text = $message->getText();

        $wish = $this->wishManager->createManual($telegramUser->user, ['title' => $text]);

        $this->telegramUserManager->updateStep($telegramUser, 'awaiting_price', [
            'current_wish_id' => $wish->id
        ]);


        Telegram::sendMessage([
            'chat_id' => $telegramUser->telegram_id,
            'text' => "Назва «{$text}» прийнята! 💰 Яка орієнтовна ціна? (напиши тільки число)"
        ]);
    }
}
