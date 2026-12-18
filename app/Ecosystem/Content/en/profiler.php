<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples, SiteAssets $assets): array => [
    'heading' => 'Profiler',
    'intro' => 'When a page takes longer than I expect to load, I want to know where the time went. Profiler shows me how long the request took, which SQL queries ran and how much time PHP spent rendering each template.',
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
                '<p>I usually start with a quick look at the toolbar at the bottom of the page. It shows the HTTP status code, how long the request took, peak PHP memory usage and the number of SQL queries. From there I can open a single query or go straight to the full request profile.</p>'
                . '<p>The HTTP panel also lists requests the page makes with <code>fetch</code> or <code>XMLHttpRequest</code> after the toolbar loads. Each request needs its own profile and must use the same scheme, host and port as the page.</p>'
                . '<p>You can switch between English and Czech in the toolbar and on the Profiler pages.</p>',
            ],
        ],
        'casova-osa-a-sablony' => [
            'title' => 'Timeline and templates',
            'blocks' => [
                '<p>Open a request to see which route matched and which controller handled it. The timeline shows how long it took to load the configuration, register services, run the controller action and render the templates.</p>'
                . '<p>One thing to watch out for when reading the timings is that one template can render another. Say the book list takes 12 ms to render and the individual book templates account for 8 ms of that. The whole list still took 12 ms. Add up all the rows and you can easily end up with a figure higher than the time for the entire request.</p>'
                . '<p>The rendering panel lists each call separately, with timings in milliseconds or microseconds. The other panels show session information, server and PHP settings, and the packages installed through Composer.</p>',
            ],
        ],
        'sql-a-opakovane-dotazy' => [
            'title' => 'SQL and repeated queries',
            'blocks' => [
                '<p>I’m displaying 20 books on a page and the toolbar says I’ve run 21 SQL queries. Where did the other 20 come from? I fetched the books in one query, then looked up the author inside the loop, once for each book. The database panel shows me where that query came from and how many times it ran.</p>'
                . '<p>Profiler groups queries that differ only in values such as an author ID. When a <code>SELECT</code> with the same structure runs at least three times, Profiler flags a possible N+1 problem. I still need to look at the loop to decide whether it makes sense to fetch all the authors in one go.</p>'
                . '<p>Expand a query to see the original SQL and the parameters in the order the application passed them to the database. Each parameter includes its value and PHP type. Profiler also shows the SQL with the available values filled in so you can read it without matching up the placeholders yourself. It doesn’t run the query again.</p>'
                . '<p>By default, Profiler marks a query as slow if it takes 100 ms or more.</p>',
            ],
        ],
        'historie-a-porovnani' => [
            'title' => 'History and comparisons',
            'blocks' => [
                '<p>Open <code>/_lemonade/profiler</code> to browse the request history. You can search by route name, path pattern or controller and filter by HTTP method, status code and time. Each page lists up to 25 requests.</p>'
                . '<p>Each saved profile has its own URL at <code>/_lemonade/profiler/request/{id}</code>. Once the history contains at least five earlier completed requests with the same route name and HTTP method, Profiler compares the current request with their average.</p>'
                . '<p>After changing the code that loads the book list, I check how many queries I’ve saved and how much time the application now spends in the database. Then I look at the total request time. Did the page actually get any faster?</p>',
            ],
        ],
        'ukladani-a-limity' => [
            'title' => 'Storage and limits',
            'blocks' => [
                '<p>By default, Profiler keeps up to 100 profiles for one hour. For each request, it records details for up to 200 SQL queries and 200 template rendering calls. If the application runs 230 queries, you can inspect 200 of them individually. The query count and total SQL time still include all 230.</p>'
                . '<p>A saved profile can be up to 1 MiB. Profiler checks HTML responses up to 2 MiB in size to see where it can insert the toolbar.</p>'
                . '<p>To change these limits, register <code>ProfilerConfig</code> in the root container before the kernel starts. In this example I keep up to 250 profiles for two hours, raise the query detail limit to 300 per request and lower the slow query threshold to 50 ms.</p>',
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
                '<p>Profiler requires PHP 8.3 or later and Lemonade Framework <code>^2.0</code>. Add <code>Lemonade\\Profiler\\ProfilerServiceProvider</code> at the end of the provider list in <code>app/Config/Providers.yaml</code>. If you use your own <code>app/Config/Config.yaml</code>, make sure <code>Providers</code> appears in the <code>shared</code> list.</p>',
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample5-2',
                    'code' => $examples->load('ecosystem/profiler/Providers.yaml.txt'),
                ],
                '<p><strong>Profiler still runs with <code>APP_DEBUG</code> turned off.</strong> Registering the provider enables profiling by default, even in <code>production</code>. If you added the package with <code>--dev</code> and deploy with <code>composer install --no-dev</code>, leave the provider out of that deployment’s configuration too.</p>'
                . '<p>The toolbar and saved profiles can contain complete SQL queries, including parameter values. Profiler has no login of its own. On a public site, either turn profiling off or restrict access to the pages you profile, the profile storage directory, <code>/_lemonade/profiler</code> and all paths below it.</p>'
                . '<p>I wouldn’t rely on route permissions here. The Profiler middleware handles these URLs before the application gets to routing. You can <a href="https://github.com/johnnyxlemonade/profiler/blob/main/docs/activation.md">restrict access at the reverse proxy</a> instead.</p>'
                . '<p>To leave the provider registered and switch off profiling, set <code>enabled: false</code> in the root container before the kernel starts. Profiler will stop recording requests, adding its headers and toolbar to responses, and serving its own URLs.</p>',
                [
                    'file' => 'Disabling profiling',
                    'id' => 'sample5-6',
                    'code' => $examples->load('ecosystem/profiler/instalace-2.txt'),
                ],
            ],
        ],
    ],
];
