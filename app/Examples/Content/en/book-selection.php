<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'How many books should I export if I select none?',
    'intro' => 'The catalog has 23 published books. The reader selects none. In a filter that usually means “show all”. I’d be surprised if Export did the same thing.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Empty selection" hidden><button type="button" aria-controls="variant-vyber-knih-0" aria-pressed="true">Catalog list</button><button type="button" aria-controls="variant-vyber-knih-1" aria-pressed="false">Export selected</button></div><div id="variant-vyber-knih-0">',
        [
            'file' => 'Catalog.php',
            'id' => 'variant-vyber-knih-0-code',
            'code' => $examples->load('examples/book-selection/Catalog.php.txt'),
        ],
        '<p class="case-result">All 23 books appear. The builder skips <code>IN</code> for an empty array.</p></div><div id="variant-vyber-knih-1">',
        [
            'file' => 'Export.php',
            'id' => 'variant-vyber-knih-1-code',
            'code' => $examples->load('examples/book-selection/Export.php.txt'),
        ],
        '<p class="case-result">The result is an empty array. With nothing to export, we don’t even query the database.</p></div></div>',
    ],
    'topic' => 'documentation.query-builder',
    'links' => [
        [
            $urls->path('documentation.query-builder'),
            'Query Builder documentation',
        ],
    ],
    'sections' => [
        'co-je-spolecne-pro-vypis-i-export' => [
            'title' => 'What the list and export share',
            'blocks' => [
                '<p>Both can only return published books. I build that query once before choosing pagination or selected rows.</p>',
                [
                    'file' => 'Base query',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/book-selection/co-je-spolecne-pro-vypis-i-export.txt'),
                ],
            ],
        ],
        'vyber-se-muze-mezitim-zmenit' => [
            'title' => 'The selection can change',
            'blocks' => [
                '<p>An editor can unpublish a book before the export starts. I reuse the same query because the submitted IDs only tell me what the reader selected.</p>',
                [
                    'file' => 'List and export',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/book-selection/vyber-se-muze-mezitim-zmenit.txt'),
                ],
                '<p>If book 57 is no longer public, only 42 remains. The page order and limit stay out of the export because each branch has its own copy of the query.</p>',
            ],
        ],
        'kdy-mi-staci-model' => [
            'title' => 'When a model is enough',
            'blocks' => [
                '<p>For an internal list I can call <code>$books-&gt;findMany($ids)</code>. An empty array gives an empty result. The public catalog needs a publication filter too, so I use the builder.</p>',
            ],
        ],
    ],
];
