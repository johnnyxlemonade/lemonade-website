<?php

declare(strict_types=1);

namespace App\Providers;

use App\Controllers\ArticleController;
use App\Controllers\MetadataController;
use App\Controllers\PageController;
use App\Discovery\HumansTxtGenerator;
use App\Discovery\LlmsTxtGenerator;
use App\Discovery\WebManifestGenerator;
use App\Documentation\DocumentationCategoryContent;
use App\Documentation\DocumentationPageData;
use App\Documentation\DocumentationRegistry;
use App\Documentation\DocumentationSearch;
use App\Documentation\DocumentationSearchController;
use App\Documentation\DocumentationSearchEndpointProvider;
use App\Documentation\DocumentationSearchIndex;
use App\Documentation\DocumentationSearchIndexStorage;
use App\Documentation\DocumentationSearchNormalizer;
use App\Ecosystem\EcosystemPageData;
use App\Ecosystem\PackageCatalog;
use App\Examples\ExampleCatalog;
use App\Examples\ExampleCodeLoader;
use App\Examples\ExamplePageData;
use App\Features\FeatureCatalog;
use App\Features\FeaturePageData;
use App\Frontend\FrontendPageRenderer;
use App\Frontend\Meta\PageMetadata;
use App\Frontend\Page\ArticleCatalog;
use App\Frontend\SiteNavigationFactory;
use App\Frontend\SiteUrlResolver;
use App\Http\WebsiteExceptionResolver;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;
use Lemonade\Framework\Http\Error\ExceptionResponseResolverInterface;
use Lemonade\Framework\Http\Middleware\ErrorHandlingMiddleware;

/**
 * Registruje obsahove a prezentacni sluzby verejneho webu
 */
final readonly class FrontendServiceProvider implements ServiceProviderInterface
{
    public function register(ContainerBuilderInterface $container): void
    {
        $container->singleton(ExampleCodeLoader::class, ExampleCodeLoader::class);
        $container->singleton(DocumentationRegistry::class, DocumentationRegistry::class);
        $container->singleton(DocumentationCategoryContent::class, DocumentationCategoryContent::class);
        $container->singleton(ArticleCatalog::class, ArticleCatalog::class);
        $container->singleton(ExampleCatalog::class, ExampleCatalog::class);
        $container->singleton(PackageCatalog::class, PackageCatalog::class);
        $container->singleton(DocumentationSearchIndex::class, DocumentationSearchIndex::class);
        $container->singleton(DocumentationSearchIndexStorage::class, DocumentationSearchIndexStorage::class);
        $container->singleton(DocumentationSearchNormalizer::class, DocumentationSearchNormalizer::class);
        $container->singleton(DocumentationSearch::class, DocumentationSearch::class);
        $container->singleton(DocumentationSearchEndpointProvider::class, DocumentationSearchEndpointProvider::class);
        $container->singleton(DocumentationPageData::class, DocumentationPageData::class);
        $container->singleton(ExamplePageData::class, ExamplePageData::class);
        $container->singleton(EcosystemPageData::class, EcosystemPageData::class);
        $container->singleton(FeatureCatalog::class, FeatureCatalog::class);
        $container->singleton(FeaturePageData::class, FeaturePageData::class);

        $container->scoped(SiteNavigationFactory::class, SiteNavigationFactory::class);
        $container->scoped(SiteUrlResolver::class, SiteUrlResolver::class);
        $container->scoped(PageMetadata::class, PageMetadata::class);
        $container->scoped(FrontendPageRenderer::class, FrontendPageRenderer::class);
        $container->scoped(WebsiteExceptionResolver::class, WebsiteExceptionResolver::class);
        $container->scoped(PageController::class, PageController::class);
        $container->scoped(ArticleController::class, ArticleController::class);
        $container->scoped(MetadataController::class, MetadataController::class);
        $container->scoped(DocumentationSearchController::class, DocumentationSearchController::class);
        $container->scoped(WebManifestGenerator::class, WebManifestGenerator::class);
        $container->scoped(HumansTxtGenerator::class, HumansTxtGenerator::class);
        $container->scoped(LlmsTxtGenerator::class, LlmsTxtGenerator::class);

        $container->when(ErrorHandlingMiddleware::class)
            ->needs(ExceptionResponseResolverInterface::class)
            ->give(WebsiteExceptionResolver::class);
    }
}
