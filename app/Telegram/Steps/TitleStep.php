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
        private readonly TelegramUserManager $tgUserManager,
        private readonly WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return $step === self::STEP;
    }

    public function handle(Message $message, TelegramUser $tgUser): void
    {
        $text = $message->getText();

        $wish = $this->wishManager->createManual($tgUser->user, ['title' => $text]);

        $this->tgUserManager->updateStep($tgUser, 'awaiting_price', [
            'current_wish_id' => $wish->id
        ]);


        Telegram::sendMessage([
            'chat_id' => $tgUser->telegram_id,
            'text' => "Назва «{$text}» прийнята! 💰 Яка орієнтовна ціна? (напиши тільки число)"
        ]);
    }
}
