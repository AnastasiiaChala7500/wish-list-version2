<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Wish;

class CreateWishService
{
    public function create(User $user, array $data): Wish
    {
        return $user->wishes()->create($data);
    }
}
