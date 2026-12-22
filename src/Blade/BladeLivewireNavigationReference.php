<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeLivewireNavigationReference
{
    /**
     * @param list<string> $navigateModifiers
     */
    public function __construct(
        public string $targetKind,
        public string $target,
        public SourceRange $targetRange,
        public array $navigateModifiers = [],
        public ?string $currentMode = null,
        public ?SourceRange $currentRange = null,
    ) {}
}
