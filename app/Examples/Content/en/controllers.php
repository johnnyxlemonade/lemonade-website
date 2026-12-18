<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'The route still matches, but the article is gone',
    'intro' => 'A year-old link can match a route and still get a 404 from the controller. When debugging, I want to know how far the request got.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Missing article" hidden><button type="button" aria-controls="variant-controllery-0" aria-pressed="true">Article 42</button><button type="button" aria-controls="variant-controllery-1" aria-pressed="false">Article 99</button></div><div id="variant-controllery-0">',
        [
            'file' => 'ArticleController.php',
            'id' => 'variant-controllery-0-code',
            'code' => $examples->load('examples/controllers/ArticleController.php.txt'),
        ],
        '<p class="case-result"><code>200 OK</code>. The sample service knows “New timetable”.</p></div><div id="variant-controllery-1">',
        [
            'file' => 'ArticleController.php',
            'id' => 'variant-controllery-1-code',
            'code' => $examples->load('examples/controllers/ArticleController.php-4.txt'),
        ],
        '<p class="case-result"><code>404 Not Found</code>. The route matches, but there’s no article 99. The controller returned the error.</p></div></div>',
    ],
    'topic' => 'documentation.controllers',
    'links' => [
        [
            $urls->path('documentation.controllers'),
            'Controllers and responses in the documentation',
        ],
    ],
    'sections' => [
        'kde-vznikla-odpoved-404' => [
            'title' => 'Where did the 404 come from?',
            'blocks' => [
                '<p>If I see my own “Not found” message in JSON, execution reached <code>show()</code>. The container injects <code>Articles</code> and <code>Responses</code> into the constructor. The result of <code>find()</code> determines the response.</p>',
                [
                    'file' => 'app/Controllers/ArticleController.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/controllers/ArticleController.php-5.txt'),
                ],
            ],
        ],
        'data-bez-databaze' => [
            'title' => 'Data without a database',
            'blocks' => [
                '<p>One PHP record is enough. <code>find(42)</code> returns the title and ID as an array. Any other ID returns <code>null</code>.</p>',
                [
                    'file' => 'app/Services/Articles.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/controllers/Articles.php-2.txt'),
                ],
            ],
        ],
        'overeni-pres-http' => [
            'title' => 'Checking over HTTP',
            'blocks' => [
                '<p>Both commands use the same <a href="' . e($urls->path('examples.routing')) . '">article route</a>. At <code>/clanky/42</code> you get <code>200 OK</code> and “New timetable”. At <code>/clanky/99</code> you get <code>404 Not Found</code>.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/controllers/overeni-pres-http.txt'),
                ],
            ],
        ],
    ],
];
