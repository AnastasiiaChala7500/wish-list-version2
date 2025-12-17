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

    /**
     * 1. index (GET /api/users)
     * Returns a list of all users.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $users = User::paginate(10);

        return UserResource::collection($users);
    }

    /**
     * 2. store (POST /api/users)
     * Creates a new user.
     */

    public function store(StoreUserRequest $request): UserResource
    {
        // 1. Validation of input data
        $validatedData = $request->validated();

        $user = $this->userManager->createUser($validatedData);

        return new UserResource($user);
    }

    /**
     * 3. show (GET /api/users/{user})
     * Returns the data of a specific user.
     */
    public function show(User $user): UserResource
    {
        return new UserResource($user);
    }

    /**
     * 4. update (PUT/PATCH /api/users/{user})
     * Updates the data of a specific user.
     */
    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $validatedData = $request->validated();

        $user = $this->userManager->updateUser($user, $validatedData);

        return new UserResource($user);
    }

    /**
     * 5. destroy (DELETE /api/users/{user})
     * Deletes a specific user.
     */
    public function destroy(User $user): JsonResponse
    {

        $user->delete();

        // 204 No Content
        return response()->json(null, 204);
    }
}
