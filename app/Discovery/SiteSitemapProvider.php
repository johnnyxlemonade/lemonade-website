<?php

declare(strict_types=1);

namespace App\Discovery;

use App\Frontend\SiteRouteMap;
use Lemonade\Framework\Discovery\Sitemap\SitemapProviderInterface;
use Lemonade\Framework\Discovery\Sitemap\SitemapUrl;

/**
 * Predava nativnimu Discovery vsechny verejne kanonicke stranky webu
 */
final readonly class SiteSitemapProvider implements SitemapProviderInterface
{
    /** @return iterable<SitemapUrl> */
    public function urls(): iterable
    {
        foreach (SiteRouteMap::pages() as $id => $languages) {
            if ($id === 'missing') {
                continue;
            }

            foreach ($languages as $path) {
                yield SitemapUrl::create($path);
            }
        }
    }
}
