<?php

namespace App\Telegram\Steps;

use App\Models\User;
use App\Services\UserManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class WishStep implements StepHandlerInterface
{
    public function __construct(
        private readonly UserManager $userManager,
    ) {}

    public function canHandle(string $step): bool
    {
        return $step === '➕ Створити бажання';
    }

    public function handle(Message $message, User $user): void
    {
        $this->userManager->updateUser($user, ['telegram_step' => 'awaiting_wish_title']);

        Telegram::sendMessage([
            'chat_id' => $user->telegram_id,
            'text' => '📝 Введи назву бажання:'
        ]);
    }
}
