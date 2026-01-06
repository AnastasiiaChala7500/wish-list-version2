<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\UrlFetchException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\RequestException;

final readonly class UrlFetcher
{
    public function __construct(private HttpFactory $http)
    {
    }

    public function fetchHtml(string $url): string
    {
        try {
            $response = $this->http
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; WishListBot/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                    'Accept-Language' => 'uk-UA,uk;q=0.9,en-US;q=0.8,en;q=0.7',
                ])
                ->timeout(10)
                ->withOptions(['allow_redirects' => ['max' => 5]])
                ->get($url);

            if ($response->status() === 403) {
                throw new UrlFetchException('Site blocked the request (403). This URL may be protected (Cloudflare/anti-bot).');
            }

            $response->throw();

            return (string) $response->body();
        } catch (RequestException $e) {
            throw new UrlFetchException('Failed to fetch URL: ' . $e->getMessage(), previous: $e);
        } catch (\Throwable $e) {
            throw new UrlFetchException('Failed to fetch URL.', previous: $e);
        }
    }
}
