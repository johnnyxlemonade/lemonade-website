<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Downloads and streaming',
    'intro' => 'The PDF already exists on disk. A list of several thousand titles only comes into existence when someone requests it.',
    'links' => [
        [
            $urls->path('examples.controllers'),
            'Example · Missing article',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Http/Response/Responses.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'soubor-na-disku' => [
            'title' => 'Files on disk',
            'blocks' => [
                '<p>Check access to the document by attachment ID before using the stored path. The download name can differ from the internal filename.</p>',
                [
                    'file' => 'Download after authorization',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/responses/soubor-na-disku.txt'),
                ],
            ],
        ],
        'prubezny-export' => [
            'title' => 'Streaming an export',
            'blocks' => [
                '<p><code>stream()</code> takes a function that yields strings. Here a database cursor reads one title at a time.</p>',
                [
                    'file' => 'Plain text list of titles',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/responses/prubezny-export.txt'),
                ],
            ],
        ],
        'proc-se-chyba-muze-projevit-pozde' => [
            'title' => 'Late failures',
            'blocks' => [
                '<p>The generator starts when the body is read. Check access before returning the response. A failure during streaming may leave the client with a partial export.</p>',
            ],
        ],
        'co-klient-dostane-po-ulozeni' => [
            'title' => 'After saving',
            'blocks' => [
                '<p>One service can return a new book ID to both a form and an API. The controller decides whether to redirect or send data directly.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Form</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">API</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Form',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/responses/co-klient-dostane-po-ulozeni.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'API',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/responses/co-klient-dostane-po-ulozeni-2.txt'),
                ],
                '</div></div><p><code>redirect()</code> defaults to <code>302</code>. After POST I use <code>303</code> so the detail request uses GET. For JSON I expect <code>201</code> with the new URL in <code>Location</code>.</p><p><code>text()</code> and <code>html()</code> take complete strings. To include submitted text in HTML, I escape it in a <a href="' . e($urls->path('documentation.views-and-layouts')) . '">template</a>.</p>',
            ],
        ],
        'hlavicky-u-prubezneho-exportu' => [
            'title' => 'Stream headers',
            'blocks' => [
                '<p>To name a download, pass the generator unchanged to <code>stream()</code> with a content type and download header.</p>',
                [
                    'file' => 'Downloading a text export',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/responses/hlavicky-u-prubezneho-exportu.txt'),
                ],
                '<p><code>$export</code> yields strings. Treat the body as single-use. Middleware that reads it for logging could consume it before delivery.</p>',
            ],
        ],
    ],
];
