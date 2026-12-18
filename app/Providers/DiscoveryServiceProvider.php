<?php

declare(strict_types=1);

namespace App\Providers;

use App\Discovery\HumansTxtGenerator;
use App\Discovery\LlmsTxtGenerator;
use App\Discovery\LocalizedSitemapController;
use App\Discovery\SiteSitemapProvider;
use App\Discovery\WebManifestGenerator;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Core\DependentServiceProviderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;
use Lemonade\Framework\Discovery\DiscoveryServiceProvider as FrameworkDiscoveryServiceProvider;

/**
 * Registruje lokalizovane sitemapy nad nativnim Discovery modulem
 */
final readonly class DiscoveryServiceProvider implements ServiceProviderInterface, DependentServiceProviderInterface
{
    /**
     * @return list<class-string>
     */
    public static function requires(): array
    {
        return [FrameworkDiscoveryServiceProvider::class];
    }

    public function register(ContainerBuilderInterface $container): void
    {
        $container->singleton(SiteSitemapProvider::class, SiteSitemapProvider::class);
        $container->scoped(LocalizedSitemapController::class, LocalizedSitemapController::class);
        $container->scoped(WebManifestGenerator::class, WebManifestGenerator::class);
        $container->scoped(HumansTxtGenerator::class, HumansTxtGenerator::class);
        $container->scoped(LlmsTxtGenerator::class, LlmsTxtGenerator::class);
    }
}
