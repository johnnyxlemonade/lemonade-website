<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Controllers and responses',
    'intro' => 'When I read an action I look for what the route passes in and what the client gets back. Ongoing dependencies belong in the constructor.',
    'links' => [
        [
            $urls->path('examples.controllers'),
            'Example · Missing article',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/controllers.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'vykresleni-stranky' => [
            'title' => 'Rendering a page',
            'blocks' => [
                '<p>The container injects <code>ViewRendererInterface</code> at construction. The value <code>$id</code> arrives when <code>detail()</code> runs via the <a href="' . e($urls->path('documentation.routing')) . '">article route</a>. Template <code>articles.detail</code> receives it under the same name.</p>',
                [
                    'file' => 'app/Controllers/ArticleController.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/controllers/ArticleController.php.txt'),
                ],
            ],
        ],
        'volba-formatu' => [
            'title' => 'Choosing a format',
            'blocks' => [
                '<p><code>render()</code> returns a rendered HTML page. For JSON, redirects and downloads use <code>Responses</code>.</p><p>Both actions return a PSR-7 <code>ResponseInterface</code>. In the <a href="' . e($urls->path('home')) . '#priklad">article API</a> the same action returns an article or a <code>404</code> error depending on the lookup.</p>',
            ],
        ],
        'po-ulozeni-formulare' => [
            'title' => 'After a form submission',
            'blocks' => [
                '<p>After saving, I redirect to a separate URL. Status <code>303</code> instructs the client to use GET. Refreshing the detail page won’t resubmit the form.</p>',
                [
                    'file' => 'After saving an article',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/controllers/po-ulozeni-formulare.txt'),
                ],
            ],
        ],
        'pripad-bez-nalezeneho-zaznamu' => [
            'title' => 'Missing records',
            'blocks' => [
                '<p>An API might return JSON with status <code>404</code>. An ordinary page can return HTML. See <a href="' . e($urls->path('documentation.errors')) . '">Errors and exceptions</a> for unhandled failures.</p>',
            ],
        ],
        'proc-zalezi-na-jmenu-argumentu' => [
            'title' => 'Why argument names matter',
            'blocks' => [
                '<p>On <code>/clanky/{id}</code> the resolver looks up the parameter by name. Renaming the argument to <code>$articleId</code> means updating the placeholder and links too.</p>',
                [
                    'file' => 'Request and ID in one action',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/controllers/proc-zalezi-na-jmenu-argumentu.txt'),
                ],
                '<p>At <code>/clanky/42?bookmarks=1</code> the action receives <code>42</code> and returns <code>bookmarks</code> with the value <code>true</code>. Only a public method explicitly assigned with <code>ControllerAction::for()</code> can be an entry point.</p>',
            ],
        ],
        'ktere-sluzby-patri-do-konstruktoru' => [
            'title' => 'Constructor dependencies',
            'blocks' => [
                '<p>A simple article page needs a reader and renderer. I keep reusable logic in services that work without an HTTP request. <a href="' . e($urls->path('documentation.dependency-injection')) . '">How the container builds classes</a>.</p>',
            ],
        ],
    ],
];
