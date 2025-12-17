<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{

    public function __construct(private readonly UserManager $userManager)
    {
    }


    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->query('per_page', 10);

        $users = $this->userManager->getAllUsers($perPage);

        return UserResource::collection($users);
    }


    public function store(StoreUserRequest $request): UserResource
    {
        $validatedData = $request->validated();

        $user = $this->userManager->createUser($validatedData);

        return new UserResource($user);
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $validatedData = $request->validated();

        $user = $this->userManager->updateUser($user, $validatedData);

        return new UserResource($user);
    }

    public function destroy(User $user): JsonResponse
    {

        $user->delete();


        return response()->json(null, 204);
    }
}
