<?php

namespace App\Telegram\Handlers;

interface MessageHandlerInterface
{
    public function canHandle($message): bool;

    public function handle($message): void;
}
