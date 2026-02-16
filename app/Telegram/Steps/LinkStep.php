<?php

namespace App\Telegram\Steps;

use App\Models\User;
use App\Services\UserManager;
use App\Services\WishManager;
use App\Telegram\Handlers\StepHandlerInterface;
use Telegram\Bot\Laravel\Facades\Telegram;

class LinkStep implements StepHandlerInterface
{
    public function __construct(
        private UserManager $userManager,
        private WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return str_starts_with($step, 'awaiting_link_');
    }

    public function handle(User $user): void
    {
        $text = Telegram::getWebhookUpdate()->getMessage()->getText();
        $wishId = (int) str_replace('awaiting_link_', '', $user->telegram_step);
        $url = filter_var($text, FILTER_VALIDATE_URL) ? $text : null;

        $this->wishManager->updateWish($wishId, ['source_url' => $url]);
        $this->userManager->updateUser($user, ['telegram_step' => null]);

        Telegram::sendMessage(['chat_id' => $user->telegram_id, 'text' => "✅ Бажання додано до вулика!"]);
    }
}
