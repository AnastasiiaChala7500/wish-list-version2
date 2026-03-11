<?php

namespace App\Services;

use App\Models\TelegramUser;
use App\Models\User;

class TelegramUserManager
{
    public function getOrCreate(int $telegramId, array $data): TelegramUser
    {
        /** @var TelegramUser $tgUser */
        $tgUser = TelegramUser::where('telegram_id', $telegramId)->first();

        if (!$tgUser) {
            $user = User::create([
                'name' => $data['first_name'] ?? 'Guest',
            ]);

            $tgUser = TelegramUser::create([
                'telegram_id' => $telegramId,
                'user_id'     => $user->id,
                'first_name'  => $data['first_name'] ?? null,
                'username'    => $data['username'] ?? null,
            ]);
        }

        return $tgUser;
    }

    public function updateStep(TelegramUser $tgUser, ?string $step, array $data = null): void
    {
        $updateData = ['step' => $step];

        if ($data !== null) {
            $updateData['data'] = array_merge($tgUser->data ?? [], $data);
        }

        $tgUser->update($updateData);
    }
}
