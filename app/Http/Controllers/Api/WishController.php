<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WishRequest;
use App\Http\Requests\WishFromUrlRequest;
use App\Http\Resources\WishResource;
use App\Services\WishService;
use App\Exceptions\ManualInputRequiredException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


final class WishController extends Controller
{
    public function __construct(
        private readonly WishService $wishService,
    ) {}

    /**
     * Manual wish creation
     */
    public function store(WishRequest $request): WishResource
    {
        $wish = $this->wishService->createManual(
            $request->user(),
            $request->validated()
        );

        return new WishResource($wish);
    }

    /**
     * Create wish from URL
     */
    public function storeFromUrl(WishFromUrlRequest $request): JsonResponse
    {
        try {
            $wish = $this->wishService->createFromUrl(
                $request->user(),
                $request->validated('url')
            );

            return (new WishResource($wish))
                ->response()
                ->setStatusCode(201);

        } catch (ManualInputRequiredException $e) {
            return response()->json([
                'message' => 'Не вдалося підтягнути дані за цим посиланням. Будь ласка, додай інформацію вручну.',
                'action' => 'manual_input_required',
                'url' => $e->url,
                'prefill' => $e->prefill,
                'fields_required' => ['title'],
                'fields_optional' => ['price', 'currency', 'photo', 'comment'],
            ], 422);
        }
    }


    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $this->wishService->paginateForUser(
                $request->user(),
                (int) $request->query('per_page', 10)
            )
        );
    }

    public function show(Request $request, int $wishId): WishResource
    {
        return new WishResource(
            $this->wishService->getForUser($request->user(), $wishId)
        );
    }
}
