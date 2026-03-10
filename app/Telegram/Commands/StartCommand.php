<?php


namespace App\Telegram\Commands;

use Telegram\Bot\Commands\Command;
use Telegram\Bot\Keyboard\Keyboard;
use App\Services\UserManager;

class StartCommand extends Command
{
    protected string $name = 'start';
    protected string $description = 'Запуск бота та головне меню';

    public function handle()
    {
//        $chatId = $this->getUpdate()->getMessage()->getChat()->getId();
//        $userManager = app(UserManager::class);
//        $user = $userManager->getOrCreateByTelegramId($chatId, [
//            'name' => $this->getUpdate()->getMessage()->getFrom()->getFirstName()
//        ]);
//
//        $userManager->updateUser($user, ['telegram_step' => null]);

        $keyboard = [
            ['test'],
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
