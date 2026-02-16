<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserManager
{
    public function createUser(array $data): User
    {
        $avatarPath = null;

        // UploadedFile
        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {

            // Saving file to storage
            $avatarPath = $data['avatar']->store('avatars', 'public');

            // Delete a file from the temporary directory
            unset($data['avatar']);
        }

        // Adding avatar path to data
        if ($avatarPath !== null) {
            $data['avatar'] = $avatarPath;
        }

        // Creating a user
        $user = User::create($data);

        return $user;
    }
    public function updateUser(User $user, array $data): User
    {

        if (isset($data['avatar']) && $data['avatar'] instanceof UploadedFile) {

            $newPath = $data['avatar']->store('avatars', 'public');

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $data['avatar'] = $newPath;

        } elseif (array_key_exists('avatar', $data) && $data['avatar'] === null) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = null;
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return $user;
    }

    /**
     * * @param int $perPage elements per page
     */
    public function getAllUsers(int $perPage = 10)
    {
        return User::paginate($perPage);
    }

    public function getOrCreateByTelegramId(int $chatId, array $data): User
    {
        return User::firstOrCreate(
            ['telegram_id' => $chatId],
            $data
        );
    }
}
