<?php

declare(strict_types=1);

namespace App\Discovery;

use App\Assets\SiteAssets;
use App\Frontend\SiteNavigation;
use App\Frontend\SiteSettings;

/**
 * Sestavuje lokalizovany webovy manifest
 */
final readonly class WebManifestGenerator
{
    public function __construct(
        private SiteAssets $assets,
    ) {}

    public function generate(SiteNavigation $navigation): string
    {
        $shortcuts = [];
        foreach (['documentation', 'examples', 'ecosystem'] as $key) {
            $shortcuts[] = ['name' => $navigation->title($key), 'url' => $navigation->urls->path($key)];
        }
        return self::json([
            'name' => SiteSettings::NAME, 'short_name' => 'Lemonade', 'description' => $navigation->description('home'),
            'lang' => $navigation->locale, 'id' => '/', 'start_url' => $navigation->urls->path('home'), 'scope' => '/', 'display' => 'standalone',
            'background_color' => '#ffffff','theme_color' => SiteSettings::COLOR,
            'icons' => [
                ['src' => $this->assets->getFavicon('icon-192'),'type' => 'image/png','sizes' => '192x192'],
                ['src' => $this->assets->getFavicon('icon-512'),'type' => 'image/png','sizes' => '512x512'],
                ['src' => $this->assets->getFavicon('maskable-512'),'type' => 'image/png','sizes' => '512x512','purpose' => 'maskable'],
            ],
            'shortcuts' => $shortcuts,
        ]);
    }

    /** @param array<string, mixed> $data */
    private static function json(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }
}
