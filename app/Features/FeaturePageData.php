<?php

declare(strict_types=1);

namespace App\Features;

use App\Frontend\Page\SitePage;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\Localization\TranslatorInterface;
use LogicException;

/**
 * Pripravuje lehky prehled a data detailu funkci
 */
final readonly class FeaturePageData
{
    public function __construct(
        private FeatureCatalog $features,
        private TranslatorInterface $translator,
    ) {}

    /** @return array<string, mixed> */
    public function overview(string $locale): array
    {
        return [
            'featureText' => $this->translator->group('feature_pages', $locale),
            'topics' => FeatureRegistry::content($locale),
        ];
    }

    /** @return array<string, mixed> */
    public function article(SitePage $page, SiteNavigation $navigation): array
    {
        $siblings = FeatureRegistry::ids();
        $position = array_search($page->id, $siblings, true);
        if ($position === false) {
            throw new LogicException("Missing feature navigation entry for $page->id");
        }

        $filters = [];
        foreach (FeatureRegistry::content($page->locale) as $id => $content) {
            $filters[$id] = $content['heading'] . ' ' . $content['summary'];
        }

        return [
            'article' => $this->features->article($page->id, $navigation),
            'siblings' => $siblings,
            'previous' => $siblings[$position - 1] ?? null,
            'next' => $siblings[$position + 1] ?? null,
            'chapters' => [],
            'filters' => $filters,
        ];
    }
}
