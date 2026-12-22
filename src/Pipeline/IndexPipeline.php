<?php

declare(strict_types=1);

namespace Vanleo85\ScipLaravel\Pipeline;

use Vanleo85\ScipLaravel\Application\ExecutionResult;
use Vanleo85\ScipLaravel\Application\LaravelContext;
use Vanleo85\ScipLaravel\Application\LaravelToolingRegistrar;
use Vanleo85\ScipLaravel\Application\PreparedRun;
use Vanleo85\ScipLaravel\Application\RangerSnapshotFactory;
use Vanleo85\ScipLaravel\Enrichers\Async\AsyncGraphEnricher;
use Vanleo85\ScipLaravel\Enrichers\Authorization\BladeAuthorizationEnricher;
use Vanleo85\ScipLaravel\Enrichers\Authorization\MiddlewareAuthorizationEnricher;
use Vanleo85\ScipLaravel\Enrichers\Broadcast\BroadcastEnricher;
use Vanleo85\ScipLaravel\Enrichers\Config\ConfigEnricher;
use Vanleo85\ScipLaravel\Enrichers\Console\ConsoleGraphEnricher;
use Vanleo85\ScipLaravel\Enrichers\Container\ContainerEnricher;
use Vanleo85\ScipLaravel\Enrichers\Enums\EnumEnricher;
use Vanleo85\ScipLaravel\Enrichers\Env\EnvEnricher;
use Vanleo85\ScipLaravel\Enrichers\Inertia\InertiaEnricher;
use Vanleo85\ScipLaravel\Enrichers\Livewire\LivewireAttributesEnricher;
use Vanleo85\ScipLaravel\Enrichers\Livewire\LivewireEventEnricher;
use Vanleo85\ScipLaravel\Enrichers\Livewire\LivewireUiSurfaceEnricher;
use Vanleo85\ScipLaravel\Enrichers\Livewire\ValidationEnricher;
use Vanleo85\ScipLaravel\Enrichers\Metadata\CanonicalPhpMetadataEnricher;
use Vanleo85\ScipLaravel\Enrichers\Models\ModelEnricher;
use Vanleo85\ScipLaravel\Enrichers\Routes\RouteDepthEnricher;
use Vanleo85\ScipLaravel\Enrichers\Routes\RouteEnricher;
use Vanleo85\ScipLaravel\Enrichers\Translations\TranslationEnricher;
use Vanleo85\ScipLaravel\Enrichers\Validation\FormRequestEnricher;
use Vanleo85\ScipLaravel\Enrichers\Views\BladeContractsEnricher;
use Vanleo85\ScipLaravel\Enrichers\Views\ViewEnricher;
use Vanleo85\ScipLaravel\Pipeline\Baseline\BaselineScipPhpAdapter;
use Vanleo85\ScipLaravel\Pipeline\Merge\IndexMerger;
use Vanleo85\ScipLaravel\Pipeline\Output\IndexWriter;
use Vanleo85\ScipLaravel\Pipeline\Output\ScipOutputFidelityNormalizer;
use Vanleo85\ScipLaravel\Support\DiagnosticsSink;
use Vanleo85\ScipLaravel\Support\RuntimeCacheRegistry;
use Vanleo85\ScipLaravel\Support\SurveyorMetadataRepository;
use Composer\InstalledVersions;
use Laravel\Surveyor\Analyzer\Analyzer;
use Throwable;

use function count;

final class IndexPipeline
{
    /**
     * @param list<Enricher> $enrichers
     */
    public function __construct(
        private readonly BaselineScipPhpAdapter $baselineAdapter = new BaselineScipPhpAdapter(),
        private readonly LaravelToolingRegistrar $toolingRegistrar = new LaravelToolingRegistrar(),
        private readonly RangerSnapshotFactory $rangerSnapshotFactory = new RangerSnapshotFactory(),
        private readonly IndexMerger $merger = new IndexMerger(),
        private readonly ScipOutputFidelityNormalizer $outputNormalizer = new ScipOutputFidelityNormalizer(),
        private readonly IndexWriter $writer = new IndexWriter(),
        private readonly array $enrichers = [
            new ModelEnricher(),
            new EnumEnricher(),
            new ContainerEnricher(),
            new AsyncGraphEnricher(),
            new ConsoleGraphEnricher(),
            new RouteEnricher(),
            new RouteDepthEnricher(),
            new MiddlewareAuthorizationEnricher(),
            new FormRequestEnricher(),
            new CanonicalPhpMetadataEnricher(),
            new ViewEnricher(),
            new BladeContractsEnricher(),
            new BladeAuthorizationEnricher(),
            new LivewireAttributesEnricher(),
            new LivewireEventEnricher(),
            new LivewireUiSurfaceEnricher(),
            new ValidationEnricher(),
            new InertiaEnricher(),
            new BroadcastEnricher(),
            new ConfigEnricher(),
            new TranslationEnricher(),
            new EnvEnricher(),
        ],
    ) {}

    public function run(PreparedRun $prepared): ExecutionResult
    {
        RuntimeCacheRegistry::reset();
        $diagnostics = new DiagnosticsSink();
        $this->toolingRegistrar->register($prepared->application, $prepared->targetRoot);

        /** @var Analyzer $analyzer */
        $analyzer = $prepared->application->make(Analyzer::class);

        $baselineIndex = $this->baselineAdapter->index(
            $prepared->targetRoot,
            $this->toolVersion(),
            $this->normalizedArguments($prepared),
        );

        $rangerSnapshot = $this->rangerSnapshotFactory->collect($prepared->targetRoot, $prepared->config->features);

        $context = new LaravelContext(
            projectRoot: $prepared->targetRoot,
            config: $prepared->config,
            mode: $prepared->config->mode,
            application: $prepared->application,
            consoleKernel: $prepared->consoleKernel,
            analyzer: $analyzer,
            surveyor: new SurveyorMetadataRepository($analyzer),
            rangerSnapshot: $rangerSnapshot,
            baselineIndex: $baselineIndex,
            diagnostics: $diagnostics,
            enabledFeatures: $prepared->config->features,
        );

        $patches = [];

        foreach ($this->enrichers as $enricher) {
            if (!$context->hasFeature($enricher->feature())) {
                continue;
            }

            try {
                $patches[] = $enricher->collect($context);
            } catch (Throwable $exception) {
                if ($prepared->config->strict) {
                    throw $exception;
                }

                $diagnostics->warning(
                    source: $enricher::class,
                    message: $exception->getMessage(),
                    code: 'enricher-failed',
                );
            }
        }

        foreach ($patches as $patch) {
            foreach ($patch->warnings as $warning) {
                $diagnostics->warning($warning->source, $warning->message, $warning->code);
            }
        }

        $finalIndex = $this->merger->merge($baselineIndex, ...$patches);
        $finalIndex = $this->outputNormalizer->normalize($finalIndex, $this->toolVersion());
        $this->writer->write($finalIndex, $prepared->config->outputPath);

        return new ExecutionResult(
            outputPath: $prepared->config->outputPath,
            documentCount: count($finalIndex->getDocuments()),
            warnings: $diagnostics->warnings(),
        );
    }

    /**
     * @return list<string>
     */
    private function normalizedArguments(PreparedRun $prepared): array
    {
        return [
            '--output=' . $prepared->config->outputPath,
            '--config=' . $prepared->config->configPath,
            '--mode=' . $prepared->config->mode->value,
            ...($prepared->config->strict ? ['--strict'] : []),
            '--feature=' . implode(',', $prepared->config->features),
            $prepared->targetRoot,
        ];
    }

    private function toolVersion(): string
    {
        return (
            InstalledVersions::getPrettyVersion(
                'bnomei/scip-laravel',
            ) ?? InstalledVersions::getRootPackage()['pretty_version'] ?? 'dev-main'
        );
    }
}
