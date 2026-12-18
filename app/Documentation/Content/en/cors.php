<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CORS and OPTIONS',
    'intro' => 'A browser calling an API on another origin may send OPTIONS first. That’s the response I look at first.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Http/Middleware/CorsMiddleware.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'povoleny-puvod' => [
            'title' => 'Allowed origin',
            'blocks' => [
                '<p>Here the client runs at <code>https://katalog.example.org</code>. Under <code>http</code> in the manifest add <code>Cors</code>. An origin includes the scheme, host and optional port.</p>',
                [
                    'file' => 'app/Config/Cors.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/cors/Cors.yaml.txt'),
                ],
            ],
        ],
        'kontrola-v-prohlizeci' => [
            'title' => 'Checking in a browser',
            'blocks' => [
                '<p>Compare <code>Origin</code> in the Network panel with the allowed origin. Look for <code>Access-Control-Allow-Origin</code> in the preflight response. A disallowed origin may receive <code>403</code>.</p>',
            ],
        ],
        'hranice-kontroly' => [
            'title' => 'What CORS covers',
            'blocks' => [
                '<p>CORS determines whether a browser script can read a response. <a href="' . e($urls->path('documentation.api-access')) . '">Authentication and endpoint permissions</a> control who can access the data.</p>',
            ],
        ],
        'proc-vidim-v-siti-dve-volani' => [
            'title' => 'Why two requests appear',
            'blocks' => [
                '<p>Before sending <code>Authorization</code> across origins, the browser may ask permission. I simulate this first request without a real token.</p>',
                [
                    'file' => 'Local preflight request',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/cors/proc-vidim-v-siti-dve-volani.txt'),
                ],
                '<p>For an allowed origin I expect <code>204</code> and the permitted method and header. A disallowed origin can receive <code>403</code>. Even if the server responds, the browser can withhold the response from scripts.</p>',
            ],
        ],
        'co-zmeni-prihlaseni-pres-cookie' => [
            'title' => 'Cookie authentication',
            'blocks' => [
                '<p>Credentialed requests need an explicit origin. Combining <code>allow_credentials</code> with <code>*</code> isn’t supported. For cookies, check <a href="' . e($urls->path('documentation.sessions')) . '">session settings</a> too.</p>',
            ],
        ],
    ],
];
