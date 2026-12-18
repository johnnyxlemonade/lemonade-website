<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'API access',
    'intro' => 'Permission to call an operation and trust in the caller’s origin are separate decisions. That matters even for internal services with broad data access.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/api-flow.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'chranena-operace' => [
            'title' => 'Protecting an operation',
            'blocks' => [
                '<p>Set <code>ApiAccess::Protected</code> and declare required scopes in the metadata. This example assumes a controller and endpoint registry.</p>',
                [
                    'file' => 'Inside register()',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/api-access/chranena-operace-2.txt'),
                ],
            ],
        ],
        'vyber-rezimu' => [
            'title' => 'Access modes',
            'blocks' => [
                '<p>The access mode determines which checks run for the request.</p><dl class="field-types"><dt><code>public</code></dt><dd>No bearer token required.</dd><dt><code>protected</code></dt><dd>Requires an authenticated identity with the necessary scopes.</dd><dt><code>debug_only</code></dt><dd>Also depends on debug settings.</dd><dt><code>internal_only</code></dt><dd>Requires an explicitly internal identity with the necessary scopes.</dd></dl>',
            ],
        ],
        'interni-volani' => [
            'title' => 'Internal requests',
            'blocks' => [
                '<p>The built-in static token authenticator produces an external identity. Adding <code>api:admin</code> won’t make it internal. Register your own <code>ApiAuthenticatorInterface</code> implementation to decide trust after verifying credentials.</p>',
            ],
        ],
        'stejna-adresa-ruzne-pristupy' => [
            'title' => 'One URL, different permissions',
            'blocks' => [
                '<p>I also test with a valid token intended for a different endpoint. One token can only read the catalog. The other also has <code>api:admin</code>.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/api-access/stejna-adresa-ruzne-pristupy.txt'),
                ],
                '<p>The first request lacks authentication. The second identifies the client but lacks permission. Only the third should reach the action. Skipping the middle case could hide a missing <code>scopes</code> check.</p>',
            ],
        ],
    ],
];
