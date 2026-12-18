<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Page',
    'intro' => 'A page tree with custom templates and independently scheduled translations. Build navigation and breadcrumbs from the tree.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-cms-page',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'strom-stranek-a-preklady' => [
            'title' => 'Page tree and translations',
            'blocks' => [
                '<p>Move “Opening hours” under “Visitor information” and every translation moves with it. All languages share the template. Content, SEO fields and publication status belong to each translation.</p><p>A public page needs an enabled language, a published translation and an available canonical URL. Its path to the root must have no deleted ancestors. Publication dates are evaluated per page.</p>',
            ],
        ],
        'navigace-a-drobeckova-cesta' => [
            'title' => 'Navigation and breadcrumbs',
            'blocks' => [
                '<p><code>children(null, $locale)</code> returns top-level pages. To list children, replace <code>null</code> with the current page ID. Get the parent with <code>parent()</code> or all ancestors with <code>ancestors()</code>.</p>',
                [
                    'file' => 'Page data',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-page/navigace-a-drobeckova-cesta.txt'),
                ],
                '<p>Here <code>$pages</code> is the <code>PublishedPageReadModel</code> service. Alongside the page text, templates can load the main image with <code>getThumbnail()</code>, gallery with <code>getGallery()</code> and attachments with <code>getAttachments()</code>.</p>',
            ],
        ],
        'vlastni-sablony' => [
            'title' => 'Custom templates',
            'blocks' => [
                '<p>The module ships with <code>default</code>. Register additional templates as <code>PageTemplateDefinition</code> services. The first argument sets the stored key and the second identifies the translated editor label.</p>',
                [
                    'file' => 'Inside register()',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-page/vlastni-sablony.txt'),
                ],
                '<p>Find <code>PageTemplateDefinition</code> in <code>Lemonade\\Cms\\Page\\Template</code>. Supply the translated name and page rendering in your application. Keys must be unique. Removing a template from the menu preserves its key on existing pages.</p>',
            ],
        ],
        'hledani-a-mapa-webu' => [
            'title' => 'Search and sitemap',
            'blocks' => [
                '<p><code>search()</code> returns full pages. For titles and excerpts use <code>searchSummaries()</code> to skip media. <code>links()</code> resolves canonical links by page ID or template key.</p><p><code>sitemapEntries()</code> supplies URLs and modification times for the sitemap. A custom provider in <code>Discovery.yaml</code> can include only pages your application knows how to render.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-page/instalace.txt'),
                ],
                '<p>Run migrations, synchronize permissions and <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publish admin assets</a>. Page management lives at <code>&lt;admin-base&gt;/cms/pages</code>. Assign access through roles.</p>',
            ],
        ],
    ],
];
