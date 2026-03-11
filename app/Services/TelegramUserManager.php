<?php

namespace App\Services;

use App\Models\TelegramUser;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Objects\Message;

class TelegramUserManager
{
    public function resolveUserFromMessage(Message $message): TelegramUser
    {
        return $this->getOrCreate(
            $message->getChat()->getId(),
            [
                'first_name' => $message->getFrom()->getFirstName(),
                'username'   => $message->getFrom()->getUsername(),
            ]
        );
    }

    public function getOrCreate(int $telegramId, array $data): TelegramUser
    {
        /** @var TelegramUser $telegramUser */
        $telegramUser = TelegramUser::where('chat_id', $telegramId)->first();

        if (!$telegramUser) {
            $user = User::create([
                'name' => $data['first_name'] ?? 'Guest',
            ]);

            $telegramUser = TelegramUser::create([
                'chat_id' => $telegramId,
                'user_id'     => $user->id,
                'first_name'  => $data['first_name'] ?? 'Unknown',
                'username'    => $data['username'] ?? 'Unknown',
            ]);
        }

        return $telegramUser;
    }

    public function updateStep(TelegramUser $telegramUser, ?string $step, array $data = null): void
    {
        $updateData = ['step' => $step];

        if ($data !== null) {
            $updateData['data'] = array_merge($telegramUser->data ?? [], $data);
        }

        $telegramUser->update($updateData);
    }
}
