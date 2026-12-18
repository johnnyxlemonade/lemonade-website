<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Field errors and translations',
    'intro' => 'A missing address needs a different message from a malformed one. Attach messages to specific rules.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'text-u-pravidla' => [
            'title' => 'Rule messages',
            'blocks' => [
                '<p>An explicit message overrides the default translation. Keep shared messages in the translation catalog and override exceptions only.</p>',
                [
                    'file' => 'Required email address',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/form-errors/text-u-pravidla-2.txt'),
                ],
            ],
        ],
        'jedno-pole-nebo-cely-formular' => [
            'title' => 'One field or the whole form',
            'blocks' => [
                '<p>Use <code>error()</code> next to an individual field. The full error collection is useful for API responses.</p>',
                [
                    'file' => 'Validation result',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/form-errors/jedno-pole-nebo-cely-formular.txt'),
                ],
            ],
        ],
        'navrat-k-formulari' => [
            'title' => 'Redisplaying the form',
            'blocks' => [
                '<p>Redisplay only safe values after an error. Escape text in the template. Never repopulate the password field.</p>',
            ],
        ],
        'podle-ceho-rozlisim-duvod-chyby' => [
            'title' => 'Identifying the failed rule',
            'blocks' => [
                '<p>Messages get translated and rewritten. To distinguish an omitted value from a typo I use the rule name.</p>',
                [
                    'file' => 'Distinguishing errors without comparing text',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/form-errors/podle-ceho-rozlisim-duvod-chyby.txt'),
                ],
                '<p><code>failedRules()</code> returns failed rule names by field. The validator stops at the first failure per field. Fixing an address can reveal a length error next.</p>',
            ],
        ],
        'co-vratim-klientovi' => [
            'title' => 'What to return to the client',
            'blocks' => [
                '<p><code>toArray()</code> builds <code>valid</code>, <code>input</code>, <code>errors</code> and <code>failed_rules</code>. On failure <code>input</code> can contain the original request, including sensitive values. For login forms I return only field errors in JSON.</p>',
            ],
        ],
    ],
];
