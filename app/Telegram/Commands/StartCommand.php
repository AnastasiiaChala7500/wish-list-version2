<?php

namespace App\Telegram\Commands;

use Telegram\Bot\Commands\Command;
use Telegram\Bot\Laravel\Facades\Telegram;

class StartCommand extends Command
{
    protected string $name = 'start';
    protected string $description = 'Запуск бота та головне меню';

    public function handle()
    {
        $keyboard = [
            ['➕ Створити бажання'],
            ['📜 Мої бажання', '🎁 Що подарувати?']
        ];

        $reply_markup = Telegram::replyKeyboardMarkup([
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
