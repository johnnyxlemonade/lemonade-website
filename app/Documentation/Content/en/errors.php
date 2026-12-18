<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Errors and exceptions',
    'intro' => 'A 404 can mean a missing route or a lookup with no result. The status alone doesn’t tell me whether the controller ran.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Http/Middleware/ErrorHandlingMiddleware.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'kde-skoncil-pozadavek' => [
            'title' => 'Where the request stopped',
            'blocks' => [
                '<p>Compare the method and path with the route definition. If the action ran, check the query. An explicit <code>404</code> response is ordinary control flow. Middleware handles exceptions by type.</p>',
                [
                    'file' => 'Missing book in a regular action',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/errors/kde-skoncil-pozadavek-2.txt'),
                ],
            ],
        ],
        'jazyk-404' => [
            'title' => 'Choosing the language for a 404 response',
            'blocks' => [
                '<p>Follow an old link to a book in the English catalogue. I’d expect the message about the missing book to be in English too. How do you pick a language when the router couldn’t match the URL?</p>',
                '<p>If the default language is Czech and English pages live under <code>/en/</code>, look at the first path segment. I read it from the request I’m handling. When you call the kernel from the command line, that URL may never appear in <code>$_SERVER</code>.</p>',
                '<p><code>ErrorHandlingMiddleware</code> passes both the request and the exception to <code>resolve()</code>. The example assumes an <code>errors.404</code> view that uses <code>$locale</code> to select its translations.</p>',
                [
                    'file' => 'app/Http/NotFoundResolver.php',
                    'id' => 'practice-jazyk-404-3',
                    'code' => $examples->load('documentation/errors/NotFoundResolver.php.txt'),
                ],
                '<p>I include two more URLs in the test. A three-character prefix check would misclassify <code>/enough</code>. Searching the entire URL would pick up the query parameter in <code>/missing?next=/en/</code>. Both responses should be in Czech.</p>',
                '<p>If a controller returns a 404 response directly, there’s no exception for this code to handle. For a deleted book I can throw <code>NotFoundHttpException::create()</code> in the action to show the same page as a route miss.</p>',
                '<p><a href="' . e($urls->path('documentation.dependency-injection')) . '#resolver-pro-middleware">Passing a custom resolver to the middleware</a> and <a href="' . e($urls->path('documentation.lifecycle')) . '#test-jazyka">testing both languages</a>.</p>',
            ],
        ],
        'kdyz-chyba-vznikne-v-api' => [
            'title' => 'API errors',
            'blocks' => [
                '<p>A registered endpoint can return <code>application/problem+json</code> for an unexpected exception. Look in the log for details. Sending <code>Accept: application/json</code> alone won’t turn a regular HTML route into an API endpoint.</p>',
            ],
        ],
        'stejna-sluzba-v-konzoli' => [
            'title' => 'The same service in CLI',
            'blocks' => [
                '<p>The console writes an unhandled exception to <code>stderr</code> and exits with <code>1</code>. For database jobs the outcome also depends on lease ownership. <a href="' . e($urls->path('features.error-handling')) . '#boundary">Try four scenarios</a>.</p>',
            ],
        ],
        'proc-v-chybovem-logu-nic-neni' => [
            'title' => 'An empty error log',
            'blocks' => [
                '<p>Even thousands of visits to a deleted book may leave no trace in the <code>error-</code> log. <code>ErrorHandlingMiddleware</code> skips both <code>RouteNotFoundException</code> and <code>NotFoundHttpException</code>.</p><p>For broken links I start with the server access log. For an unhandled exception I look for its class, file and line in the <a href="' . e($urls->path('documentation.diagnostics')) . '">application error log</a>.</p>',
            ],
        ],
    ],
];
