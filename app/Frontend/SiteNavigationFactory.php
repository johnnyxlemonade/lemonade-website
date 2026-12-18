<?php

declare(strict_types=1);

namespace App\Frontend;

use App\Documentation\DocumentationCategoryContent;
use App\Documentation\DocumentationRegistry;
use App\Features\FeatureRegistry;
use InvalidArgumentException;
use Lemonade\Framework\Localization\TranslatorInterface;
use Lemonade\Framework\Routing\UrlGenerator;

final readonly class SiteNavigationFactory
{
    public function __construct(
        private TranslatorInterface $translator,
        private UrlGenerator $urls,
        private DocumentationCategoryContent $categoryContent,
    ) {}

    public function create(string $locale): SiteNavigation
    {
        if (!in_array($locale, ['cs', 'en'], true)) {
            throw new InvalidArgumentException('Unsupported language.');
        }

        $categoryTitles = [];
        $categoryDescriptions = [];
        $introductions = $this->categoryContent->all($locale);
        foreach (DocumentationRegistry::categories() as $category) {
            $routeId = $category->getRouteId();
            $categoryTitles[$routeId] = $category->getTitle($locale);
            $categoryDescriptions[$routeId] = $introductions[$category->getId()];
        }

        $featureTitles = [];
        $featureDescriptions = [];
        foreach (FeatureRegistry::content($locale) as $id => $content) {
            $featureTitles[$id] = $content['heading'];
            $featureDescriptions[$id] = $content['summary'];
        }

        return new SiteNavigation(
            locale: $locale,
            urls: new SitePageUrls($this->urls, $locale),
            titles: $this->translator->group('titles', $locale) + $featureTitles,
            descriptions: $this->translator->group('descriptions', $locale) + $featureDescriptions,
            labels: $this->translator->group('website', $locale),
            categoryTitles: $categoryTitles,
            categoryDescriptions: $categoryDescriptions,
        );
    }
}
