<?php

declare(strict_types=1);

namespace App\Frontend\Page;

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;
use App\Frontend\SiteRouteMap;
use LogicException;

final readonly class ArticleCatalog
{
    public function __construct(
        private ExampleCodeLoader $examples,
        private SiteAssets $assets,
    ) {}

    /**
     * Soubor clanku vybira jen podle registrovane routy
     */
    public function article(string $id, SitePageUrls $urls): Article
    {
        if (!isset(SiteRouteMap::pages()[$id]) || !SiteRouteMap::isArticle($id)) {
            throw new LogicException("Unknown article $id");
        }

        [$section, $name] = explode('.', $id, 2);
        $directory = match ($section) {
            'documentation' => 'Documentation',
            'examples' => 'Examples',
            'ecosystem' => 'Ecosystem',
            default => throw new LogicException("Unknown article section $section"),
        };

        $load = require dirname(__DIR__, 2) . "/$directory/Content/{$urls->locale}/$name.php";

        return new Article(...$load($urls, $this->examples, $this->assets));
    }
}
