<?php

declare(strict_types=1);

namespace App\Providers;

use App\Ecosystem\EcosystemPageData;
use App\Ecosystem\PackageCatalog;
use App\Examples\ExampleCatalog;
use App\Examples\ExampleCodeLoader;
use App\Examples\ExamplePageData;
use App\Features\FeatureCatalog;
use App\Features\FeaturePageData;
use App\Frontend\Page\ArticleCatalog;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;

/**
 * Registruje staticke katalogy a data obsahovych stranek webu
 */
final readonly class ContentServiceProvider implements ServiceProviderInterface
{
    public function register(ContainerBuilderInterface $container): void
    {
        $container->singleton(ExampleCodeLoader::class, ExampleCodeLoader::class);
        $container->singleton(ArticleCatalog::class, ArticleCatalog::class);
        $container->singleton(ExampleCatalog::class, ExampleCatalog::class);
        $container->singleton(PackageCatalog::class, PackageCatalog::class);
        $container->singleton(ExamplePageData::class, ExamplePageData::class);
        $container->singleton(EcosystemPageData::class, EcosystemPageData::class);
        $container->singleton(FeatureCatalog::class, FeatureCatalog::class);
        $container->singleton(FeaturePageData::class, FeaturePageData::class);
    }
}
