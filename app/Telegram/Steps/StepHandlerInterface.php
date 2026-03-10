<?php

declare(strict_types=1);

namespace App\Telegram\Steps;

use App\Models\User;
use Telegram\Bot\Objects\Message;

interface StepHandlerInterface
{
    public function canHandle(string $step): bool;

    //TODO: use telegram user model instead user model
    public function handle(Message $message, User $user): void;

}
