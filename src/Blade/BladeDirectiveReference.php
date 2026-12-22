<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeDirectiveReference
{
    public function __construct(
        public string $directive,
        public string $type,
        public string $literal,
        public SourceRange $range,
    ) {}
}
