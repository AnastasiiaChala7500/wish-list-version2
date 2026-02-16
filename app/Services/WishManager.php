<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Wish;
use App\Exceptions\ManualInputRequiredException;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class WishManager
{
    public function __construct(
        private UrlFetcher      $urlFetcher,
        private OpenGraphParser $openGraphParser,
    ) {}

    /**
     * Manual creation
     */
    public function createManual(User $user, array $data): Wish
    {
        return $user->wishes()->create($data);
    }

    /**
     * Create from URL
     */
    public function createFromUrl(User $user, string $url): Wish
    {
        try {
            $html = $this->urlFetcher->fetchHtml($url);
        } catch (\Throwable $e) {
            throw new ManualInputRequiredException($url);
        }

        $title = $this->openGraphParser->getTitle($html);
        $image = $this->openGraphParser->getImage($html);

        if (!$title) {
            throw new ManualInputRequiredException($url);
        }

        return $user->wishes()->create([
            'title'      => $title,
            'photo'      => $image,
            'comment'    => $url,
            'source_url' => $url,
        ]);
    }

    public function paginateForUser(User $user, int $perPage): LengthAwarePaginator
    {
        return $user->wishes()
            ->latest()
            ->paginate($perPage);
    }

    public function getForUser(User $user, int $wishId): Wish
    {
        return $user->wishes()->findOrFail($wishId);
    }

    public function updateWish(int $wishId, array $data): void
    {
        Wish::where('id', $wishId)->update($data);
    }
}
