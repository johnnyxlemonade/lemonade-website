<?php

declare(strict_types=1);

namespace App\Documentation;

use LogicException;

/**
 * Udrzuje jedinou mapu kategorii, kapitol, poradi a technickych adres dokumentace
 */
final readonly class DocumentationRegistry
{
    /**
     * @var array<string, array{
     *     anchor: string,
     *     title: array{cs: string, en: string},
     *     segment: string,
     *     chapters: array<string, string>
     * }>
     */
    private const array CATEGORIES = [
        'getting-started' => [
            'anchor' => 'getting-started',
            'title' => ['cs' => 'První projekt', 'en' => 'Your first project'],
            'segment' => 'getting-started',
            'chapters' => [
                'documentation.installation' => 'installation',
                'documentation.project-structure' => 'project-structure',
                'documentation.configuration' => 'configuration',
                'documentation.environment' => 'environment',
            ],
        ],
        'core' => [
            'anchor' => 'core',
            'title' => ['cs' => 'Core', 'en' => 'Application core'],
            'segment' => 'core',
            'chapters' => [
                'documentation.lifecycle' => 'lifecycle',
                'documentation.service-providers' => 'service-providers',
                'documentation.dependency-injection' => 'dependency-injection',
                'documentation.service-lifetimes' => 'service-lifetimes',
                'documentation.events' => 'events',
            ],
        ],
        'http' => [
            'anchor' => 'http',
            'title' => ['cs' => 'HTTP', 'en' => 'HTTP'],
            'segment' => 'http',
            'chapters' => [
                'documentation.request' => 'request',
                'documentation.routing' => 'routing',
                'documentation.controllers' => 'controllers',
                'documentation.responses' => 'responses',
                'documentation.middleware' => 'middleware',
                'documentation.cors' => 'cors',
            ],
        ],
        'templates-and-languages' => [
            'anchor' => 'templates-and-languages',
            'title' => ['cs' => 'Šablony a jazyky', 'en' => 'Templates and languages'],
            'segment' => 'templates-and-languages',
            'chapters' => [
                'documentation.views-and-layouts' => 'views-and-layouts',
                'documentation.components' => 'components',
                'documentation.localization' => 'localization',
                'documentation.slugs' => 'slugs',
            ],
        ],
        'database' => [
            'anchor' => 'database',
            'title' => ['cs' => 'Databáze', 'en' => 'Database'],
            'segment' => 'database',
            'chapters' => [
                'documentation.connections' => 'connections',
                'documentation.migrations' => 'migrations',
                'documentation.query-builder' => 'query-builder',
                'documentation.models' => 'models',
                'documentation.transactions' => 'transactions',
            ],
        ],
        'validation' => [
            'anchor' => 'validation',
            'title' => ['cs' => 'Formuláře a validace', 'en' => 'Forms and validation'],
            'segment' => 'validation',
            'chapters' => [
                'documentation.forms' => 'forms',
                'documentation.validation-rules' => 'validation-rules',
                'documentation.conditional-validation' => 'conditional-validation',
                'documentation.custom-rules' => 'custom-rules',
                'documentation.form-errors' => 'field-errors',
            ],
        ],
        'security' => [
            'anchor' => 'security',
            'title' => ['cs' => 'Bezpečnost', 'en' => 'Security'],
            'segment' => 'security',
            'chapters' => [
                'documentation.csrf' => 'csrf',
                'documentation.passwords' => 'passwords',
                'documentation.totp' => 'totp',
                'documentation.rate-limiter' => 'rate-limiter',
            ],
        ],
        'files' => [
            'anchor' => 'files',
            'title' => ['cs' => 'Soubory a obrázky', 'en' => 'Files and images'],
            'segment' => 'files',
            'chapters' => [
                'documentation.file-uploads' => 'uploads',
                'documentation.chunked-uploads' => 'chunked-uploads',
                'documentation.private-storage' => 'private-storage',
                'documentation.images' => 'images',
            ],
        ],
        'api' => [
            'anchor' => 'api',
            'title' => ['cs' => 'API a integrace', 'en' => 'API and integrations'],
            'segment' => 'api',
            'chapters' => [
                'documentation.json-api' => 'json',
                'documentation.openapi' => 'openapi',
                'documentation.api-access' => 'access',
                'documentation.http-client' => 'http-client',
            ],
        ],
        'cache-and-sessions' => [
            'anchor' => 'cache-and-sessions',
            'title' => ['cs' => 'Cache a session', 'en' => 'Cache and sessions'],
            'segment' => 'cache-and-sessions',
            'chapters' => [
                'documentation.cache' => 'cache',
                'documentation.sessions' => 'sessions',
            ],
        ],
        'queues' => [
            'anchor' => 'queues',
            'title' => ['cs' => 'Fronty a zpracování úloh', 'en' => 'Queues and background jobs'],
            'segment' => 'queues',
            'chapters' => [
                'documentation.queues' => 'jobs',
                'documentation.messages' => 'messages',
                'documentation.workers' => 'workers',
            ],
        ],
        'console' => [
            'anchor' => 'console',
            'title' => ['cs' => 'Konzole a rozšíření', 'en' => 'Console and extensions'],
            'segment' => 'console',
            'chapters' => [
                'documentation.cli-and-cron' => 'cli-and-cron',
                'documentation.packages' => 'packages',
            ],
        ],
        'diagnostics' => [
            'anchor' => 'diagnostics',
            'title' => ['cs' => 'Diagnostika', 'en' => 'Diagnostics'],
            'segment' => 'diagnostics',
            'chapters' => [
                'documentation.errors' => 'errors',
                'documentation.diagnostics' => 'logging-and-profiler',
            ],
        ],
        'deployment' => [
            'anchor' => 'deployment',
            'title' => ['cs' => 'Nasazení a provoz', 'en' => 'Deployment and operations'],
            'segment' => 'deployment',
            'chapters' => [
                'documentation.production-deployment' => 'production',
                'documentation.shared-hosting' => 'shared-hosting',
                'documentation.sitemap' => 'sitemap',
            ],
        ],
    ];

    /** @return list<DocumentationCategory> */
    public static function categories(): array
    {
        $categories = [];
        foreach (self::CATEGORIES as $id => $category) {
            $categories[] = new DocumentationCategory($id, $category['anchor'], $category['title'], $category['segment']);
        }

        return $categories;
    }

    /** @return list<DocumentationChapter> */
    public static function all(): array
    {
        $chapters = [];
        foreach (self::CATEGORIES as $categoryId => $category) {
            foreach ($category['chapters'] as $id => $segment) {
                $chapters[] = new DocumentationChapter($id, $categoryId, $segment);
            }
        }

        return $chapters;
    }

    /** @return list<string> */
    public static function ids(): array
    {
        return array_map(static fn(DocumentationChapter $chapter): string => $chapter->getId(), self::all());
    }

    public static function contains(string $id): bool
    {
        return in_array($id, self::ids(), true);
    }

    public static function chapter(string $id): DocumentationChapter
    {
        foreach (self::all() as $chapter) {
            if ($chapter->getId() === $id) {
                return $chapter;
            }
        }

        throw new LogicException(sprintf('Unknown documentation chapter "%s".', $id));
    }

    public static function category(string $id): DocumentationCategory
    {
        foreach (self::categories() as $category) {
            if ($category->getId() === $id) {
                return $category;
            }
        }

        throw new LogicException(sprintf('Unknown documentation category "%s".', $id));
    }

    /** @return array<string, array{cs: string, en: string}> */
    public static function routes(): array
    {
        $routes = [];
        foreach (self::all() as $chapter) {
            $category = self::category($chapter->getCategoryId());
            $routes[$chapter->getId()] = [
                'cs' => self::path($chapter, $category, 'cs'),
                'en' => self::path($chapter, $category, 'en'),
            ];
        }

        return $routes;
    }

    /** @return array<string, array{cs: string, en: string}> */
    public static function categoryRoutes(): array
    {
        $routes = [];
        foreach (self::categories() as $category) {
            $routes[$category->getRouteId()] = [
                'cs' => self::categoryPath($category, 'cs'),
                'en' => self::categoryPath($category, 'en'),
            ];
        }

        return $routes;
    }

    /** @return list<DocumentationChapter> */
    public static function chaptersIn(string $categoryId): array
    {
        self::category($categoryId);

        return array_values(array_filter(
            self::all(),
            static fn(DocumentationChapter $chapter): bool => $chapter->getCategoryId() === $categoryId,
        ));
    }

    public static function categoryFromRouteId(string $routeId): DocumentationCategory
    {
        $prefix = 'documentation.category.';
        if (!str_starts_with($routeId, $prefix)) {
            throw new LogicException(sprintf('Unknown documentation category route "%s".', $routeId));
        }

        return self::category(substr($routeId, strlen($prefix)));
    }

    /** @return array<string, array{anchor: string, chapters: array<string, string>}> */
    public function grouped(string $locale): array
    {
        $groups = [];
        foreach (self::categories() as $category) {
            $chapters = [];
            foreach (self::chaptersIn($category->getId()) as $chapter) {
                $chapters[$chapter->getId()] = $chapter->getId();
            }
            $groups[$category->getTitle($locale)] = [
                'id' => $category->getId(),
                'anchor' => $category->getAnchor(),
                'route' => $category->getRouteId(),
                'chapters' => $chapters,
            ];
        }

        return $groups;
    }

    public static function categoryFor(string $chapterId): DocumentationCategory
    {
        return self::category(self::chapter($chapterId)->getCategoryId());
    }

    /** @return array{previous: ?string, next: ?string} */
    public static function neighbors(string $id): array
    {
        $ids = self::ids();
        $position = array_search($id, $ids, true);
        if ($position === false) {
            throw new LogicException(sprintf('Unknown documentation chapter "%s".', $id));
        }

        return ['previous' => $ids[$position - 1] ?? null, 'next' => $ids[$position + 1] ?? null];
    }

    private static function path(DocumentationChapter $chapter, DocumentationCategory $category, string $locale): string
    {
        $prefix = $locale === 'cs' ? '/dokumentace/' : '/en/documentation/';

        return $prefix . $category->getSegment() . '/' . $chapter->getSegment();
    }

    private static function categoryPath(DocumentationCategory $category, string $locale): string
    {
        $prefix = $locale === 'cs' ? '/dokumentace/' : '/en/documentation/';

        return $prefix . $category->getSegment();
    }
}
