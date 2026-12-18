<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Middleware',
    'intro' => 'A preview and a published article can use the same action. Only the preview needs caching disabled.',
    'links' => [
        [
            $urls->path('examples.middleware'),
            'Example · Uncached preview',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/http-flow.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'zpracovani-pozadavku' => [
            'title' => 'Processing a request',
            'blocks' => [
                '<p><code>process()</code> delegates to the next handler and adds <code>Cache-Control: no-store</code> to the response on its way back.</p>',
                [
                    'file' => 'CachePolicy.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/middleware/CachePolicy.php.txt'),
                ],
            ],
        ],
        'rozsah-platnosti' => [
            'title' => 'Where middleware applies',
            'blocks' => [
                '<p>Global middleware runs before routing. To disable caching only for account pages, attach <code>CachePolicy</code> to the <code>account</code> route.</p>',
                [
                    'file' => 'Excerpt from Routing.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/middleware/rozsah-platnosti.txt'),
                ],
                '<p>Middleware can return its own response. Without <code>$handler-&gt;handle()</code> the request goes no further.</p>',
            ],
        ],
        'proc-prirazuji-navratovou-hodnotu' => [
            'title' => 'Why I keep the return value',
            'blocks' => [
                '<p><code>withHeader()</code> returns a new response. Returning the original loses the header. Check the final <code>Cache-Control</code> value in the network panel.</p>',
            ],
        ],
        'kdyz-se-controller-nespusti' => [
            'title' => 'When the controller never runs',
            'blocks' => [
                '<p>Check where middleware passes control on. A <a href="' . e($urls->path('documentation.csrf')) . '">CSRF check</a> may already have returned a response before any field was validated.</p>',
            ],
        ],
        'proc-pred-routovanim-nevidim-jmeno-akce' => [
            'title' => 'Why the action name is missing before routing',
            'blocks' => [
                '<p>I measure total time in global middleware. To inspect the action I use route middleware, because <code>RouteMatch</code> doesn’t exist before matching.</p>',
                [
                    'file' => 'Inside process() on a route',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/middleware/proc-pred-routovanim-nevidim-jmeno-akce.txt'),
                ],
                '<p>The action reads <code>page.route</code> via <code>getAttribute()</code>. The outer middleware still holds the original request. Pass results back through the response or a request-scoped service.</p>',
            ],
        ],
        'kdo-jeste-dostane-odpoved' => [
            'title' => 'Who sees the response?',
            'blocks' => [
                '<p>Suppose a global timer wraps a login check and a controller. If the check redirects, the controller never runs but the timer still measures the failed attempt.</p>',
            ],
        ],
    ],
];
