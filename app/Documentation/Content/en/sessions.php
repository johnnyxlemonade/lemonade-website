<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Sessions and flash messages',
    'intro' => 'After saving an article I redirect the editor to its page. I want the success message to appear exactly once.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'uloziste-a-cookie' => [
            'title' => 'Storage and cookies',
            'blocks' => [
                '<p>Choose native PHP sessions, files, a database or Redis. Add <code>Session</code> under <code>http</code> to change settings. Starting a live session extends both the cookie and the stored record.</p>',
                [
                    'file' => 'Session.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/sessions/Session.yaml.txt'),
                ],
            ],
        ],
        'co-ma-zustat-a-co-ma-zmizet' => [
            'title' => 'Persistent and flash data',
            'blocks' => [
                '<p>Use <code>SessionInterface</code> for ordinary data. Read messages sent via <code>FlashBagInterface</code> with <code>pull()</code> on the destination page. Reading removes them.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Before redirecting</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">On the destination page</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Before redirecting',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/sessions/co-ma-zustat-a-co-ma-zmizet-3.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'On the destination page',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/sessions/co-ma-zustat-a-co-ma-zmizet-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'kdyz-se-zprava-nezobrazi' => [
            'title' => 'Missing messages',
            'blocks' => [
                '<p>Check the session and where the message is read. If the layout calls <code>pull()</code>, the page won’t find it under the same key. To read without removing use <code>get()</code>.</p>',
            ],
        ],
        'co-se-ma-zachovat-po-prihlaseni' => [
            'title' => 'What survives sign-in?',
            'blocks' => [
                '<p>A reader chose Czech before signing in. I want to preserve the language while invalidating the old ID.</p>',
                [
                    'file' => 'After authentication',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/sessions/co-se-ma-zachovat-po-prihlaseni.txt'),
                ],
                '<p><code>regenerate(true)</code> transfers the data and invalidates the old record. With <code>regenerate(false)</code> the old record remains valid until expiry. On sign-out I use <code>destroy()</code>. Calling <code>clear()</code> clears values but retains the ID and cookie.</p>',
            ],
        ],
        'ctenar-zavrel-prohlizec' => [
            'title' => 'Closing the browser',
            'blocks' => [
                '<p>Sessions have their own lifetime. A successful <code>start()</code> refreshes the cookie and server record. If users have to sign in again after deployment, check the new release can access the previous store. A cookie alone isn’t enough.</p>',
            ],
        ],
    ],
];
