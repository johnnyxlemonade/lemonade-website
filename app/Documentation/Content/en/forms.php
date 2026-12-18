<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Forms, validation and CSRF',
    'intro' => 'A newsletter signup needs just an email address. That’s enough to distinguish a missing token, a field error and a successful submission.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Example · Newsletter signup',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'validace-dat' => [
            'title' => 'Validating input',
            'blocks' => [
                '<p><code>required()</code> checks that an address is present. <code>email()</code> checks its format. If the body isn’t an array, <code>FormValidation</code> receives an empty array and reports a missing address.</p>',
                [
                    'file' => 'Controller excerpt',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/forms/validace-dat.txt'),
                ],
            ],
        ],
        'odeslani-formulare' => [
            'title' => 'Submitting a form',
            'blocks' => [
                '<p>For <code>POST</code> on route <code>contact.store</code> enable <code>CsrfMiddleware</code>. Calling <code>csrfField()</code> inserts the hidden token field.</p>',
                [
                    'file' => 'PHP template',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/forms/odeslani-formulare.txt'),
                ],
                '<p>JavaScript can send the token in <code>X-CSRF-Token</code>. A missing or mismatched token returns <code>419</code> before the controller runs.</p>',
            ],
        ],
        'od-routy-po-odpoved' => [
            'title' => 'From route to response',
            'blocks' => [
                '<p>Both methods use <code>/odber</code>. GET renders the form and POST processes it. The example returns JSON without storing the address.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">Routing.php</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">form.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">check()</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'Routing.php',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/csrf/Routing.php.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'form.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/csrf/form.php-2.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'check()',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/forms/od-routy-po-odpoved.txt'),
                ],
                '</div></div>',
            ],
        ],
        'jak-cist-vysledek' => [
            'title' => 'Reading the result',
            'blocks' => [
                '<p>For <code>419</code> check <a href="' . e($urls->path('documentation.csrf')) . '">the token and session</a>. With <code>422</code> validation has run, so inspect field errors. On success pass only values from <code>validated()</code> to the next service.</p>',
            ],
        ],
        'jeden-formular-dve-mista-zpracovani' => [
            'title' => 'One form, two sources',
            'blocks' => [
                '<p>I accept subscriber addresses from a form and a file. I define the email check once in a schema I can pass on each call.</p>',
                [
                    'file' => 'Reusing a schema for multiple rows',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/forms/jeden-formular-dve-mista-zpracovani.txt'),
                ],
                '<p>When building rules on <code>FormValidation::field()</code>, <code>validate()</code> clears the current schema. I pass the schema explicitly for each imported row. See <a href="' . e($urls->path('documentation.validation-rules')) . '">basic rules</a> for other fields.</p>',
            ],
        ],
    ],
];
