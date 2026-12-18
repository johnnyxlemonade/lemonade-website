<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Custom Composer packages',
    'intro' => 'Two sites share a citation format. I want to fix the year format once and let each site upgrade on its own schedule.',
    'links' => [
        [
            $urls->path('examples.custom-package'),
            'Example · One citation for two sites',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'kde-balicek-konci' => [
            'title' => 'Package boundaries',
            'blocks' => [
                '<p>The <a href="' . e($urls->path('examples.custom-package')) . '">downloadable catalog</a> contains a library under <code>packages/publications</code>. It provides a service and template. Each site chooses the book and its route.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">composer.json</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">CitationFormatter.php</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">PublicationProvider.php</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'composer.json',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/packages/composer.json.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'CitationFormatter.php',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/packages/CitationFormatter.php.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'PublicationProvider.php',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/packages/PublicationProvider.php.txt'),
                ],
                '</div></div>',
            ],
        ],
        'zapojeni-do-aplikace' => [
            'title' => 'Connecting the package',
            'blocks' => [
                '<p>After installation list the provider under <code>providers</code> in <code>Providers.yaml</code>. Here only the website needs it, so <code>Providers</code> goes under <code>http</code>. For CLI access move shared services to <code>shared</code>. Request the template as <code>publications::citation</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Config.yaml</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Providers.yaml</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Config.yaml',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/packages/Config.yaml.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Providers.yaml',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
                '</div></div>',
            ],
        ],
        'co-pripojuje-provider' => [
            'title' => 'What the provider registers',
            'blocks' => [
                '<p>Define services in <code>register()</code>. Use registries for <a href="' . e($urls->path('documentation.migrations')) . '">migrations</a>, <a href="' . e($urls->path('documentation.localization')) . '">translations</a> and template directories in <code>boot()</code>. Each template namespace can have only one provider.</p>',
            ],
        ],
        'opravil-jsem-citaci-ale-web-ji-porad-vypisuje-postaru' => [
            'title' => 'Why the old citation still appears',
            'blocks' => [
                '<p>Composer installs the local package beside the application. With <code>symlink: false</code> it makes a copy under <code>vendor</code>. When a change doesn’t appear I check which file PHP actually loaded.</p>',
                [
                    'file' => 'From the catalog root',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/packages/opravil-jsem-citaci-ale-web-ji-porad-vypisuje-postaru.txt'),
                ],
                '<p>If PHP uses the older copy in <code>vendor</code>, run <code>composer reinstall demo/publications</code> in the sample project. If the class loads but the template is missing, check registration of <code>publications</code> in <code>boot()</code>.</p>',
            ],
        ],
    ],
];
