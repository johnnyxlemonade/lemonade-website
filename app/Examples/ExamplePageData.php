<?php

declare(strict_types=1);

namespace App\Examples;

use App\Frontend\Page\ArticleCatalog;
use App\Frontend\Page\SitePage;
use App\Frontend\SitePageUrls;
use Lemonade\Framework\Localization\TranslatorInterface;
use LogicException;

/**
 * Pripravuje data ukazek a zdrojove kody jednoduchych stranek
 */
final readonly class ExamplePageData
{
    public function __construct(private ExampleCatalog $examples, private ArticleCatalog $articles, private TranslatorInterface $translator) {}

    /** @return array<string, mixed> */
    public function overview(): array
    {
        return $this->examples->overview();
    }

    /** @return array{samples: array<string, string>} */
    public function samples(string $id, SitePageUrls $urls): array
    {
        return ['samples' => $this->examples->samples($id, $urls)];
    }

    /** @return array<string, mixed> */
    public function article(SitePage $page, SitePageUrls $urls): array
    {
        $siblings = ExampleCatalog::ids();
        $position = array_search($page->id, $siblings, true);
        if ($position === false) {
            throw new LogicException("Missing example navigation entry for $page->id");
        }
        return ['article' => $this->articles->article($page->id, $urls), 'siblings' => $siblings,
            'previous' => $siblings[$position - 1] ?? null, 'next' => $siblings[$position + 1] ?? null,
            'chapters' => [], 'filters' => $this->translator->group('filters', $page->locale)];
    }
}
