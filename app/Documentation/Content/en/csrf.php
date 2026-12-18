<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CSRF protection for forms',
    'intro' => 'For a 419 I start with the page that rendered the form. The submission controller hasn’t run yet.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Example · Newsletter signup',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Security/Csrf/CsrfMiddleware.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'formular-a-jeho-routa' => [
            'title' => 'The form and its route',
            'blocks' => [
                '<p>Attach <code>CsrfMiddleware</code> to the POST route and use <code>csrfField()</code> to render a hidden field. Check that the target route name matches in both files.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Routing.php</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">form.php</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Routing.php',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/csrf/Routing.php.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'form.php',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/csrf/form.php-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'odeslani-z-javascriptu' => [
            'title' => 'Submitting with JavaScript',
            'blocks' => [
                '<p>With <code>FormData</code> include the hidden field. JSON clients can send the token in <code>X-CSRF-Token</code>. The request must use the corresponding session.</p>',
            ],
        ],
        'dva-ruzne-duvody-odmitnuti' => [
            'title' => 'Two different failures',
            'blocks' => [
                '<p>For an older form check whether the original session expired. Reload the form and try again. A <code>422</code> response points to <a href="' . e($urls->path('documentation.form-errors')) . '">field validation</a>.</p>',
            ],
        ],
        'ktery-token-se-kontroluje' => [
            'title' => 'Which token is checked?',
            'blocks' => [
                '<p>JavaScript may send two tokens, one in the hidden <code>LEMONADE_CSRF</code> field and one in the <code>X-CSRF-Token</code> header. Middleware reads the field first. A fresh header won’t override a stale field.</p>',
                [
                    'file' => 'Submitting a rendered form',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/csrf/ktery-token-se-kontroluje-2.txt'),
                ],
                '<p>Here <code>form</code> includes the field from <code>csrfField()</code> and <code>message</code> displays messages. For JSON I use the header. Middleware includes <code>X-CSRF-Token</code> even on a mismatch. Let the user review the data before retrying a write.</p>',
            ],
        ],
    ],
];
