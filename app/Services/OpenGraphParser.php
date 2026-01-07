<?php

declare(strict_types=1);

namespace App\Services;

final class OpenGraphParser
{
    public function getTitle(string $html): ?string
    {
        if (preg_match('/<meta property="og:title" content="([^"]+)"/i', $html, $m)) {
            return trim($m[1]);
        }

        if (preg_match('/<title>(.*?)<\/title>/is', $html, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    public function getImage(string $html): ?string
    {
        if (preg_match('/<meta property="og:image" content="([^"]+)"/i', $html, $m)) {
            return trim($m[1]);
        }

        return null;
    }
}
