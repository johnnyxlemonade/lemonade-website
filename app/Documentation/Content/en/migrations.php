<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Database and migrations',
    'intro' => 'On a live site I need to distinguish changes already applied from those still pending in the same release. Migration IDs make that possible.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/database.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'cteni-z-databaze' => [
            'title' => 'Reading data',
            'blocks' => [
                '<p><code>Database.yaml</code> configures the connection. The placeholder <code>:id</code> takes its value from the second argument to <code>select()</code>. With no matching rows, <code>title()</code> returns <code>null</code>.</p>',
                [
                    'file' => 'Repository method',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/migrations/cteni-z-databaze.txt'),
                ],
            ],
        ],
        'zmeny-schematu' => [
            'title' => 'Schema changes',
            'blocks' => [
                '<p>Each migration implements <code>MigrationInterface</code> and has a stable ID. Put changes in <code>up()</code>. Register it in <code>MigrationRegistry</code> to include it in the status report.</p><p>The first command checks status. The second runs pending migrations. Successful runs are recorded in <code>migrations</code>. Verify the target database and backup before applying changes.</p>',
                [
                    'file' => 'Check status',
                    'id' => 'sample1-2',
                    'code' => $examples->load('documentation/migrations/zmeny-schematu.txt'),
                ],
                [
                    'file' => 'Run migrations',
                    'id' => 'sample1-3',
                    'code' => $examples->load('documentation/migrations/zmeny-schematu-2.txt'),
                ],
            ],
        ],
        'prvni-migrace' => [
            'title' => 'First migration',
            'blocks' => [
                '<p>This database must not already have <code>users</code>. Register the class in a provider and make it available to <code>boot()</code>. Run migrations separately from the console.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">CreateUsersTable.php</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">Registration in boot()</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'CreateUsersTable.php',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/migrations/CreateUsersTable.php.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'Registration in boot()',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/migrations/prvni-migrace.txt'),
                ],
                '</div></div>',
            ],
        ],
        'co-znamena-unknown' => [
            'title' => 'What UNKNOWN means',
            'blocks' => [
                '<p>If the command can’t read database state, it lists registered migrations as <code>UNKNOWN</code> and exits with an error. Check the <a href="' . e($urls->path('documentation.connections')) . '">connection</a>. Success is recorded after <code>up()</code> returns. Inspect the actual schema before retrying an interrupted migration.</p>',
            ],
        ],
        'kdyz-migraci-pribyva' => [
            'title' => 'Managing more migrations',
            'blocks' => [
                '<p>I register the first class by name. For a package I register a directory and namespace in <code>boot()</code> on the provider in <code>app/Providers</code>.</p>',
                [
                    'file' => 'Loading classes from a directory',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/migrations/kdyz-migraci-pribyva.txt'),
                ],
                '<p>This populates the registry. IDs in the form <code>YYYYMMDDHHMMSS_popis</code> determine order. Don’t also register these classes individually.</p>',
            ],
        ],
        'jake-sql-se-provede' => [
            'title' => 'Previewing SQL',
            'blocks' => [
                '<p>Before deploying to a different engine I compile the statements for the table and indexes. Here <code>$schema</code> is the connection’s <code>Schema</code> instance.</p>',
                [
                    'file' => 'Preview without changing the table',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/migrations/jake-sql-se-provede.txt'),
                ],
                '<p>To apply the definition use <code>create()</code> inside <code>up()</code>. For existing tables use <code>compileTable()</code> to preview and <code>table()</code> to apply. SQLite and MySQL differ in the column changes they support.</p>',
            ],
        ],
        'kdyz-selze-druhy-prikaz' => [
            'title' => 'If the second statement fails',
            'blocks' => [
                '<p>An entry in <code>migrations</code> appears only after <code>up()</code> succeeds. If the table was created but the next statement failed, compare the actual schema with migration status. The runner won’t undo partial changes.</p>',
            ],
        ],
    ],
];
