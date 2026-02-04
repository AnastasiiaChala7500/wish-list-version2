<?php

namespace App\Telegram\Commands;

use Telegram\Bot\Commands\Command;
use Telegram\Bot\Keyboard\Keyboard;
use Telegram\Bot\Laravel\Facades\Telegram;

class StartCommand extends Command
{
    protected string $name = 'start';
    protected string $description = 'Запуск бота та головне меню';

    public function handle()
    {
        // Створюємо кнопки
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
            'text' => "Привіт! Я твій помічник WishBee. 🐝\nДавай створювати твій список бажань!",
            'reply_markup' => $reply_markup
        ]);
    }
}
