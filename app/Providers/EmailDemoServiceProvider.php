<?php

declare(strict_types=1);

namespace App\Providers;

use App\Controllers\EmailGeneratorPageController;
use App\EmailDemo\EmailDemoController;
use App\EmailDemo\EmailDemoPageData;
use App\EmailDemo\Example\EmailExampleCatalog;
use Composer\InstalledVersions;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;
use Lemonade\Framework\Localization\TranslationResourceRegistry;

/**
 * Registruje sluzby interaktivni demonstrace pouze na strance Email Generatoru
 */
final readonly class EmailDemoServiceProvider implements ServiceProviderInterface
{
    public function register(ContainerBuilderInterface $container): void
    {
        $packagePath = InstalledVersions::getInstallPath('johnnyxlemonade/email-generator');
        if ($packagePath === null) {
            throw new \LogicException('The Email Generator package is not installed.');
        }

        $container->get(TranslationResourceRegistry::class)->register(
            $packagePath . '/examples/app/Language',
            self::class,
        );

        $container->scoped(EmailExampleCatalog::class, EmailExampleCatalog::class);
        $container->scoped(EmailDemoPageData::class, EmailDemoPageData::class);
        $container->scoped(EmailGeneratorPageController::class, EmailGeneratorPageController::class);
        $container->scoped(EmailDemoController::class, EmailDemoController::class);
    }
}
