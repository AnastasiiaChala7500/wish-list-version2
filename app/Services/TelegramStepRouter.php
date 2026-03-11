<?php

namespace App\Services;

use App\Models\TelegramUser;
use Telegram\Bot\Objects\Message;
use App\Telegram\Steps\StepHandlerInterface;

class TelegramStepRouter
{
    /**
     * @var StepHandlerInterface[]
     */
    private iterable $handlers;

    public function __construct()
    {
        $this->handlers = app('telegram.steps');
    }

    public function handle(Message $message, TelegramUser $tgUser): void
    {
        $state = $tgUser->step ?? 'start';

        foreach ($this->handlers as $handler) {
            if ($handler->canHandle($state)) {
                $handler->handle($message, $tgUser);
                return;
            }
        }
    }
}
