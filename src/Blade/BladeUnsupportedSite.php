<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeUnsupportedSite
{
    public function __construct(
        public SourceRange $range,
        public string $code,
        public string $message,
        public int $syntaxKind,
    ) {}
}
