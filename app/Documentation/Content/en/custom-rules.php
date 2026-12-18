<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Custom validation rules',
    'intro' => 'Slugger can suggest an article URL, but editors can change it. I want to catch double and trailing hyphens.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'pravidlo-pro-rucne-zadanou-adresu' => [
            'title' => 'A rule for manually entered slugs',
            'blocks' => [
                '<p>The class returns one check result without knowing field names or languages. Here it lives in <code>App\\Validation</code>.</p>',
                [
                    'file' => 'app/Validation/SlugRule.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/custom-rules/SlugRule.php.txt'),
                ],
            ],
        ],
        'propojeni-s-formularem' => [
            'title' => 'Connecting a rule to a form',
            'blocks' => [
                '<p>In <code>boot()</code> request <code>RuleRegistry</code> from the container. Reuse the registered key in other forms.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Registration in boot()</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Applying the rule</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Registration in boot()',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/custom-rules/propojeni-s-formularem.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Applying the rule',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/custom-rules/propojeni-s-formularem-3.txt'),
                ],
                '</div></div>',
            ],
        ],
        'zavislosti-a-chyby' => [
            'title' => 'Dependencies and errors',
            'blocks' => [
                '<p>Registration by class name allows constructor injection. Keep format and uniqueness checks separate so editors know whether to remove a character or choose another address.</p>',
            ],
        ],
        'co-presne-pravidlo-prijme' => [
            'title' => 'Accepted inputs',
            'blocks' => [
                '<p>I might overlook two hyphens in a title. In a slug I check for them regardless of who created it. I can test the class without a controller.</p>',
                [
                    'file' => 'Sample inputs for SlugRule',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/custom-rules/co-presne-pravidlo-prijme.txt'),
                ],
                '<p>A unit test calls the rule directly. A form skips ordinary format checks on empty optional values. For a mandatory URL add <code>required()</code> first.</p>',
            ],
        ],
        'proc-se-pravidlo-nenaslo' => [
            'title' => 'Finding a missing rule',
            'blocks' => [
                '<p>Check <code>$registry-&gt;has("slug")</code> in the registry and inspect the registration via <code>get("slug")</code>. The container must be able to build a registered class. Leave the built-in names in <code>ValidationRuleName</code> alone.</p>',
            ],
        ],
    ],
];
