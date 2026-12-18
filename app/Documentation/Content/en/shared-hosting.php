<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Shared hosting',
    'intro' => 'On shared hosting I first check what I can run outside an HTTP request. That determines how I process jobs and generate sitemaps.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/cli-commands.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'adresare-a-php' => [
            'title' => 'Directories and PHP',
            'blocks' => [
                '<p>Point the domain at <code>public/</code> and provide writable storage outside it. Check <a href="' . e($urls->path('documentation.installation')) . '">PHP and extensions</a> separately for web and CLI. Without Composer on the server, prepare dependencies in a matching environment.</p>',
            ],
        ],
        'kdyz-neni-k-dispozici-trvaly-proces' => [
            'title' => 'Without a persistent worker',
            'blocks' => [
                '<p>For a small catalog, synchronous jobs and on-demand sitemaps may suffice. Consider response times for bulk mail. <code>queue:work</code> waits on an empty queue, so cron runs could overlap.</p>',
            ],
        ],
        'jednorazova-udrzba' => [
            'title' => 'One-off maintenance',
            'blocks' => [
                '<p>If your plan supports scheduled commands, use one to clean up expired uploads. Adjust the project and CLI PHP paths.</p>',
                [
                    'file' => 'Sample crontab',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/shared-hosting/jednorazova-udrzba.txt'),
                ],
            ],
        ],
        'velke-soubory' => [
            'title' => 'Large files',
            'blocks' => [
                '<p>Check request limits in PHP and the web server. Allow for request overhead per chunk and disk space for both the assembled file and validation copy. <a href="' . e($urls->path('documentation.chunked-uploads')) . '">Try an interrupted upload</a>.</p>',
            ],
        ],
        'fronta-ktera-na-dalsi-praci-neceka' => [
            'title' => 'A queue consumer that exits when idle',
            'blocks' => [
                '<p>If I can run a command every few minutes, I can process up to five invoices per run. I inject into a <a href="' . e($urls->path('documentation.cli-and-cron')) . '">console command</a> the <code>QueueBusInterface</code> service and use the <code>invoices</code> queue from the <a href="' . e($urls->path('documentation.queues')) . '">invoice example</a>.</p>',
                [
                    'file' => 'Command method',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/shared-hosting/fronta-ktera-na-dalsi-praci-neceka.txt'),
                ],
                '<p>When the queue is empty, <code>processNext()</code> returns <code>false</code> and the command exits. Handler exceptions propagate to the console. Five jobs is a count limit. A single slow delivery can still exceed the host’s time limit.</p>',
            ],
        ],
    ],
];
