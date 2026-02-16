<?php

namespace App\Telegram\Steps;

use App\Models\User;
use App\Services\UserManager;
use App\Services\WishManager;
use App\Telegram\Handlers\StepHandlerInterface;
use Telegram\Bot\Laravel\Facades\Telegram;

class TitleStep implements StepHandlerInterface
{
    public function __construct(
        private UserManager $userManager,
        private WishManager $wishManager
    ) {}

    public function canHandle(string $step): bool
    {
        return $step === 'awaiting_wish_title';
    }

    public function handle(User $user): void
    {
        $text = Telegram::getWebhookUpdate()->getMessage()->getText();

        if (str_starts_with($text, '/')) return;

        $wish = $this->wishManager->createManual($user, ['title' => $text]);

        $this->userManager->updateUser($user, [
            'telegram_step' => 'awaiting_price_' . $wish->id
        ]);

        Telegram::sendMessage([
            'chat_id' => $user->telegram_id,
            'text' => "Прийнято: *$text*. Тепер вкажи орієнтовну ціну (числом):",
            'parse_mode' => 'Markdown'
        ]);
    }
}
