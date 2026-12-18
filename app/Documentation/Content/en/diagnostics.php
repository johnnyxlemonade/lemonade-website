<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Logging and Profiler',
    'intro' => 'When a book list slows down I first check the SQL count and total time before choosing which queries to investigate.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/observability.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'mereni-jednoho-pozadavku' => [
            'title' => 'Measuring one request',
            'blocks' => [
                '<p>Under <code>http</code> in the manifest add <code>HttpDiagnostics</code>. Diagnostics are off by default and independent of debug mode. I enable them on the development site.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">HttpDiagnostics.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Terminal</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'HttpDiagnostics.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/diagnostics/HttpDiagnostics.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Terminal',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/diagnostics/mereni-jednoho-pozadavku.txt'),
                ],
                '</div></div>',
            ],
        ],
        'co-porovnat' => [
            'title' => 'What to compare',
            'blocks' => [
                '<p>Compare the page with ten and twenty books. If each extra book adds a query, look for a publisher lookup inside the loop.</p><dl class="field-types"><dt><code>X-Lemonade-Time-Ms</code></dt><dd>Request duration.</dd><dt><code>X-Lemonade-SQL-Count</code></dt><dd>Number of SQL queries.</dd><dt><code>X-Lemonade-SQL-Time-Ms</code></dt><dd>Total measured SQL time.</dd><dt><code>X-Lemonade-PHP-Peak-Bytes</code></dt><dd>Peak PHP memory usage.</dd></dl>',
            ],
        ],
        'jednotlive-dotazy-a-logy' => [
            'title' => 'Individual queries and logs',
            'blocks' => [
                '<p>Install <a href="' . e($urls->path('ecosystem.profiler')) . '">Profiler</a> for request history, SQL details and template timings. Use <code>Psr\\Log\\LoggerInterface</code> in application code. Daily logs under <code>storage/writable/logs/</code> have prefixes <code>app-</code>, <code>error-</code> or <code>request-</code>.</p>',
                [
                    'file' => 'Inside an application service',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/diagnostics/jednotlive-dotazy-a-logy-2.txt'),
                ],
            ],
        ],
        'stejny-pocet-dotazu-delsi-odezva' => [
            'title' => 'Same query count, slower response',
            'blocks' => [
                '<p>Two book requests each run four queries in 8 ms of SQL time. The first finishes in 45 ms and the second in 900 ms. SQL alone can’t explain the difference.</p><p>If the page checks stock with a distributor, I time that call separately. Waiting counts toward response time too. This example logs the duration even on failure.</p>',
                [
                    'file' => 'Timing a distributor request',
                    'id' => 'sample3-2',
                    'code' => $examples->load('documentation/diagnostics/stejny-pocet-dotazu-delsi-odezva-2.txt'),
                ],
            ],
        ],
    ],
];
