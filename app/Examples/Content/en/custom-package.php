<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples, SiteAssets $assets): array => [
    'heading' => 'Where does the period after the year belong?',
    'intro' => 'The citation should look the same in the catalog and export. If the parentheses and period live in the template, I’ll have two places to edit later.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="One citation for two sites" hidden><button type="button" aria-controls="variant-vlastni-balicek-0" aria-pressed="true">Shared format</button><button type="button" aria-controls="variant-vlastni-balicek-1" aria-pressed="false">On the website</button></div><div id="variant-vlastni-balicek-0">',
        [
            'file' => 'CitationFormatter.php',
            'id' => 'variant-vlastni-balicek-0-code',
            'code' => $examples->load('examples/custom-package/CitationFormatter.php.txt'),
        ],
        '<p class="case-result">The result is plain text, <code>City on the Elbe (2024).</code> I can write it straight to the export.</p></div><div id="variant-vlastni-balicek-1">',
        [
            'file' => 'citation.php',
            'id' => 'variant-vlastni-balicek-1-code',
            'code' => $examples->load('examples/custom-package/citation.php.txt'),
        ],
        '<p class="case-result">I escape special characters at the point of rendering HTML, keeping HTML entities out of the text export.</p></div></div>',
    ],
    'topic' => 'documentation.packages',
    'links' => [
        [
            $urls->path('documentation.packages'),
            'Custom Composer packages in the documentation',
        ],
    ],
    'sections' => [
        'katalog-s-lokalnim-balickem' => [
            'title' => 'A catalog with a local package',
            'blocks' => [
                '<p><a href="' . e($assets->getDownload('en', 'custom-package')) . '">Download sample project (ZIP)</a></p><p>The archive contains the application and a separate <code>demo/publications</code> package. Extract it and run both commands from <code>book-catalog</code>.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample0-2',
                    'code' => $examples->load('examples/custom-package/katalog-s-lokalnim-balickem.txt'),
                ],
                '<p>Visit <code>http://127.0.0.1:8000/</code> to see “City on the Elbe (2024).” The home route and entry point are the same as in the <a href="' . e($urls->path('getting-started')) . '">first project</a>.</p>',
            ],
        ],
        'co-patri-do-balicku' => [
            'title' => 'What belongs in the package',
            'blocks' => [
                '<p>Copying three lines of sprintf() is easy. Finding every copy when the year or author format changes is harder. I put the format in a class with two inputs and one text result. Composer autoloads it from <code>src/</code> via PSR-4. Another site or text export can use it directly.</p>',
                [
                    'file' => 'packages/publications/composer.json',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/packages/composer.json.txt'),
                ],
                [
                    'file' => 'packages/publications/src/CitationFormatter.php',
                    'id' => 'sample1-2',
                    'code' => $examples->load('documentation/packages/CitationFormatter.php.txt'),
                ],
                '<p>The template receives a complete citation. Escape special characters in the title only when writing HTML.</p>',
                [
                    'file' => 'packages/publications/views/citation.php',
                    'id' => 'sample1-4',
                    'code' => $examples->load('examples/custom-package/citation.php-3.txt'),
                ],
            ],
        ],
        'registrace-sluzby-a-sablony' => [
            'title' => 'Registering the service and template',
            'blocks' => [
                '<p>During <code>register()</code> the provider registers the service. In <code>boot()</code> it can use the template registry to map <code>publications</code> to a directory in the package.</p>',
                [
                    'file' => 'packages/publications/src/PublicationProvider.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/packages/PublicationProvider.php.txt'),
                ],
                '<p>Register <a href="https://github.com/johnnyxlemonade/framework/blob/main/docs/database.md#explicit-directory-discovery">migrations</a> and <a href="https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md#translation-resources">translations</a> in the same way.</p>',
            ],
        ],
        'co-patri-do-aplikace' => [
            'title' => 'What belongs in the application',
            'blocks' => [
                '<p>In the root <code>composer.json</code> a <code>path</code> repository points to a local directory. Composer copies the package into <code>vendor/</code>. Run <code>composer reinstall demo/publications</code> to refresh the copy after editing the source.</p>',
                [
                    'file' => 'composer.json',
                    'id' => 'sample3-1',
                    'code' => $examples->load('examples/custom-package/composer.json.txt'),
                ],
                '<p>Only the website needs this provider here. To use it in console commands too, move <code>Providers</code> from <code>http</code> to <code>shared</code>.</p>',
                [
                    'file' => 'app/Config/Config.yaml',
                    'id' => 'sample3-3',
                    'code' => $examples->load('documentation/packages/Config.yaml.txt'),
                ],
                [
                    'file' => 'app/Config/Providers.yaml',
                    'id' => 'sample3-4',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
            ],
        ],
        'vykresleni-citace' => [
            'title' => 'Rendering a citation',
            'blocks' => [
                '<p>The controller requests <code>publications::citation</code>. The renderer resolves its file using the name registered by the provider.</p>',
                [
                    'file' => 'app/Controllers/HomeController.php',
                    'id' => 'sample4-1',
                    'code' => $examples->load('examples/custom-package/HomeController.php-2.txt'),
                ],
                '<p>Try changing the book title in the controller. The format lives separately in <code>CitationFormatter::format()</code>.</p>',
            ],
        ],
    ],
];
