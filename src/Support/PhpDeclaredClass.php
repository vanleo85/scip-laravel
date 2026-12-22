<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Support;

final readonly class PhpDeclaredClass
{
    public function __construct(
        public string $className,
        public string $filePath,
        public int $lineNumber,
    ) {}
}
