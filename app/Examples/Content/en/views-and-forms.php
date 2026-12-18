<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Why isn’t the email error showing up?',
    'intro' => 'I leave a form open in one tab and sign out in another. When I submit a bad address, the result depends on whether the original token still works.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Newsletter signup" hidden><button type="button" aria-controls="variant-views-a-formulare-0" aria-pressed="true">Invalid token</button><button type="button" aria-controls="variant-views-a-formulare-1" aria-pressed="false">Invalid address</button></div><div id="variant-views-a-formulare-0">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-views-a-formulare-0-code',
            'code' => $examples->load('examples/views-and-forms/Routing.php.txt'),
        ],
        '<p class="case-result"><code>419</code>. The request stopped before the controller ran. Changing the email rule wouldn’t help.</p></div><div id="variant-views-a-formulare-1">',
        [
            'file' => 'SignupController.php',
            'id' => 'variant-views-a-formulare-1-code',
            'code' => $examples->load('examples/views-and-forms/SignupController.php.txt'),
        ],
        '<p class="case-result">With a valid token the validator sees the address. The controller returns <code>422</code> and a field error for <code>email</code>.</p></div></div>',
    ],
    'topic' => 'documentation.forms',
    'links' => [
        [
            $urls->path('documentation.forms'),
            'Forms, validation and CSRF in the documentation',
        ],
    ],
    'sections' => [
        'co-se-stane-pred-kontrolou-adresy' => [
            'title' => 'Before the email check',
            'blocks' => [
                '<p>I start with the status code. The router maps <code>GET /odber</code> to <code>form()</code> and <code>POST /odber</code> to <code>check()</code>. Enable sessions and CSRF support. The token is checked on submission.</p>',
                [
                    'file' => 'Excerpt from app/Config/Routing.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/csrf/Routing.php.txt'),
                ],
            ],
        ],
        'sablona' => [
            'title' => 'Template',
            'blocks' => [
                '<p><code>form()</code> returns <code>$this-&gt;views-&gt;render(\'signup.form\')</code>. In the template, <code>url()</code> builds the form action and <code>csrfField()</code> renders the hidden token field.</p>',
                [
                    'file' => 'app/Views/signup/form.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/csrf/form.php-2.txt'),
                ],
            ],
        ],
        'kontrola-na-serveru' => [
            'title' => 'Server-side validation',
            'blocks' => [
                '<p>The constructor of <code>SignupController</code> accepts <code>FormValidation</code>, <code>Responses</code> and <code>ViewRendererInterface</code>. On failure the client gets <code>422</code> and a list of errors. On success it gets <code>valid</code> with the value <code>true</code>. This example doesn’t store the address.</p>',
                [
                    'file' => 'check() in SignupController.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/forms/od-routy-po-odpoved.txt'),
                ],
            ],
        ],
    ],
];
