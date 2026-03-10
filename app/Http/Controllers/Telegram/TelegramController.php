<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Services\UserManager;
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
        private readonly UserManager $userManager,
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
        /** @var Message $message */
        $message = Telegram::getWebhookUpdate()->getMessage();

        if (!$message instanceof Message) {
            Log::info('TelegramController: webhook: $message is not instanceof Message', $message->toArray());

            return response()->json(['ok' => true]);
        }

        $user = $this->userManager->getOrCreateByTelegramId($message->getChat()->getId(), [
            'name' => $message->getFrom()->getFirstName()
        ]);
        $text = $message->getText();
        $telegram_step = $user->telegram_step;

        if (str_starts_with($text, '/')) {
            Telegram::commandsHandler(true);
            return response()->json(['ok' => true]);
        }

        foreach ($this->stepHandlers as $handler) {
            Log::info('TelegramController: webhook: ' . $text);
            if ($handler->canHandle($text) || $handler->canHandle($telegram_step)) {
                $handler->handle($message, $user);
                return response()->json(['ok' => true]);
            }
        }


        return response()->json(['ok' => true]);
    }
}
