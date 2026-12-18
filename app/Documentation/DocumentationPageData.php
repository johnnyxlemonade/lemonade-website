<?php

declare(strict_types=1);

namespace App\Documentation;

use App\Frontend\Page\ArticleCatalog;
use App\Frontend\Page\SitePage;
use App\Frontend\SitePageUrls;

/**
 * Pripravuje data prehledu a detailu dokumentace
 */
final readonly class DocumentationPageData
{
    /** @var list<string> */
    private const array HOME_CHAPTERS = [
        'documentation.installation',
        'documentation.project-structure',
        'documentation.configuration',
        'documentation.dependency-injection',
        'documentation.routing',
        'documentation.controllers',
        'documentation.middleware',
        'documentation.views-and-layouts',
        'documentation.json-api',
        'documentation.migrations',
        'documentation.forms',
        'documentation.localization',
        'documentation.cli-and-cron',
        'documentation.production-deployment',
    ];

    public function __construct(
        private DocumentationRegistry $registry,
        private ArticleCatalog $articles,
    ) {}

    /**
     * @return array{
     *     chapters: array<string, array{anchor: string, chapters: array<string, string>}>,
     *     documentationCategories: list<DocumentationCategory>,
     *     homeChapters: list<string>
     * }
     */
    public function overview(string $locale): array
    {
        return [
            'chapters' => $this->registry->grouped($locale),
            'documentationCategories' => DocumentationRegistry::categories(),
            'homeChapters' => self::HOME_CHAPTERS,
        ];
    }

    /** @return array<string, mixed> */
    public function category(SitePage $page): array
    {
        $category = DocumentationRegistry::categoryFromRouteId($page->id);

        return [
            'category' => $category,
            'categoryChapters' => DocumentationRegistry::chaptersIn($category->getId()),
        ];
    }

    /** @return array<string, mixed> */
    public function article(SitePage $page, SitePageUrls $urls): array
    {
        $neighbors = DocumentationRegistry::neighbors($page->id);
        return ['article' => $this->articles->article($page->id, $urls), 'siblings' => DocumentationRegistry::ids(),
            'previous' => $neighbors['previous'], 'next' => $neighbors['next'],
            'chapters' => $this->registry->grouped($page->locale),
            'currentCategory' => DocumentationRegistry::categoryFor($page->id)->getId(), 'filters' => []];
    }
}
