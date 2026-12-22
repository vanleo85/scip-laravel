<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeLivewireChildBindingReference
{
    public function __construct(
        public string $childAlias,
        public string $kind,
        public string $parentProperty,
        public SourceRange $parentRange,
        public ?string $childProperty = null,
        public ?SourceRange $childRange = null,
    ) {}
}
