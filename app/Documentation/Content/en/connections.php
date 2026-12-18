<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Database connections',
    'intro' => 'Moving from SQLite locally to MySQL changes both the connection and the SQL features available. Lemonade tracks the driver and dialect separately.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/database.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'volba-ovladace' => [
            'title' => 'Choosing a driver',
            'blocks' => [
                '<p>In the <code>shared</code> section of <code>app/Config/Config.yaml</code> add <code>Database</code>. Pick one version of <code>Database.yaml</code> below. Use a private path for SQLite or supply your MySQL settings.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">SQLite via PDO</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">MySQL via PDO</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">MySQLi</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'SQLite via PDO',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/connections/volba-ovladace.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'MySQL via PDO',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/connections/volba-ovladace-2.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'MySQLi',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/connections/volba-ovladace-3.txt'),
                ],
                '</div></div>',
            ],
        ],
        'prvni-dotaz' => [
            'title' => 'First query',
            'blocks' => [
                '<p>Inject <code>Lemonade\\Framework\\Database\\Database</code> into your service. It works in the console too. This connection check needs no tables.</p>',
                [
                    'file' => 'Testing the connection',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/connections/prvni-dotaz.txt'),
                ],
            ],
        ],
        'web-funguje-konzole-ne' => [
            'title' => 'The web works but CLI fails',
            'blocks' => [
                '<p>Compare web and CLI extensions. For SQLite check directory permissions. If <code>Database</code> is only under <code>http</code>, migration commands won’t see it.</p>',
            ],
        ],
        'ke-ktere-databazi-jsem-se-pripojil' => [
            'title' => 'Which database am I using?',
            'blocks' => [
                '<p>A successful connection after deployment can still point to the wrong catalog. I run the same lookup on the web and in CLI and record the server version.</p>',
                [
                    'file' => 'In a diagnostic command',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/connections/ke-ktere-databazi-jsem-se-pripojil.txt'),
                ],
                '<p>A server version doesn’t identify a database. Compare the default connection name and settings for both entry points. With SQLite I compare absolute paths.</p>',
            ],
        ],
        'vlastni-dotaz-nebo-model' => [
            'title' => 'Direct queries or models',
            'blocks' => [
                '<p><code>select()</code> returns rows, <code>statement()</code> the affected row count and <code>cursor()</code> a result you can iterate over. A container-built <a href="' . e($urls->path('documentation.models')) . '">model</a> uses the same connection.</p>',
                [
                    'file' => 'Reading a large catalog',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/connections/vlastni-dotaz-nebo-model.txt'),
                ],
                '<p><code>$export</code> represents an application service. A file writer could start writing as soon as the first book arrives.</p>',
            ],
        ],
    ],
];
