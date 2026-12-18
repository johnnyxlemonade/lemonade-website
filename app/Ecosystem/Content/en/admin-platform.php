<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Platform',
    'intro' => 'When I add a book catalogue to the admin panel, I start with two questions. What do I need to record about each book? Who can publish it? Admin Platform already handles sign-in and file management and gives me an editor and a table for the book list.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-platform',
            'GitHub repository',
        ],
    ],
    'sections' => [
        'ucty-a-opravneni' => [
            'title' => 'Accounts and permissions',
            'blocks' => [
                '<p>An editor can add a book to the catalogue, write a description and upload the cover. The managing editor decides when the book goes live. I set up the permissions for those two roles accordingly.</p>'
                . '<p>What happens when the managing editor goes on holiday? I can grant publishing rights to the person filling in. Everyone else keeps their usual permissions. I can also revoke a permission that an individual user inherited from a role.</p>'
                . '<p>The audit log tells me who edited a record and when. If the requirements for cover images change, I can send a notification to everyone with the editor role. Each user’s dashboard brings together summaries from the individual modules.</p>'
                . '<p>I also manage media, languages and translations in the admin panel. To list the active languages on the website in the same order, I use <code>LanguageRegistry::enabledLocaleCodes()</code>.</p>',
            ],
        ],
        'vypisy-v-datagridu' => [
            'title' => 'DataGrid lists',
            'blocks' => [
                '<p>I filter the catalogue by publisher and sort the books by year, newest first. Then I switch to the user list to update a colleague’s account. When I come back to the catalogue, the same publisher is still selected. The browser remembers the settings for each module separately.</p>'
                . '<p>The module defines the columns, filters, sort options and page size. With <code>DataGridProviderInterface</code> I can connect the <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/datagrid.md">table definition</a> to the query that fetches the rows and specify which permission a user needs to read them.</p>'
                . '<p>From the menu on a row I can open the book’s details, bring up a dialog or run an action on the record. After saving, I can refresh just the table.</p>',
            ],
        ],
        'formulare-v-admineditoru' => [
            'title' => 'AdminEditor forms',
            'blocks' => [
                '<p>I use the same form to add a book and to fix a typo in its description. In <code>AdminEditorBuilder</code> I group fields into sections and tabs. I can put the publication status and date in the sidebar.</p>'
                . '<p>The editor receives the stored values, pending edits and validation errors separately. Suppose another editor assigns the same catalogue number to a different book while I’m writing the description. The module can flag the error next to the catalogue number. I can correct the number without retyping the description.</p>'
                . '<p>Before saving, the editor checks permissions for each field. Record locking works the same way whether I <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/admin-editor.md">open the editor on a page or in a dialog</a>.</p>',
            ],
        ],
        'registrace-modulu' => [
            'title' => 'Registering modules',
            'blocks' => [
                '<p>User management is a PHP module. I can build the book catalogue as a custom content type in the admin panel. Both use the same registries for editors, lists and permissions.</p>'
                . '<p>Try adding the “Publisher” field in the <a href="' . e($urls->path('architecture')) . '#modul">sample catalogue</a>. Choose a publisher for one of the books, save the record and then filter the list by that publisher.</p>'
                . '<p>When I distribute a module as a package, I declare its manifest under <code>extra.lemonade.modules</code> in <code>composer.json</code>. At startup, <code>ModuleCatalog</code> reads <code>vendor/composer/installed.json</code>. I can check the module list in the admin panel to see which modules Composer installed.</p>'
                . '<p>A module can add a menu item, an editor, a list, record actions, file handling rules and a dashboard widget. Its migrations go into the shared <code>MigrationRegistry</code>.</p>'
                . '<p>After installing a module, I run <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/permissions.md">permission sync</a> to add the new permissions to the catalogue. An administrator then decides which ones to grant to each role.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Installation',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/admin-platform/instalace.txt'),
                ],
                '<p>Register <code>Lemonade\\Admin\\AdminPackageServiceProvider</code> in your application and set the base path for the admin panel. Run the migrations and sync permissions. The following commands build the stylesheets and scripts from the installed package and copy them to the public directory.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample4-2',
                    'code' => $examples->load('ecosystem/admin-platform/instalace-2.txt'),
                ],
                '<p>When I move the admin panel to another server, I restore <code>storage/writable/installation/completed</code> along with the database from the same backup. This file tells Admin Platform that installation has already finished. The web application and CLI commands need access to the same file.</p>',
            ],
        ],
    ],
];
