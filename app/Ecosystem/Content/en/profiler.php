<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples, SiteAssets $assets): array => [
    'heading' => 'Profiler',
    'intro' => 'Inspect the HTTP timeline, SQL queries and template rendering times. Compare repeated requests to the same route.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/profiler',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'lista-na-strance' => [
            'title' => 'On-page toolbar',
            'blocks' => [
                '<p>The toolbar at the bottom of an HTML page shows response status, duration, peak PHP memory and query count. Open an individual query or inspect the complete request.</p><figure class="package-screens"><div class="d-flex flex-wrap gap-3" role="group" aria-label="Profiler screenshots"><a href="' . e($assets->getProfilerImage('toolbar')) . '" data-alt="Database query panel above the Profiler toolbar">Toolbar</a><a href="' . e($assets->getProfilerImage('history')) . '" data-alt="Request history filtered by status, method and time">History</a><a href="' . e($assets->getProfilerImage('detail')) . '" data-alt="Request timing compared with earlier calls">Details</a><a href="' . e($assets->getProfilerImage('detail-dark')) . '" data-alt="Request details in dark mode">Dark mode</a></div><a class="d-block" href="' . e($assets->getProfilerImage('toolbar')) . '"><img class="img-fluid" width="800" height="500" src="' . e($assets->getProfilerImage('toolbar')) . '" alt="Database query panel above the Profiler toolbar"></a></figure><p>The HTTP panel also shows subsequent <code>fetch</code> or <code>XMLHttpRequest</code> requests with their own profile and the same scheme, domain and port. The interface supports Czech and English.</p>',
            ],
        ],
        'casova-osa-a-sablony' => [
            'title' => 'Timeline and templates',
            'blocks' => [
                '<p>Request details identify the matched route and controller. The timeline covers configuration loading, service registration, action execution and PHP template rendering.</p><p>Rendering times appear in milliseconds or microseconds. Overlapping spans can add up to more than the total request time.</p><p>Other panels cover sessions, server details, PHP and installed Composer packages.</p>',
            ],
        ],
        'sql-a-opakovane-dotazy' => [
            'title' => 'SQL and repeated queries',
            'blocks' => [
                '<p>Listing twenty books might trigger one list query followed by a separate author lookup for each book. The database panel shows the repetition count and call sites.</p><p>Profiler groups queries by structure, so different book IDs stay together. After three or more occurrences <code>SELECT</code> flags a possible N+1 query. The calling code determines whether you can combine them.</p><p>The detail view retains original SQL, parameter order, values and PHP types. It substitutes available values for readability without rerunning the query. The default slow query threshold is 100 ms.</p>',
            ],
        ],
        'historie-a-porovnani' => [
            'title' => 'History and comparisons',
            'blocks' => [
                '<p>At <code>/_lemonade/profiler</code> search by route name, path pattern or controller. Filter by HTTP method, status and time. Each page shows up to 25 records.</p><p><code>/_lemonade/profiler/request/{id}</code> opens a saved profile. Once five earlier completed requests match the named route and HTTP method, you can compare the current request with their average.</p><p>Compare total duration, query count and database time. After changing a book list, check how fewer queries affected response time.</p>',
            ],
        ],
        'ukladani-a-limity' => [
            'title' => 'Storage and limits',
            'blocks' => [
                '<p>By default Profiler retains up to 100 profiles for one hour, with 200 detailed SQL records and 200 rendering calls per request. SQL totals include queries beyond that cap.</p><p>A saved profile can reach 1 MiB. Profiler inspects HTML up to 2 MiB for toolbar insertion. Configure custom limits in the root container before kernel startup.</p>',
                [
                    'file' => 'Two hours of history and a 50 ms threshold',
                    'id' => 'sample4-2',
                    'code' => $examples->load('ecosystem/profiler/ukladani-a-limity.txt'),
                ],
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/profiler/instalace.txt'),
                ],
                '<p>Requires PHP 8.3 or later and Lemonade Framework <code>^2.0</code>. At the end of <code>app/Config/Providers.yaml</code> add <code>Lemonade\\Profiler\\ProfilerServiceProvider</code>. With a custom <code>Config.yaml</code> include <code>Providers</code> under <code>shared</code>.</p>',
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample5-2',
                    'code' => $examples->load('ecosystem/profiler/Providers.yaml.txt'),
                ],
                '<p>Registering the provider enables profiling even with <code>APP_DEBUG</code> off and in <code>production</code>. If installed only via <code>--dev</code>, omit the registration in environments using <code>composer install --no-dev</code>.</p><p>Stored profiles and the toolbar can expose full SQL and parameter values. Profiler has no sign-in of its own. Disable it on public sites or restrict profiled pages, storage and all paths under <code>/_lemonade/profiler</code> to authorized users. <a href="https://github.com/johnnyxlemonade/profiler/blob/main/docs/activation.md">Access configuration</a> covers reverse proxies too.</p><p>To keep the provider registered without collecting data, set <code>enabled: false</code> before kernel startup. Profiler won’t store requests, add the toolbar or serve its routes.</p>',
                [
                    'file' => 'Disabling profiling',
                    'id' => 'sample5-6',
                    'code' => $examples->load('ecosystem/profiler/instalace-2.txt'),
                ],
            ],
        ],
    ],
];
