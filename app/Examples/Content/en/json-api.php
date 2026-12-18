<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Does a space count as a title?',
    'intro' => 'An editor selects the whole title, hits the space bar and opens the preview. The request still has a title key, but there’s nothing to display.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Blank title" hidden><button type="button" aria-controls="variant-json-api-0" aria-pressed="true">Text with spaces</button><button type="button" aria-controls="variant-json-api-1" aria-pressed="false">Spaces only</button><button type="button" aria-controls="variant-json-api-2" aria-pressed="false">Array instead of text</button></div><div id="variant-json-api-0">',
        [
            'file' => 'POST /api/articles/preview',
            'id' => 'variant-json-api-0-code',
            'code' => $examples->load('examples/json-api/example-4.txt'),
        ],
        '<p class="case-result"><code>200 OK</code>. The response contains “Day trip”. Previewing doesn’t save the article.</p></div><div id="variant-json-api-1">',
        [
            'file' => 'POST /api/articles/preview',
            'id' => 'variant-json-api-1-code',
            'code' => $examples->load('examples/json-api/example-2.txt'),
        ],
        '<p class="case-result"><code>422</code>. Trimming leaves an empty string. The editor sees “Title required”.</p></div><div id="variant-json-api-2">',
        [
            'file' => 'POST /api/articles/preview',
            'id' => 'variant-json-api-2-code',
            'code' => $examples->load('examples/json-api/example-5.txt'),
        ],
        '<p class="case-result"><code>422</code>. I check the type before calling <code>trim()</code>, which expects a string.</p></div></div>',
    ],
    'topic' => 'documentation.json-api',
    'links' => [
        [
            $urls->path('documentation.json-api'),
            'JSON API documentation',
        ],
    ],
    'sections' => [
        'nahled-titulku' => [
            'title' => 'Previewing a title',
            'blocks' => [
                '<p>Provider <code>PreviewEndpoints</code> registers a public endpoint for <code>POST /articles/preview</code>. The API module prepends its configured prefix.</p>',
                [
                    'file' => 'app/Api/PreviewEndpoints.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/json-api/PreviewEndpoints.php-2.txt'),
                ],
                '<p>Add to <code>http</code> in <code>Config.yaml</code> the entry <code>Api</code>. With prefix <code>/api</code> and this provider the URL is <code>/api/articles/preview</code>.</p>',
                [
                    'file' => 'app/Config/Api.yaml',
                    'id' => 'sample0-3',
                    'code' => $examples->load('documentation/json-api/Api.yaml.txt'),
                ],
            ],
        ],
        'co-z-titulku-zustane' => [
            'title' => 'What remains of the title?',
            'blocks' => [
                '<p>Preview uses the same normalization as saving. Check the type first and trim whitespace. A missing <code>title</code> or empty result returns <code>422</code>.</p>',
                [
                    'file' => 'app/Controllers/PreviewController.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/json-api/PreviewController.php-2.txt'),
                ],
            ],
        ],
        'dva-pozadavky' => [
            'title' => 'Two requests',
            'blocks' => [
                '<p>The first returns <code>200</code> and “Day trip” without surrounding spaces. The second sends an empty object <code>{}</code> and gets <code>422</code> with “Title required”.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/json-api/registrace-endpointu-2.txt'),
                ],
            ],
        ],
    ],
];
