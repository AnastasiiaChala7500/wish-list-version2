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


class WishController extends Controller
{
    public function __construct(
        private readonly WishService     $createWishService,
        private readonly UrlFetcher      $urlFetcher,
        private readonly OpenGraphParser $openGraphParser,
    )
    {

    }

    public function store(WishRequest $request): WishResource
    {
        $data = $request->validated();

        if (!empty($data['url'])) {
            $url = $data['url'];

            $html = $this->urlFetcher->fetchHtml($url);

            if ($request->boolean('debug')) {
                return new WishResource(
                    $this->createWishService->create($request->user(), [
                        'title' => 'DEBUG MODE',
                        'comment' => mb_substr($html, 0, 200),
                        'source_url' => $url,
                    ])
                );
            }

            $parsedTitle = $this->openGraphParser->getTitle($html);

            $parsedImage = $this->openGraphParser->getImage($html);

            if (empty($data['photo']) && !empty($parsedImage)) {
                $data['photo'] = $parsedImage;
            }


            $data['comment'] = trim(($data['comment'] ?? '') . "\n" . $url);
            $data['source_url'] = $url;

            $data['title'] = $data['title'] ?? $parsedTitle ?? 'From URL';

            unset($data['url']);
        }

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
