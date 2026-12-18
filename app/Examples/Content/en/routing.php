<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Moving articles to the magazine section',
    'intro' => 'I link to articles from menus, search results and other articles. When I rename the section I want every link to follow.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Changing a URL" hidden><button type="button" aria-controls="variant-routing-0" aria-pressed="true">Original URL</button><button type="button" aria-controls="variant-routing-1" aria-pressed="false">After renaming</button></div><div id="variant-routing-0">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-routing-0-code',
            'code' => $examples->load('examples/middleware/Routing.php.txt'),
        ],
        '<p class="case-result">The template calls <code>$this-&gt;url("article.show", ["id" =&gt; 42])</code> and gets <code>/clanky/42</code>.</p></div><div id="variant-routing-1">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-routing-1-code',
            'code' => $examples->load('examples/routing/Routing.php.txt'),
        ],
        '<p class="case-result">The same template now links to <code>/magazin/42</code>. Links in emails I’ve already sent still need a redirect from the old URL.</p></div></div>',
    ],
    'topic' => 'documentation.routing',
    'links' => [
        [
            $urls->path('documentation.routing'),
            'Routing and URLs in the documentation',
        ],
    ],
    'sections' => [
        'jmeno-nechavam-cestu-menim' => [
            'title' => 'Keep the name, change the path',
            'blocks' => [
                '<p>For article 42, <code>/clanky/42</code> matches <code>/clanky/{id}</code>. A <code>GET</code> request calls <code>ArticleController::show()</code> with <code>42</code>. Links use the route name <code>article.show</code>.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/routing/Routing.php-2.txt'),
                ],
            ],
        ],
        'co-se-starymi-odkazy' => [
            'title' => 'Existing links',
            'blocks' => [
                '<p>Links built with <code>url()</code> follow the renamed route. An email already sent can’t change, so I redirect its old URL and check the article ID survives.</p>',
            ],
        ],
        'povolene-hodnoty' => [
            'title' => 'Allowed values',
            'blocks' => [
                '<p>For <code>{category}</code> the router accepts only <code>novinky</code> and <code>navody</code>. With <code>constrainParameter()</code>, a URL like <code>/rubrika/archiv</code> won’t match.</p>',
                [
                    'file' => 'Registering a section',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/routing/povolene-hodnoty.txt'),
                ],
            ],
        ],
        'odkaz-ze-sablony' => [
            'title' => 'Linking from a template',
            'blocks' => [
                '<p>For <code>id</code> set to <code>42</code>, <code>url()</code> returns <code>/clanky/42</code>. Edit the pattern in <code>Routing.php</code> to change article URLs.</p>',
                [
                    'file' => 'app/Views/articles/list.php',
                    'id' => 'sample3-1',
                    'code' => $examples->load('examples/routing/list.php-2.txt'),
                ],
            ],
        ],
    ],
];
