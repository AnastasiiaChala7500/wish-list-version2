<?php

declare(strict_types=1);

namespace App\Telegram\Commands;

use App\Services\TelegramUserManager;
use Telegram\Bot\Commands\Command;
use Telegram\Bot\Keyboard\Keyboard;
use Telegram\Bot\Objects\Message;

class StartCommand extends Command
{
    protected string $name = 'start';
    protected string $description = 'Запуск бота та головне меню';

    public function handle(): void
    {
        /** @var Message $message */
        $message = $this->getUpdate()->getMessage();
        $telegramUserManager = app(TelegramUserManager::class);
        $telegramUser = $telegramUserManager->resolveUserFromMessage($message);
        //TODO: refactor it
        $telegramUserManager->updateStep($telegramUser, null, []);

        $keyboard = [
            ['➕ Створити бажання'],
            ['📜 Мої бажання', '🎁 Що подарувати?']
        ];

        $reply_markup = Keyboard::make([
            'keyboard' => $keyboard,
            'resize_keyboard' => true,
            'one_time_keyboard' => false
        ]);

        $this->replyWithMessage([
            'text' => "Привіт! Я твій помічник WishBee. 🐝\nТвій стейт скинуто. Давай почнемо спочатку!",
            'reply_markup' => $reply_markup
        ]);
    }
}
