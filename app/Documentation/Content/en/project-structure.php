<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Project structure',
    'intro' => 'Absolute paths often change when moving servers. I pass the project root to the application in the entry point.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/application-context.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'zdrojove-soubory' => [
            'title' => 'Source files',
            'blocks' => [
                '<p>A page usually touches three places under <code>app/</code>. Register its URL in <code>Config/Routing.php</code>, prepare data in <code>Controllers/</code> and write the template in <code>Views/</code>.</p>',
                [
                    'file' => 'Project directories',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/project-structure/zdrojove-soubory-2.txt'),
                ],
            ],
        ],
        'verejna-a-zapisovatelna-data' => [
            'title' => 'Public and writable directories',
            'blocks' => [
                '<p>Expose only <code>public/</code>. The application writes to <code>storage/</code> at runtime. Grant PHP write access only to subdirectories it uses.</p><p>Composer manages <code>vendor/</code>. Run <code>vendor/bin/lemonade list</code> from the project root to list console commands.</p>',
            ],
        ],
        'spusteni-z-jineho-adresare' => [
            'title' => 'Starting in a different directory',
            'blocks' => [
                '<p>Cron may start in the user’s home directory. Resolve paths from the entry file for both web and CLI. For <code>public/index.php</code> the root is one level up.</p>',
                [
                    'file' => 'public/index.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/project-structure/index.php.txt'),
                ],
            ],
        ],
        'co-zachovat-pri-aktualizaci' => [
            'title' => 'What to keep during upgrades',
            'blocks' => [
                '<p>Keep uploaded originals under <code>storage/uploads</code> during upgrades. Thumbnails have their own <a href="' . e($urls->path('documentation.images')) . '">cache storage</a>. Check the console user’s permissions too.</p>',
            ],
        ],
        'stejny-soubor-z-webu-i-z-konzole' => [
            'title' => 'One file for web and console',
            'blocks' => [
                '<p>If the website can’t find a file written by an import, I print both paths. Here <code>$context</code> is the <code>ApplicationContext</code> instance from the <a href="' . e($urls->path('documentation.installation')) . '#vstupni-soubor">entry point</a>.</p>',
                [
                    'file' => 'Paths relative to the application root',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/project-structure/stejny-soubor-z-webu-i-z-konzole.txt'),
                ],
                '<p>These methods build paths without creating files. <code>resolveSessionPath()</code> already includes <code>storage/writable</code>. Passing <code>writable/sessions</code> would repeat that directory.</p>',
            ],
        ],
        'kdyz-hosting-pouziva-www' => [
            'title' => 'When the web root is www',
            'blocks' => [
                '<p>If your host uses <code>www</code> as its public directory, set <code>APP_PUBLIC_PATH=www</code>. Relative paths start at the application root. Changing <code>APP_BASE_PATH</code> moves the root itself, including configuration and storage. <a href="' . e($urls->path('documentation.shared-hosting')) . '">Deployment on shared hosting</a>.</p>',
            ],
        ],
    ],
];
