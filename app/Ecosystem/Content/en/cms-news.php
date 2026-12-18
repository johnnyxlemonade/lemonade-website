<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS News',
    'intro' => 'Schedule news posts, recommend articles and attach tags and media. Display recent news or a paginated archive.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-cms-news',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'vydani-clanku' => [
            'title' => 'Publishing an article',
            'blocks' => [
                '<p>A Czech article scheduled for Monday at 8 a.m. stays out of public lists until then. Its English version can remain a draft. Each language needs a published translation, a release date that has arrived and an active canonical URL.</p><p>Editors can enter an introduction, article body, author and SEO information. The main image, gallery and downloads are available separately.</p>',
            ],
        ],
        'uvodni-stranka-a-souvisejici-zpravy' => [
            'title' => 'Home page and related stories',
            'blocks' => [
                '<p>For the home page <code>latest()</code> fetches recent news without a count query. <code>recommended()</code> returns editor picks. Below an article use <code>others()</code> to exclude the story being read.</p>',
                [
                    'file' => 'Short lists',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-news/uvodni-stranka-a-souvisejici-zpravy.txt'),
                ],
                '<p>All three lists accept a tag filter. Using <code>latest()</code> with <code>recommended()</code> can show a newly featured article in both lists.</p>',
            ],
        ],
        'archiv-aktualit' => [
            'title' => 'News archive',
            'blocks' => [
                '<p>The paginated list from <code>PublishedNewsReadModel</code> supports publication date, tag, search and featured status. Here the archive selects 2026 articles, newest first.</p>',
                [
                    'file' => 'Filtering by date and tag',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-news/archiv-aktualit.txt'),
                ],
                '<p>Parameters in <code>getPagination()</code> preserve the selected tag and search term across pages. <code>$page-&gt;getItems()</code> returns records for the current page.</p>',
            ],
        ],
        'detail-a-jazykove-verze' => [
            'title' => 'Article details and translations',
            'blocks' => [
                '<p><code>record($articleId, $locale)</code> returns a published article or <code>null</code>. Templates can respect editor preferences for author, date, main image, reading time, tags and sharing.</p><p><code>languageAlternatives()</code> supplies translation URLs. For the sitemap <code>sitemapEntries()</code> returns public URLs with modification times.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-news/instalace.txt'),
                ],
                '<p>Run migrations and synchronize permissions after installation. Once you <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publish the admin assets</a> and assign permissions, editors can manage news at <code>&lt;admin-base&gt;/cms/news</code>.</p>',
            ],
        ],
    ],
];
