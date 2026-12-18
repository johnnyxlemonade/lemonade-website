<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'HTTP requests',
    'intro' => 'In /clanky/42?nahled=1 the route supplies the article ID and the query string supplies the preview flag.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/routing.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'vstup-do-akce' => [
            'title' => 'Action arguments',
            'blocks' => [
                '<p>An action can accept a PSR-7 request. The URL flag arrives as a string. Here only <code>1</code> enables it.</p>',
                [
                    'file' => 'In the controller',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/request/vstup-do-akce.txt'),
                ],
            ],
        ],
        'vysledek-routovani' => [
            'title' => 'Route matching',
            'blocks' => [
                '<p>Route middleware can access the selected action and parameters. The attribute doesn’t exist before routing.</p>',
                [
                    'file' => 'Route middleware',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/request/vysledek-routovani.txt'),
                ],
            ],
        ],
        'data-formulare' => [
            'title' => 'Form data',
            'blocks' => [
                '<p>Read form fields with <code>getParsedBody()</code>. It can also return <code>null</code> or an object. Check the type before passing data to a <a href="' . e($urls->path('documentation.forms')) . '">validator</a> expecting an array. Authorize changes separately.</p>',
            ],
        ],
        'dve-hodnoty-pod-stejnym-jmenem' => [
            'title' => 'Two inputs with the same name',
            'blocks' => [
                '<p>On <code>/knihy?sort=title</code> I submit a form where <code>sort</code> is <code>year</code>. Before debugging the sort order I check which source supplied the value.</p>',
                [
                    'file' => 'Lemonade\\Framework\\Core\\Http\\RequestData service',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/request/dve-hodnoty-pod-stejnym-jmenem.txt'),
                ],
                '<p><code>input()</code> checks the array from <code>getParsedBody()</code>, then query parameters, then JSON. The first matching key wins even if its value is <code>null</code>. For a URL-only sort order I use <code>query()</code>.</p>',
            ],
        ],
        'cislo-stranky-a-prepinace' => [
            'title' => 'Page numbers and flags',
            'blocks' => [
                '<p>A missing page number can default to one. I wouldn’t silently substitute a different order number.</p>',
                [
                    'file' => 'Catalog list',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/request/cislo-stranky-a-prepinace.txt'),
                ],
                '<p>The flag parser also knows <code>yes</code>, <code>no</code>, <code>on</code> and <code>off</code>. Conversion suits list options. For specific error messages pass raw values to the <a href="' . e($urls->path('documentation.validation-rules')) . '">validator</a>.</p>',
            ],
        ],
        'co-prislo-a-co-mam-poslat-zpatky' => [
            'title' => 'Request and response formats',
            'blocks' => [
                '<p><code>isJsonRequest()</code> checks <code>Content-Type</code>. <code>acceptsJson()</code> checks whether the client accepts JSON. <code>expectsJson()</code> also considers AJAX, so a script can post form data and receive JSON.</p><p>Read individual inputs with <code>jsonInput()</code>, <code>header()</code>, <code>cookie()</code> or <code>file()</code>. For whole collections use <code>jsonPayload()</code>, <code>headers()</code>, <code>cookies()</code> and <code>files()</code>.</p>',
            ],
        ],
    ],
];
