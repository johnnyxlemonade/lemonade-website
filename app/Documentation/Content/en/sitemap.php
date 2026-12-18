<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Sitemaps and robots.txt',
    'intro' => 'I use the same query for the sitemap and public book list. Drafts stay out of the XML.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/discovery.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'routy-a-verejna-adresa' => [
            'title' => 'Routes and public URLs',
            'blocks' => [
                '<p>Add <code>Discovery</code> to shared configuration for CLI generation. This example uses a named <code>home</code> route and sets <code>base_url</code> to the public domain.</p>',
                [
                    'file' => 'app/Config/Discovery.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/sitemap/Discovery.yaml.txt'),
                ],
            ],
        ],
        'adresy-publikaci' => [
            'title' => 'Book URLs',
            'blocks' => [
                '<p>Add a class implementing <code>SitemapProviderInterface</code> to <code>sitemap.providers</code>. Its <code>urls()</code> method can yield one URL at a time. Here the repository supplies <code>published()</code> and each book has a slug.</p>',
                [
                    'file' => 'Provider method',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/sitemap/adresy-publikaci.txt'),
                ],
            ],
        ],
        'vetsi-katalog' => [
            'title' => 'Larger catalogs',
            'blocks' => [
                '<p>For pre-generation set <code>mode</code> to <code>cache</code>. Control splitting with <code>max_urls_per_file</code> and <code>max_uncompressed_bytes</code>. Check the index and verify that every listed file is accessible.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/sitemap/vetsi-katalog.txt'),
                ],
            ],
        ],
        'v-mape-je-porad-stara-adresa-knihy' => [
            'title' => 'An outdated book URL',
            'blocks' => [
                '<p>Renaming a book can change the <a href="' . e($urls->path('documentation.slugs')) . '">slug</a>. In <code>stream</code> mode each request calls the provider. In <code>cache</code> mode the site serves the last generated file, so I schedule generation after the catalog import.</p><p>Check the domain in <code>loc</code>. When running in CLI there’s no browser request, so relative paths depend on <code>base_url</code>.</p>',
            ],
        ],
        'odkaz-z-robots-txt' => [
            'title' => 'Linking from robots.txt',
            'blocks' => [
                '<p>Add this under <code>config.robots</code> to advertise the sitemap and ask crawlers to skip the admin panel.</p>',
                [
                    'file' => 'Discovery.yaml',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/sitemap/Discovery.yaml-2.txt'),
                ],
                '<p>After deployment open <code>/robots.txt</code> and follow the sitemap link. The application still has to check admin permissions on every request.</p>',
            ],
        ],
    ],
];
