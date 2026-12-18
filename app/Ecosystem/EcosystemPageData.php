<?php

declare(strict_types=1);

namespace App\Ecosystem;

use App\Frontend\Page\ArticleCatalog;
use App\Frontend\Page\SitePage;
use App\Frontend\SitePageUrls;
use Lemonade\Framework\Localization\TranslatorInterface;
use LogicException;

/**
 * Pripravuje katalog, kontaktni odkazy a detaily balicku
 */
final readonly class EcosystemPageData
{
    public function __construct(private PackageCatalog $packages, private ArticleCatalog $articles, private TranslatorInterface $translator) {}

    /** @return array<string, mixed> */
    public function overview(string $locale): array
    {
        return ['packages' => $this->packages->all(), 'tags' => $this->translator->group('filters', $locale)];
    }

    /** @return array{projects: array<string, string>} */
    public function contact(): array
    {
        return ['projects' => $this->packages->issues()];
    }

    /** @return array<string, mixed> */
    public function article(SitePage $page, SitePageUrls $urls): array
    {
        $siblings = PackageCatalog::ids();
        $position = array_search($page->id, $siblings, true);
        if ($position === false) {
            throw new LogicException("Missing package navigation entry for $page->id");
        }
        return ['article' => $this->articles->article($page->id, $urls), 'siblings' => $siblings,
            'previous' => $siblings[$position - 1] ?? null, 'next' => $siblings[$position + 1] ?? null,
            'chapters' => [], 'filters' => []];
    }
}
