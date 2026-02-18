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
        // 1. Отримуємо оновлення БЕЗ автоматичного виконання команд поки що
        $update = Telegram::getWebhookUpdate();
        $message = $update->getMessage();

        if (!$message || !$message->has('text')) return response()->json(['ok' => true]);

        $chatId = $message->getChat()->getId();
        $text = $message->getText();

        $user = $this->userManager->getOrCreateByTelegramId($chatId, [
            'name' => $message->getFrom()->getFirstName()
        ]);

        \Log::info("USER_{$user->id} STEP: " . ($user->telegram_step ?? 'NULL'));
        \Log::info("USER_{$user->id} TEXT: " . $text);

        // 2. Якщо це команда /start, нехай її обробить SDK
        if (str_starts_with($text, '/')) {
            Telegram::commandsHandler(true);
            return response()->json(['ok' => true]);
        }

        // 3. Обробка КРОКІВ (States)
        if ($user->telegram_step) {
            foreach ($this->stepHandlers as $handler) {
                if ($handler->canHandle($user->telegram_step)) {
                    \Log::info("MATCHED HANDLER: " . get_class($handler));
                    $handler->handle($user);
                    return response()->json(['ok' => true]);
                }
            }
        }

        // 4. Обробка КНОПОК
        foreach ($this->messageHandlers as $handler) {
            if ($handler->canHandle($text)) {
                \Log::info("MATCHED MESSAGE HANDLER: " . get_class($handler));
                $handler->handle($user);
                return response()->json(['ok' => true]);
            }
        }

        \Log::info("NO HANDLER FOUND FOR TEXT: " . $text);
        return response()->json(['ok' => true]);
    }
}
