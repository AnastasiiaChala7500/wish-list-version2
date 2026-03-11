<?php

namespace App\Providers;

use App\Telegram\Steps\StepHandlerInterface;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

class TelegramServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('telegram.steps', function () {

            $stepsPath = app_path('Telegram/Steps');

            $handlers = [];

            foreach (File::allFiles($stepsPath) as $file) {

                $class = 'App\\Telegram\\Steps\\' . $file->getFilenameWithoutExtension();

                if (!class_exists($class)) {
                    continue;
                }

                if (is_subclass_of($class, StepHandlerInterface::class)) {
                    $handlers[] = app($class);
                }
            }

            return $handlers;
        });
    }
}
