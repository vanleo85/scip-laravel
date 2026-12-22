<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Support;

use Vanleo85\ScipLaravel\Pipeline\DocumentOccurrencePatch;
use Vanleo85\ScipLaravel\Pipeline\DocumentSymbolPatch;

final readonly class ResolvedProjectSymbol
{
    public function __construct(
        public string $symbol,
        public string $documentPath,
        public ?DocumentSymbolPatch $symbolPatch = null,
        public ?DocumentOccurrencePatch $definitionPatch = null,
    ) {}
}
