<?php

declare(strict_types=1);

namespace App\Assets;

use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Core\Context\ApplicationContext;

/**
 * Vytvari sluzby pro nacitani frontendovych souboru verejneho webu
 *
 * @internal
 */
final readonly class AssetsServiceFactory
{
    /**
     * Vytvari manifest s cestami k souborum sestavenym pomoci Vite
     */
    public function makeManifest(ContainerInterface $container): AssetManifest
    {
        $context = $container->get(ApplicationContext::class);

        return new AssetManifest(
            manifestPath: $context->publicPath('assets/frontend/.vite/manifest.json'),
            buildPath: $context->publicPath('assets/frontend'),
        );
    }

    /**
     * Pripravuje adresy CSS, JavaScriptu, obrazku a dalsich souboru potrebnych pro web
     */
    public function makeSiteAssets(ContainerInterface $container): SiteAssets
    {
        $manifest = $container->get(AssetManifest::class);
        $theme = $manifest->entry('source/frontend/js/entries/theme.js');
        $entries = [
            'frontend' => $manifest->entry('source/frontend/js/entries/frontend.js'),
        ];

        return new SiteAssets(
            styles: [
                $manifest->stylesheet('source/frontend/scss/entries/vendor.scss'),
                $manifest->stylesheet('source/frontend/scss/entries/site.scss'),
            ],
            fontPreloads: [
                $manifest->font('source/frontend/fonts/dm-sans/DMSans_400Regular.woff2'),
                $manifest->font('source/frontend/fonts/space-grotesk/SpaceGrotesk_700Bold.woff2'),
            ],
            themeScript: $theme['script'],
            entries: $entries,
            images: $this->staticAssets($manifest, [
                'brand-mark' => 'images/brand/mark.svg',
                'pixeleaf-light' => 'images/brand/pixeleaf-light.svg',
                'pixeleaf-dark' => 'images/brand/pixeleaf-dark.svg',
                'illustration-type' => 'images/illustrations/type.svg',
                'illustration-decin' => 'images/illustrations/decin.svg',
                'illustration-404' => 'images/illustrations/404.svg',
            ]),
            favicons: $this->staticAssets($manifest, [
                'ico' => 'favicon/favicon.ico',
                'png-32' => 'favicon/favicon-32x32.png',
                'svg' => 'favicon/favicon.svg',
                'apple-touch' => 'favicon/apple-touch-icon.png',
                'icon-192' => 'favicon/icon-192.png',
                'icon-512' => 'favicon/icon-512.png',
                'maskable-512' => 'favicon/icon-maskable-512.png',
            ]),
            socialCards: $this->staticAssets($manifest, [
                'cs' => 'images/social/cs.png',
                'en' => 'images/social/en.png',
            ]),
            downloads: [
                'cs' => $this->staticAssets($manifest, [
                    'first-project' => 'download/cs/prvni-web.zip',
                    'custom-package' => 'download/cs/katalog-publikaci.zip',
                ]),
                'en' => $this->staticAssets($manifest, [
                    'first-project' => 'download/en/first-app.zip',
                    'custom-package' => 'download/en/book-catalog.zip',
                ]),
            ],
            profilerImages: $this->staticAssets($manifest, [
                'toolbar' => 'images/profiler/toolbar.webp',
                'history' => 'images/profiler/history.webp',
                'detail' => 'images/profiler/detail.webp',
                'detail-dark' => 'images/profiler/detail-dark.webp',
            ]),
        );
    }

    /**
     * @param array<string, string> $files
     * @return array<string, string>
     */
    private function staticAssets(AssetManifest $manifest, array $files): array
    {
        return array_map($manifest->staticAsset(...), $files);
    }
}
