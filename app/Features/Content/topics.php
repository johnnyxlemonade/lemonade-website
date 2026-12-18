<?php

declare(strict_types=1);

return [
    'features.http' => [
        'slug' => 'http',
        'old_anchor' => 'routing',
        'related' => [
            'documentation.routing',
            'documentation.request',
            'documentation.controllers',
            'documentation.middleware',
            'documentation.cors',
            'documentation.responses',
            'examples.routing',
            'examples.controllers',
            'examples.middleware',
        ],
    ],
    'features.database' => [
        'slug' => 'database',
        'old_anchor' => 'databaze',
        'related' => [
            'documentation.connections',
            'documentation.models',
            'documentation.query-builder',
            'documentation.transactions',
            'documentation.migrations',
            'examples.book-import',
            'examples.book-selection',
        ],
    ],
    'features.upload' => [
        'slug' => 'upload',
        'old_anchor' => 'upload',
        'related' => [
            'documentation.file-uploads',
            'documentation.chunked-uploads',
            'documentation.private-storage',
            'documentation.images',
            'ecosystem.admin-platform',
            'ecosystem.admin-image',
        ],
    ],
    'features.validation' => [
        'slug' => 'validation',
        'old_anchor' => 'formulare',
        'related' => [
            'documentation.forms',
            'documentation.validation-rules',
            'documentation.conditional-validation',
            'documentation.custom-rules',
            'documentation.form-errors',
            'documentation.csrf',
            'examples.views-and-forms',
        ],
    ],
    'features.totp' => [
        'slug' => 'totp',
        'old_anchor' => 'overovani',
        'related' => [
            'documentation.totp',
            'documentation.passwords',
            'documentation.rate-limiter',
            'ecosystem.admin-platform',
        ],
    ],
    'features.rate-limiter' => [
        'slug' => 'rate-limiter',
        'old_anchor' => 'rate-limiter',
        'related' => [
            'documentation.rate-limiter',
            'documentation.totp',
            'documentation.api-access',
            'examples.json-api',
            'ecosystem.admin-platform',
        ],
    ],
    'features.api' => [
        'slug' => 'api',
        'old_anchor' => 'api',
        'related' => [
            'documentation.json-api',
            'documentation.openapi',
            'documentation.api-access',
            'documentation.responses',
            'examples.json-api',
        ],
    ],
    'features.http-client' => [
        'slug' => 'http-client',
        'old_anchor' => 'http-klient',
        'related' => [
            'documentation.http-client',
            'documentation.configuration',
            'documentation.dependency-injection',
            'examples.book-import',
        ],
    ],
    'features.queues' => [
        'slug' => 'queues',
        'old_anchor' => 'fronty',
        'related' => [
            'documentation.queues',
            'documentation.messages',
            'documentation.workers',
            'documentation.service-lifetimes',
            'documentation.transactions',
            'architecture',
        ],
        'architecture_anchor' => 'kontexty',
    ],
    'features.views' => [
        'slug' => 'views',
        'old_anchor' => 'sablony',
        'related' => [
            'documentation.views-and-layouts',
            'documentation.components',
            'documentation.controllers',
            'examples.views-and-forms',
        ],
    ],
    'features.localization' => [
        'slug' => 'localization',
        'old_anchor' => 'lokalizace',
        'related' => [
            'documentation.localization',
            'documentation.slugs',
            'documentation.routing',
            'examples.localization',
        ],
    ],
    'features.discovery' => [
        'slug' => 'discovery',
        'old_anchor' => 'sitemap',
        'related' => [
            'documentation.sitemap',
            'documentation.routing',
            'documentation.cli-and-cron',
        ],
    ],
    'features.services' => [
        'slug' => 'services',
        'old_anchor' => 'sluzby',
        'related' => [
            'documentation.dependency-injection',
            'documentation.events',
            'documentation.service-lifetimes',
            'documentation.service-providers',
            'examples.service-providers',
        ],
    ],
    'features.packages' => [
        'slug' => 'packages',
        'old_anchor' => 'vlastni-balicky',
        'related' => [
            'documentation.packages',
            'documentation.service-providers',
            'documentation.components',
            'examples.custom-package',
            'architecture',
        ],
        'architecture_anchor' => 'balicky',
    ],
    'features.configuration' => [
        'slug' => 'configuration',
        'old_anchor' => 'konfigurace',
        'related' => [
            'documentation.configuration',
            'documentation.environment',
            'documentation.cli-and-cron',
        ],
    ],
    'features.cache-and-sessions' => [
        'slug' => 'cache-and-sessions',
        'old_anchor' => 'cache',
        'related' => [
            'documentation.cache',
            'documentation.sessions',
            'documentation.localization',
        ],
    ],
    'features.error-handling' => [
        'slug' => 'error-handling',
        'old_anchor' => 'chyby',
        'related' => [
            'documentation.errors',
            'documentation.diagnostics',
            'documentation.workers',
            'documentation.json-api',
        ],
    ],
    'features.diagnostics' => [
        'slug' => 'diagnostics',
        'old_anchor' => 'diagnostika',
        'related' => [
            'documentation.diagnostics',
            'documentation.errors',
            'documentation.query-builder',
            'ecosystem.profiler',
        ],
    ],
    'features.console' => [
        'slug' => 'console',
        'old_anchor' => 'konzole',
        'related' => [
            'documentation.cli-and-cron',
            'documentation.workers',
            'documentation.configuration',
            'examples.installation-and-cli',
        ],
    ],
    'features.deployment' => [
        'slug' => 'deployment',
        'old_anchor' => 'nasazeni',
        'related' => [
            'documentation.production-deployment',
            'documentation.migrations',
            'documentation.environment',
            'documentation.workers',
            'documentation.messages',
        ],
    ],
    'features.shared-hosting' => [
        'slug' => 'shared-hosting',
        'old_anchor' => 'sdileny-hosting',
        'related' => [
            'documentation.shared-hosting',
            'documentation.cli-and-cron',
            'documentation.chunked-uploads',
            'documentation.workers',
            'examples.installation-and-cli',
        ],
    ],
];
