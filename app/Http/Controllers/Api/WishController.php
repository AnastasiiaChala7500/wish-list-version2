<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\WishRequest;
use App\Http\Resources\WishResource;
use App\Services\WishService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\UrlFetcher;
use App\Services\OpenGraphParser;
use App\Exceptions\UrlFetchException;



class WishController extends Controller
{
    public function __construct(
        private readonly WishService     $createWishService,
        private readonly UrlFetcher      $urlFetcher,
        private readonly OpenGraphParser $openGraphParser,
    )
    {

    }

    public function store(WishRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (!empty($data['url'])) {
            $url = $data['url'];

            try {
                $html = $this->urlFetcher->fetchHtml($url);
            } catch (UrlFetchException $e) {
                return response()->json([
                    'message' => 'Не вдалося підтягнути дані за цим посиланням. Будь ласка, додай інформацію вручну.',
                    'action' => 'manual_input_required',
                    'url' => $url,
                    'prefill' => [
                        'comment' => $url,
                        'source_url' => $url,
                    ],
                    'fields_required' => ['title'],
                    'fields_optional' => ['price', 'currency', 'photo', 'comment'],
                ], 422);
            }

            $parsedTitle = $this->openGraphParser->getTitle($html);
            $parsedImage = $this->openGraphParser->getImage($html);

            $data['comment'] = trim(($data['comment'] ?? '') . "\n" . $url);
            $data['source_url'] = $url;
            $data['title'] = $data['title'] ?? $parsedTitle ?? 'From URL';

            if (empty($data['photo']) && !empty($parsedImage)) {
                $data['photo'] = $parsedImage;
            }

            unset($data['url']);
        }

        $wish = $this->createWishService->create($request->user(), $data);

        return response()->json([
            'data' => (new WishResource($wish))->toArray($request),
        ], 201);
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
