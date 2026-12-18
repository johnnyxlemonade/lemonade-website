<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Environment variables and cached configuration',
    'intro' => 'Why does the console see a change while the web still shows the old setting? PHP can receive different environments in each process.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/configuration.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'ktera-hodnota-se-pouzije' => [
            'title' => 'Which value wins?',
            'blocks' => [
                '<p>This definition reads the URL from the environment, falling back to a local address. Check the actual generated link on the public site.</p>',
                [
                    'file' => 'app/Config/App.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/configuration/App.yaml.txt'),
                ],
            ],
        ],
        'dva-vstupni-body' => [
            'title' => 'Two entry points',
            'blocks' => [
                '<p>Each production entry point builds its own configuration on first use. Look in <code>storage/cache/framework/config/</code> for the processed files.</p><dl class="field-types"><dt><code>application-http.cache</code></dt><dd>Web configuration including shared settings.</dd><dt><code>application-cli.cache</code></dt><dd>Console configuration including shared settings.</dd></dl>',
            ],
        ],
        'kdy-se-cache-obnovi' => [
            'title' => 'When the cache refreshes',
            'blocks' => [
                '<p>The cache tracks the loaded files and variables actually used during configuration. Unrelated changes leave it alone. Restart a long-running <a href="' . e($urls->path('documentation.workers')) . '">worker</a> to pick up changes.</p>',
            ],
        ],
        'odkud-se-hodnota-vzala' => [
            'title' => 'Tracing a value',
            'blocks' => [
                '<p>If editing <code>.env</code> leaves the old URL in place, I check the process environment. The <code>Env</code> helper looks in <code>$_ENV</code>, then <code>$_SERVER</code> and finally uses <code>getenv()</code>.</p>',
                [
                    'file' => 'Reading values in PHP',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/environment/odkud-se-hodnota-vzala.txt'),
                ],
                '<p>The value <code>cs,en,cs</code> gives two languages. <code>Env::list()</code> drops duplicates and empty items. Direct PHP reads are separate from the values tracked when building the configuration cache.</p>',
            ],
        ],
        'co-se-stane-na-stagingu' => [
            'title' => 'What happens on staging?',
            'blocks' => [
                '<p>Lemonade recognizes <code>dev</code>, <code>development</code> and <code>local</code> for development and <code>test</code> or <code>testing</code> for tests. These modes load source configuration. An unrecognized value like <code>staging</code> selects production, as does a missing <code>APP_ENV</code>.</p><p>Production rebuilds invalid caches. I keep them outside the web root because they can contain resolved credentials.</p>',
            ],
        ],
    ],
];
