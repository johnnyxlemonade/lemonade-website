<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Page',
    'intro' => 'When an editor moves “Opening hours” from “Contact” to “Visitor information”, I want the menu to reflect that change without a template edit. I build the menu and the breadcrumbs from the same page tree the editors maintain in the admin panel.',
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
                '<p>I only have to move “Opening hours” once. The English and German translations move with the Czech page. I also choose one template for all three languages. Each translation has its own text and SEO fields, and I can decide when to publish each one or leave it as a draft.</p><p>If the English page doesn’t show up, I check that English is enabled, the translation is published and its canonical URL is available. Then I follow the tree back to the root. A single deleted page anywhere along that path makes “Opening hours” inaccessible. The CMS checks the publication date of each page separately.</p>',
            ],
        ],
        'navigace-a-drobeckova-cesta' => [
            'title' => 'Navigation and breadcrumbs',
            'blocks' => [
                '<p>I use <code>children(null, $locale)</code> for the top level of the menu. If I pass the ID of “Visitor information” in place of <code>null</code>, I get its immediate children, including “Opening hours”. From there, <code>parent()</code> takes me back up one level. For the breadcrumbs I need the whole chain of pages above the current one, so I call <code>ancestors()</code>.</p>',
                [
                    'file' => 'Page data',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-page/navigace-a-drobeckova-cesta.txt'),
                ],
                '<p>In this example, <code>$pages</code> is the <code>PublishedPageReadModel</code> service. I also pass the template a set of URLs for the language switcher. On the page itself, I use <code>getThumbnail()</code> for the main image, <code>getGallery()</code> for the photos and <code>getAttachments()</code> for downloads such as a PDF of the visitor guidelines.</p>',
            ],
        ],
        'vlastni-sablony' => [
            'title' => 'Custom templates',
            'blocks' => [
                '<p>The <code>default</code> template that comes with the module works fine for “Opening hours”. On the “Visitor information” landing page, I’d like to list the child pages below the introduction, each with its own image. I add a template for that layout and register it in the container as a <code>PageTemplateDefinition</code> service.</p>',
                [
                    'file' => 'Inside register()',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-page/vlastni-sablony.txt'),
                ],
                '<p>You’ll find <code>PageTemplateDefinition</code> in the <code>Lemonade\\Cms\\Page\\Template</code> namespace. The first argument is the unique template key. Here the CMS stores “landing” with the page. The second argument is the translation key for the name editors see in the template picker. I supply the translation and the rendering code in my application. If I later remove the template from the picker, pages that already use it keep their stored key.</p>',
            ],
        ],
        'hledani-a-mapa-webu' => [
            'title' => 'Search and sitemap',
            'blocks' => [
                '<p>I get full pages back from <code>search()</code>. My search results usually show just a title and an excerpt, so I use <code>searchSummaries()</code> to skip the media. For a link to “Opening hours” in the footer, I pass the page ID to <code>links()</code> to get its canonical URL. I can also look up links by template key.</p><p>For the sitemap, <code>sitemapEntries()</code> gives me the URL of each page and the time it was last modified. If I retire a template, I can register a custom provider in <code>Discovery.yaml</code> to limit the sitemap to pages my application can still render.</p>',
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
                '<p>After installing the module, run the migrations, sync permissions and <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publish the admin assets</a>. Grant the appropriate roles permission to manage pages. Editors can then manage them at <code>&lt;admin-base&gt;/cms/pages</code>.</p>',
            ],
        ],
    ],
];
