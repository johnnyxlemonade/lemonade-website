<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Production deployment',
    'intro' => 'When I add publishers, books entered years ago still need to open. Pending imports need the same consideration.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/configuration.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'sestaveni-aplikace' => [
            'title' => 'Putting the application together',
            'blocks' => [
                '<p>Composer installs versions from <code>composer.lock</code> without development dependencies. Build any project CSS and JavaScript too.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/production-deployment/sestaveni-aplikace.txt'),
                ],
                '<p>Set <code>APP_ENV</code> to <code>production</code>, disable <code>APP_DEBUG</code> and supply <code>APP_SECRET</code> on the server. Set <code>APP_BASE_URL</code> to the public application URL.</p>',
            ],
        ],
        'prepnuti-verze' => [
            'title' => 'Switching releases',
            'blocks' => [
                '<p>Point the document root at <code>public/</code>. Verify PHP can write to the required directories under <code>storage/cache</code> and <code>storage/writable</code>. Check <a href="' . e($urls->path('documentation.migrations')) . '">migration status</a> before switching.</p><p>Load a page and check the application log. Test sign-in where applicable and verify that long-running processes use the new release.</p>',
            ],
        ],
        'starsi-zaznamy' => [
            'title' => 'Existing records',
            'blocks' => [
                '<p>Let the new column accept <code>NULL</code> initially. Check old code can still write and new code can display a book without a publisher. Require it after backfilling data and updating all writers.</p>',
            ],
        ],
        'co-overuji-po-prepnuti' => [
            'title' => 'What I check after deployment',
            'blocks' => [
                '<p>I open an older book, save a new one and run an import from CLI. A health check covers none of those writes. Check running workers and <a href="' . e($urls->path('documentation.messages')) . '">queued message versions</a> too.</p>',
            ],
        ],
        'kdyz-se-vracite-k-puvodni-verzi' => [
            'title' => 'Reverting a release',
            'blocks' => [
                '<p>Reverting files leaves schema changes in place. Check the old version can read the new schema. After a failed migration, inspect the database directly.</p>',
            ],
        ],
        'co-zustane-po-smazani-stare-verze' => [
            'title' => 'What survives deleting the old release?',
            'blocks' => [
                '<p>After switching directories I download an older PDF. If the book opens but the PDF is missing, I check <code>storage/uploads</code>. A database backup restores the file reference. I back up the actual PDF separately.</p><p>Previous processes may have a <a href="' . e($urls->path('documentation.chunked-uploads')) . '">chunked upload</a> in progress. Preserve unfinished transfers when moving storage. You can regenerate thumbnails but can’t recover uploaded chunks from database rows.</p>',
            ],
        ],
        'kontrola-prostredi-na-cilovem-serveru' => [
            'title' => 'Checking the target server',
            'blocks' => [
                '<p>If I built dependencies elsewhere, I use Composer on the target server to check its PHP version and extensions against installed packages.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/production-deployment/kontrola-prostredi-na-cilovem-serveru.txt'),
                ],
                '<p>This checks the PHP running Composer. On <a href="' . e($urls->path('documentation.shared-hosting')) . '">shared hosting</a> the site may use another version.</p>',
            ],
        ],
    ],
];
