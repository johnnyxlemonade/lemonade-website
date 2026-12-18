<?php

declare(strict_types=1);

namespace App\Documentation;

/**
 * Popisuje stabilni identitu kapitoly, jejiho rodice a technicky segment
 */
final readonly class DocumentationChapter
{
    public function __construct(
        private string $id,
        private string $categoryId,
        private string $segment,
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getCategoryId(): string
    {
        return $this->categoryId;
    }

    public function getSegment(): string
    {
        return $this->segment;
    }
}
