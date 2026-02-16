<?php

namespace App\Telegram\Handlers;

use App\Models\User;
use App\Services\UserManager;
use Telegram\Bot\Laravel\Facades\Telegram;

class CreateWishHandler implements MessageHandlerInterface
{
    public function __construct(private UserManager $userManager)
    {

    }

    public function canHandle(string $text): bool
    {
        return $text === '➕ Створити бажання';
    }

    public function handle(User $user): void
    {
        if ($user->telegram_step) {
            Telegram::sendMessage([
                'chat_id' => $user->telegram_id,
                'text' => 'Ти вже створюєш бажання! Будь ласка, заверши попереднє або надішли /start для скидання.'
            ]);
            return;
        }

        $this->userManager->updateUser($user, ['telegram_step' => 'awaiting_wish_title']);
        Telegram::sendMessage([
            'chat_id' => $user->telegram_id,
            'text' => 'Напиши назву свого бажання:'
        ]);
    }
}
