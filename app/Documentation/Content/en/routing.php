<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Routing and URLs',
    'intro' => 'When an article URL changes, I want to edit the route once and keep its name in every template.',
    'links' => [
        [
            $urls->path('examples.routing'),
            'Example · Changing a URL',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/routing.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'pojmenovana-routa' => [
            'title' => 'Named routes',
            'blocks' => [
                '<p>For <code>GET /clanky/42</code> the router selects <code>article.show</code>. It passes the segment at <code>{id}</code> to <code>ArticleController::detail()</code> as <code>$id</code>.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/routing/Routing.php.txt'),
                ],
            ],
        ],
        'odkazy-v-sablone' => [
            'title' => 'Links in templates',
            'blocks' => [
                '<p>A template needs only the route name and article ID. Changing the path to <code>/magazin/{id}</code> won’t require a template edit.</p>',
                [
                    'file' => 'PHP template',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/routing/odkazy-v-sablone-2.txt'),
                ],
                '<p>Outside a template use <code>UrlGenerator</code>. Calling <code>$urls-&gt;route(\'article.show\', [\'id\' =&gt; 42, \'page\' =&gt; 2])</code> returns <code>/clanky/42?page=2</code> for the original route. The pattern has no slot for <code>page</code>, so it becomes a query parameter.</p>',
            ],
        ],
        'prepinac-jazyka' => [
            'title' => 'Linking to the same page in another language',
            'blocks' => [
                '<p>A Czech catalogue might live at <code>/knihy</code> and its English translation at <code>/en/books</code>. Adding <code>/en</code> to the Czech URL would take the reader to <code>/en/knihy</code>, a different address altogether.</p>',
                '<p>I give both routes the name <code>catalog.index</code> with a language prefix. That way I can change either URL without touching the language switcher.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'practice-prepinac-jazyka-2',
                    'code' => $examples->load('documentation/routing/Routing.php-2.txt'),
                ],
                '<p>There are two dots in <code>cs.catalog.index</code>. I split on the first one only. The rest belongs together however many parts the name contains.</p>',
                [
                    'file' => 'From the Czech page to its English counterpart',
                    'id' => 'practice-prepinac-jazyka-4',
                    'code' => $examples->load('documentation/routing/prepinac-jazyka.txt'),
                ],
                '<p>In the controller, the named route has already matched. For <code>cs.catalog.index</code>, the <code>UrlGenerator</code> in <code>$urls</code> returns <code>/en/books</code>. For a book detail page, pass the target route parameters as well.</p>',
                '<p>I’d look the book up by ID. If the translations have different slugs, fetch the slug for the target language. When a translation is missing, I usually link to the catalogue and label the link accordingly.</p>',
            ],
        ],
        'poradi-podobnych-cest' => [
            'title' => 'Similar paths and route order',
            'blocks' => [
                '<p>The path <code>/clanky/novy</code> could also match <code>/clanky/{id}</code>. Register the fixed path first and constrain the identifier.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/routing/Routing.php-3.txt'),
                ],
                '<p>Use this in place of the first registration. Duplicate names or method and normalized path pairs fail. A trailing slash doesn’t create a new route.</p>',
            ],
        ],
        'skupina-rout' => [
            'title' => 'Route groups',
            'blocks' => [
                '<p>Move a common prefix to the group. This group produces <code>/admin/dashboard</code>.</p>',
                [
                    'file' => 'Admin route group',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/routing/skupina-rout.txt'),
                ],
            ],
        ],
        'ciselne-id-a-pevna-cesta' => [
            'title' => 'Numeric IDs and fixed paths',
            'blocks' => [
                '<p>I expect a numeric ID on the detail page. Constraining the match keeps that pattern distinct from the new article path.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">Numeric ID</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Allowed sections</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'Numeric ID',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/routing/ciselne-id-a-pevna-cesta.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Allowed sections',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/routing/ciselne-id-a-pevna-cesta-2.txt'),
                ],
                '</div></div><p>The first pattern accepts <code>/clanky/42</code> and skips <code>/clanky/novy</code>. Whether article 42 exists and is visible is decided <a href="' . e($urls->path('examples.controllers')) . '">when loading it</a>.</p>',
            ],
        ],
        'parametry-navic' => [
            'title' => 'Extra parameters',
            'blocks' => [
                '<p>The ID fills a slot in the path. The preview flag goes in the query string.</p>',
                [
                    'file' => 'Link from a controller',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/routing/parametry-navic.txt'),
                ],
                '<p>The route name survives the <a href="' . e($urls->path('examples.routing')) . '">move to the magazine section</a>. Alongside <code>getNamed()</code> you can use <code>postNamed()</code>, <code>patchNamed()</code> and <code>deleteNamed()</code> for other HTTP methods.</p>',
            ],
        ],
        'routy-z-balicku' => [
            'title' => 'Package routes',
            'blocks' => [
                '<p>If a package owns the import, it should supply its route too. I register its routing class in the provider and tag it with <code>RouteRegistrarInterface::class</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-6-1-file-0" aria-pressed="true">Provider registration</button><button type="button" aria-controls="files-6-1-file-1" aria-pressed="false">ImportRoutes.php</button></div><div id="files-6-1-file-0">',
                [
                    'file' => 'Provider registration',
                    'id' => 'files-6-1-code-0',
                    'code' => $examples->load('documentation/routing/routy-z-balicku.txt'),
                ],
                '</div><div id="files-6-1-file-1">',
                [
                    'file' => 'ImportRoutes.php',
                    'id' => 'files-6-1-code-1',
                    'code' => $examples->load('documentation/routing/ImportRoutes.php.txt'),
                ],
                '</div></div><p>After application routes, registrars run in ascending priority order, then by ID for ties. Priority 10 runs before 20. The router rejects additions once registration closes.</p>',
            ],
        ],
    ],
];
