<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Job queues',
    'intro' => 'When debugging mail I like to run the job immediately. In production I want the editor to keep working while a worker sends emails.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'zprava-a-jeji-obsluha' => [
            'title' => 'Messages and handlers',
            'blocks' => [
                '<p>I pass an invoice ID in the message. The handler loads the data it needs. Register handlers by class name to let the container resolve their dependencies.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">SendInvoice.php</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Dispatch</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">Inside SendInvoiceHandler</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'SendInvoice.php',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/queues/SendInvoice.php.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Dispatch',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/queues/zprava-a-jeji-obsluha.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'Inside SendInvoiceHandler',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/queues/zprava-a-jeji-obsluha-2.txt'),
                ],
                '</div></div><p><code>$queue</code> is the <code>QueueBusInterface</code> service. In the default synchronous mode register a handler through <code>addHandler()</code> or configuration. Even immediate execution opens a separate job scope.</p>',
            ],
        ],
        'prechod-na-databazi' => [
            'title' => 'Switching to a database',
            'blocks' => [
                '<p>Under <code>shared</code> add <code>Queue</code> and configure a shared database connection. Set a stable <code>app.secret</code> and <a href="' . e($urls->path('documentation.messages')) . '">register a codec</a>. On first deployment create the tables with <code>vendor/bin/lemonade queue:install</code>.</p>',
                [
                    'file' => 'Queue.yaml',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/queues/Queue.yaml.txt'),
                ],
            ],
        ],
        'odlozene-zpracovani' => [
            'title' => 'Delayed dispatch',
            'blocks' => [
                '<p>With database transport as the default use <code>dispatch(new SendInvoice($id), delaySeconds: 60)</code>. After one minute the message becomes available. Actual delivery depends on when a <a href="' . e($urls->path('documentation.workers')) . '">worker</a> picks it up.</p>',
            ],
        ],
        'faktury-cekaji-za-importem' => [
            'title' => 'Invoices waiting behind imports',
            'blocks' => [
                '<p>Thousands of books arrive overnight. Someone buying one shouldn’t have to wait behind the import for an invoice. I give invoices their own queue and process.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Dispatching to the invoices queue</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Invoice worker</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Dispatching to the invoices queue',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/queues/faktury-cekaji-za-importem.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Invoice worker',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/queues/faktury-cekaji-za-importem-2.txt'),
                ],
                '</div></div><p>Both queues can share one database transport. A worker listening only to <code>default</code> won’t pick up jobs from <code>invoices</code>.</p>',
            ],
        ],
        'je-faktura-uz-v-databazi' => [
            'title' => 'Has the invoice committed yet?',
            'blocks' => [
                '<p>Another process may not see an uncommitted invoice. Dispatch with <a href="' . e($urls->path('documentation.transactions')) . '">afterCommit()</a>. Saving and dispatching are then separate operations. Keep a way to find unsent invoices if the process stops in between.</p>',
            ],
        ],
    ],
];
