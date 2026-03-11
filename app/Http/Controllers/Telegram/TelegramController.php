<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use App\Services\TelegramUserManager;
use App\Telegram\Steps\StepHandlerInterface;
use Illuminate\Http\JsonResponse;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;

class TelegramController extends Controller
{
    /**
     * @param StepHandlerInterface[] $stepHandlers
     */
    public function __construct(
        private readonly TelegramUserManager $tgUserManager,
        private readonly iterable $stepHandlers,
    ) {}

    public function webhook(): JsonResponse
    {
        $message = Telegram::getWebhookUpdate()->getMessage();

        if (!$message instanceof Message) {
            return $this->ok();
        }

        if ($this->isCommand($message)) {
            Telegram::commandsHandler(true);
            return $this->ok();
        }

        $tgUser = $this->resolveUser($message);
        $state = $tgUser->step ?? $message->getText();

        foreach ($this->stepHandlers as $handler) {
            if ($handler->canHandle($state)) {
                $handler->handle($message, $tgUser);
                break;
            }
        }

        return $this->ok();
    }

    private function resolveUser(Message $message)
    {
        return $this->tgUserManager->getOrCreate(
            $message->getChat()->getId(),
            [
                'first_name' => $message->getFrom()->getFirstName(),
                'username'   => $message->getFrom()->getUsername(),
            ]
        );
    }

    private function isCommand(Message $message): bool
    {
        $text = $message->getText();

        return $text && str_starts_with($text, '/');
    }

    private function ok(): JsonResponse
    {
        return response()->json(['ok' => true]);
    }
}
