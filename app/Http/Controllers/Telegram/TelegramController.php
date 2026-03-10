<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Services\UserManager;
use App\Telegram\Handlers\CreateWishHandler;
use App\Telegram\Steps\LinkStep;
use App\Telegram\Steps\PriceStep;
use App\Telegram\Steps\TitleStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    private array $stepHandlers;
    private array $messageHandlers;

    public function __construct(
        private readonly UserManager $userManager,
        TitleStep                    $titleStep,
        PriceStep                    $priceStep,
        LinkStep                     $linkStep,
        CreateWishHandler            $createHandler
    ) {
        $this->stepHandlers = [$titleStep, $priceStep, $linkStep];
        $this->messageHandlers = [$createHandler];
    }

    public function webhook(Request $request): JsonResponse
    {
        $update = Telegram::getWebhookUpdate();
        $message = $update->getMessage();
        Log::info('StartCommand: handle', $message->toArray());
        if (!$message->has('text')) return response()->json(['ok' => true]);

        $chatId = $message->getChat()->getId();
        $text = $message->getText();

        $user = $this->userManager->getOrCreateByTelegramId($chatId, [
            'name' => $message->getFrom()->getFirstName()
        ]);


        if (str_starts_with($text, '/')) {
            Telegram::commandsHandler(true);
            return response()->json(['ok' => true]);
        }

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
