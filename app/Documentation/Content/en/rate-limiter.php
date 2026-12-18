<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Rate limiter',
    'intro' => 'I count failed password attempts separately from failed verification codes. Sharing one key would cost the user a code attempt for every mistyped password.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/RateLimit/DatabaseRateLimiter.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'tabulka-a-identita-limitu' => [
            'title' => 'Table and limit key',
            'blocks' => [
                '<p>The database implementation needs MySQL or MariaDB and a nonempty application secret. The application creates <code>framework_rate_limit</code>. This schema shows the columns the service uses.</p>',
                [
                    'file' => 'Sample MySQL schema',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/rate-limiter/tabulka-a-identita-limitu.txt'),
                ],
                '<p><code>scope</code> is diagnostic. Distinguish operations in the key used for the HMAC. Keep user data out of the scope name.</p>',
            ],
        ],
        'ktery-pokus-se-prave-pocita' => [
            'title' => 'Which attempt counts?',
            'blocks' => [
                '<p><code>status()</code> reads the state. <code>hit()</code> counts an attempt atomically and returns the new state. With a limit of three, the third failure leaves zero attempts.</p>',
                [
                    'file' => 'Check first and count failures',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/rate-limiter/ktery-pokus-se-prave-pocita-2.txt'),
                ],
            ],
        ],
        'chovani-pod-zatezi' => [
            'title' => 'Concurrent requests',
            'blocks' => [
                '<p>A separate read and write don’t reserve a slot together. Concurrent clients may see the same state. The <a href="' . e($urls->path('features.rate-limiter')) . '#window">fixed-window simulator</a> counts accepted requests. The PHP example only counts failed checks.</p>',
            ],
        ],
        'tri-pozadavky-za-patnact-sekund' => [
            'title' => 'Three requests in fifteen seconds',
            'blocks' => [
                '<p>Requests at 0, 4 and 8 seconds all pass. At second 10 there are five seconds left. That wait belongs in the <code>Retry-After</code> header.</p><p>If the user waits until second 20, the new window starts then and expires at second 35. No attempt means no new window in the database.</p><p>In the <a href="' . e($urls->path('features.rate-limiter')) . '#window">simulator</a> you can time requests yourself. The automatic sequence fills the window, sends one extra request and retries it after expiry. Both the rejection and successful retry remain visible.</p>',
            ],
        ],
        'co-znamena-vysledek-po-zapisu' => [
            'title' => 'Reading the state after a write',
            'blocks' => [
                '<p>Call <code>status()</code> before the third attempt and <code>remaining()</code> still returns one. After counting it, <code>hit()</code> returns zero and <code>allowed()</code> is <code>false</code>. That describes the next attempt. This example admits the current request based on the earlier check.</p>',
            ],
        ],
    ],
];
