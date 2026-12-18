<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'JSON API',
    'intro' => 'A regular route is enough to return article data. For endpoint permissions and OpenAPI I register a provider.',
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
        'odpoved-controlleru' => [
            'title' => 'Controller response',
            'blocks' => [
                '<p>Inject <code>Lemonade\\Framework\\Http\\Response\\Responses</code> into the controller. If <code>find()</code> finds the article, the client gets it in <code>data</code>. If it returns <code>null</code>, the second argument to <code>json()</code> sets status <code>404</code>.</p>',
                [
                    'file' => 'Example action',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/json-api/odpoved-controlleru.txt'),
                ],
            ],
        ],
        'stavy-a-popis-api' => [
            'title' => 'Status codes and API metadata',
            'blocks' => [
                '<p>Use <code>201</code> for creation and <code>422</code> for validation errors. The client’s <code>Accept</code> describes acceptable response formats. <code>Content-Type</code> describes the actual request or response body.</p><p>Regular routes can serve JSON. To include an endpoint in the registry, configure its provider in <code>Api.yaml</code>. See the <a href="' . e($urls->path('examples.json-api')) . '">article preview</a>.</p>',
            ],
        ],
        'registrace-endpointu' => [
            'title' => 'Registering an endpoint',
            'blocks' => [
                '<p>Under <code>http</code> in the manifest add <code>Api</code>. The tabs connect the provider, controller and request. Omit the shared <code>/api</code> prefix in the provider.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">Api.yaml</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">PreviewEndpoints.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">PreviewController.php</button><button type="button" aria-controls="files-2-1-file-3" aria-pressed="false">Terminal</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'Api.yaml',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/json-api/Api.yaml.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'PreviewEndpoints.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/json-api/PreviewEndpoints.php-2.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'PreviewController.php',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/json-api/PreviewController.php-2.txt'),
                ],
                '</div><div id="files-2-1-file-3">',
                [
                    'file' => 'Terminal',
                    'id' => 'files-2-1-code-3',
                    'code' => $examples->load('documentation/json-api/registrace-endpointu-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'jak-overit-vysledek' => [
            'title' => 'Checking the result',
            'blocks' => [
                '<p>The first response returns the trimmed title with <code>200</code>. An empty object returns <code>422</code>. If both return <code>404</code> check the prefix, provider and POST method. Registered endpoints use <a href="' . e($urls->path('documentation.errors')) . '">Problem Details</a> for unhandled exceptions.</p>',
            ],
        ],
        'proc-se-akce-vubec-nezavolala' => [
            'title' => 'Why the action never ran',
            'blocks' => [
                '<p>When an empty title reaches the action, <code>PreviewController</code> decides the error format. Adding a conflicting route under <code>/api</code> with a different controller can stop the request before the action runs.</p><p>Middleware checks the route name, method, path template and target action against <code>ApiEndpointRegistry</code>. Compare your provider with <a href="' . e($urls->path('documentation.openapi')) . '">OpenAPI</a>. Keep ordinary unregistered JSON routes outside the API prefix.</p>',
            ],
        ],
    ],
];
