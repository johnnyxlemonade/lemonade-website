<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Cache',
    'intro' => 'The key needs everything that changes the book list. Readers switching languages should get the corresponding translation.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'souborove-uloziste' => [
            'title' => 'File storage',
            'blocks' => [
                '<p>The default store uses files. Add <code>Cache</code> to the manifest to configure it. Use <code>CacheManager</code> or the PSR-6 pool for entries.</p>',
                [
                    'file' => 'Cache.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/cache/Cache.yaml.txt'),
                ],
            ],
        ],
        'prvni-a-druhe-nacteni' => [
            'title' => 'First and subsequent reads',
            'blocks' => [
                '<p>This public list is identical for visitors using the same language and page. The next read reuses the saved value. Include other filters in the key.</p>',
                [
                    'file' => 'Caching a list for five minutes',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/cache/prvni-a-druhe-nacteni.txt'),
                ],
            ],
        ],
        'po-zmene-dat' => [
            'title' => 'After a change',
            'blocks' => [
                '<p>Remove an entry with <code>forget($key)</code>. When reordering affects several pages, version the keys and let old entries expire.</p>',
            ],
        ],
        'ma-cenu-ukladat-prazdny-vysledek' => [
            'title' => 'Should I cache an empty result?',
            'blocks' => [
                '<p>A book may go months without a review. Querying the database on every <code>null</code> would help only books that already have reviews.</p>',
                [
                    'file' => 'Latest review',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/cache/ma-cenu-ukladat-prazdny-vysledek.txt'),
                ],
                '<p><code>remember()</code> checks the PSR-6 item’s <code>isHit()</code>. A cached <code>null</code> is valid. When the first review appears, clear the key with <code>forget()</code>, preferably <a href="' . e($urls->path('documentation.transactions')) . '">after commit</a>.</p>',
            ],
        ],
        'kdyz-potrebuji-pracovat-primo-s-polozkou' => [
            'title' => 'Working with cache items',
            'blocks' => [
                '<p><code>$cache-&gt;pool()</code> returns the same <code>CacheItemPoolInterface</code> used by <code>CacheManager</code>. Pass that interface directly to libraries supporting PSR-6.</p>',
            ],
        ],
    ],
];
