<?php

declare(strict_types=1);

use App\Documentation\DocumentationRegistry;
use App\Examples\ExampleCatalog;
use App\Features\FeatureRegistry;

$pages = [
    'home' => ['cs' => '/', 'en' => '/en/'],
    'missing' => ['cs' => '/404.html', 'en' => '/en/404.html'],
    'architecture' => ['cs' => '/architektura/', 'en' => '/en/architecture/'],
    'features' => ['cs' => '/funkce/', 'en' => '/en/features/'],
    'documentation' => ['cs' => '/dokumentace', 'en' => '/en/documentation'],
    'ecosystem' => ['cs' => '/ekosystem/', 'en' => '/en/ecosystem/'],
    'examples' => ['cs' => '/ukazky/', 'en' => '/en/examples/'],
    'getting-started' => ['cs' => '/zaciname/', 'en' => '/en/getting-started/'],
    'about' => ['cs' => '/o-projektu/', 'en' => '/en/about/'],
    'contact' => ['cs' => '/kontakt/', 'en' => '/en/contact/'],
    'privacy' => ['cs' => '/ochrana-soukromi/', 'en' => '/en/privacy/'],
    'terms' => ['cs' => '/podminky-pouziti/', 'en' => '/en/terms/'],
];

$ecosystem = [
    'ecosystem.admin-platform' => ['cs' => '/ekosystem/admin-platform/', 'en' => '/en/ecosystem/admin-platform/'],
    'ecosystem.cms-core' => ['cs' => '/ekosystem/cms-core/', 'en' => '/en/ecosystem/cms-core/'],
    'ecosystem.cms-content-types' => ['cs' => '/ekosystem/cms-content-types/', 'en' => '/en/ecosystem/cms-content-types/'],
    'ecosystem.cms-page' => ['cs' => '/ekosystem/cms-page/', 'en' => '/en/ecosystem/cms-page/'],
    'ecosystem.cms-news' => ['cs' => '/ekosystem/cms-news/', 'en' => '/en/ecosystem/cms-news/'],
    'ecosystem.admin-image' => ['cs' => '/ekosystem/admin-image/', 'en' => '/en/ecosystem/admin-image/'],
    'ecosystem.email-generator' => ['cs' => '/ekosystem/email-generator/', 'en' => '/en/ecosystem/email-generator/'],
    'ecosystem.profiler' => ['cs' => '/ekosystem/profiler/', 'en' => '/en/ecosystem/profiler/'],
];

return $pages
    + DocumentationRegistry::categoryRoutes()
    + DocumentationRegistry::routes()
    + FeatureRegistry::routes()
    + ExampleCatalog::routes()
    + $ecosystem;
