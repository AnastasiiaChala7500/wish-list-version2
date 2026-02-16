<?php

namespace App\Telegram\Handlers;

interface StepHandlerInterface
{
    public function canHandle($step): bool;
    public function handle($step): void;

}
