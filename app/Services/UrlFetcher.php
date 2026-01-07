<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;

final class UrlFetcher
{
    public function fetchHtml(string $url): string
    {
        $response = Http::timeout(5)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0',
            ])
            ->get($url);

        if (!$response->successful()) {
            throw new \RuntimeException('Failed to fetch URL');
        }

        return $response->body();
    }
}
