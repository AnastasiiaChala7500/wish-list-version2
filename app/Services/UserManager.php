<?php

namespace App\Services;

use App\Models\User;

class UserManager
{
    public function createUser(array $data): User
    {
        $user = new User();
        $user->email = $data['email'];
        $user->name = $data['name'];
        if (isset($data['avatar'])) {
            $user->avatar_url = $data['avatar'];
        }

        $user->save();

        return $user;
    }
}
