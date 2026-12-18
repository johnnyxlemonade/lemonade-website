<?php

declare(strict_types=1);

return [
    'features.http' => [
        'slug' => 'http',
        'oldAnchor' => 'routing',
        'related' => ['documentation.routing', 'documentation.request', 'documentation.controllers', 'documentation.middleware', 'documentation.cors', 'documentation.responses', 'examples.routing', 'examples.controllers', 'examples.middleware'],
        'cs' => [
            'heading' => 'HTTP a routing',
            'summary' => 'Co se změní v aplikaci, když článek přesunete z jedné adresy na druhou.',
            'sections' => ['links', 'dispatch'],
        ],
        'en' => [
            'heading' => 'HTTP and routing',
            'summary' => 'What changes in the application when an article moves to a new URL.',
            'sections' => ['links', 'dispatch'],
        ],
    ],
    'features.database' => [
        'slug' => 'database',
        'oldAnchor' => 'databaze',
        'related' => ['documentation.connections', 'documentation.models', 'documentation.query-builder', 'documentation.transactions', 'documentation.migrations', 'examples.book-import', 'examples.book-selection'],
        'cs' => [
            'heading' => 'Databáze a migrace',
            'summary' => 'Jak opakovat import, zachovat ruční úpravy a vybrat data pro přehled.',
            'sections' => ['model', 'query', 'commit'],
        ],
        'en' => [
            'heading' => 'Databases and migrations',
            'summary' => 'Running an import again, preserving editorial changes and querying a list.',
            'sections' => ['model', 'query', 'commit'],
        ],
    ],
    'features.upload' => [
        'slug' => 'upload',
        'oldAnchor' => 'upload',
        'related' => ['documentation.file-uploads', 'documentation.chunked-uploads', 'documentation.private-storage', 'documentation.images', 'ecosystem.admin-platform', 'ecosystem.admin-image'],
        'cs' => [
            'heading' => 'Nahrávání souborů',
            'summary' => 'Kde po přerušení navázat a co ještě zbývá zkontrolovat po přenosu poslední části.',
            'sections' => ['offset', 'profiles'],
        ],
        'en' => [
            'heading' => 'File uploads',
            'summary' => 'Where to resume an interrupted transfer and what to check after the last chunk arrives.',
            'sections' => ['offset', 'profiles'],
        ],
    ],
    'features.validation' => [
        'slug' => 'validation',
        'oldAnchor' => 'formulare',
        'related' => ['documentation.forms', 'documentation.validation-rules', 'documentation.conditional-validation', 'documentation.custom-rules', 'documentation.form-errors', 'documentation.csrf', 'examples.views-and-forms'],
        'cs' => [
            'heading' => 'Formuláře a validace',
            'summary' => 'Kdy vyžadovat název firmy a jak po chybě vrátit člověka ke správnému poli.',
            'sections' => ['rules', 'feedback'],
        ],
        'en' => [
            'heading' => 'Forms and validation',
            'summary' => 'When to require a company name and how to point someone back to the right field.',
            'sections' => ['rules', 'feedback'],
        ],
    ],
    'features.totp' => [
        'slug' => 'totp',
        'oldAnchor' => 'overovani',
        'related' => ['documentation.totp', 'documentation.passwords', 'documentation.rate-limiter', 'ecosystem.admin-platform'],
        'cs' => [
            'heading' => 'Dvoufaktorové ověřování',
            'summary' => 'Jak se účet propojí s ověřovací aplikací a proč může být i platný kód odmítnut.',
            'sections' => ['pairing', 'replay'],
        ],
        'en' => [
            'heading' => 'Two-factor authentication',
            'summary' => 'Pairing an authenticator with an account and why a valid code can still be rejected.',
            'sections' => ['pairing', 'replay'],
        ],
    ],
    'features.rate-limiter' => [
        'slug' => 'rate-limiter',
        'oldAnchor' => 'rate-limiter',
        'related' => ['documentation.rate-limiter', 'documentation.totp', 'documentation.api-access', 'examples.json-api', 'ecosystem.admin-platform'],
        'cs' => [
            'heading' => 'Omezení počtu požadavků',
            'summary' => 'Tři požadavky za patnáct sekund. Kdy může klient poslat čtvrtý?',
            'sections' => ['window', 'key'],
        ],
        'en' => [
            'heading' => 'Rate limiting',
            'summary' => 'Three requests in fifteen seconds. When can the client try a fourth?',
            'sections' => ['window', 'key'],
        ],
    ],
    'features.api' => [
        'slug' => 'api',
        'oldAnchor' => 'api',
        'related' => ['documentation.json-api', 'documentation.openapi', 'documentation.api-access', 'documentation.responses', 'examples.json-api'],
        'cs' => [
            'heading' => 'REST API a OpenAPI',
            'summary' => 'Odkud se bere popis endpointu a co z něj zjistí člověk, který píše klienta.',
            'sections' => ['contract', 'client'],
        ],
        'en' => [
            'heading' => 'REST APIs and OpenAPI',
            'summary' => 'Where an endpoint description comes from and what a client developer can learn from it.',
            'sections' => ['contract', 'client'],
        ],
    ],
    'features.http-client' => [
        'slug' => 'http-client',
        'oldAnchor' => 'http-klient',
        'related' => ['documentation.http-client', 'documentation.configuration', 'documentation.dependency-injection', 'examples.book-import'],
        'cs' => [
            'heading' => 'Volání externích služeb',
            'summary' => 'Jak při importu rozlišit prázdný katalog, chybnou odpověď a výpadek spojení.',
            'sections' => ['response', 'transport'],
        ],
        'en' => [
            'heading' => 'Calling external services',
            'summary' => 'Telling an empty catalogue apart from a malformed response or a lost connection.',
            'sections' => ['response', 'transport'],
        ],
    ],
    'features.queues' => [
        'slug' => 'queues',
        'oldAnchor' => 'fronty',
        'related' => ['documentation.queues', 'documentation.messages', 'documentation.workers', 'documentation.service-lifetimes', 'documentation.transactions', 'architecture'],
        'architectureAnchor' => 'kontexty',
        'cs' => [
            'heading' => 'Fronty a úlohy na pozadí',
            'summary' => 'Co má rozesílka udělat, když redaktor po vydání článku ještě změní titulek.',
            'sections' => ['payload', 'versions'],
        ],
        'en' => [
            'heading' => 'Queues and background jobs',
            'summary' => 'What a mailing should do if the editor changes the headline after publication.',
            'sections' => ['payload', 'versions'],
        ],
    ],
    'features.views' => [
        'slug' => 'views',
        'oldAnchor' => 'sablony',
        'related' => ['documentation.views-and-layouts', 'documentation.components', 'documentation.controllers', 'examples.views-and-forms'],
        'cs' => [
            'heading' => 'Šablony a komponenty',
            'summary' => 'Co předat šabloně detailu knihy, když stejnou knihu zobrazujete i ve výsledcích hledání.',
            'sections' => ['data', 'layout'],
        ],
        'en' => [
            'heading' => 'Templates and components',
            'summary' => 'Deciding what to pass to a book template when the book also appears in search results.',
            'sections' => ['data', 'layout'],
        ],
    ],
    'features.localization' => [
        'slug' => 'localization',
        'oldAnchor' => 'lokalizace',
        'related' => ['documentation.localization', 'documentation.slugs', 'documentation.routing', 'examples.localization'],
        'cs' => [
            'heading' => 'Lokalizace a adresy',
            'summary' => 'Jak při přepnutí jazyka zůstat u stejné knihy, i když se změní celá cesta.',
            'sections' => ['identity', 'fallback'],
        ],
        'en' => [
            'heading' => 'Localisation and URLs',
            'summary' => 'Switching languages without losing the current book, even when the entire path changes.',
            'sections' => ['identity', 'fallback'],
        ],
    ],
    'features.discovery' => [
        'slug' => 'discovery',
        'oldAnchor' => 'sitemap',
        'related' => ['documentation.sitemap', 'documentation.routing', 'documentation.cli-and-cron'],
        'cs' => [
            'heading' => 'Sitemap a robots.txt',
            'summary' => 'Které adresy má katalog nabídnout vyhledávačům a kdy se vyplatí XML připravit předem.',
            'sections' => ['source', 'generate'],
        ],
        'en' => [
            'heading' => 'Sitemaps and robots.txt',
            'summary' => 'Choosing the catalogue URLs to publish and deciding when to generate XML in advance.',
            'sections' => ['source', 'generate'],
        ],
    ],
    'features.services' => [
        'slug' => 'services',
        'oldAnchor' => 'sluzby',
        'related' => ['documentation.dependency-injection', 'documentation.events', 'documentation.service-lifetimes', 'documentation.service-providers', 'examples.service-providers'],
        'cs' => [
            'heading' => 'Služby a události',
            'summary' => 'Jak změnit ceník pro jediný export a kdy dát ostatním balíčkům vědět o změně.',
            'sections' => ['binding', 'events'],
        ],
        'en' => [
            'heading' => 'Services and events',
            'summary' => 'Choosing a price list for one export and deciding when to notify other packages of a change.',
            'sections' => ['binding', 'events'],
        ],
    ],
    'features.packages' => [
        'slug' => 'packages',
        'oldAnchor' => 'vlastni-balicky',
        'related' => ['documentation.packages', 'documentation.service-providers', 'documentation.components', 'examples.custom-package', 'architecture'],
        'architectureAnchor' => 'balicky',
        'cs' => [
            'heading' => 'Vlastní balíčky pro Composer',
            'summary' => 'Kterou část katalogu má smysl sdílet, když každý web vypadá jinak.',
            'sections' => ['boundary', 'provider'],
        ],
        'en' => [
            'heading' => 'Custom Composer packages',
            'summary' => 'Choosing which parts of a catalogue to share between two very different sites.',
            'sections' => ['boundary', 'provider'],
        ],
    ],
    'features.configuration' => [
        'slug' => 'configuration',
        'oldAnchor' => 'konfigurace',
        'related' => ['documentation.configuration', 'documentation.environment', 'documentation.cli-and-cron'],
        'cs' => [
            'heading' => 'Konfigurace a prostředí',
            'summary' => 'Proč web po změně nastavení funguje a příkaz spuštěný v noci dál používá starou adresu.',
            'sections' => ['modules', 'process'],
        ],
        'en' => [
            'heading' => 'Configuration and environments',
            'summary' => 'Why a website picks up a new setting while a scheduled command keeps using the old URL.',
            'sections' => ['modules', 'process'],
        ],
    ],
    'features.cache-and-sessions' => [
        'slug' => 'cache-and-sessions',
        'oldAnchor' => 'cache',
        'related' => ['documentation.cache', 'documentation.sessions', 'documentation.localization'],
        'cs' => [
            'heading' => 'Cache a session',
            'summary' => 'Co může sdílet celý katalog a proč by potvrzení o uložení měl vidět jen jeden redaktor.',
            'sections' => ['key', 'flash'],
        ],
        'en' => [
            'heading' => 'Cache and sessions',
            'summary' => 'What a catalogue can share across visits and why only one editor should see a save confirmation.',
            'sections' => ['key', 'flash'],
        ],
    ],
    'features.error-handling' => [
        'slug' => 'error-handling',
        'oldAnchor' => 'chyby',
        'related' => ['documentation.errors', 'documentation.diagnostics', 'documentation.workers', 'documentation.json-api'],
        'cs' => [
            'heading' => 'Chyby a výjimky',
            'summary' => 'Co se o výpadku databáze dozví čtenář, klient API, cron a obsluha fronty.',
            'sections' => ['boundary', 'missing'],
        ],
        'en' => [
            'heading' => 'Errors and exceptions',
            'summary' => 'What readers, API clients, cron and queue operators learn about a database outage.',
            'sections' => ['boundary', 'missing'],
        ],
    ],
    'features.diagnostics' => [
        'slug' => 'diagnostics',
        'oldAnchor' => 'diagnostika',
        'related' => ['documentation.diagnostics', 'documentation.errors', 'documentation.query-builder', 'ecosystem.profiler'],
        'cs' => [
            'heading' => 'Diagnostika a logování',
            'summary' => 'Co prozradí počet SQL dotazů, když změníte počet výsledků na stránce.',
            'sections' => ['headers', 'comparison'],
        ],
        'en' => [
            'heading' => 'Diagnostics and logging',
            'summary' => 'What a change in page size can tell you about the number of SQL queries.',
            'sections' => ['headers', 'comparison'],
        ],
    ],
    'features.console' => [
        'slug' => 'console',
        'oldAnchor' => 'konzole',
        'related' => ['documentation.cli-and-cron', 'documentation.workers', 'documentation.configuration', 'examples.installation-and-cli'],
        'cs' => [
            'heading' => 'Konzole a cron',
            'summary' => 'Jak spustit stejný import ručně i v noci a poznat, že skutečně doběhl.',
            'sections' => ['command', 'schedule'],
        ],
        'en' => [
            'heading' => 'Console commands and cron',
            'summary' => 'Running the same import by hand and on a schedule, and checking that it finished.',
            'sections' => ['command', 'schedule'],
        ],
    ],
    'features.deployment' => [
        'slug' => 'deployment',
        'oldAnchor' => 'nasazeni',
        'related' => ['documentation.production-deployment', 'documentation.migrations', 'documentation.environment', 'documentation.workers', 'documentation.messages'],
        'cs' => [
            'heading' => 'Nasazení nové verze',
            'summary' => 'Co udělá včerejší import s povinným údajem, který včera ještě neexistoval.',
            'sections' => ['compatibility', 'migrations'],
        ],
        'en' => [
            'heading' => 'Deploying a new release',
            'summary' => 'How yesterday’s import will handle a required field that didn’t exist yesterday.',
            'sections' => ['compatibility', 'migrations'],
        ],
    ],
    'features.shared-hosting' => [
        'slug' => 'shared-hosting',
        'oldAnchor' => 'sdileny-hosting',
        'related' => ['documentation.shared-hosting', 'documentation.cli-and-cron', 'documentation.chunked-uploads', 'documentation.workers', 'examples.installation-and-cli'],
        'cs' => [
            'heading' => 'Provoz na sdíleném hostingu',
            'summary' => 'Co si u hostingu ověřit dřív, než na něj přesunete přenosy souborů a noční úlohy.',
            'sections' => ['space', 'cron'],
        ],
        'en' => [
            'heading' => 'Running on shared hosting',
            'summary' => 'What to check before moving file uploads and scheduled jobs to a shared host.',
            'sections' => ['space', 'cron'],
        ],
    ],
];
