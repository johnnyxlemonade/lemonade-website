<?php

declare(strict_types=1);

return [
    'getting-started' => 'Run your first page, find a home for the application code and decide which files to keep outside the public directory.',
    'core' => 'What happens between startup and the response. See how services are registered and which instances can survive into the next request.',
    'http' => 'Follow a request to its controller, see when middleware can answer early and stream a large file back to the client.',
    'templates-and-languages' => 'Share a layout across pages and switch languages even when a translated article has a completely different URL.',
    'database' => 'For one book I want to know who last edited it. For the whole catalogue I need a count by publisher. When do I use a model and when do I reach for the Query Builder?',
    'validation' => 'A company name is only required for business orders. Express that rule and show the error next to the right field.',
    'security' => 'The password checks out, but sign-in is still in progress. Verify the code from the phone and keep a separate count of attempts.',
    'files' => 'For a cover I care about thumbnail dimensions. For a manuscript I care about download access. For a large file I want to know where to resume after a disconnect.',
    'api' => 'The application fetches books from a supplier and serves its own catalogue over an API. Configure the HTTP client and describe your endpoints for OpenAPI.',
    'cache-and-sessions' => 'Readers can share a cached list of articles. Only the editor who saved an article should see the confirmation, and only once.',
    'queues' => 'Choose what to put in a message and see what happens if a worker stops just before acknowledging a job.',
    'console' => 'Run the same import by hand and from cron, then move the command and its services into a Composer package.',
    'diagnostics' => 'Find the query slowing down a list and trace an exception when all the visitor saw was an error page.',
    'deployment' => 'Plan a schema change on a live site, check a shared hosting environment and decide when to generate a sitemap in advance.',
];
