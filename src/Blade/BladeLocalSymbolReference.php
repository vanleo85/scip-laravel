<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeLocalSymbolReference
{
    public function __construct(
        public string $symbol,
        public SourceRange $range,
    ) {}
}
