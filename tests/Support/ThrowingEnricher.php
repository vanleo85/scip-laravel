<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Tests\Support;

use Vanleo85\ScipLaravel\Application\LaravelContext;
use Vanleo85\ScipLaravel\Pipeline\Enricher;
use Vanleo85\ScipLaravel\Pipeline\IndexPatch;
use RuntimeException;

final readonly class ThrowingEnricher implements Enricher
{
    public function __construct(
        private string $featureName,
        private string $message = 'Acceptance failure injection.',
    ) {}

    public function feature(): string
    {
        return $this->featureName;
    }

    public function collect(LaravelContext $context): IndexPatch
    {
        throw new RuntimeException($this->message);
    }
}
