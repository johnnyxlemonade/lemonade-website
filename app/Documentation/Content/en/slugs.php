<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Generating slugs from titles',
    'intro' => 'Book titles can include accents and punctuation. I need a short URL segment that readers will still recognize.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/support-utilities.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'prevod-textu' => [
            'title' => 'Converting text',
            'blocks' => [
                '<p><code>Slugger</code> defaults to a Czech character map and a limit of 120. Override either per call.</p>',
                [
                    'file' => 'Conversion examples',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/slugs/prevod-textu.txt'),
                ],
            ],
        ],
        'dve-knihy-stejneho-nazvu' => [
            'title' => 'Two books with the same title',
            'blocks' => [
                '<p>Two editions can produce the same slug. I include the ID too. The application or <a href="' . e($urls->path('ecosystem.cms-core')) . '">CMS Core</a> handles uniqueness per language.</p>',
            ],
        ],
        'pozdejsi-oprava-titulku' => [
            'title' => 'Correcting a title later',
            'blocks' => [
                '<p>Consider keeping a published URL. If it changes, save the old path for a redirect and include the new one in the <a href="' . e($urls->path('documentation.sitemap')) . '">sitemap</a>.</p>',
            ],
        ],
        'kdyz-z-titulku-nic-nezustane' => [
            'title' => 'When the slug is empty',
            'blocks' => [
                '<p>A title containing only symbols can become an empty ASCII string. The book ID still gives me a usable URL.</p>',
                [
                    'file' => 'Book URL',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/slugs/kdyz-z-titulku-nic-nezustane.txt'),
                ],
                '<p>“Město na Labi” with ID 42 gives <code>/knihy/42-mesto-na-labi</code>. An empty slug gives <code>/knihy/42</code>. A zero or negative length limit also produces an empty string.</p>',
            ],
        ],
        'rucni-zmena-v-administraci' => [
            'title' => 'Manual edits in the admin panel',
            'blocks' => [
                '<p>I suggest a slug on creation. On later edits I check it with <a href="' . e($urls->path('documentation.custom-rules')) . '">a custom rule</a> and <a href="' . e($urls->path('documentation.validation-rules')) . '#jedinecnost-pri-editaci">a database uniqueness check</a> so a title correction won’t overwrite a hand-picked URL.</p>',
            ],
        ],
    ],
];
