<?php

declare(strict_types=1);

namespace App\Features;

use App\Examples\ExampleCodeLoader;
use App\Frontend\Page\Article;
use App\Frontend\Page\CodeBlock;
use App\Frontend\Page\ContentBlock;
use App\Frontend\SiteNavigation;
use InvalidArgumentException;
use Lemonade\Framework\Localization\TranslatorInterface;

/**
 * Nacita vybrany clanek funkce a prevadi jeho bloky na sdileny obsahovy model
 */
final readonly class FeatureCatalog
{
    public function __construct(
        private ExampleCodeLoader $examples,
        private TranslatorInterface $translator,
    ) {}

    public function article(string $id, SiteNavigation $navigation): Article
    {
        $topic = FeatureRegistry::get($id);
        $content = $this->content($navigation->locale, $topic->getSlug());
        $metadata = FeatureRegistry::content($navigation->locale)[$id];
        $translations = $this->translator->group('feature_pages', $navigation->locale);
        $demos = [];
        foreach ($translations as $key => $value) {
            $parts = explode('.', $key, 3);
            if (count($parts) === 3 && $parts[0] === 'demos') {
                $demos[$parts[1]][$parts[2]] = $value;
            }
        }

        $sections = [];
        foreach ($content['sections'] as $anchor => $section) {
            $blocks = [];
            foreach ($section['blocks'] as $block) {
                $blocks[] = $this->block($block, $demos);
            }

            $sections[$anchor] = [
                'title' => $section['title'],
                'blocks' => $blocks,
            ];
        }

        $links = [];
        foreach ($topic->getRelated() as $related) {
            $fragment = $related === 'architecture' ? $topic->getArchitectureAnchor() : null;
            $links[] = [
                $navigation->urls->path($related) . ($fragment === null ? '' : "#$fragment"),
                $navigation->title($related),
            ];
        }

        return new Article(
            heading: $metadata['heading'],
            intro: htmlspecialchars($content['intro'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            links: $links,
            sections: $sections,
        );
    }

    /**
     * @param array<string, string> $block
     * @param array<string, array<string, string>> $demos
     */
    private function block(string|array $block, array $demos): string|ContentBlock
    {
        if (is_string($block)) {
            return $block;
        }

        if (isset($block['source'], $block['file'], $block['id'])
            && is_string($block['source'])
            && is_string($block['file'])
            && is_string($block['id'])) {
            return new CodeBlock(
                file: $block['file'],
                id: $block['id'],
                code: $this->examples->load($block['source']),
            );
        }

        $type = $block['demo'] ?? null;
        $labels = is_string($type) ? ($demos[$type] ?? null) : null;
        if (!is_string($type) || !is_array($labels)) {
            throw new InvalidArgumentException('Feature article contains an invalid content block.');
        }

        return new FeatureDemoBlock($type, $labels);
    }

    /**
     * @return array{
     *     intro: string,
     *     sections: array<string, array{title: string, blocks: list<string|array<string, string>>}>
     * }
     */
    private function content(string $locale, string $slug): array
    {
        $raw = require __DIR__ . "/Content/$locale/$slug.php";
        if (!is_array($raw) || !is_string($raw['intro'] ?? null) || !is_array($raw['sections'] ?? null)) {
            throw new InvalidArgumentException("Feature article $locale/$slug has invalid content.");
        }

        $sections = [];
        foreach ($raw['sections'] as $anchor => $section) {
            if (!is_string($anchor)
                || !is_array($section)
                || !is_string($section['title'] ?? null)
                || !is_array($section['blocks'] ?? null)
                || !array_is_list($section['blocks'])) {
                throw new InvalidArgumentException("Feature article $locale/$slug has an invalid section.");
            }

            $blocks = [];
            foreach ($section['blocks'] as $block) {
                if (is_string($block)) {
                    $blocks[] = $block;
                    continue;
                }

                if (!is_array($block)) {
                    throw new InvalidArgumentException("Feature article $locale/$slug has an invalid block.");
                }

                $values = [];
                foreach ($block as $key => $value) {
                    if (!is_string($key) || !is_string($value)) {
                        throw new InvalidArgumentException("Feature article $locale/$slug has an invalid block.");
                    }
                    $values[$key] = $value;
                }
                $blocks[] = $values;
            }

            $sections[$anchor] = [
                'title' => $section['title'],
                'blocks' => $blocks,
            ];
        }

        return ['intro' => $raw['intro'], 'sections' => $sections];
    }
}
