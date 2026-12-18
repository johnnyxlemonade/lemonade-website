<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Query Builder',
    'intro' => 'When a reader selects a publisher, I need the same filter for the count above the list and the books on the page. If the queries disagree, the last page can be empty.',
    'links' => [
        [
            $urls->path('examples.book-selection'),
            'Example · Empty selection',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Database/QueryBuilder.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'podminka-jen-pro-aktivni-filtr' => [
            'title' => 'Applying an optional filter',
            'blocks' => [
                '<p>Here <code>$database</code> is the <code>Lemonade\\Framework\\Database\\Database</code> service. Calling <code>table()</code> returns a fresh <code>QueryBuilder</code>. Calling <code>where()</code> on it returns a copy with the new condition. The original stays unchanged.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">A PHP condition</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">The same filter with when()</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'A PHP condition',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/query-builder/podminka-jen-pro-aktivni-filtr.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'The same filter with when()',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/query-builder/podminka-jen-pro-aktivni-filtr-2.txt'),
                ],
                '</div></div><p>In both examples <code>$publisherId</code> is a validated ID or <code>null</code>. Forgetting to capture the result of <code>$query-&gt;where(...)</code> leaves all publishers in the list. With <code>when()</code> the callback must return the updated query too.</p>',
            ],
        ],
        'odkud-se-ctou-data' => [
            'title' => 'Choosing a data source',
            'blocks' => [
                '<p>From a model I use <code>$books-&gt;query()</code>. With a driver I can start with <code>QueryBuilder::make($driver)-&gt;from("books")</code>. Here <code>from()</code> and <code>table()</code> mean the same thing. For complex sources use <code>fromRaw()</code> with parameters or <code>fromSubquery()</code>.</p>',
            ],
        ],
        'stejne-nazvy-na-vice-strankach' => [
            'title' => 'Stable pagination for identical titles',
            'blocks' => [
                '<p>I count matching books first. Only the list needs a projection, ordering and a row limit. For identical titles, <code>id</code> breaks the tie.</p>',
                [
                    'file' => 'Page two',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/query-builder/stejne-nazvy-na-vice-strankach.txt'),
                ],
                '<p>With 23 matches the second page has three books. Pass the same limits to <code>getArray(20, 20)</code> directly. Use a separate <code>offset()</code> after <code>limit()</code>, which sets both values.</p>',
            ],
        ],
        'jaky-vysledek-potrebuji' => [
            'title' => 'Choosing a result shape',
            'blocks' => [
                '<p>For the detail page I need a row. A publisher dropdown only needs IDs and names.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">One row</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">One column</button><button type="button" aria-controls="files-3-1-file-2" aria-pressed="false">Form options</button><button type="button" aria-controls="files-3-1-file-3" aria-pressed="false">Export</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'One row',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'One column',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji-2.txt'),
                ],
                '</div><div id="files-3-1-file-2">',
                [
                    'file' => 'Form options',
                    'id' => 'files-3-1-code-2',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji-5.txt'),
                ],
                '</div><div id="files-3-1-file-3">',
                [
                    'file' => 'Export',
                    'id' => 'files-3-1-code-3',
                    'code' => $examples->load('documentation/query-builder/jaky-vysledek-potrebuji-4.txt'),
                ],
                '</div></div><p>Without its second argument <code>pluck()</code> returns a list. Use a unique key or later rows will overwrite earlier ones. Check existence with <code>exists()</code> or <code>doesntExist()</code>. For the driver result use <code>get()</code>, which may return a boolean.</p>',
            ],
        ],
        'kdyz-je-vyber-prazdny' => [
            'title' => 'Empty selections',
            'blocks' => [
                '<p>An empty publisher filter might mean everyone. An empty selection for export means no books. The difference matters because <code>whereIn()</code> drops the condition for an empty array.</p>',
                [
                    'file' => 'Export selected books',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/query-builder/kdyz-je-vyber-prazdny.txt'),
                ],
                '<p><code>whereNotIn()</code> behaves the same way. Decide what an empty selection means before building the query.</p>',
            ],
        ],
        'hledani-v-katalogu' => [
            'title' => 'Searching the catalog',
            'blocks' => [
                '<p>For autocomplete I match the beginning of a title. In a general search I let <code>whereLike()</code> match anywhere.</p>',
                [
                    'file' => 'Title prefix and year published',
                    'aria' => 'Title prefix and year of publication',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/query-builder/hledani-v-katalogu-3.txt'),
                ],
                '<dl class="field-types"><dt><code>whereLike()</code></dt><dd>Use after to append %, before to prepend it, or both (the default) to match anywhere. Use whereNotLike() to invert the condition.</dd><dt><code>where()</code></dt><dd>Include the operator in the first argument, such as “year &gt;=”. Pass multiple equalities as an associative array.</dd><dt><code>whereNull()</code></dt><dd>Tests for NULL. Use whereNotNull() for the opposite and whereBetween() or whereNotBetween() for ranges.</dd><dt><code>orWhere()</code></dt><dd>Appends an OR condition. Variants cover LIKE, IN, NULL and BETWEEN.</dd></dl><p>Both search alternatives must respect the publication filter. I put them in parentheses and pass values separately from the SQL.</p>',
                [
                    'file' => 'Book title or code',
                    'id' => 'sample5-4',
                    'code' => $examples->load('documentation/query-builder/hledani-v-katalogu-2.txt'),
                ],
                '<dl class="field-types"><dt><code>orWhereLike(), orWhereNotLike()</code></dt><dd>An alternative text match.</dd><dt><code>orWhereIn(), orWhereNotIn()</code></dt><dd>Include or exclude a list of values.</dd><dt><code>orWhereNull(), orWhereNotNull()</code></dt><dd>Match a missing or present value.</dd><dt><code>orWhereBetween(), orWhereNotBetween()</code></dt><dd>Match inside or outside a range.</dd><dt><code>orWhereInSubquery(), orWhereNotInSubquery()</code></dt><dd>Get the list from another query.</dd><dt><code>orWhereRaw()</code></dt><dd>Append a parameterized condition with OR.</dd></dl>',
            ],
        ],
        'spojovani-tabulek' => [
            'title' => 'Joining tables',
            'blocks' => [
                '<p>I want books without publishers too, so I use <code>LEFT JOIN</code>. The second variant shows a publisher’s name only if the publisher is active.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-6-1-file-0" aria-pressed="true">Two columns</button><button type="button" aria-controls="files-6-1-file-1" aria-pressed="false">Join condition</button></div><div id="files-6-1-file-0">',
                [
                    'file' => 'Two columns',
                    'id' => 'files-6-1-code-0',
                    'code' => $examples->load('documentation/query-builder/spojovani-tabulek.txt'),
                ],
                '</div><div id="files-6-1-file-1">',
                [
                    'file' => 'Join condition',
                    'id' => 'files-6-1-code-1',
                    'code' => $examples->load('documentation/query-builder/spojovani-tabulek-2.txt'),
                ],
                '</div></div><p>Moving <code>p.active = 1</code> into <code>WHERE</code> would drop books without a publisher. In <code>joinRaw()</code> values precede the join type. In <code>join()</code> the order is reversed. Pick column names for <code>select()</code> and <code>orderBy()</code> from an allowlist. Use <code>selectRaw()</code> for expressions or aliases.</p>',
            ],
        ],
        'kolik-knih-vydavatel-vydal' => [
            'title' => 'Counting books per publisher',
            'blocks' => [
                '<p>I want publishers with at least five published books. <code>where()</code> selects the books to count. <code>havingRaw()</code> filters the resulting groups.</p>',
                [
                    'file' => 'Counts by publisher',
                    'id' => 'sample7-1',
                    'code' => $examples->load('documentation/query-builder/kolik-knih-vydavatel-vydal.txt'),
                ],
                '<p>If the database supports aliases in <code>HAVING</code>, use <code>having()</code>, <code>havingIn()</code> or <code>havingBetween()</code>. Exclude values with <code>havingNotIn()</code> and <code>havingNotBetween()</code>. For distinct publishers use <code>select("publisher_id")-&gt;distinct()</code>.</p><p>Combine group conditions with <code>orHaving()</code> and <code>orHavingRaw()</code>. List and range variants include <code>orHavingIn()</code>, <code>orHavingNotIn()</code>, <code>orHavingBetween()</code> and <code>orHavingNotBetween()</code>.</p>',
            ],
        ],
        'poddotaz-misto-druhe-cesty-do-databaze' => [
            'title' => 'Subqueries in one round trip',
            'blocks' => [
                '<p>Rather than fetching IDs into PHP and sending them straight back, I can attach the query to the publishers table.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-8-1-file-0" aria-pressed="true">Publishers with books</button><button type="button" aria-controls="files-8-1-file-1" aria-pressed="false">Including book counts</button></div><div id="files-8-1-file-0">',
                [
                    'file' => 'Publishers with books',
                    'id' => 'files-8-1-code-0',
                    'code' => $examples->load('documentation/query-builder/poddotaz-misto-druhe-cesty-do-databaze.txt'),
                ],
                '</div><div id="files-8-1-file-1">',
                [
                    'file' => 'Including book counts',
                    'id' => 'files-8-1-code-1',
                    'code' => $examples->load('documentation/query-builder/poddotaz-misto-druhe-cesty-do-databaze-2.txt'),
                ],
                '</div></div><p>The first includes publishers with at least one book. The second reuses the count query. For exclusion use <code>whereNotInSubquery()</code> and check for <code>NULL</code> values in the subquery.</p><p><code>selectSubquery()</code> adds a scalar column and <code>fromSubquery()</code> uses a query as the row source. For joins use <code>joinSubquery()</code>, <code>joinSubqueryRaw()</code> and <code>leftJoinSubquery()</code>. With matching columns, <code>union()</code> removes duplicates and <code>unionAll()</code> keeps them.</p>',
            ],
        ],
        'zapis-a-zmeny-dat' => [
            'title' => 'Writing data',
            'blocks' => [
                '<p>I usually edit a single book through a <a href="' . e($urls->path('documentation.models')) . '">model</a>. With the builder I choose the writable columns and decide whether to update the timestamp myself.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-9-1-file-0" aria-pressed="true">Insert</button><button type="button" aria-controls="files-9-1-file-1" aria-pressed="false">Update</button><button type="button" aria-controls="files-9-1-file-2" aria-pressed="false">Download count</button></div><div id="files-9-1-file-0">',
                [
                    'file' => 'Insert',
                    'id' => 'files-9-1-code-0',
                    'code' => $examples->load('documentation/query-builder/zapis-a-zmeny-dat-4.txt'),
                ],
                '</div><div id="files-9-1-file-1">',
                [
                    'file' => 'Update',
                    'id' => 'files-9-1-code-1',
                    'code' => $examples->load('documentation/query-builder/zapis-a-zmeny-dat-5.txt'),
                ],
                '</div><div id="files-9-1-file-2">',
                [
                    'file' => 'Download count',
                    'id' => 'files-9-1-code-2',
                    'code' => $examples->load('documentation/query-builder/zapis-a-zmeny-dat-3.txt'),
                ],
                '</div></div><p>Without a condition <code>update()</code> and <code>delete()</code> return <code>false</code>. Direct <code>delete()</code> physically removes rows even when the model uses soft deletes. Adjust numeric values in the database with <code>increment()</code> or <code>decrement()</code>.</p>',
            ],
        ],
        'vice-radku-jednim-dotazem' => [
            'title' => 'Multiple rows in one statement',
            'blocks' => [
                '<p>The nightly import has a unique index on <code>source_id</code>. On a match I only want the title changed, preserving the editor’s text.</p>',
                [
                    'file' => 'MySQL and MariaDB',
                    'id' => 'sample10-1',
                    'code' => $examples->load('documentation/query-builder/vice-radku-jednim-dotazem-2.txt'),
                ],
                '<p>The two <code>upsert()</code> methods take different inputs. The builder takes rows and columns to overwrite. The <a href="' . e($urls->path('documentation.models')) . '#podle-ceho-knihu-poznam">model</a> takes one row and a lookup column.</p><p>Use <code>batchInsert()</code> to insert a batch and <code>batchUpdate($rows, "source_id")</code> to update existing rows. Keep insert keys in the same order. <code>insertOrIgnore()</code> generates <code>INSERT IGNORE</code> and <code>upsert()</code> uses <code>ON DUPLICATE KEY UPDATE</code>. Both forms are specific to MySQL and MariaDB.</p>',
            ],
        ],
        'zamykani-radku' => [
            'title' => 'Row locks',
            'blocks' => [
                '<p>When a write depends on a read, keep both in one <a href="' . e($urls->path('documentation.transactions')) . '">transaction</a> on the same connection. Use <code>lockForUpdate()</code> for updates and <code>sharedLock()</code> for shared locks. They add <code>FOR UPDATE</code> or <code>LOCK IN SHARE MODE</code>. Check dialect support first.</p>',
            ],
        ],
    ],
];
