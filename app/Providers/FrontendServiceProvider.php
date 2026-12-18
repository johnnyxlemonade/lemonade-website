<?php

declare(strict_types=1);

namespace App\Providers;

use App\Controllers\ArticleController;
use App\Controllers\MetadataController;
use App\Controllers\PageController;
use App\Frontend\FrontendPageRenderer;
use App\Frontend\Meta\PageMetadata;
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
        $container->scoped(SiteNavigationFactory::class, SiteNavigationFactory::class);
        $container->scoped(SiteUrlResolver::class, SiteUrlResolver::class);
        $container->scoped(PageMetadata::class, PageMetadata::class);
        $container->scoped(FrontendPageRenderer::class, FrontendPageRenderer::class);
        $container->scoped(WebsiteExceptionResolver::class, WebsiteExceptionResolver::class);
        $container->scoped(PageController::class, PageController::class);
        $container->scoped(ArticleController::class, ArticleController::class);
        $container->scoped(MetadataController::class, MetadataController::class);

        $container->when(ErrorHandlingMiddleware::class)
            ->needs(ExceptionResponseResolverInterface::class)
            ->give(WebsiteExceptionResolver::class);
    }
}
