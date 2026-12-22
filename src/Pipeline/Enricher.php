<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Pipeline;

use Vanleo85\ScipLaravel\Application\LaravelContext;

interface Enricher
{
    public function feature(): string;

    public function collect(LaravelContext $context): IndexPatch;
}
