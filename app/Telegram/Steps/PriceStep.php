<?php

namespace App\Telegram\Steps;

use App\Models\User;
use App\Services\UserManager;
use App\Services\WishManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class PriceStep implements StepHandlerInterface
{
    public function __construct(
        private UserManager $userManager,
        private WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return str_starts_with($step, 'awaiting_price_');
    }

    public function handle(Message $message, User $user): void
    {
        $text = $message->getText();

        $wishId = (int) str_replace('awaiting_price_', '', $user->telegram_step);

        Telegram::sendMessage(['chat_id' => $user->telegram_id, 'text' => "🔍 Обробляю ціну для ID: $wishId..."]);

        $cleanPrice = preg_replace('/[^0-9.]/', '', $text);

        try {
            // 2. Спроба оновити базу
            $this->wishManager->updateWish($wishId, [
                'price' => (float)$cleanPrice,
                'currency' => 'UAH'
            ]);

            Telegram::sendMessage(['chat_id' => $user->telegram_id, 'text' => "✅ База оновлена!"]);

            // 3. Зміна кроку
            $this->userManager->updateUser($user, [
                'telegram_step' => 'awaiting_link_' . $wishId
            ]);

            Telegram::sendMessage(['chat_id' => $user->telegram_id, 'text' => "✅ Крок змінено!"]);

            Telegram::sendMessage([
                'chat_id' => $user->telegram_id,
                'text' => "💰 Ціна {$cleanPrice} грн прийнята! Тепер надішли посилання:"
            ]);

        } catch (\Throwable $e) {
            // Якщо впаде тут - ми побачимо помилку прямо в Telegram!
            Telegram::sendMessage([
                'chat_id' => $user->telegram_id,
                'text' => "❌ СТАЛАСЯ ПОМИЛКА: " . $e->getMessage()
            ]);
        }
    }
}
