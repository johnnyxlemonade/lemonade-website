<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Models and persistence',
    'intro' => 'Monday’s import brings in a typo. An editor fixes it on Tuesday. What happens when I import the same book on Wednesday?',
    'links' => [
        [
            $urls->path('examples.book-import'),
            'Example · Nightly import',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Database/Model.php',
            'Source on GitHub',
        ],
    ],
    'sections' => [
        'povolena-pole' => [
            'title' => 'Allowed fields',
            'blocks' => [
                '<p>My application knows a book by <code>id</code>. The supplier sends it as <code>source_id</code>. Each identifier has its place.</p>',
                [
                    'file' => 'app/Models/Book.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/models/Book.php.txt'),
                ],
                '<p>Here <code>$books</code> is an instance of <code>Book</code>. The container injects <code>DatabaseDriverInterface</code> into its constructor. The model represents the table and returns a book as an array.</p><p>An empty <code>allowedFields</code> lets all fields through. I pick only the code and title from external data. A writable publication flag shouldn’t automatically become supplier-controlled.</p>',
            ],
        ],
        'cteni-z-modelu' => [
            'title' => 'Reading through a model',
            'blocks' => [
                '<p>The editor knows our ID and the importer knows the supplier’s code. Both lookups return one row or <code>null</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Details</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Selected books</button><button type="button" aria-controls="files-1-1-file-2" aria-pressed="false">Counts</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Details',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/models/cteni-z-modelu.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Selected books',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/models/cteni-z-modelu-2.txt'),
                ],
                '</div><div id="files-1-1-file-2">',
                [
                    'file' => 'Counts',
                    'id' => 'files-1-1-code-2',
                    'code' => $examples->load('documentation/models/cteni-z-modelu-3.txt'),
                ],
                '</div></div><p><code>all()</code> loads all available rows. <code>findMany([])</code> returns an empty array. Watch out for <code>where()</code> on the model, which already returns results. To keep chaining joins or ordering, start with <code>query()</code> or <code>builder()</code>.</p>',
                [
                    'file' => 'Books ordered by title',
                    'id' => 'sample1-3',
                    'code' => $examples->load('documentation/models/cteni-z-modelu-4.txt'),
                ],
            ],
        ],
        'prvni-a-opakovany-import' => [
            'title' => 'Initial and repeat imports',
            'blocks' => [
                '<p>The database has a unique index on <code>source_id</code>. Monday’s file has an extra “l”. The initial import saves the title exactly as received.</p>',
                [
                    'file' => 'Monday’s import',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/models/prvni-a-opakovany-import-2.txt'),
                ],
                '<p>The first argument should contain only stable identifying fields. Including the title would stop the lookup matching after an editor corrects it.</p>',
            ],
        ],
        'kdo-rozhoduje-o-nazvu' => [
            'title' => 'Who controls the title?',
            'blocks' => [
                '<p>Wednesday brings the same file. Should the editor or the supplier have the final say?</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Keep the editor’s change</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Use the supplier’s title</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Keep the editor’s change',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/models/kdo-rozhoduje-o-nazvu-3.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Use the supplier’s title',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/models/kdo-rozhoduje-o-nazvu-4.txt'),
                ],
                '</div></div><p><code>firstOrCreate()</code> ignores the second argument on a match. <code>updateOrCreate()</code> updates the book and reads it back. Both return the record. I still rely on a unique index for concurrent imports.</p>',
            ],
        ],
        'podle-ceho-knihu-poznam' => [
            'title' => 'Identifying a book',
            'blocks' => [
                '<p>I generally know whether a form creates or edits a book. Calling <code>insert()</code> or <code>update()</code> directly also makes the return type clearer.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-4-1-file-0" aria-pressed="true">New book</button><button type="button" aria-controls="files-4-1-file-1" aria-pressed="false">Edit</button><button type="button" aria-controls="files-4-1-file-2" aria-pressed="false">Shared form</button><button type="button" aria-controls="files-4-1-file-3" aria-pressed="false">Supplier key</button></div><div id="files-4-1-file-0">',
                [
                    'file' => 'New book',
                    'id' => 'files-4-1-code-0',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-5.txt'),
                ],
                '</div><div id="files-4-1-file-1">',
                [
                    'file' => 'Edit',
                    'id' => 'files-4-1-code-1',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-6.txt'),
                ],
                '</div><div id="files-4-1-file-2">',
                [
                    'file' => 'Shared form',
                    'id' => 'files-4-1-code-2',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-7.txt'),
                ],
                '</div><div id="files-4-1-file-3">',
                [
                    'file' => 'Supplier key',
                    'id' => 'files-4-1-code-3',
                    'code' => $examples->load('documentation/models/podle-ceho-knihu-poznam-8.txt'),
                ],
                '</div></div><p>For a missing primary key, <code>null</code> or an empty string, <code>save()</code> calls <code>insert()</code>. Otherwise it passes the ID to <code>update()</code> without first checking existence. A successful <code>update()</code> can still affect zero rows.</p><p><code>insert()</code> returns an ID or <code>null</code>. If the driver confirms the insert but provides no ID, the result is <code>0</code>. I compare strictly against <code>null</code>.</p><p>With a primary key <code>upsert()</code> uses <code>save()</code>. With a different key it checks existing rows, including deleted ones. For one SQL statement use <a href="' . e($urls->path('documentation.query-builder')) . '#vice-radku-jednim-dotazem">Query Builder’s upsert()</a>.</p>',
            ],
        ],
        'kdo-a-kdy-knihu-upravil' => [
            'title' => 'Tracking who changed a book and when',
            'blocks' => [
                '<p>I enable timestamps in the model and set the signed-in editor’s ID before saving. Forms don’t need to supply the time.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-5-1-file-0" aria-pressed="true">In the Book model</button><button type="button" aria-controls="files-5-1-file-1" aria-pressed="false">When saving</button></div><div id="files-5-1-file-0">',
                [
                    'file' => 'In the Book model',
                    'id' => 'files-5-1-code-0',
                    'code' => $examples->load('documentation/models/kdo-a-kdy-knihu-upravil.txt'),
                ],
                '</div><div id="files-5-1-file-1">',
                [
                    'file' => 'When saving',
                    'id' => 'files-5-1-code-1',
                    'code' => $examples->load('documentation/models/kdo-a-kdy-knihu-upravil-3.txt'),
                ],
                '</div></div><p>Inserts set <code>created_at</code> and <code>updated_at</code>, updates only <code>updated_at</code>. With a known actor the model also fills <code>created_by</code> and <code>updated_by</code>. Override column names with <code>createdAt</code>, <code>updatedAt</code>, <code>createdBy</code> and <code>updatedBy</code>. The columns must exist.</p><p>Tracking allows these columns even outside <code>allowedFields</code>. Incoming values can take precedence, so I filter them out. After importing I reset the actor to <code>null</code>.</p>',
            ],
        ],
        'kos-a-obnova' => [
            'title' => 'Soft deletes and restoration',
            'blocks' => [
                '<p>Add a <code>deleted_at</code> column that allows <code>NULL</code> and enable <code>protected bool $useSoftDeletes = true;</code> on the model. Override the column name with <code>$deletedAt</code>.</p>',
                [
                    'file' => 'What the editor sees',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/models/kos-a-obnova-2.txt'),
                ],
                '<p><code>withDeleted()</code> and <code>onlyDeleted()</code> apply to the next builder only. Subsequent queries hide deleted books again. <code>deleteWhere()</code> and <code>restoreWhere()</code> reject empty conditions. Without soft deletes <code>delete()</code> removes rows physically. <code>forceDelete()</code> always removes them permanently.</p>',
            ],
        ],
        'spolecne-podminky-vypisu' => [
            'title' => 'Reusable query conditions',
            'blocks' => [
                '<p>The catalog and sitemap both need published books. A named model scope keeps that condition in one place when the publication rules change.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-7-1-file-0" aria-pressed="true">Method on Book</button><button type="button" aria-controls="files-7-1-file-1" aria-pressed="false">Fresh query</button><button type="button" aria-controls="files-7-1-file-2" aria-pressed="false">Existing query</button></div><div id="files-7-1-file-0">',
                [
                    'file' => 'Method on Book',
                    'id' => 'files-7-1-code-0',
                    'code' => $examples->load('documentation/models/spolecne-podminky-vypisu.txt'),
                ],
                '</div><div id="files-7-1-file-1">',
                [
                    'file' => 'Fresh query',
                    'id' => 'files-7-1-code-1',
                    'code' => $examples->load('documentation/models/spolecne-podminky-vypisu-2.txt'),
                ],
                '</div><div id="files-7-1-file-2">',
                [
                    'file' => 'Existing query',
                    'id' => 'files-7-1-code-2',
                    'code' => $examples->load('documentation/models/spolecne-podminky-vypisu-3.txt'),
                ],
                '</div></div><p><code>scoped()</code> starts a query and <code>applyScope()</code> accepts an existing one. Return the updated <a href="' . e($urls->path('documentation.query-builder')) . '">Query Builder</a> in both cases. The name <code>by_publisher</code> maps to <code>scopeByPublisher()</code>. Extra arguments follow the builder.</p>',
            ],
        ],
        'pred-zapisem-a-po-nem' => [
            'title' => 'Before and after writes',
            'blocks' => [
                '<p>To trim titles on every ordinary edit, I register the same method for inserts and updates.</p>',
                [
                    'file' => 'Inside Book',
                    'id' => 'sample8-1',
                    'code' => $examples->load('documentation/models/pred-zapisem-a-po-nem.txt'),
                ],
                '<p>Return the entire operation context array. For writes, <code>data</code> holds the prepared values. After insertion <code>afterInsert</code> includes <code>id</code> and <code>result</code>. For updates use <code>afterUpdate</code>. None of these tells you whether the <a href="' . e($urls->path('documentation.transactions')) . '">transaction</a> committed.</p><p>Reads use <code>beforeFind</code> and <code>afterFind</code>, deletes use <code>beforeDelete</code> and <code>afterDelete</code>. Since <code>first()</code> calls <code>where()</code> internally, I check <code>operation</code> in read callbacks. Direct builder writes bypass model callbacks. Disable them with <code>allowCallbacks</code>.</p>',
            ],
        ],
        'zapis-po-davkach' => [
            'title' => 'Batch writes',
            'blocks' => [
                '<p>Supplier corrections usually match by external code. Each row still needs its match column after <code>allowedFields</code> filtering.</p>',
                [
                    'file' => 'Catalog corrections',
                    'id' => 'sample9-1',
                    'code' => $examples->load('documentation/models/zapis-po-davkach-2.txt'),
                ],
                '<p><code>insertBatch()</code> inserts new rows. <code>updateBatch()</code> updates by the selected column, defaulting to the primary key. Batch callbacks <code>beforeInsertBatch</code>, <code>afterInsertBatch</code>, <code>beforeUpdateBatch</code> and <code>afterUpdateBatch</code> receive the whole batch under <code>data</code>.</p><p><code>batchUpsert()</code> calls <code>upsert()</code> separately for each row. For an all-or-nothing import I wrap writes in a transaction and throw on failure.</p>',
            ],
        ],
        'velky-export-a-pocitadla' => [
            'title' => 'Large exports and counters',
            'blocks' => [
                '<p>I stream one row at a time to a file. Another service might prefer a batch.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Example files" hidden><button type="button" aria-controls="files-10-1-file-0" aria-pressed="true">Row by row</button><button type="button" aria-controls="files-10-1-file-1" aria-pressed="false">In batches</button></div><div id="files-10-1-file-0">',
                [
                    'file' => 'Row by row',
                    'id' => 'files-10-1-code-0',
                    'code' => $examples->load('documentation/models/velky-export-a-pocitadla.txt'),
                ],
                '</div><div id="files-10-1-file-1">',
                [
                    'file' => 'In batches',
                    'id' => 'files-10-1-code-1',
                    'code' => $examples->load('documentation/models/velky-export-a-pocitadla-2.txt'),
                ],
                '</div></div><p><code>chunk()</code> numbers pages from one and stops if the callback returns <code>false</code>. It uses <code>OFFSET</code>, so modifying the selected set can skip rows. For stable ordering I choose <code>query()-&gt;orderBy("id")-&gt;cursor()</code>.</p><p><code>$books-&gt;increment($id, "downloads")</code> increments the download count and <code>decrement()</code> decrements it. The database handles the counter. Timestamp or actor tracking may add a second write.</p>',
            ],
        ],
    ],
];
