<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Database queue messages',
    'intro' => 'By the time an invoice goes out, the server may be running a different release. Stored messages therefore carry a stable name and version.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Queue/MessageCodecRegistry.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'prevod-zpravy-na-data' => [
            'title' => 'Encoding the message',
            'blocks' => [
                '<p>For <code>SendInvoice</code> in the <a href="' . e($urls->path('documentation.queues')) . '">queue example</a> the invoice ID is enough. Encode JSON-compatible data and reconstruct the exact registered type.</p>',
                [
                    'file' => 'app/Queue/SendInvoiceCodec.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/messages/SendInvoiceCodec.php.txt'),
                ],
            ],
        ],
        'registrace-v-provideru' => [
            'title' => 'Provider registration',
            'blocks' => [
                '<p>I wait until <code>boot()</code> to register the codec. Every provider has finished registration by then. Enable it for both HTTP and CLI. Registering a handler alone doesn’t tell the queue how to store a message.</p>',
                [
                    'file' => 'Inside boot()',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/messages/registrace-v-provideru.txt'),
                ],
            ],
        ],
        'pred-zmenou-formatu' => [
            'title' => 'Before changing the format',
            'blocks' => [
                '<p>Database transport verifies integrity with HMAC. The registry checks versions before <code>decode()</code>. Simply incrementing the version prevents old messages from reaching the codec. Drain them first or keep the old type and give the new one a separate class and alias.</p>',
            ],
        ],
        'zkouska-kodeku-bez-workeru' => [
            'title' => 'Testing a codec without a worker',
            'blocks' => [
                '<p>Before deploying, I inspect what the registry sends to the transport. With the registration above, set <code>$registry</code> to the container’s <code>MessageCodecRegistry</code>.</p>',
                [
                    'file' => 'Round-trip test',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/messages/zkouska-kodeku-bez-workeru-2.txt'),
                ],
                '<p>Before calling <code>decode()</code>, replace the integer <code>42</code> in <code>payload</code> with the string <code>"42"</code>. The codec rejects it and the registry raises <code>InvalidQueuePayloadException</code>. This tests conversion without a database. The transport handles signature verification.</p>',
            ],
        ],
    ],
];
