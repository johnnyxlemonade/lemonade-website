<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Who gets the last word on a title?',
    'intro' => 'Someone typed “City on the Ellbe”. An editor removed the extra l. That night the same file arrived again. What will readers see in the morning?',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Nightly import" hidden><button type="button" aria-controls="variant-import-knih-0" aria-pressed="true">Keep the correction</button><button type="button" aria-controls="variant-import-knih-1" aria-pressed="false">Use the imported title</button></div><div id="variant-import-knih-0">',
        [
            'file' => 'Import.php',
            'id' => 'variant-import-knih-0-code',
            'code' => $examples->load('examples/book-import/Import.php-3.txt'),
        ],
        '<p class="case-result">Readers still see <code>City on the Elbe</code>. The book already exists under A-42, so the second argument never comes into play.</p></div><div id="variant-import-knih-1">',
        [
            'file' => 'Import.php',
            'id' => 'variant-import-knih-1-code',
            'code' => $examples->load('examples/book-import/Import.php-4.txt'),
        ],
        '<p class="case-result">The typo is back. <code>City on the Ellbe</code> is exactly what the supplier sent. I use this version when the supplier handles corrections.</p></div></div>',
    ],
    'topic' => 'documentation.models',
    'links' => [
        [
            $urls->path('documentation.models'),
            'Models and persistence in the documentation',
        ],
    ],
    'sections' => [
        'nejdriv-si-ujasnim-co-poznam-z-dat' => [
            'title' => 'Which value identifies a book?',
            'blocks' => [
                '<p>I import through the <a href="' . e($urls->path('documentation.models')) . '">Book model</a>. The supplier provides a stable code <code>source_id</code>, which I protect with a unique database index. A title can change at any time.</p>',
                [
                    'file' => 'First row in the file',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/book-import/nejdriv-si-ujasnim-co-poznam-z-dat-2.txt'),
                ],
            ],
        ],
        'kdyz-obe-strany-smeji-opravit-nazev' => [
            'title' => 'When both sides can edit the title',
            'blocks' => [
                '<p>An editor corrects a typo and later the supplier adds a subtitle. Picking one version loses information. I store both titles in <code>source_title</code> and <code>editor_title</code> and allow both columns in the model. The override can be <code>NULL</code>.</p>',
                [
                    'file' => 'Keeping both titles',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/book-import/kdyz-obe-strany-smeji-opravit-nazev-2.txt'),
                ],
                '<p>Editors change only <code>editor_title</code>. Clearing the override stores <code>null</code>, immediately revealing the latest imported title, even after several imports.</p>',
            ],
        ],
        'co-si-u-importu-overim' => [
            'title' => 'Testing the import',
            'blocks' => [
                '<p>I run the file twice and check the book count stays the same. Then I edit a title, change the supplier’s version and import again. Only clearing my edit should reveal the new supplier title.</p><p>To import several rows per query, see <a href="' . e($urls->path('documentation.query-builder')) . '#vice-radku-jednim-dotazem">writes with Query Builder</a>.</p>',
            ],
        ],
    ],
];
