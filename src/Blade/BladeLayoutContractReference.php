<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeLayoutContractReference
{
    public function __construct(
        public string $family,
        public string $kind,
        public string $name,
        public SourceRange $range,
    ) {}
}
