<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Content Types',
    'intro' => 'Design forms and decide who can edit and publish records. Choose from 15 field types, including relationships and repeatable groups.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-cms-content-types',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'katalog-publikaci' => [
            'title' => 'Book catalog',
            'blocks' => [
                '<p>In the <a href="' . e($urls->path('architecture')) . '#modul">interactive example</a> add a field and use it immediately in the editor and list.</p><p>A book has an ISBN, publication year, cover and several authors. An author may write several books. Create separate types for books and authors, then link authors in cover order.</p><p>Edit an author’s biography once and every linked book gets the change. Chapters belong to a single book, so I use a <a href="#opakovatelne-skupiny">repeatable group</a>.</p><p>Each active type has a Content menu entry, list and form. Administrators control the order. The public application chooses the data and template.</p>',
            ],
        ],
        'editor-poli' => [
            'title' => 'Field editor',
            'blocks' => [
                '<p>Build forms row by row. Drag fields into place and set widths in twelfths. ISBN can take eight columns and the year four, with a full-width summary below.</p><p>Split a long form into tabs such as Book details, Excerpt and Downloads. Moving a field between tabs leaves stored values and the website’s access to them intact.</p><p>Edit the label, hint, CSS classes and HTML ID. The key stays fixed after the first save. Change “Year” to “Year published” and templates still use <code>year</code>.</p>',
            ],
        ],
        'typy-poli' => [
            'title' => 'Field types',
            'blocks' => [
                '<p>These names identify field types. Give each field a key of its own. For instance, <code>year</code> and <code>page_count</code> can both use <code>integer</code>.</p><dl class="field-types"><dt><code>text</code></dt><dd>A single line. Preserves leading zeros and hyphens in an ISBN.</dd><dt><code>textarea</code></dt><dd>A multiline plain text summary.</dd><dt><code>richtext</code></dt><dd>Formatted text. HTML tags don’t count toward the length limit.</dd><dt><code>integer</code></dt><dd>A whole number for a publication year or page count.</dd><dt><code>decimal</code></dt><dd>Decimal values with configurable precision, such as two places for prices.</dd><dt><code>boolean</code></dt><dd>A yes/no switch for “Out of print”.</dd><dt><code>date</code></dt><dd>A calendar date without a time, such as the release date.</dd><dt><code>datetime</code></dt><dd>A date and time for an author reading.</dd><dt><code>select</code></dt><dd>Ordered choices, such as paperback or hardcover.</dd><dt><code>image</code></dt><dd>One image for a book cover.</dd><dt><code>gallery</code></dt><dd>Scans of selected pages. Editors can reorder them.</dd><dt><code>file</code></dt><dd>One download, such as a PDF chapter.</dd><dt><code>files</code></dt><dd>Several files in one field, for example accompanying maps.</dd><dt><code>relation</code></dt><dd>One or more linked records of another type, such as authors.</dd><dt><code>repeater</code></dt><dd>A group of fields repeated for each chapter title and description.</dd></dl>',
            ],
        ],
        'kontrola-hodnot-a-preklady' => [
            'title' => 'Validation and translations',
            'blocks' => [
                '<p>Set text lengths, numeric bounds and earliest and latest dates. For selects, define options, their order and an optional default. Drafts may omit fields required for publication.</p><p>A summary can vary by language while the publication year stays shared. “Translate value” controls field content. Changing how existing translations are stored requires a migration.</p><p>You can enforce uniqueness for <code>text</code>, <code>integer</code>, <code>decimal</code>, <code>date</code>, <code>datetime</code> and <code>select</code>. Translated values are checked per language. A shared ISBN is checked across all books.</p><p>Drafts and trashed records still reserve nonempty values. Enabling uniqueness checks existing data first. Unique fields can’t have a nonempty default.</p>',
            ],
        ],
        'relace-mezi-zaznamy' => [
            'title' => 'Relationships between records',
            'blocks' => [
                '<p>A publisher needs one link. Authors need multiple ordered links. Relationships are shared across languages. Available choices depend on the target type and editor permissions.</p><p>You can’t change the target type while links exist. Switch from multiple authors to one only when every book has at most one link.</p><p>On a book page <code>related()</code> loads its authors. In reverse <code>referencing()</code> returns a page of books by the selected author. The publication type key is <code>publication</code> and the authors field key is <code>authors</code>.</p>',
                [
                    'file' => 'Relationships in both directions',
                    'id' => 'sample4-3',
                    'code' => $examples->load('ecosystem/cms-content-types/relace-mezi-zaznamy.txt'),
                ],
                '<p>For a whole page of books, load authors together with <code>relatedForRecords()</code>. For IDs alone use <code>relatedIdsForRecords()</code>.</p>',
            ],
        ],
        'opakovatelne-skupiny' => [
            'title' => 'Repeatable groups',
            'blocks' => [
                '<p>A table of contents repeats a chapter title, description and page range. Editors can add, remove and drag chapters into order.</p><p>A group contains 1–20 fields of type <code>text</code>, <code>textarea</code> or <code>richtext</code>. The limit applies to fields per item. Translate chapter titles while sharing page ranges.</p><p>For group key <code>chapters</code>, read items with <code>$record-&gt;getRepeatedField(\'chapters\')</code>. Archiving an inner field preserves its previous values.</p>',
            ],
        ],
        'media-stitky-a-seo' => [
            'title' => 'Media, tags and SEO',
            'blocks' => [
                '<p>Enable a main image, gallery, attachments and localized tags per type. Add dedicated fields too. The cover can be the main image while <code>sample</code> holds a PDF chapter.</p><p>Public URLs, SEO and display options have separate switches. Set a search title, description and keywords. Record titles allow 255 characters and SEO titles 180.</p><p>Editors can feature a record and choose whether to show the author, publication date, main image, tags, reading time and sharing controls. The site template decides how to present them.</p>',
            ],
        ],
        'verejne-adresy' => [
            'title' => 'Public URLs',
            'blocks' => [
                '<p>A book can appear at <code>/publikace/dejiny-decina</code>. Configure <code>publikace</code> as the Czech base path and <code>publications</code> for English. A published record can also appear only in lists without its own URL.</p><p>A volume can derive its base path from a single relationship to a series. A series at <code>/edice/sever</code> might give a volume the URL <code>/edice/sever/dil-2</code>.</p><p>The series needs an active canonical URL in the same language. A Czech URL can’t replace a missing English one. The system also checks for circular base paths.</p><p>Changes to the base path apply to new URLs. Existing ones stay put. Disabling public URLs prevents edits and preserves reservations.</p>',
            ],
        ],
        'opravneni-a-historie' => [
            'title' => 'Permissions and history',
            'blocks' => [
                '<p>Separate type design from record management. Allow editors to create and edit books without publishing them. Limit editing, deletion and restoration to their own records if needed.</p><p>Filter lists by language, publication status, field values and relationships. Transferring ownership requires separate permission.</p><p>History distinguishes translation edits, publication, reverting to draft and ownership changes. Restored records return as drafts. Restored content types start inactive.</p>',
            ],
        ],
        'vypis-a-vyhledavani' => [
            'title' => 'Lists and search',
            'blocks' => [
                '<p><code>PublishedRecordReadModel</code> uses the language from <code>PublicLocaleResolution</code>. The <code>collection()</code> method returns a page of published records. Search titles and author names together and narrow results by year.</p>',
                [
                    'file' => 'Searching the catalog',
                    'id' => 'sample9-1',
                    'code' => $examples->load('ecosystem/cms-content-types/vypis-a-vyhledavani.txt'),
                ],
                '<p><code>filters</code> matches field values and <code>relations</code> filters by related IDs. Use <code>relationPresence</code> to find books without a relationship. Restrict results with <code>recordIds</code>. An empty list returns no results.</p><p><code>selectIds()</code> returns IDs only. For mixed search results <code>recordsForTypes()</code> loads records by type and ID.</p>',
            ],
        ],
        'nahled-a-detail' => [
            'title' => 'Previews and full records',
            'blocks' => [
                '<p>For text-only results <code>summaries()</code> loads selected values, including repeaters, and omits media. For a card select only the fields and thumbnail you need.</p>',
                [
                    'file' => 'Three books with covers',
                    'id' => 'sample10-1',
                    'code' => $examples->load('ecosystem/cms-content-types/nahled-a-detail.txt'),
                ],
                '<p><code>collection()</code> and <code>others()</code> accept the same field selection. For a full page use <code>record()</code>. It returns the record with its gallery, attachments and tags or <code>null</code> if unavailable publicly.</p><p><code>languageAlternatives()</code> provides published translation URLs for the language switcher. Use <code>sitemapEntries()</code> for sitemap URLs and modification times.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-content-types/instalace.txt'),
                ],
                '<p>Requires Lemonade Framework <code>^1.0</code>, <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> <code>^1.2</code> and <a href="' . e($urls->path('ecosystem.cms-core')) . '">CMS Core</a> <code>^1.1</code>. After installation run migrations, synchronize permissions and publish admin assets.</p><p>Open the type editor at <code>&lt;admin-base&gt;/cms/content-types</code>. It requires <code>cms.content-types.view</code> and <code>cms.content-types.manage_definitions</code>. Assign record permissions separately for each type.</p><p>The admin panel and website share definitions within a request. With file caching, all instances need the same writable store. Saving changes invalidates the catalog. The next read checks definition revisions.</p>',
            ],
        ],
    ],
];
