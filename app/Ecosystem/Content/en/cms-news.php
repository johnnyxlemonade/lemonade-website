<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS News',
    'intro' => 'I show the five latest stories on the home page. If we publish five more this week, the exhibition announcement drops off the page even though opening night is still a month away. That’s why I leave room for the editors’ picks alongside the latest news.',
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
                '<p>On Friday I write the announcement in the admin panel and schedule it for 8 a.m. on Monday. It won’t appear in the Czech news page until then. I can leave the English translation as a draft. For each language, CMS News checks the publication status, the scheduled date and time, and whether the translation has an active canonical URL.</p><p>I put the date and venue in the summary. Along with the article itself, I can fill in the author and SEO fields. I use the poster as the main image, attach the programme as a download and add photos to the gallery after opening night.</p>',
            ],
        ],
        'uvodni-stranka-a-souvisejici-zpravy' => [
            'title' => 'Home page and related stories',
            'blocks' => [
                '<p>I use <code>latest()</code> to fetch the five most recent stories. It skips the extra query to count the articles, which I only need for pagination in the archive. Next to those stories I show up to three editors’ picks from <code>recommended()</code>. Below the announcement I want four more stories about exhibitions. I pass the tag to <code>others()</code> along with the ID of the announcement so it leaves out the story the reader just finished.</p>',
                [
                    'file' => 'Short lists',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-news/uvodni-stranka-a-souvisejici-zpravy.txt'),
                ],
                '<p>I can filter all three lists by tag. There’s one catch on the home page. If an editor recommends the announcement as soon as it goes live, both <code>latest()</code> and <code>recommended()</code> can return it.</p>',
            ],
        ],
        'archiv-aktualit' => [
            'title' => 'News archive',
            'blocks' => [
                '<p>The archive is where I need pagination. Here I use <code>PublishedNewsReadModel</code> to fetch articles published in 2026, newest first, twelve to a page. Readers can pick a tag and enter a search term. I can also limit the results to articles the editors have recommended.</p>',
                [
                    'file' => 'Filtering by date and tag',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-news/archiv-aktualit.txt'),
                ],
                '<p>If I select the “Exhibitions” tag and search for “Děčín”, I still want to see exhibitions in Děčín when I go to page two. I pass the tag and search term to <code>getPagination()</code> so both end up in the pagination links. I get the articles for the current page from <code>$page-&gt;getItems()</code>.</p>',
            ],
        ],
        'detail-a-jazykove-verze' => [
            'title' => 'Article details and translations',
            'blocks' => [
                '<p>After 8 a.m. on Monday, <code>record($articleId, $locale)</code> returns the announcement in Czech. For English it returns <code>null</code> while the translation is still a draft. In the template I use the article settings to decide whether to show the author, publication date, main image, reading time, tags and sharing buttons.</p><p>I get the links for the language switcher from <code>languageAlternatives()</code>. Once the editors publish the English translation, I can link straight to it. For the sitemap I use <code>sitemapEntries()</code> to get each public URL and the time it was last modified.</p>',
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
                '<p>After installing the package, run the migrations, sync permissions and <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publish the admin assets</a>. Then give your editors permission to manage news. They’ll find the module at <code>&lt;admin-base&gt;/cms/news</code>.</p>',
            ],
        ],
    ],
];
