<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'HTTP client',
    'intro' => 'My importer builds a request, sends it and decides whether to use the result. Application configuration chooses the transport.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'volba-implementace' => [
            'title' => 'Choosing a client',
            'blocks' => [
                '<p>Install the client and bind its <code>Psr\\Http\\Client\\ClientInterface</code> implementation in a provider. Lemonade supports Guzzle, Symfony HTTP Client and PHP-HTTP cURL. For console imports add <code>HttpClient</code> to shared or CLI configuration.</p>',
                [
                    'file' => 'HttpClient.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/http-client/HttpClient.yaml.txt'),
                ],
            ],
        ],
        'odpoved-vzdalene-sluzby' => [
            'title' => 'Reading the response',
            'blocks' => [
                '<p>Given a prepared PSR-7 request, check the expected catalog status before reading data.</p>',
                [
                    'file' => 'Inside the importer',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/http-client/odpoved-vzdalene-sluzby-2.txt'),
                ],
            ],
        ],
        'jak-import-ukoncit' => [
            'title' => 'Stopping an import',
            'blocks' => [
                '<p>A connection failure, a <code>503</code> response and malformed JSON are different errors. None should replace the existing catalog with an empty list.</p>',
            ],
        ],
        'katalog-vratil-prazdny-seznam' => [
            'title' => 'An empty catalog',
            'blocks' => [
                '<p>If the import removes missing books, an empty response matters. <code>200</code> with <code>[]</code> can be valid. A <code>200</code> with no body throws <code>JsonException</code> here.</p><p>I expect a JSON array at the root. Associative decoding can turn both <code>{}</code> and <code>[]</code> into empty PHP arrays. Use this alternative to distinguish them.</p>',
                [
                    'file' => 'Checking before writing',
                    'id' => 'sample3-2',
                    'code' => $examples->load('documentation/http-client/katalog-vratil-prazdny-seznam-2.txt'),
                ],
                '<p>Each book is now an object. Verify that every record has an identifier before writing. Your application decides whether an empty feed may remove every book.</p>',
            ],
        ],
    ],
];
