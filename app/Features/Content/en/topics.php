<?php

declare(strict_types=1);

return [
    'features.http' => [
        'heading' => 'HTTP and routing',
        'summary' => 'What changes in the application when an article moves to a new URL.',
    ],
    'features.database' => [
        'heading' => 'Databases and migrations',
        'summary' => 'Running an import again, preserving editorial changes and querying a list.',
    ],
    'features.upload' => [
        'heading' => 'File uploads',
        'summary' => 'Where to resume an interrupted transfer and what to check after the last chunk arrives.',
    ],
    'features.validation' => [
        'heading' => 'Forms and validation',
        'summary' => 'When to require a company name and how to point someone back to the right field.',
    ],
    'features.totp' => [
        'heading' => 'Two-factor authentication',
        'summary' => 'Pairing an authenticator with an account and why a valid code can still be rejected.',
    ],
    'features.rate-limiter' => [
        'heading' => 'Rate limiting',
        'summary' => 'Three requests in fifteen seconds. When can the client try a fourth?',
    ],
    'features.api' => [
        'heading' => 'REST APIs and OpenAPI',
        'summary' => 'Where an endpoint description comes from and what a client developer can learn from it.',
    ],
    'features.http-client' => [
        'heading' => 'Calling external services',
        'summary' => 'Telling an empty catalogue apart from a malformed response or a lost connection.',
    ],
    'features.queues' => [
        'heading' => 'Queues and background jobs',
        'summary' => 'What a mailing should do if the editor changes the headline after publication.',
    ],
    'features.views' => [
        'heading' => 'Templates and components',
        'summary' => 'Deciding what to pass to a book template when the book also appears in search results.',
    ],
    'features.localization' => [
        'heading' => 'Localisation and URLs',
        'summary' => 'Switching languages without losing the current book, even when the entire path changes.',
    ],
    'features.discovery' => [
        'heading' => 'Sitemaps and robots.txt',
        'summary' => 'Choosing the catalogue URLs to publish and deciding when to generate XML in advance.',
    ],
    'features.services' => [
        'heading' => 'Services and events',
        'summary' => 'Choosing a price list for one export and deciding when to notify other packages of a change.',
    ],
    'features.packages' => [
        'heading' => 'Custom Composer packages',
        'summary' => 'Choosing which parts of a catalogue to share between two very different sites.',
    ],
    'features.configuration' => [
        'heading' => 'Configuration and environments',
        'summary' => 'Why a website picks up a new setting while a scheduled command keeps using the old URL.',
    ],
    'features.cache-and-sessions' => [
        'heading' => 'Cache and sessions',
        'summary' => 'What a catalogue can share across visits and why only one editor should see a save confirmation.',
    ],
    'features.error-handling' => [
        'heading' => 'Errors and exceptions',
        'summary' => 'What readers, API clients, cron and queue operators learn about a database outage.',
    ],
    'features.diagnostics' => [
        'heading' => 'Diagnostics and logging',
        'summary' => 'What a change in page size can tell you about the number of SQL queries.',
    ],
    'features.console' => [
        'heading' => 'Console commands and cron',
        'summary' => 'Running the same import by hand and on a schedule, and checking that it finished.',
    ],
    'features.deployment' => [
        'heading' => 'Deploying a new release',
        'summary' => 'How yesterday’s import will handle a required field that didn’t exist yesterday.',
    ],
    'features.shared-hosting' => [
        'heading' => 'Running on shared hosting',
        'summary' => 'What to check before moving file uploads and scheduled jobs to a shared host.',
    ],
];
