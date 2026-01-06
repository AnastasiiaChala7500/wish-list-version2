<?php

declare(strict_types=1);

namespace App\Services;

final readonly class OpenGraphParser
{
    public function getTitle(string $html): ?string
    {
        // 1)  OG
        $ogTitle = $this->getMetaProperty($html, 'og:title');
        if (!empty($ogTitle)) {
            return $ogTitle;
        }

        // 2) fallback  <title>
        return $this->getTitleTag($html);
    }

    public function getImage(string $html): ?string
    {
        return $this->getMetaProperty($html, 'og:image');
    }

    private function getMetaProperty(string $html, string $property): ?string
    {
        $dom = new \DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query(sprintf('//meta[@property="%s"]/@content', $property));

        if ($nodes === false || $nodes->length === 0) {
            return null;
        }

        $value = $nodes->item(0)?->nodeValue;

        return $value ? trim($value) : null;
    }

    private function getTitleTag(string $html): ?string
    {
        $dom = new \DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML($html);
        libxml_clear_errors();

        $titles = $dom->getElementsByTagName('title');
        if ($titles->length === 0) {
            return null;
        }

        $value = $titles->item(0)?->textContent;

        return $value ? trim($value) : null;
    }
}
