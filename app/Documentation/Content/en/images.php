<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Images and thumbnails',
    'intro' => 'A tiny thumbnail may be enough today. The next layout might need twice the resolution. I keep the original separate from its variants.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'profil-obalky' => [
            'title' => 'Cover profile',
            'blocks' => [
                '<p>In <code>Upload.yaml</code> under <code>config</code> add <code>images</code> alongside <code>files</code>. Re-encoding requires GD.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Upload.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Processing the image</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Upload.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/images/Upload.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Processing the image',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/images/profil-obalky.txt'),
                ],
                '</div></div>',
            ],
        ],
        'rozmery-vysledku' => [
            'title' => 'Final dimensions',
            'blocks' => [
                '<p>Lemonade checks readability, format and dimensions. It decodes the image even with <code>reencode</code> off. The returned <code>width()</code> and <code>height()</code> describe the stored file.</p>',
            ],
        ],
        'kdy-vznika-nahled' => [
            'title' => 'Creating a thumbnail',
            'blocks' => [
                '<p>The profile accepts the image. Your application links it to a record and selects variants. <a href="' . e($urls->path('ecosystem.admin-image')) . '">Admin Image</a> can serve the list and detail from one source. Rebuild derivatives under <code>storage/cache/images</code> from that original.</p>',
            ],
        ],
        'jake-rozmery-napsat-k-poli' => [
            'title' => 'Showing size limits on a form',
            'blocks' => [
                '<p>It’s easy to change the cover limit and forget the form hint. I read the same settings the uploader uses.</p>',
                [
                    'file' => 'Template data',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/images/jake-rozmery-napsat-k-poli.txt'),
                ],
                '<p>This profile limits file size. I show width and height bounds only when configured.</p>',
            ],
        ],
        'po-vymene-je-porad-videt-stara-obalka' => [
            'title' => 'When the old cover still appears',
            'blocks' => [
                '<p>Include the image ID, source version and thumbnail settings in custom cache keys. Replacing a cover then changes both thumbnail URLs while other books remain cached.</p>',
            ],
        ],
    ],
];
