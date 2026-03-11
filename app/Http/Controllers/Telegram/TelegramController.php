<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Services\TelegramUserManager;
use App\Telegram\Steps\LinkStep;
use App\Telegram\Steps\PriceStep;
use App\Telegram\Steps\StepHandlerInterface;
use App\Telegram\Steps\TitleStep;
use App\Telegram\Steps\WishStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class TelegramController extends Controller
{
    /**
     * @var StepHandlerInterface[]
     */
    private array $stepHandlers;

    public function __construct(
        private readonly TelegramUserManager $tgUserManager,
        TitleStep                    $titleStep,
        PriceStep                    $priceStep,
        LinkStep                     $linkStep,
        WishStep                     $wishStep,
    )
    {
        $this->stepHandlers = [$titleStep, $priceStep, $linkStep, $wishStep];
    }

    public function webhook(Request $request): JsonResponse
    {
        $update = Telegram::getWebhookUpdate();
        $message = $update->getMessage();

        if (!$message instanceof \Telegram\Bot\Objects\Message) {
            return response()->json(['ok' => true]);
        }

        $tgUser = $this->tgUserManager->getOrCreate(
            $message->getChat()->getId(),
            [
                'first_name' => $message->getFrom()->getFirstName(),
                'username'   => $message->getFrom()->getUsername(),
            ]
        );

        $text = $message->getText();

        if (str_starts_with($text, '/')) {
            Telegram::commandsHandler(true);
            return response()->json(['ok' => true]);
        }

        $currentState = $tgUser->step ?? $text;

        foreach ($this->stepHandlers as $handler) {
            if ($handler->canHandle($currentState)) {
                $handler->handle($message, $tgUser);
                return response()->json(['ok' => true]);
            }
        }

        return response()->json(['ok' => true]);
    }
}
