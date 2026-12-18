<?php

declare(strict_types=1);

namespace App\Documentation;

use App\Frontend\Page\Article;
use App\Frontend\Page\ArticleCatalog;
use App\Frontend\Page\CodeBlock;
use App\Frontend\Page\ComparisonBlock;
use App\Frontend\Page\ContentBlock;
use App\Frontend\Page\TrustedHtmlBlock;
use App\Frontend\SiteNavigation;

/**
 * Sestavuje reprodukovatelny neverejny JSON index dokumentace
 */
final readonly class DocumentationSearchIndex
{
    public const int VERSION = 3;

    public function __construct(
        private DocumentationCategoryContent $categoryContent,
        private DocumentationSearchNormalizer $normalizer,
        private ArticleCatalog $articles,
    ) {}

    public function generate(SiteNavigation $navigation): string
    {
        /** @var array<string, string> $aliases */
        $aliases = require __DIR__ . '/Content/search.php';
        $entries = [];

        foreach (DocumentationRegistry::all() as $order => $chapter) {
            $id = $chapter->getId();
            $category = DocumentationRegistry::category($chapter->getCategoryId());
            $article = $this->articles->article($id, $navigation->urls);
            $summary = $navigation->description($id);
            $alias = $aliases[$id] ?? '';
            $sections = $this->sections($article);
            $comparison = $article->getComparison();
            $comparisonText = $comparison === null ? '' : $this->comparisonText($comparison);
            $text = $this->join([
                $category->getTitle($navigation->locale),
                $this->categoryContent->get($navigation->locale, $category->getId()),
                $article->getHeading(),
                $summary,
                $this->normalizer->text($article->getIntro()),
                $alias,
                $comparisonText,
                ...array_column($sections, 'text'),
            ]);

            $entries[] = [
                'id' => $id,
                'order' => $order,
                'category' => [
                    'id' => $category->getId(),
                    'title' => $category->getTitle($navigation->locale),
                    'intro' => $this->categoryContent->get($navigation->locale, $category->getId()),
                ],
                'title' => $article->getHeading(),
                'summary' => $summary,
                'intro' => $this->normalizer->text($article->getIntro()),
                'aliases' => $alias,
                'identifiers' => $this->identifiers($text),
                'text' => $text,
                'search' => $this->normalizer->normalize($text),
                'sections' => $sections,
            ];
        }

        return json_encode(
            ['version' => self::VERSION, 'locale' => $navigation->locale, 'entries' => $entries],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT,
        ) . "\n";
    }

    /**
     * @return list<array{anchor: string, title: string, text: string, search: string, identifiers: list<string>}>
     */
    private function sections(Article $article): array
    {
        $sections = [];
        foreach ($article->getSections() as $anchor => $section) {
            $parts = [$section->getTitle()];
            foreach ($section->getBlocks() as $block) {
                $parts[] = $this->blockText($block);
            }
            $text = $this->join($parts);
            $sections[] = [
                'anchor' => $anchor,
                'title' => $section->getTitle(),
                'text' => $text,
                'search' => $this->normalizer->normalize($text),
                'identifiers' => $this->identifiers($text),
            ];
        }

        return $sections;
    }

    private function blockText(ContentBlock $block): string
    {
        if ($block instanceof TrustedHtmlBlock) {
            return $this->normalizer->text($block->getHtml());
        }

        if ($block instanceof CodeBlock) {
            return $this->join([$block->getFile(), $block->getCode()]);
        }

        return '';
    }

    private function comparisonText(ComparisonBlock $comparison): string
    {
        $parts = [$comparison->getAriaLabel()];
        foreach ($comparison->getVariants() as $variant) {
            $parts[] = $variant->getLabel();
            $parts[] = $variant->getCode()->getFile();
            $parts[] = $variant->getCode()->getCode();
            $parts[] = $this->normalizer->text($variant->getResult());
        }

        return $this->join($parts);
    }

    /** @return list<string> */
    private function identifiers(string $text): array
    {
        preg_match_all('/(?<![A-Za-z0-9_])([A-Za-z_][A-Za-z0-9_]*(?:(?:::|->)[A-Za-z_][A-Za-z0-9_]*)?)/', $text, $matches);

        return array_values(array_unique(array_filter(
            $matches[1],
            static fn(mixed $identifier): bool => is_string($identifier),
        )));
    }

    /** @param list<string> $parts */
    private function join(array $parts): string
    {
        $nonEmpty = array_filter($parts, static fn(string $part): bool => $part !== '');

        return trim(preg_replace('/\s+/u', ' ', implode(' ', $nonEmpty)) ?? implode(' ', $parts));
    }
}
