<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'One action, two responses',
    'intro' => 'An editor keeps refreshing the preview while revising a story. A cached copy could make the last change look as though it never saved.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Uncached preview" hidden><button type="button" aria-controls="variant-middleware-0" aria-pressed="true">Preview</button><button type="button" aria-controls="variant-middleware-1" aria-pressed="false">Published article</button></div><div id="variant-middleware-0">',
        [
            'file' => 'PreviewHeaders.php',
            'id' => 'variant-middleware-0-code',
            'code' => $examples->load('examples/middleware/PreviewHeaders.php.txt'),
        ],
        '<p class="case-result">On <code>/nahled/42</code> I add <code>Cache-Control: no-store</code> to the completed response.</p></div><div id="variant-middleware-1">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-middleware-1-code',
            'code' => $examples->load('examples/middleware/Routing.php.txt'),
        ],
        '<p class="case-result">This middleware doesn’t run for <code>/clanky/42</code>. Other caching rules still apply.</p></div></div>',
    ],
    'topic' => 'documentation.middleware',
    'links' => [
        [
            $urls->path('documentation.middleware'),
            'Middleware documentation',
        ],
    ],
    'sections' => [
        'kdy-pridam-hlavicku' => [
            'title' => 'When I add the header',
            'blocks' => [
                '<p>I keep the preview decision on the route so the action doesn’t have to inspect the URL. <code>$handler-&gt;handle()</code> returns the application response. <code>withHeader()</code> makes a copy with <code>Cache-Control: no-store</code>. Return that copy from the middleware.</p>',
                [
                    'file' => 'app/Http/PreviewHeaders.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/middleware/PreviewHeaders.php-2.txt'),
                ],
            ],
        ],
        'pouze-pro-nahled' => [
            'title' => 'Preview only',
            'blocks' => [
                '<p>Attach <code>PreviewHeaders</code> only to <code>article.preview</code>. A regular visit to <code>/clanky/{id}</code> skips this middleware.</p>',
                [
                    'file' => 'Excerpt from app/Config/Routing.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/middleware/pouze-pro-nahled.txt'),
                ],
            ],
        ],
        'kontrola-hlavicky' => [
            'title' => 'Checking the header',
            'blocks' => [
                '<p>Both URLs use the <a href="' . e($urls->path('examples.controllers')) . '">article controller</a>. The <code>-i</code> option shows headers alongside the body. The response from <code>/nahled/42</code> also has <code>Cache-Control: no-store</code>.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/middleware/kontrola-hlavicky.txt'),
                ],
                '<p>Middleware can reject a request by returning its own response without calling <code>handle()</code>.</p>',
            ],
        ],
    ],
];
