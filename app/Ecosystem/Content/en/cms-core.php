<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Core',
    'intro' => 'Shared rules for drafts, translated content and public URLs across pages, news and custom content types.',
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
                '<p>A page and a news post can share a title. Only one record can reserve <code>/vystavy</code> in the Czech canonical URL index.</p><p><code>PublicCmsRouteResolver</code> checks the language, path and module availability. It shares the lookup result with <code>currentRoute()</code> within the request.</p><p>Register a separate <code>PublicCmsRouteHandlerInterface</code> for each supported module. It checks the requested translation and supplies data for rendering.</p>',
            ],
        ],
        'koncept-preklad-a-publikace' => [
            'title' => 'Drafts, translations and publication',
            'blocks' => [
                '<p>Each record has an owner and revision history. Editors can publish Czech text while the English translation stays in draft. <code>CmsContentReadModel</code> supplies translations, ownership and tag suggestions.</p><p>On the public site <code>PublishedContentScope</code> determines which records meet publication rules. The language switcher can offer available translations with canonical URLs.</p>',
            ],
        ],
        'obsah-bez-vlastni-stranky' => [
            'title' => 'Content without a page',
            'blocks' => [
                '<p>A biography can appear on a book page without having a page of its own. With <code>canonicalUrlEnabled: false</code> you can publish records without generating URLs.</p><p>Existing reservations remain. You can’t edit URLs manually while the feature is disabled. See <a href="' . e($urls->path('ecosystem.cms-content-types')) . '#verejne-adresy">CMS Content Types</a> for paths derived from a related record.</p>',
            ],
        ],
        'vlastni-modul' => [
            'title' => 'Custom modules',
            'blocks' => [
                '<p>In <code>CmsContentDefinition</code> a module defines the main table, translations and base path per language. When types share a table, <code>rootScope()</code> restricts the selection to the relevant records.</p><p>Validate and store custom fields through <code>CmsContentValueWriter</code> in the record’s transaction. Supply <code>CmsCanonicalRouteBaseProvider</code> for dynamic paths. CMS Core checks and reserves the resulting URL.</p><p>With <code>PublishedContentInterface</code> templates can read the ID, title, language, URL and SEO fields consistently across <a href="' . e($urls->path('ecosystem.cms-page')) . '">pages</a>, <a href="' . e($urls->path('ecosystem.cms-news')) . '">news</a> and <a href="' . e($urls->path('ecosystem.cms-content-types')) . '">custom types</a>.</p>',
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
                '<p>Register <code>CmsCoreServiceProvider</code>. Bind <code>PublicLocaleRegistryInterface</code> and <code>PublicModuleStateResolverInterface</code> to implementations that provide languages and module status. A <a href="' . e($urls->path('documentation.migrations')) . '">migration</a> creates the URL index.</p>',
            ],
        ],
    ],
];
