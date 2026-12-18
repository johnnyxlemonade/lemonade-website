<?php

declare(strict_types=1);

namespace App\Providers;

use App\Assets\AssetManifest;
use App\Assets\AssetsServiceFactory;
use App\Assets\SiteAssets;
use App\Assets\SiteAssetsViewDecorator;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Core\DependentServiceProviderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;
use Lemonade\Framework\View\View;
use Lemonade\Framework\View\ViewServiceProvider;

/**
 * Registruje sluzby pro praci s frontendovymi soubory a zpristupnuje je HTML sablonam
 */
final readonly class AssetsServiceProvider implements ServiceProviderInterface, DependentServiceProviderInterface
{
    private AssetsServiceFactory $services;

    public function __construct()
    {
        $this->services = new AssetsServiceFactory();
    }

    /**
     * Zajistuje registraci dekorovane sluzby View pred aplikacnimi assety
     *
     * @return list<class-string>
     */
    public static function requires(): array
    {
        return [ViewServiceProvider::class];
    }

    /**
     * Registruje manifest a adresy frontendovych souboru do DI kontejneru jako sdilene instance
     * Rozsiruje sluzbu View o pristup k temto souborum ze vsech sablon
     */
    public function register(ContainerBuilderInterface $container): void
    {
        $container->singleton(AssetManifest::class, $this->services->makeManifest(...));
        $container->singleton(SiteAssets::class, $this->services->makeSiteAssets(...));
        $container->decorate(View::class, SiteAssetsViewDecorator::class);
    }
}
