<?php

namespace App\Telegram\Handlers;

use App\Models\User;

interface MessageHandlerInterface
{
    public function canHandle(string $text): bool;

    public function handle(User $user): void;
}
