<?php

declare(strict_types=1);

return [
    'intro' => 'A year filter takes very little time to add to a list of books. The developer building the importer still needs to know what to call the parameter, whether it’s required and what happens if they send text instead of a year.',
    'sections' => [
        'contract' => [
            'title' => 'One description for readers and tools',
            'blocks' => [
                '<p>I describe the parameter alongside the endpoint and document the responses a client can expect. Application and framework endpoints share a registry. Those entries supply both the OpenAPI 3.1 specification and the HTML reference.</p>',
                '<dl class="feature-list"><dt>GET /api/framework/health</dt><dd>Application health check</dd><dt>GET /api/framework/openapi.json</dt><dd>Machine-readable specification</dd><dt>GET /api/framework/docs</dt><dd>Developer documentation</dd></dl>',
                '<p>These are the paths for the built-in endpoints when enabled. The health check can be enabled independently. Documentation requires access by default, so a working health check doesn’t imply that anyone can download the full API description.</p>',
            ],
        ],
        'client' => [
            'title' => 'What I check from the client',
            'blocks' => [
                '<p>For a protected operation I specify the scopes a bearer token needs. I usually want different permissions for reading a book and changing its price, so I also try the write operation with a read-only token.</p>',
                '<p>Finally I send the invalid year and compare the Problem Details response with what I documented. A change to a PHP validation rule won’t update the parameter description by itself.</p>',
            ],
        ],
    ],
];
