<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Transactions and afterCommit',
    'intro' => 'The book has a new publisher but its history entry failed. To keep them together I write both in one transaction on one connection.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Database/Database.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'spolecne-pripojeni' => [
            'title' => 'Sharing a connection',
            'blocks' => [
                '<p>The book already exists here. <code>Database</code> passes the connection to the callback. If the second write throws and the exception escapes, the transaction rolls back.</p>',
                [
                    'file' => 'Changing the publisher',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/transactions/spolecne-pripojeni.txt'),
                ],
            ],
        ],
        'co-ma-probehnout-az-po-zapisu' => [
            'title' => 'After a successful write',
            'blocks' => [
                '<p>Inside the callback, use the captured <code>$database</code> service to schedule cache invalidation. Include it and <code>$cache</code> in <code>use</code>. Outside a managed transaction the callback runs immediately.</p>',
                [
                    'file' => 'Inside the transaction',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/transactions/co-ma-probehnout-az-po-zapisu.txt'),
                ],
            ],
        ],
        'kdyz-cast-zmen-zustala-v-databazi' => [
            'title' => 'When some changes persist',
            'blocks' => [
                '<p>Models built by the container can share the driver with <code>Database</code>. A separate connection created via <code>DatabaseFactory::create()</code> won’t participate. Neither will external work performed after commit.</p>',
            ],
        ],
        'kdy-se-vrati-i-prvni-zmena' => [
            'title' => 'Rolling back the first change',
            'blocks' => [
                '<p>If the history insert fails, I let an exception escape to roll back the publisher change too. Returning <code>return false</code> alone counts as a normal return.</p>',
                [
                    'file' => 'Checking a model result inside a transaction',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/transactions/kdy-se-vrati-i-prvni-zmena-2.txt'),
                ],
                '<p>A successful <code>update()</code> doesn’t guarantee one changed row. The book must exist here. To detect an unchanged title, compare the previous value.</p>',
            ],
        ],
        'kdy-uz-je-na-vraceni-zmen-pozde' => [
            'title' => 'When it’s too late to roll back',
            'blocks' => [
                '<p><code>afterCommit()</code> waits for the outer transaction managed by <code>Database</code>. Rollback discards pending callbacks. If cache invalidation fails after commit, I retry just that operation, not the history insert.</p><p><code>Database::transaction()</code> refuses to take over a manually opened transaction. I use the same service for writes and follow-up work.</p>',
            ],
        ],
    ],
];
