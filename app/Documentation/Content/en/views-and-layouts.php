<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Templates and layouts',
    'intro' => 'I write the article content in its own template. The layout supplies the document header, navigation and footer.',
    'links' => [
        [
            $urls->path('examples.views-and-forms'),
            'Example · Newsletter signup',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/views.md',
            'Documentation on GitHub',
        ],
    ],
    'sections' => [
        'data-pro-sablonu' => [
            'title' => 'Template data',
            'blocks' => [
                '<p>The renderer maps <code>articles.detail</code> to <code>app/Views/articles/detail.php</code>. Keys in the second argument to <code>render()</code> become template variables, here <code>$title</code> and <code>$body</code>.</p>',
                [
                    'file' => 'Controller action',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/views-and-layouts/data-pro-sablonu-2.txt'),
                ],
            ],
        ],
        'zobrazeni-obsahu' => [
            'title' => 'Rendering content',
            'blocks' => [
                '<p><code>e()</code> escapes HTML special characters so markup in article text displays literally. Move shared headers and footers into a layout.</p>',
                [
                    'file' => 'app/Views/articles/detail.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/views-and-layouts/detail.php.txt'),
                ],
                '<p>Use <code>content()</code> for an HTML string. <code>render()</code> returns the whole HTTP response.</p>',
            ],
        ],
        'predani-obsahu-do-layoutu' => [
            'title' => 'Passing content to a layout',
            'blocks' => [
                '<p>Replace the simple article template with this version. Use the same section name <code>content</code> in both files. The renderer captures output between <code>start()</code> and <code>end()</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">articles/detail.php</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">layouts/site.php</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'articles/detail.php',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/views-and-layouts/detail.php-2.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'layouts/site.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/views-and-layouts/site.php-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'opakovany-kus-sablony' => [
            'title' => 'Reusable partials',
            'blocks' => [
                '<p>Render a list row with <code>partial()</code>. Pass only what the row needs so search results can reuse it without sharing a controller.</p>',
                [
                    'file' => 'Inside the article loop',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/views-and-layouts/opakovany-kus-sablony.txt'),
                ],
            ],
        ],
        'co-uvidi-vnorena-sablona' => [
            'title' => 'What nested templates see',
            'blocks' => [
                '<p>A local page title takes precedence over a shared site title. You can also set temporary values on <code>View</code>.</p>',
                [
                    'file' => 'Using View directly',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/views-and-layouts/co-uvidi-vnorena-sablona-2.txt'),
                ],
                '<p>The first render shows “Preview”, the next “Catalog”. On the controller’s <code>ViewRendererInterface</code>, <code>render()</code> returns a response. Using <code>View</code> directly here returns a string.</p>',
            ],
        ],
        'view-a-renderer' => [
            'title' => 'Linking to a file or a route',
            'blocks' => [
                '<p>A book page shows a cover and a link back to the catalogue. The browser needs two URLs. For the cover I need to know where the file lives. For the catalogue I only need a route name.</p>',
                [
                    'file' => 'app/Views/pages/book.php',
                    'id' => 'practice-view-a-renderer-1',
                    'code' => $examples->load('documentation/views-and-layouts/book.php.txt'),
                ],
                '<p>If you move the catalogue from <code>/books</code> to <code>/catalogue</code> and keep the route name <code>catalog.index</code>, the template can stay as it is. The <code>asset()</code> helper still builds the cover URL from its file path.</p>',
                '<div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="practice-view-a-renderer-3-file-0" aria-pressed="true">app/Config/Routing.php</button><button type="button" aria-controls="practice-view-a-renderer-3-file-1" aria-pressed="false">CatalogController.php</button></div><div id="practice-view-a-renderer-3-file-0">',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'practice-view-a-renderer-3-code-0',
                    'code' => $examples->load('documentation/views-and-layouts/Routing.php.txt'),
                ],
                '</div><div id="practice-view-a-renderer-3-file-1">',
                [
                    'file' => 'CatalogController.php',
                    'id' => 'practice-view-a-renderer-3-code-1',
                    'code' => $examples->load('documentation/views-and-layouts/CatalogController.php.txt'),
                ],
                '</div></div>',
                '<p>A template test with a plain heading can pass even when the helpers are missing. Try adding <code>url()</code>. If you see <code>View helpers are not bound</code>, check how you render the template. Calling <code>View</code> directly can bypass the setup of those helpers.</p>',
                '<p>I inject <code>ViewRendererInterface</code> into the controller. I use <code>render()</code> for an HTTP response. To put the book details inside a shared layout, I use <code>content()</code> to get just the HTML.</p>',
            ],
        ],
        'odkaz-aktivni-v-navigaci' => [
            'title' => 'Active navigation links',
            'blocks' => [
                '<p>Pagination changes query parameters but leaves the route name intact. Compare the current page with <code>isRouteActive()</code> or the path with <code>isUrlActive()</code>.</p>',
                [
                    'file' => 'Navigation',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/views-and-layouts/odkaz-aktivni-v-navigaci.txt'),
                ],
                '<p><code>currentPath()</code> returns the path and <code>currentQuery()</code> the parameters. Use <code>currentUrl(false)</code> for the URL without parameters and <code>asset()</code> for root-relative stylesheet and script URLs.</p>',
            ],
        ],
    ],
];
