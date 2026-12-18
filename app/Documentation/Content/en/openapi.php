<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'OpenAPI and API documentation',
    'intro' => 'When I change an endpoint URL, I don’t want to edit a specification by hand. I generate OpenAPI from the endpoint registry.',
    'links' => [
        [
            $urls->path('examples.json-api'),
            'Example · Blank title',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/api-flow.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'dostupnost-dokumentace' => [
            'title' => 'Documentation access',
            'blocks' => [
                '<p>The specification is protected and HTML docs are off by default. In <code>Api.yaml</code> add this branch under <code>config</code> to give authenticated clients access to both.</p>',
                [
                    'file' => 'Excerpt from Api.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/openapi/dostupnost-dokumentace.txt'),
                ],
            ],
        ],
        'kde-hledat-novou-cestu' => [
            'title' => 'Locating a path',
            'blocks' => [
                '<p>These URLs use the default prefix. OpenAPI 3.1 puts the prefix in <code>servers.url</code>, so under <code>paths</code> look for <code>/articles/preview</code>.</p><dl class="field-types"><dt><code>/api/framework/openapi.json</code></dt><dd>Machine-readable specification.</dd><dt><code>/api/framework/docs</code></dt><dd>HTML overview when documentation is enabled.</dd><dt><code>/api/framework/health</code></dt><dd>Separate availability check.</dd></dl>',
            ],
        ],
        'chybejici-endpoint' => [
            'title' => 'Missing endpoints',
            'blocks' => [
                '<p>A regular route can return JSON without a registry entry. For a missing operation check <a href="' . e($urls->path('documentation.json-api')) . '#registrace-endpointu">provider registration</a> and its metadata.</p>',
            ],
        ],
        'kontrola-nahledu-clanku-z-terminalu' => [
            'title' => 'Checking the preview from a terminal',
            'blocks' => [
                '<p>After adding the <a href="' . e($urls->path('documentation.json-api')) . '">article preview</a>, I extract just that operation. For this protected specification I use an access token and <code>jq</code>.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/openapi/kontrola-nahledu-clanku-z-terminalu.txt'),
                ],
                '<p>Set <code>BASE_URL</code> to the application URL without <code>/api</code>. A <code>null</code> result means the operation is missing. If <code>curl</code> itself fails, check specification access and <a href="' . e($urls->path('documentation.api-access')) . '">client permissions</a>.</p>',
            ],
        ],
    ],
];
