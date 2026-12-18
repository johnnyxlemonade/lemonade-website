<?php

declare(strict_types=1);

namespace App\Frontend\Page;

/**
 * Predstavuje jeden pojmenovany oddil clanku s typovanymi bloky
 */
final readonly class ArticleSection
{
    /** @param list<ContentBlock> $blocks */
    public function __construct(
        private string $title,
        private array $blocks,
    ) {}

    public function getTitle(): string
    {
        return $this->title;
    }

    /** @return list<ContentBlock> */
    public function getBlocks(): array
    {
        return $this->blocks;
    }
}
