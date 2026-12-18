<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Service lifetimes',
    'intro' => 'A state leak can go unnoticed on a website. In a worker, two consecutive jobs for different recipients can be enough to expose it.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-container.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'hranice-sdileni' => [
            'title' => 'Sharing boundaries',
            'blocks' => [
                '<p>When should I first see a different instance? For import state the answer is usually the next batch.</p><dl class="field-types"><dt><code>singleton()</code></dt><dd>Lives as long as the root container. Useful for shared configuration.</dd><dt><code>scoped()</code></dt><dd>One instance per request, command or job.</dd><dt><code>transient()</code></dt><dd>A new object on each resolution.</dd></dl>',
            ],
        ],
        'kontrola-v-jedne-uloze' => [
            'title' => 'Checking one job',
            'blocks' => [
                '<p>Register <code>ImportState</code> as scoped in a provider. Resolve it twice in the active scope.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Registration</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Checking the same scope</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Registration',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/service-lifetimes/kontrola-v-jedne-uloze.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Checking the same scope',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/service-lifetimes/kontrola-v-jedne-uloze-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'vlastni-kontext-ve-workeru' => [
            'title' => 'Custom worker scopes',
            'blocks' => [
                '<p>Lemonade usually manages the scope. In my own loop I can define its boundaries with <code>ScopeFactoryInterface</code>. Here I already have the job and an object describing this import.</p>',
                [
                    'file' => 'One batch',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/service-lifetimes/vlastni-kontext-ve-workeru.txt'),
                ],
                '<p><code>bindScopedInstance()</code> exposes the object locally. <code>hasScopedBinding()</code> checks a local binding. After <code>close()</code> the container stops resolving services. Alongside <code>Job</code> there are <code>Request</code> and <code>Command</code>.</p>',
            ],
        ],
        'co-zmeni-spusteni-dalsi-ulohy' => [
            'title' => 'Starting the next job',
            'blocks' => [
                '<p>Even a synchronous job inside an HTTP request gets its own scope. Pass an author ID explicitly if needed. A worker shouldn’t remember a user from the last batch.</p>',
            ],
        ],
        'dve-davky-ve-stejnem-procesu' => [
            'title' => 'Two batches in one process',
            'blocks' => [
                '<p>Two resolutions in one job can’t distinguish a singleton from <code>scoped()</code>. In the test I retain both objects to compare them across jobs.</p>',
                [
                    'file' => 'Two independent scopes',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/service-lifetimes/dve-davky-ve-stejnem-procesu.txt'),
                ],
                '<p>With <code>transient()</code> even the first two resolutions differ. With <code>singleton()</code> the final comparison fails. In a real worker I release these references when the scope closes.</p>',
            ],
        ],
    ],
];
