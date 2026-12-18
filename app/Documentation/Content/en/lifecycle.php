<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Application lifecycle',
    'intro' => 'When debugging I first check how far the request got. Service registration can fail before the router even selects a controller.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/http-flow.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'co-je-spolecne' => [
            'title' => 'Shared startup',
            'blocks' => [
                '<p>The entry file sets the root. The kernel builds the application context and loads configuration and services for HTTP or CLI. An import can use the same database settings without a browser.</p>',
            ],
        ],
        'bezny-pozadavek' => [
            'title' => 'A typical request',
            'blocks' => [
                '<p>Routes load once services are ready. Global middleware runs before route selection. Route middleware runs after matching. The response travels back through the middleware and the scope closes even on exceptions.</p>',
                [
                    'file' => 'Calling from a test or another application',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/lifecycle/bezny-pozadavek.txt'),
                ],
            ],
        ],
        'co-overi-health-check' => [
            'title' => 'What a health check proves',
            'blocks' => [
                '<p>After a deployment, I start with <code>/api/framework/health</code>. The request goes through the middleware and router to the controller. The response also tells me which version of the framework the application is running.</p><p>Then I open the catalogue and look up a book I know is there. The health check alone can’t tell me whether the application can connect to the database and find that record. <a href="' . e($urls->path('architecture')) . '#kontexty">Compare web, console and queue</a>.</p>',
            ],
        ],
        'kdy-se-odpoved-odesle' => [
            'title' => 'Sending the response',
            'blocks' => [
                '<p>The web entry point usually ends with <code>handle()</code>. In tests I want to inspect the status in PHP. Both paths build the same response.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Testing with a PSR-7 request</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">In the entry file</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Testing with a PSR-7 request',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/lifecycle/kdy-se-odpoved-odesle.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'In the entry file',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/lifecycle/kdy-se-odpoved-odesle-2.txt'),
                ],
                '</div></div><p><code>run()</code> returns the response. <code>handle()</code> sends it and returns nothing. Calling both on the same form submission would process it twice.</p>',
            ],
        ],
        'test-jazyka' => [
            'title' => 'Can one request affect the next?',
            'blocks' => [
                '<p>Two tests run in isolation can pass even if a service holds on to the first request’s language. I send a mix of Czech and English URLs through the same kernel. Save this example as <code>tests/request-language.php</code> and run <code>php tests/request-language.php</code>.</p>',
                [
                    'file' => 'tests/request-language.php',
                    'id' => 'practice-test-jazyka-1',
                    'code' => $examples->load('documentation/lifecycle/request-language.php.txt'),
                ],
                '<p>I build the kernel once. The first and last paths are identical on purpose. In between, I expect two Czech pages. If a shared service holds on to the previous language, the order of the requests starts to matter.</p>',
                [
                    'file' => 'Terminal output',
                    'id' => 'practice-test-jazyka-3',
                    'code' => $examples->load('documentation/lifecycle/test-jazyka.txt'),
                ],
                '<p>Adjust both values of <code>$heading</code> to match the headings in your template. For an <a href="' . e($urls->path('documentation.errors')) . '#jazyk-404">error page</a>, I check the translated text as well. A correct <code>Content-Language</code> header and <code>lang</code> attribute don’t guarantee that the reader sees the right message.</p>',
            ],
        ],
        'co-zustane-po-chybe' => [
            'title' => 'Cleanup after errors',
            'blocks' => [
                '<p>Configuration loads before the request scope opens. The PSR-7 request is bound there. The scope closes even after a missing route or exception. If data survives, check what held onto it outside <a href="' . e($urls->path('documentation.service-lifetimes')) . '">that scope</a>.</p>',
            ],
        ],
    ],
];
