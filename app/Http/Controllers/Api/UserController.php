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

class UserController extends Controller
{

    public function __construct(private readonly UserManager $userManager)
    {
    }

    /**
     * 1. index (GET /api/users)
     * Returns a list of all users.
     */
    public function index(Request $request): JsonResponse
    {
        $users = User::paginate(10);

        return response()->json($users, 200);
    }

    /**
     * 2. store (POST /api/users)
     * Creates a new user.
     */

    public function store(StoreUserRequest $request): JsonResponse
    {
        // 1. Validation of input data
        $validatedData = $request->validated();

        $user = $this->userManager->createUser($validatedData);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user->only(['id', 'name', 'email', 'avatar'])
        ], 201);
    }

    /**
     * 3. show (GET /api/users/{user})
     * Returns the data of a specific user.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json($user, 200);
    }

    /**
     * 4. update (PUT/PATCH /api/users/{user})
     * Updates the data of a specific user.
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $validatedData = $request->validated();

        $user = $this->userManager->updateUser($user, $validatedData);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->only(['id', 'name', 'email', 'avatar'])
        ], 200);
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
