<?php

declare(strict_types=1);

return [
    'intro' => 'We’re adding a publisher to the catalogue. The form is straightforward. I add a field and make it mandatory. But an importer writes to the same table, and a few thousand books with no publisher are waiting in its queue.',
    'sections' => [
        'compatibility' => [
            'title' => 'How long can the publisher be missing?',
            'blocks' => [
                '<p>I allow the new column to be null initially. The old import can finish while the new version starts saving publishers. Before sending the first message in the new format, I need a worker that understands it and can still process the old messages.</p>',
                '<p>I add the database constraint once existing records have been filled in and I’ve checked every writer. That can wait for a later release.</p>',
            ],
        ],
        'migrations' => [
            'title' => 'What rolling back the code leaves behind',
            'blocks' => [
                '<p>Run <code>vendor/bin/lemonade database:migrate:status</code> to inspect migration state. Lemonade records a migration as applied after its <code>up()</code> method finishes. Migrations run in one direction. Restoring the previous PHP release leaves both the new column and the publisher data in place.</p>',
                '<p>I check both a book page and a console command after deployment. Each uses its own configuration cache. I let long-running workers finish their current batch and restart them so they pick up the new code.</p>',
            ],
        ],
    ],
];
