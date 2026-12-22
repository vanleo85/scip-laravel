<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Pipeline;

use Scip\Occurrence;

final readonly class DocumentOccurrencePatch
{
    public function __construct(
        public string $documentPath,
        public Occurrence $occurrence,
    ) {}
}
