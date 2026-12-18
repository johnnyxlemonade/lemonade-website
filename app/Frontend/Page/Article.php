<?php

declare(strict_types=1);

namespace App\Frontend\Page;

use LogicException;

/**
 * Typovany redakcni clanek sdileny dokumentaci, ukazkami a ekosystemem
 */
final readonly class Article
{
    /** @var list<array{string, string}> */
    private array $links;

    /** @var array<string, ArticleSection> */
    private array $sections;

    private ?ComparisonBlock $comparison;

    /**
     * @param list<array{string, string}> $links
     * @param array<string, array{title: string, blocks: list<string|array<string, string>|ContentBlock>}> $sections
     * @param list<string|array<string, string>>|null $comparison
     */
    public function __construct(
        private string $heading,
        private string $intro,
        array $links,
        array $sections,
        private ?string $topic = null,
        ?array $comparison = null,
    ) {
        $this->links = $links;
        $typedSections = [];
        foreach ($sections as $anchor => $section) {
            $typedSections[$anchor] = new ArticleSection(
                $section['title'],
                self::blocks($section['blocks']),
            );
        }
        $this->sections = $typedSections;
        $this->comparison = $comparison === null ? null : self::comparison($comparison);
    }

    public function getHeading(): string
    {
        return $this->heading;
    }

    public function getIntro(): string
    {
        return $this->intro;
    }

    /** @return list<array{string, string}> */
    public function getLinks(): array
    {
        return $this->links;
    }

    /** @return array<string, ArticleSection> */
    public function getSections(): array
    {
        return $this->sections;
    }

    public function getTopic(): ?string
    {
        return $this->topic;
    }

    public function getComparison(): ?ComparisonBlock
    {
        return $this->comparison;
    }

    /**
     * @param list<string|array<string, string>|ContentBlock> $blocks
     * @return list<ContentBlock>
     */
    private static function blocks(array $blocks): array
    {
        return array_map(
            static fn(string|array|ContentBlock $block): ContentBlock => match (true) {
                $block instanceof ContentBlock => $block,
                is_string($block) => new TrustedHtmlBlock($block),
                default => new CodeBlock($block['file'], $block['id'], $block['code'], $block['aria'] ?? null),
            },
            $blocks,
        );
    }

    /** @param list<string|array<string, string>> $blocks */
    private static function comparison(array $blocks): ComparisonBlock
    {
        if (count($blocks) < 5 || count($blocks) % 2 === 0 || !is_string($blocks[0])) {
            throw new LogicException(sprintf('Comparison content must contain complete variants, got %d blocks.', count($blocks)));
        }

        $start = '~^<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="([^"]+)" hidden>(.*?)</div><div id="([^"]+)">$~s';
        if (preg_match($start, $blocks[0], $header) !== 1
            || preg_match_all('~<button type="button" aria-controls="([^"]+)" aria-pressed="(?:true|false)">(.*?)</button>~s', $header[2], $buttons, PREG_SET_ORDER) < 2) {
            throw new LogicException('Comparison content contains an unsupported control structure.');
        }

        $variants = [];
        $count = count($buttons);
        foreach ($buttons as $position => $button) {
            $code = $blocks[$position * 2 + 1] ?? null;
            $tail = $blocks[$position * 2 + 2] ?? null;
            if (!is_array($code) || !is_string($tail)) {
                throw new LogicException('Comparison content contains an incomplete variant.');
            }
            if ($position + 1 === $count) {
                $matched = preg_match('~^(.*?)</div></div>$~s', $tail, $result);
            } else {
                $matched = preg_match('~^(.*?)</div><div id="([^"]+)">$~s', $tail, $result);
                if ($matched === 1 && $result[2] !== $buttons[$position + 1][1]) {
                    $matched = 0;
                }
            }
            if ($matched !== 1 || ($position === 0 && $header[3] !== $button[1])) {
                throw new LogicException('Comparison content contains mismatched panel identifiers.');
            }
            $variants[] = new ComparisonVariant(
                label: html_entity_decode($button[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                panelId: $button[1],
                code: self::code($code),
                result: $result[1],
            );
        }

        return new ComparisonBlock(
            html_entity_decode($header[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            $variants,
        );
    }

    /** @param array<string, string> $block */
    private static function code(array $block): CodeBlock
    {
        return new CodeBlock($block['file'], $block['id'], $block['code'], $block['aria'] ?? null);
    }
}
