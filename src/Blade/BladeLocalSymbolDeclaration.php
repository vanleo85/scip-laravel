<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeLocalSymbolDeclaration
{
    public function __construct(
        public string $kind,
        public string $name,
        public string $symbol,
        public SourceRange $range,
        public SourceRange $enclosingRange,
    ) {}
}
