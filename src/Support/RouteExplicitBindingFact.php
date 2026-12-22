<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Support;

final readonly class RouteExplicitBindingFact
{
    public function __construct(
        public string $filePath,
        public string $parameter,
        public string $className,
        public SourceRange $range,
    ) {}
}
