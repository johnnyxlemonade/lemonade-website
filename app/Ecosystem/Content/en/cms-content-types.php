<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Content Types',
    'intro' => 'When I add a Publisher field to the catalogue, I want to pick a publisher on the book form and filter the book list by that publisher. I can set up both in the admin panel. There are 15 field types to choose from, including relationships and repeatable groups. I also decide who can edit books and who can publish them.',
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
                '<p>Try it in the <a href="' . e($urls->path('architecture')) . '#modul">sample catalogue</a>. Add the Publisher field, choose a publisher for one of the books and save it. Then filter the list by that publisher.</p><p>Along with the publisher, I want to record the ISBN, year of publication, cover and authors. What happens when a book has five authors and three of them are already in the catalogue?</p><p>I set up two content types in the admin panel, Publications and Authors. I can then select the authors in the order they appear on the cover. When I update someone’s biography, the change shows up on every book page that uses it. Chapters belong to a particular book, so I use a <a href="#opakovatelne-skupiny">repeatable group</a> for those.</p><p>Once I activate a type, it appears in the Content menu with its own list and entry form. I set its position in the menu in the type settings. On the public site, the application decides which data to load and which template to use.</p>',
            ],
        ],
        'editor-poli' => [
            'title' => 'Field editor',
            'blocks' => [
                '<p>A four-digit year hardly needs a whole row. I drag it next to the ISBN and give it four of the twelve columns, leaving eight for the ISBN. The summary gets the full width of the next row.</p><p>As the form grows, I split it into tabs such as Book details, Excerpt and Downloads. I can move entire rows between tabs without touching the stored values or changing the website templates.</p><p>I can edit the label, add a hint and set CSS classes or a custom HTML ID. The field key stays fixed after the first save. If I change the label from “Year” to “Year of publication”, I still use <code>year</code> in PHP.</p>',
            ],
        ],
        'typy-poli' => [
            'title' => 'Field types',
            'blocks' => [
                '<p>The publication year and the page count are both whole numbers. In the template I tell them apart by their keys, <code>year</code> and <code>page_count</code>. In the editor I pick the same field type for both, <code>integer</code>.</p><dl class="field-types"><dt><code>text</code></dt><dd>A single line of text. I use this for ISBNs to keep the hyphens and any leading zeros.</dd><dt><code>textarea</code></dt><dd>Several lines of plain text, such as a short summary.</dd><dt><code>richtext</code></dt><dd>Formatted text. HTML tags don’t count towards the length limit.</dd><dt><code>integer</code></dt><dd>A whole number for the year of publication or the page count.</dd><dt><code>decimal</code></dt><dd>A decimal number. For prices I can set the precision to two decimal places.</dd><dt><code>boolean</code></dt><dd>A yes/no switch for a label such as “Out of print”.</dd><dt><code>date</code></dt><dd>A date without a time, such as the release date.</dd><dt><code>datetime</code></dt><dd>A date and time. For an author reading, I want to know what time it starts as well as the day.</dd><dt><code>select</code></dt><dd>A choice from an ordered list, such as hardback or paperback.</dd><dt><code>image</code></dt><dd>One image, typically the book cover.</dd><dt><code>gallery</code></dt><dd>Scans of selected pages. The editor can rearrange them.</dd><dt><code>file</code></dt><dd>A single download, such as a sample chapter in PDF format.</dd><dt><code>files</code></dt><dd>Several files in one field, such as the maps that accompany a book.</dd><dt><code>relation</code></dt><dd>A link to one or more records of another type. This is how I select the authors of a book.</dd><dt><code>repeater</code></dt><dd>A set of fields the editor fills in for each chapter.</dd></dl>',
            ],
        ],
        'kontrola-hodnot-a-preklady' => [
            'title' => 'Validation and translations',
            'blocks' => [
                '<p>An editor has the cover and summary but is still waiting for the ISBN. They can save the book as a draft even if I’ve made the ISBN mandatory for publication. I can also limit text length, set upper and lower bounds for numbers and dates, and arrange the options in a select field. I can pick one of those options as the default.</p><p>I tick “Translate value” for the summary. That lets the editor write a Czech summary and an English one for the same edition while entering the publication year just once. Switching between shared and translated values requires a migration if the field already contains data.</p><p>I can require unique values for <code>text</code>, <code>integer</code>, <code>decimal</code>, <code>date</code>, <code>datetime</code> and <code>select</code> fields. For translated fields the check runs separately in each language. I share the ISBN across translations, so the check covers the entire Publications catalogue.</p><p>When I get a warning that an ISBN is already in use, I check the drafts and the trash too. Both still reserve any ISBN entered. When I enable this check, the system first looks for duplicates in the existing records. The default value for a unique field must be empty.</p>',
            ],
        ],
        'relace-mezi-zaznamy' => [
            'title' => 'Relationships between records',
            'blocks' => [
                '<p>For this catalogue I only need one publisher per book. For authors I allow multiple records and set the order for each book. All translations of a book share those links. The target type and the editor’s permissions determine which records they can choose from.</p><p>I can change the target type only after removing all existing links from the field. If I decide to allow just one author per book, I first have to go through the books with multiple authors and leave at most one link on each.</p><p>On a book page I want the authors. On an author’s page I want the books they wrote. I use <code>related()</code> for the first query and <code>referencing()</code> for the second. Here the type key is <code>publication</code> and the field key is <code>authors</code>. The author’s books come back twelve at a time.</p>',
                [
                    'file' => 'Relationships in both directions',
                    'id' => 'sample4-3',
                    'code' => $examples->load('ecosystem/cms-content-types/relace-mezi-zaznamy.txt'),
                ],
                '<p>For a page of books I use <code>relatedForRecords()</code> to load all their authors in one go. If I only need the author IDs, I use <code>relatedIdsForRecords()</code>.</p>',
            ],
        ],
        'opakovatelne-skupiny' => [
            'title' => 'Repeatable groups',
            'blocks' => [
                '<p>For the table of contents I want a title, a short description and a page range for each chapter. I define those three fields once. The editor adds an entry for each chapter and can remove entries or drag them into a different order.</p><p>Each entry can have 1 to 20 fields of type <code>text</code>, <code>textarea</code> or <code>richtext</code>. A book with thirty chapters fits just fine. Each entry still has only three fields. I decide which fields are required and which need translating. Here I translate the chapter title and share the page range across languages.</p><p>I gave the group the key <code>chapters</code>, so in PHP I can get the chapters with <code>$record-&gt;getRepeatedField(\'chapters\')</code>. If I archive the description field later, the descriptions already entered stay in storage.</p>',
            ],
        ],
        'media-stitky-a-seo' => [
            'title' => 'Media, tags and SEO',
            'blocks' => [
                '<p>For Publications I enable the main image for the cover and the gallery for scanned pages. I want to link straight to the sample chapter from the template, so I give the PDF its own field, <code>sample</code>. The editor can add other files as attachments. Each content type can also have its own localised tags.</p><p>Public URLs, SEO and display settings each have their own switch. A record title can be up to 255 characters long. For search engines the editor can supply a separate title of up to 180 characters, a description and keywords.</p><p>Editors can feature a book and choose whether to show the author, publication date, main image, tags, reading time and sharing buttons. The website template decides how to present them.</p>',
            ],
        ],
        'verejne-adresy' => [
            'title' => 'Public URLs',
            'blocks' => [
                '<p>For the Czech edition of Dějiny Děčína I want the URL <code>/publikace/dejiny-decina</code>. I set the base path to <code>publikace</code> for Czech and <code>publications</code> for English. If a book only needs to appear in a list, I can publish it without giving it a URL of its own.</p><p>For a book in a series, I can use a single relationship to the series to build the base path. If the Sever series lives at <code>/edice/sever</code>, the second volume can have the URL <code>/edice/sever/dil-2</code>.</p><p>What if I’m adding the English translation of volume two and the series only has a Czech URL? I need an active canonical URL for the series in English first. The Czech URL won’t serve as a fallback. The editor also checks for circular dependencies between base paths.</p><p>Changing the base path affects new URLs. Links to books already in the catalogue stay as they are. If I turn off public URLs, I can’t create new ones or edit existing ones by hand. Previously reserved URLs remain reserved.</p>',
            ],
        ],
        'opravneni-a-historie' => [
            'title' => 'Permissions and history',
            'blocks' => [
                '<p>An editor can add books to the catalogue without access to the form definition. I can let them create books and edit their own entries while only allowing them to select existing authors. I can also limit viewing, publishing, deleting and restoring to records they own.</p><p>In the list I can pull up just the Czech drafts for a particular publisher. The filters cover language, publication status, field values and relationships. Transferring a record to another owner requires a separate permission.</p><p>The history shows whether someone edited a translation, published a record, reverted it to a draft or changed its owner. A book I restore from the trash comes back as a draft. If I restore a whole content type, I have to activate it again.</p>',
            ],
        ],
        'vypis-a-vyhledavani' => [
            'title' => 'Lists and search',
            'blocks' => [
                '<p>On the website I use <code>PublishedRecordReadModel</code> to load published books in the language selected by <code>PublicLocaleResolution</code>. This example searches book titles, summaries and author names. I’m interested in books published from 2020 to 2025, so I use <code>collection()</code> to fetch the first twelve matches, sorted by year with the newest first.</p>',
                [
                    'file' => 'Searching the catalog',
                    'id' => 'sample9-1',
                    'code' => $examples->load('ecosystem/cms-content-types/vypis-a-vyhledavani.txt'),
                ],
                '<p>I use <code>filters</code> to match field values and <code>relations</code> to filter by the IDs of linked records. To find books that still have no author assigned, I use <code>relationPresence</code>. I can also narrow the results by tag or pass a list of <code>recordIds</code>. An empty list returns no results.</p><p>If all I need is the IDs, I call <code>selectIds()</code>. When the results include both books and authors, I pass their types and IDs to <code>recordsForTypes()</code> to load the records.</p>',
            ],
        ],
        'nahled-a-detail' => [
            'title' => 'Previews and full records',
            'blocks' => [
                '<p>For text-only search results I use <code>summaries()</code>. It loads the fields I ask for, including repeatable groups, and skips media and tags. On the home page I want three books with their covers, so I ask for the year, summary and thumbnail for each one.</p>',
                [
                    'file' => 'Three books with covers',
                    'id' => 'sample10-1',
                    'code' => $examples->load('ecosystem/cms-content-types/nahled-a-detail.txt'),
                ],
                '<p>I can pass the same field selection to <code>collection()</code> and <code>others()</code>. When a reader opens a book page, I use <code>record()</code> to load the complete record with its gallery, attachments and tags. If the record isn’t publicly available, I get <code>null</code>.</p><p>For the language switcher, <code>languageAlternatives()</code> gives me the URLs of the published translations. For the sitemap I need the URL and the last modification time of each page. I get both from <code>sitemapEntries()</code>.</p>',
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
                '<p>CMS Content Types requires Lemonade Framework <code>^2.0</code>, <a href="' . e($urls->path('ecosystem.admin-platform')) . '">Admin Platform</a> <code>^2.0</code> and <a href="' . e($urls->path('ecosystem.cms-core')) . '">CMS Core</a> <code>^2.0</code>. After installation, run the migrations, sync permissions and publish the admin assets.</p><p>Open the type editor at <code>&lt;admin-base&gt;/cms/content-types</code>. You’ll need both <code>cms.content-types.view</code> and <code>cms.content-types.manage_definitions</code>. Assign permissions for working with records separately for each content type.</p><p>The admin panel and the public site share the definitions loaded during a request. If you use a file cache across multiple application instances, they all need write access to the same storage. Saving changes in the editor invalidates the definition catalogue. The next read checks the definition revisions.</p>',
            ],
        ],
    ],
];
