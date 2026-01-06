<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;

final readonly class UrlFetcher
{
    public function __construct(private HttpFactory $http)
    {
    }

    public function fetchHtml(string $url): string
    {
        $response = $this->http
            ->withHeaders([
                'User-Agent' => 'WishListBot/1.0',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->timeout(10)
            ->withOptions([
                'allow_redirects' => ['max' => 5],
            ])
            ->get($url);

        $response->throw();

        return (string) $response->body();
    }
}
