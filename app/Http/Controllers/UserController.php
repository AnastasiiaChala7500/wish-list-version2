<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Services\FileManager;
use App\Services\MailManager;
use App\Services\UserManager;

class UserController extends Controller
{

    public function __construct(
      private FileManager $fileManager,
      private UserManager $userManager,
      private MailManager $emailManager,
    ) {

    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
             $data['avatar'] = $this->fileManager->upload($request->file('avatar'));
        }

        $user = $this->userManager->createUser($data);

        $this->emailManager->sendMail($user->email, new WelcomeMail($user));

        return redirect()->route('users.index');
    }
}
