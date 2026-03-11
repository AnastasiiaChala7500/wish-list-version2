<?php

namespace App\Telegram\Steps;

use App\Models\TelegramUser;
use App\Services\TelegramUserManager;
use App\Services\WishManager;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class PriceStep implements StepHandlerInterface
{
    public function __construct(
        private readonly TelegramUserManager $telegramUserManager,
        private WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return str_starts_with($step, 'awaiting_price_');
    }

    public function handle(Message $message, TelegramUser $telegramUser): void
    {
        $text = $message->getText();

        $wishId = $telegramUser->data['current_wish_id'] ?? null;

        if (!$wishId) {
            Telegram::sendMessage([
                'chat_id' => $telegramUser->telegram_id,
                'text' => "❌ Помилка: контекст втрачено. Спробуйте створити бажання заново."
            ]);
            return;
        }

        $cleanPrice = preg_replace('/[^0-9.]/', '', $text);

        try {
            $this->wishManager->updateWish($wishId, [
                'price' => (float)$cleanPrice,
                'currency' => 'UAH'
            ]);

            $this->telegramUserManager->updateStep($telegramUser, 'awaiting_link');

            Telegram::sendMessage([
                'chat_id' => $telegramUser->telegram_id,
                'text' => "💰 Ціна {$cleanPrice} грн прийнята! Тепер надішли посилання на товар:"
            ]);


        } catch (\Throwable $e) {
            Telegram::sendMessage([
                'chat_id' => $telegramUser ->telegram_id,
                'text' => "❌ Не вдалося зберегти ціну. Перевір, чи вказано число."
            ]);
        }
    }
}
