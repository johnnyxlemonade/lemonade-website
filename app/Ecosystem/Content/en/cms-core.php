<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Core',
    'intro' => 'I’m ready to publish the Czech announcement for an exhibition, but I’m still waiting for the English translation. The same thing happens with pages and books in the catalogue. That’s why I put the rules for drafts, publishing translations and reserving URLs in CMS Core.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/cms-core',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'ktery-modul-obslouzi-adresu' => [
            'title' => 'Which module handles a URL?',
            'blocks' => [
                '<p>I already have a page called “Výstavy” listing all the exhibitions for the year. An editor is writing a news item with the same title. We can keep the title, but the page has already reserved <code>/vystavy</code> in the Czech canonical URL index. We’ll pick a different URL for the news item.</p><p>When someone opens the exhibition calendar, <code>PublicCmsRouteResolver</code> uses the language and path to find the module responsible for that URL and checks whether it’s available. If I call <code>currentRoute()</code> during the same request, I get the result of that lookup.</p><p>For each module I want to use on the public site, I register an implementation of <code>PublicCmsRouteHandlerInterface</code>. The handler checks that the requested translation is available and passes the data on for rendering.</p>',
            ],
        ],
        'koncept-preklad-a-publikace' => [
            'title' => 'Drafts, translations and publication',
            'blocks' => [
                '<p>The editor has published the Czech announcement and saved the English translation as a draft. They can still open both versions in the admin panel. The form gets the translations, record owner and tag suggestions from <code>CmsContentReadModel</code>. Each record also has a revision history.</p><p>For now, readers can only see the Czech announcement. <code>PublishedContentScope</code> determines which records meet the publication rules. I add the English version to the language switcher once it’s published and has a canonical URL of its own.</p>',
            ],
        ],
        'obsah-bez-vlastni-stranky' => [
            'title' => 'Content without a page',
            'blocks' => [
                '<p>In the book catalogue I want a short author biography below the summary. The editor keeps the biography in a separate record, but I only need to show it on book pages. With <code>canonicalUrlEnabled: false</code> on the Authors content type, I can publish the biography without generating a new URL.</p><p>What if some authors already had their own URLs? Those URLs stay reserved. I can’t edit them manually while the feature is off. In <a href="' . e($urls->path('ecosystem.cms-content-types')) . '#verejne-adresy">CMS Content Types</a> I show how a book can take its base path from the series it belongs to.</p>',
            ],
        ],
        'vlastni-modul' => [
            'title' => 'Custom modules',
            'blocks' => [
                '<p>When I write a catalogue module, I use <code>CmsContentDefinition</code> to specify the main table, the translation settings and the base path for each language. If books and authors share a table, I use <code>rootScope()</code> to select just the books.</p><p>With <code>CmsContentValueWriter</code> I can validate and save the ISBN and publication year in the same transaction as the rest of the record. If the base path depends on the series the editor selects, I supply an implementation of <code>CmsCanonicalRouteBaseProvider</code>. CMS Core checks and reserves the resulting URL.</p><p>My search results template needs a title and a link for each item. Through <code>PublishedContentInterface</code> I can read both, along with the ID, language and SEO fields, in the same way for <a href="' . e($urls->path('ecosystem.cms-page')) . '">pages</a>, <a href="' . e($urls->path('ecosystem.cms-news')) . '">news items</a> and <a href="' . e($urls->path('ecosystem.cms-content-types')) . '">custom content types</a>.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-core/instalace.txt'),
                ],
                '<p>Register <code>CmsCoreServiceProvider</code> in your application. CMS Core uses <code>PublicLocaleRegistryInterface</code> to find out which languages the site offers and <code>PublicModuleStateResolverInterface</code> to check module availability. Bind each interface to its implementation in the DI container. Then run the <a href="' . e($urls->path('documentation.migrations')) . '">migration</a> to create the canonical URL index in the database.</p>',
            ],
        ],
    ],
];
