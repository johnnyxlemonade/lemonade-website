<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Platform',
    'intro' => 'Sign-in, roles, audit history and a shared admin interface. Modules use the same editor, tables and file management.',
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
                '<p>A writer drafts stories while an editor decides when they go live. Assign permissions by role and grant or revoke individual permissions per user.</p><p>Admin Platform records changes. Users get notifications and a dashboard with summaries from each module.</p><p>Manage media, languages and translations centrally. The website can use the enabled language order from <code>LanguageRegistry::enabledLocaleCodes()</code>.</p>',
            ],
        ],
        'vypisy-v-datagridu' => [
            'title' => 'DataGrid lists',
            'blocks' => [
                '<p>Each module sets columns, filters, allowed sort fields and page size. News might default to publication date, users to surname.</p><p>The browser remembers list settings per module. Row actions can open records or dialogs and apply changes. After saving, refresh just the list.</p><p><code>DataGridProviderInterface</code> connects a <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/datagrid.md">table definition</a> to the data query and read permissions.</p>',
            ],
        ],
        'formulare-v-admineditoru' => [
            'title' => 'AdminEditor forms',
            'blocks' => [
                '<p>Define fields, sections, tabs and a sidebar in <code>AdminEditorBuilder</code>. Record values, pending edits and validation errors are supplied separately, so one form definition handles both creation and editing.</p><p>The editor checks field permissions before saving. If another record claimed the code, the user can correct it. An <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/admin-editor.md">editor in a dialog</a> uses the same record locking.</p>',
            ],
        ],
        'registrace-modulu' => [
            'title' => 'Registering modules',
            'blocks' => [
                '<p>PHP modules and content types built in the admin panel use the same registries. <a href="' . e($urls->path('architecture')) . '#modul">Try building a book editor and list from one definition.</a></p><p>The package declares its manifest in <code>extra.lemonade.modules</code> in <code>composer.json</code>. At startup <code>ModuleCatalog</code> reads installed packages from <code>vendor/composer/installed.json</code>. Check the resulting module list in the admin panel.</p><p>A module can add navigation, an editor, a list, actions, file rules and a dashboard widget. It registers migrations in the shared <code>MigrationRegistry</code>. <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/permissions.md">Permission synchronization</a> updates the catalog. Administrators assign roles.</p>',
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
                '<p>Register <code>Lemonade\\Admin\\AdminPackageServiceProvider</code> and set the admin base path. Run migrations, synchronize permissions and build styles and scripts from the installed package.</p>',
                [
                    'file' => 'Terminal',
                    'id' => 'sample4-2',
                    'code' => $examples->load('ecosystem/admin-platform/instalace-2.txt'),
                ],
                '<p>Both web and CLI need <code>storage/writable/installation/completed</code>. Back it up and restore it alongside the database.</p>',
            ],
        ],
    ],
];
