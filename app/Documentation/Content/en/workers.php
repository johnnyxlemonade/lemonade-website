<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Workers and failed jobs',
    'intro' => 'An invoice job is still in the queue. Did the customer get it? If the worker stopped after sending but before acknowledging, the answer could be yes.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Queue/Cli/QueueWorkCommand.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'spusteni-workeru' => [
            'title' => 'Starting a worker',
            'blocks' => [
                '<p>Pass the queue name, transport, maximum jobs and idle delay in milliseconds. Set up the <a href="' . e($urls->path('documentation.queues')) . '">database transport</a> first.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/workers/spusteni-workeru.txt'),
                ],
                '<p>The limit of 20 counts jobs. If only five arrive, the process keeps waiting. This argument alone won’t guarantee a timely exit on shared hosting.</p>',
            ],
        ],
        'prerusena-prace' => [
            'title' => 'Interrupted jobs',
            'blocks' => [
                '<p>The database reserves a job for 300 seconds by default. After expiry another worker can claim it. Long handlers can call <code>QueueLeaseInterface::renew()</code> before the lease expires.</p>',
            ],
        ],
        'kdyz-obsluha-vyhodi-vyjimku' => [
            'title' => 'Handler exceptions',
            'blocks' => [
                '<p>A handler exception fails the job. <code>max_attempts</code> limits reservations after interrupted work. It doesn’t automatically retry every error.</p>',
            ],
        ],
        'pred-opetovnym-odeslanim' => [
            'title' => 'Before retrying',
            'blocks' => [
                '<p>A worker can stop between sending and acknowledging. Check the external service for the previous result and reuse the operation ID. <a href="' . e($urls->path('features.error-handling')) . '#boundary">Compare exception handling</a>.</p>',
            ],
        ],
        'dlouhy-import-po-davkach' => [
            'title' => 'Long imports in batches',
            'blocks' => [
                '<p>When importing a hundred books at a time I renew the lease between batches. I inject <code>QueueLeaseInterface</code> into the database queue handler registered by class name.</p>',
                [
                    'file' => 'Inside the import handler',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/workers/dlouhy-import-po-davkach.txt'),
                ],
                '<p>Renewal returns a new expiry based on the database clock. If another worker owns the job, <code>renew()</code> throws <code>QueueLeaseLostException</code>. Stop before the next batch. If one <code>saveBatch()</code> call can outlast the lease, shrink the batch or increase <code>lease_seconds</code>. There’s no automatic renewal during blocking calls.</p>',
            ],
        ],
    ],
];
