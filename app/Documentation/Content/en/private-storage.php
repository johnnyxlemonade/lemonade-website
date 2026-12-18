<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Private storage',
    'intro' => 'The attachment link survives a PDF replacement. I put the attachment ID in the URL and let the application locate the file.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'tri-ruzne-udaje' => [
            'title' => 'Three file identifiers',
            'blocks' => [
                '<p>Each method on the returned <code>UploadedFile</code> object serves a different purpose.</p><dl class="field-types"><dt><code>storedFilename()</code></dt><dd>Generated filename on disk.</dd><dt><code>storedRelativePath()</code></dt><dd>Path relative to storage, including uploads/.</dd><dt><code>storedPath()</code></dt><dd>Absolute path on this server.</dd></dl>',
            ],
        ],
        'stazeni-pres-aplikaci' => [
            'title' => 'Downloading through the application',
            'blocks' => [
                '<p>The controller loads an attachment by ID, checks access and reads the stored path. For a fresh PDF it can build a response directly from the upload result.</p>',
                [
                    'file' => 'Response after authorization',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/private-storage/stazeni-pres-aplikaci.txt'),
                ],
            ],
        ],
        'presun-na-jiny-server' => [
            'title' => 'Moving servers',
            'blocks' => [
                '<p>When I move the catalogue to another server, I take the database and the originals in <code>storage/uploads</code> with me. The project can live in a different directory there. I resolve the path I saved from <code>storedRelativePath()</code> against the new <code>storage</code> directory. A link I sent a reader a year ago still takes them to the PDF.</p>',
            ],
        ],
        'vymena-pdf-u-vydane-knihy' => [
            'title' => 'Replacing a published PDF',
            'blocks' => [
                '<p>When fixing a typo I keep the old PDF until the new upload succeeds and the path change commits. Readers can use the link throughout.</p>',
                [
                    'file' => 'Attachment record',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/private-storage/vymena-pdf-u-vydane-knihy.txt'),
                ],
                '<p>Otherwise a failed database write could leave me with a missing original and an orphaned replacement. Use <a href="' . e($urls->path('documentation.transactions')) . '">afterCommit()</a> for cleanup and check that no other attachment uses the old file.</p>',
            ],
        ],
    ],
];
