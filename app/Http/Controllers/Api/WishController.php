<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WishRequest;
use App\Http\Resources\WishResource;
use App\Services\CreateWishService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class WishController extends Controller
{
    public function __construct(private readonly CreateWishService $createWishService)
    {

    }

    public function store(WishRequest $request): WishResource
    {
        $data = $request->validated();

        $wish = $this->createWishService->create($request->user(), $data);

        return new WishResource($wish);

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
