<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Components',
    'intro' => 'Breadcrumbs appear in the layout but depend on the page. I prepare their data separately from the markup.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/components.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'vestavene-komponenty' => [
            'title' => 'Built-in components',
            'blocks' => [
                '<p>Inject <code>Lemonade\\Framework\\Component\\ComponentRegistry</code>. The registry includes breadcrumbs, pagination and metadata components.</p>',
                [
                    'file' => 'Using ComponentRegistry',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/components/vestavene-komponenty.txt'),
                ],
            ],
        ],
        'vlastni-navigace' => [
            'title' => 'Custom navigation',
            'blocks' => [
                '<p>List <code>Components.yaml</code> under <code>http</code> in the manifest. The name <code>navigation</code> connects the configuration to the caller.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Components.yaml</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">NavigationComponent.php</button><button type="button" aria-controls="files-1-1-file-2" aria-pressed="false">Usage</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Components.yaml',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/components/Components.yaml.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'NavigationComponent.php',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/components/NavigationComponent.php-2.txt'),
                ],
                '</div><div id="files-1-1-file-2">',
                [
                    'file' => 'Usage',
                    'id' => 'files-1-1-code-2',
                    'code' => $examples->load('documentation/components/vlastni-navigace.txt'),
                ],
                '</div></div>',
            ],
        ],
        'kde-se-objevi-html' => [
            'title' => 'Rendering the HTML',
            'blocks' => [
                '<p>This component returns an array. Pass it to a template as <code>items</code>. The header and footer can render different links from the same data.</p>',
            ],
        ],
        'drobeckova-navigace-na-detailu' => [
            'title' => 'Breadcrumbs on a book page',
            'blocks' => [
                '<p>A book may appear in several sections. I build the path from application data and pass the component the final labels and URLs.</p>',
                [
                    'file' => 'Path to a book',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/components/drobeckova-navigace-na-detailu-2.txt'),
                ],
                '<p>The renderer marks the last item as current and escapes labels and structured data for <code>BreadcrumbList</code>. The application defines the route names.</p>',
            ],
        ],
        'jedna-cesta' => [
            'title' => 'Using one breadcrumb trail for HTML and JSON-LD',
            'blocks' => [
                '<p>A book can belong to several categories. Once you’ve chosen one for the book page, there’s no reason to make that decision again when building structured data.</p>',
                [
                    'file' => 'CatalogNavigation.php',
                    'id' => 'practice-jedna-cesta-1',
                    'code' => $examples->load('documentation/components/CatalogNavigation.php.txt'),
                ],
                '<p>I inject <code>BreadcrumbComponent</code> as <code>$this-&gt;breadcrumbs</code> and use the result of <code>bookTrail()</code> twice. In HTML the title is plain text. In JSON-LD I use the book’s full URL from <code>$canonical</code>. The other paths start at the site root, so I prepend the scheme and host from <code>$origin</code>.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="practice-jedna-cesta-3-file-0" aria-pressed="true">header.php</button><button type="button" aria-controls="practice-jedna-cesta-3-file-1" aria-pressed="false">BookStructuredData.php</button></div><div id="practice-jedna-cesta-3-file-0">',
                [
                    'file' => 'header.php',
                    'id' => 'practice-jedna-cesta-3-code-0',
                    'code' => $examples->load('documentation/components/header.php.txt'),
                ],
                '</div><div id="practice-jedna-cesta-3-file-1">',
                [
                    'file' => 'BookStructuredData.php',
                    'id' => 'practice-jedna-cesta-3-code-1',
                    'code' => $examples->load('documentation/components/BookStructuredData.php.txt'),
                ],
                '</div></div>',
                '<p>Only the final item has no URL here. If you include a department name without a link in the middle of the trail, use the item’s position to identify the current page. Checking <code>url() === null</code> alone would match both.</p>',
            ],
        ],
        'vlastni-hlavicka' => [
            'title' => 'When to customise the default metadata',
            'blocks' => [
                '<p>For a book page I start with the title, a short description and the cover URL. Look at the resulting page source. If the tags already cover what you need, I’d stop there.</p>',
                '<p>Sometimes you need to choose exactly which tags appear in the head. For example, an application running without a CMS might inherit a generator tag naming one. You can replace just the <code>Meta</code> section and let the component handle the others.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="practice-vlastni-hlavicka-2-file-0" aria-pressed="true">partials/meta.php</button><button type="button" aria-controls="practice-vlastni-hlavicka-2-file-1" aria-pressed="false">DocumentSection.php</button></div><div id="practice-vlastni-hlavicka-2-file-0">',
                [
                    'file' => 'partials/meta.php',
                    'id' => 'practice-vlastni-hlavicka-2-code-0',
                    'code' => $examples->load('documentation/components/meta.php.txt'),
                ],
                '</div><div id="practice-vlastni-hlavicka-2-file-1">',
                [
                    'file' => 'DocumentSection.php',
                    'id' => 'practice-vlastni-hlavicka-2-code-1',
                    'code' => $examples->load('documentation/components/DocumentSection.php.txt'),
                ],
                '</div></div>',
                '<p>Pass the prepared <code>MetaData</code> as <code>$data</code> and the response status as <code>$status</code>. The call to <code>make()</code> sets up the default sections. I give <code>DocumentSection</code> priority 10 and omit Dublin Core here. If you use it, leave out the line that removes <code>Dc</code>.</p>',
                '<p>Check which object you pass to <code>DocumentSection</code>. The component fills in defaults on a copy of <code>MetaData</code>. This example uses the original object, so it needs values such as <code>charset</code> and <code>viewport</code> already set.</p>',
                '<p>For a <a href="' . e($urls->path('documentation.errors')) . '#jazyk-404">404 response</a>, I omit social previews. When preparing the data I set <code>robots</code> to <code>noindex</code> and leave <code>canonical</code> empty. Finally, check the HTTP status. A title saying “Book not found” won’t set it for you.</p>',
            ],
        ],
        'co-kdyz-registr-vrati-jinou-komponentu' => [
            'title' => 'Checking the component type',
            'blocks' => [
                '<p>If I need a specific method, I request the component through <code>$components-&gt;get("navigation", NavigationComponent::class)</code> so a mapping error surfaces immediately.</p><p><code>pagination()</code> derives the starting page and URL from the request. I resolve it in a controller or template when the current address is known.</p>',
            ],
        ],
    ],
];
