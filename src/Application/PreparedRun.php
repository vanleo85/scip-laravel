<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Application;

use Vanleo85\ScipLaravel\Config\RuntimeConfiguration;

final readonly class PreparedRun
{
    public function __construct(
        public string $targetRoot,
        public RuntimeConfiguration $config,
        public object $application,
        public ?object $consoleKernel,
    ) {}
}
