<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Support;

final readonly class PhpLiteralInstantiation
{
    public function __construct(
        public string $filePath,
        public string $className,
        public string $literal,
        public SourceRange $range,
    ) {}
}
