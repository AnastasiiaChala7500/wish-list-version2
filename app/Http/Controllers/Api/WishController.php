<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WishRequest;
use App\Models\Wish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function store(WishRequest $request): JsonResponse
    {
        $data = $request->validated();

        $wish = Wish::create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($wish, 201);
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 10);

        $wishes = $request->user()
            ->wishes()
            ->latest()
            ->paginate($perPage);

        return response()->json($wishes);
    }

}
