<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Basic validation rules',
    'intro' => 'I don’t want to tell a reader their email format is wrong if they never entered an address. An optional website should be fine left blank.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Example · Newsletter signup',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Validation/ValidationFieldBuilder.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'povinna-a-nepovinna-pole' => [
            'title' => 'Required and optional fields',
            'blocks' => [
                '<p>The controller receives <code>FormValidation</code> through its constructor. Each <code>field()</code> starts a field. Supply the input key first and the label for error messages second.</p>',
                [
                    'file' => 'Contact details',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/validation-rules/povinna-a-nepovinna-pole-2.txt'),
                ],
                '<p><code>required()</code> rejects missing values, <code>null</code>, empty strings and whitespace alone. The string “0” passes. Required checks run first. Validation stops at the first error per field and continues with the next field.</p><p><code>url()</code> skips a blank website but checks the URL when supplied. For one email use <code>email()</code> and for several use <code>emails()</code>.</p>',
            ],
        ],
        'delka-a-format-textu' => [
            'title' => 'Text length and format',
            'blocks' => [
                '<p>A title mostly needs a length limit. A catalog code has a specific hyphen position and digit count.</p>',
                [
                    'file' => 'Book title and code',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/validation-rules/delka-a-format-textu-2.txt'),
                ],
                '<p><code>minLength()</code>, <code>maxLength()</code> and <code>exactLength()</code> measure string length. I keep codes as strings to preserve leading zeros. <code>alpha()</code> and <code>alphaNumeric()</code> work for internal labels but only recognize English letters, so I avoid them for Czech surnames.</p>',
            ],
        ],
        'cisla-a-rozsahy' => [
            'title' => 'Numbers and ranges',
            'blocks' => [
                '<p>A copy count should be a whole number, but <code>integer()</code> also allows zero and negative values. I limit this order to one through ten inclusive.</p>',
                [
                    'file' => 'Number of copies',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/validation-rules/cisla-a-rozsahy-2.txt'),
                ],
                '<dl class="field-types"><dt><code>integer()</code></dt><dd>A whole number such as 7 or -2.</dd><dt><code>numeric()</code></dt><dd>Accepts 12 or 12.50 with a decimal point.</dd><dt><code>decimal()</code></dt><dd>Requires digits on both sides of the decimal point. 12 fails and 12.00 passes.</dd><dt><code>isNatural()</code></dt><dd>Digits only, including zero. isNaturalNoZero() rejects “0”.</dd><dt><code>greaterThan()</code></dt><dd>Excludes the lower bound. lessThan() excludes the upper bound.</dd></dl><p>A regular form submission still gives me a string after validation. I cast it to an integer only after it passes.</p>',
            ],
        ],
        'povolene-hodnoty' => [
            'title' => 'Allowed values',
            'blocks' => [
                '<p>The editor sees draft and published options. I enforce both on the server because a request can contain values the form never offered.</p>',
                [
                    'file' => 'Article status',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/validation-rules/povolene-hodnoty-2.txt'),
                ],
                '<p><code>inList()</code> checks the submitted values. I can translate “Draft” and “Published” without changing the rule.</p>',
            ],
        ],
        'porovnani-dvou-poli' => [
            'title' => 'Comparing fields',
            'blocks' => [
                '<p>I want a new email address to differ from the current one and match its confirmation. I add the current address from the account loaded on the server.</p>',
                [
                    'file' => 'Changing an email address',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/validation-rules/porovnani-dvou-poli-2.txt'),
                ],
                '<p><code>matches()</code> requires equality and <code>differs()</code> a difference. Pass the other field’s name. String comparisons are case sensitive. For a <a href="' . e($urls->path('documentation.passwords')) . '">new password</a> combine <code>password()</code> and <code>matches()</code>.</p>',
            ],
        ],
        'datum-cas-a-dalsi-formaty' => [
            'title' => 'Dates, times and other formats',
            'blocks' => [
                '<p>Use <code>date()</code> and <code>hour()</code> for dates and times, <code>ip()</code> for IP addresses, <code>validUuid()</code> for UUIDs and <code>hexColor()</code> for hex colors. Use the format rule alone for optional values.</p>',
                [
                    'file' => 'Start time',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/validation-rules/datum-cas-a-dalsi-formaty-2.txt'),
                ],
            ],
        ],
        'jedinecnost-pri-editaci' => [
            'title' => 'Uniqueness on update',
            'blocks' => [
                '<p>On creation <code>isUnique("articles.slug")</code> checks that the URL is free. On update the current article usually already owns it.</p>',
                [
                    'file' => 'Excluding the current article',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/validation-rules/jedinecnost-pri-editaci-2.txt'),
                ],
                '<p>I take the ID from the article the editor is authorized to edit. I keep a unique index too because another request could claim the same URL between the check and the write.</p>',
            ],
        ],
        'co-vrati-validator' => [
            'title' => 'Validation results',
            'blocks' => [
                '<p>Check <code>isValid()</code> first. The <code>validated()</code> array contains schema fields even on failure. Its presence doesn’t imply success.</p>',
                [
                    'file' => 'Using the copy count',
                    'id' => 'sample7-1',
                    'code' => $examples->load('documentation/validation-rules/co-vrati-validator-2.txt'),
                ],
                '<p>Use <a href="' . e($urls->path('documentation.conditional-validation')) . '">conditional validation</a> when a field is sometimes required or <a href="' . e($urls->path('documentation.custom-rules')) . '">write a custom rule</a> for your own format.</p>',
            ],
        ],
    ],
];
