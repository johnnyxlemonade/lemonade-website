<?php

declare(strict_types=1);

namespace App\Providers;

use App\Documentation\DocumentationCategoryContent;
use App\Documentation\DocumentationPageData;
use App\Documentation\DocumentationRegistry;
use App\Documentation\DocumentationSearch;
use App\Documentation\DocumentationSearchController;
use App\Documentation\DocumentationSearchEndpointProvider;
use App\Documentation\DocumentationSearchIndex;
use App\Documentation\DocumentationSearchIndexStorage;
use App\Documentation\DocumentationSearchNormalizer;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;

/**
 * Registruje katalog, vyhledavani a HTTP obsluhu dokumentace
 */
final readonly class DocumentationServiceProvider implements ServiceProviderInterface
{
    public function register(ContainerBuilderInterface $container): void
    {
        $container->singleton(DocumentationRegistry::class, DocumentationRegistry::class);
        $container->singleton(DocumentationCategoryContent::class, DocumentationCategoryContent::class);
        $container->singleton(DocumentationSearchIndex::class, DocumentationSearchIndex::class);
        $container->singleton(DocumentationSearchIndexStorage::class, DocumentationSearchIndexStorage::class);
        $container->singleton(DocumentationSearchNormalizer::class, DocumentationSearchNormalizer::class);
        $container->singleton(DocumentationSearch::class, DocumentationSearch::class);
        $container->singleton(DocumentationSearchEndpointProvider::class, DocumentationSearchEndpointProvider::class);
        $container->singleton(DocumentationPageData::class, DocumentationPageData::class);
        $container->scoped(DocumentationSearchController::class, DocumentationSearchController::class);
    }
}
