<?php

namespace App\Telegram\Steps;

use App\Models\User;
use App\Services\UserManager;
use App\Services\WishManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class TitleStep implements StepHandlerInterface
{
    const STEP = 'awaiting_wish_title';

    public function __construct(
        private readonly UserManager $userManager,
        private readonly WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return $step === self::STEP;
    }

    public function handle(Message $message, User $user): void
    {
        $text = $message->getText();

        $wish = $this->wishManager->createManual($user, ['title' => $text]);

        $this->userManager->updateUser($user, [
            'telegram_step' => 'awaiting_price_' . $wish->id
        ]);

        Telegram::sendMessage([
            'chat_id' => $user->telegram_id,
            'text' => "Назва «{$text}» прийнята! 💰 Яка орієнтовна ціна? (напиши тільки число)"
        ]);
    }
}
