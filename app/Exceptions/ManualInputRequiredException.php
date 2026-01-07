<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class ManualInputRequiredException extends RuntimeException
{
    public function __construct(
        public readonly string $url,
        public readonly array $prefill = [],
    ) {
        parent::__construct('Manual input required');
    }
}
