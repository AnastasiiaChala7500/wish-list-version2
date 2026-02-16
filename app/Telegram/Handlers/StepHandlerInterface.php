<?php

namespace App\Telegram\Handlers;

use App\Models\User;

interface StepHandlerInterface
{
    public function canHandle(string $step): bool;
    public function handle(User $user): void;

}
