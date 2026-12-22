<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Blade;

use Vanleo85\ScipLaravel\Support\SourceRange;

final readonly class BladeAuthorizationReference
{
    public function __construct(
        public string $directive,
        public string $ability,
        public SourceRange $abilityRange,
        public ?string $targetClassName = null,
        public ?SourceRange $targetClassRange = null,
    ) {}
}
