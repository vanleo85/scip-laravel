<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Support;

use Vanleo85\ScipLaravel\Blade\BladeRuntimeCache;

final class RuntimeCacheRegistry
{
    public static function reset(): void
    {
        BladeRuntimeCache::reset();
        ProjectPhpAnalysisCache::reset();
        \Vanleo85\ScipLaravel\Application\BladeClassComponentInventoryBuilder::reset();
        \Vanleo85\ScipLaravel\Application\FluxComponentContractInventoryBuilder::reset();
        \Vanleo85\ScipLaravel\Application\LivewireComponentInventoryBuilder::reset();
        \Vanleo85\ScipLaravel\Application\PrefixedAnonymousComponentInventoryBuilder::reset();
        RouteParameterContractInventoryBuilder::reset();
        PhpLiteralCallFinder::reset();
        PhpLiteralInstantiationFinder::reset();
        PhpRouteDeclarationFinder::reset();
        RouteDepthExtractor::reset();
        PolicyClassResolver::reset();
        ProjectFallbackSymbolResolver::reset();
        \Vanleo85\ScipLaravel\Application\RouteBoundModelScopeInventoryBuilder::reset();
    }
}
