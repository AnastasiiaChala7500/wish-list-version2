<?php

namespace App\Telegram\Steps;

use App\Models\User;
use App\Services\UserManager;
use App\Services\WishManager;
use App\Telegram\Handlers\StepHandlerInterface;
use Telegram\Bot\Laravel\Facades\Telegram;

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

    public function handle(User $user): void
    {
        $text = Telegram::getWebhookUpdate()->getMessage()->getText();
        $wishId = (int) str_replace('awaiting_price_', '', $user->telegram_step);

        $this->wishManager->updateWish($wishId, ['price' => (float)$text, 'currency' => 'UAH']);
        $this->userManager->updateUser($user, ['telegram_step' => 'awaiting_link_' . $wishId]);

        Telegram::sendMessage([
            'chat_id' => $user->telegram_id,
            'text' => "Збережено! Тепер додай посилання на товар (або напиши 'ні'):"
        ]);
    }
}
