<?php

declare(strict_types=1);

namespace App\Documentation;

/**
 * Popisuje jednu usporadanou kategorii dokumentace
 */
final readonly class DocumentationCategory
{
    /**
     * @param array{cs: string, en: string} $titles
     */
    public function __construct(
        private string $id,
        private string $anchor,
        private array $titles,
        private string $segment,
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getAnchor(): string
    {
        return $this->anchor;
    }

    public function getTitle(string $locale): string
    {
        return $this->titles[$locale] ?? throw new \InvalidArgumentException('Unsupported documentation locale.');
    }

    public function getSegment(): string
    {
        return $this->segment;
    }

    public function getRouteId(): string
    {
        return 'documentation.category.' . $this->id;
    }
}
