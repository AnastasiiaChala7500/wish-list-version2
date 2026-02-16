<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Services\UserManager;
use App\Telegram\Handlers\CreateWishHandler;
use App\Telegram\Steps\LinkStep;
use App\Telegram\Steps\PriceStep;
use App\Telegram\Steps\TitleStep;
use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    private array $stepHandlers;
    private array $messageHandlers;

    public function __construct(
        private UserManager $userManager,
        TitleStep $titleStep,
        PriceStep $priceStep,
        LinkStep $linkStep,
        CreateWishHandler $createHandler
    ) {
        $this->stepHandlers = [$titleStep, $priceStep, $linkStep];
        $this->messageHandlers = [$createHandler];
    }

    public function webhook(Request $request)
    {
        $update = Telegram::commandsHandler(true);
        $message = $update->getMessage();

        if (!$message || !$message->has('text')) return response()->json(['ok' => true]);

        $user = $this->userManager->getOrCreateByTelegramId(
            $message->getChat()->getId(),
            ['name' => $message->getFrom()->getFirstName()]
        );

        $text = $message->getText();

        if ($user->telegram_step) {
            foreach ($this->stepHandlers as $handler) {
                if ($handler->canHandle($user->telegram_step)) {
                    $handler->handle($user);
                    return response()->json(['ok' => true]);
                }
            }
        }

        foreach ($this->messageHandlers as $handler) {
            if ($handler->canHandle($text)) {
                $handler->handle($user);
                return response()->json(['ok' => true]);
            }
        }

        return response()->json(['ok' => true]);
    }
}
