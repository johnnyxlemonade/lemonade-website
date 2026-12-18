<?php

declare(strict_types=1);

return [
    'intro' => 'An editor publishes an article at ten, corrects the headline two minutes later and the mailing starts at five past. Which headline should readers get?',
    'sections' => [
        'payload' => [
            'title' => 'What goes into the message',
            'blocks' => [
                '<p>If I pass only an article ID, the job reads the current version when it runs. If the mailing must match an approved draft exactly, I pass a revision ID or put the approved values in the message. It’s easy to miss that distinction when running jobs synchronously.</p>',
                '<p>A database queue lets a separate worker pick up the job and allows delayed delivery. I enqueue the publication notice after the database transaction commits. Otherwise the worker might get to the article before the write is visible.</p>',
            ],
        ],
        'versions' => [
            'title' => 'Yesterday’s message in today’s code',
            'blocks' => [
                '<p>Each message type has a stable name and a data version. The application defines how to encode and decode it, so it can keep reading older messages after a format change. The framework checks integrity with an HMAC before processing. The contents remain readable.</p>',
                '<p>The worker gives each job its own scope. Failed jobs have a separate table. Before rerunning a mailing I’d check which recipients have already been sent the email. The failure might have occurred while recording the result.</p>',
            ],
        ],
    ],
];
