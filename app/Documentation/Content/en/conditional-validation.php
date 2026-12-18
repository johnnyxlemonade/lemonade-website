<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Conditional validation',
    'intro' => 'Personal and business accounts can share a form. The distinction between optional and unused matters when someone changes account type after filling it in.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'kdy-je-hodnota-povinna' => [
            'title' => 'When a value is required',
            'blocks' => [
                '<p>Require the company name for <code>company</code>. Validate the account type separately to reject unknown values.</p>',
                [
                    'file' => 'Account type',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/conditional-validation/kdy-je-hodnota-povinna-2.txt'),
                ],
            ],
        ],
        'kdy-pole-vynechat' => [
            'title' => 'When to skip a field',
            'blocks' => [
                '<p><code>requiredIf()</code> controls whether a value is required. Use <code>skipUnless()</code> to run further checks only for a company. Hiding an input doesn’t prevent submission.</p>',
            ],
        ],
        'telefon-nebo-e-mail' => [
            'title' => 'Phone or email',
            'blocks' => [
                '<p>I only need one way to reach a reader. <code>requiredWithout()</code> requires a value when all listed fields are empty. <code>requiredWith()</code> applies when at least one is filled.</p>',
                [
                    'file' => 'Contact',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/conditional-validation/telefon-nebo-e-mail.txt'),
                ],
            ],
        ],
        'co-vyzkouset' => [
            'title' => 'What to test',
            'blocks' => [
                '<p>Try a company with no name, an individual with no company name and an unknown type. Expect an error on <code>name</code>, a pass and an error on <code>type</code> respectively.</p>',
            ],
        ],
        'skryte-pole-muze-porad-obsahovat-text' => [
            'title' => 'A hidden field can still contain text',
            'blocks' => [
                '<p>A user enters a company name and switches to a personal account. The browser hides the field but may still send it. Decide separately what to check and what to save.</p>',
                [
                    'file' => 'From validation to storage',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/conditional-validation/skryte-pole-muze-porad-obsahovat-text-2.txt'),
                ],
                '<p><code>skipUnless()</code> skips further checks if the condition fails. <code>skipIf()</code> skips them on a match. Both leave the value in the result. Required checks run first, so this won’t cancel a separate <code>required()</code>.</p>',
            ],
        ],
    ],
];
