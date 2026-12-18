<?php

declare(strict_types=1);

namespace App\Features;

/**
 * Popisuje stabilni identitu a vazby jedne funkce frameworku
 */
final readonly class FeatureTopic
{
    /**
     * @param list<string> $related
     */
    public function __construct(
        private string $id,
        private string $slug,
        private string $oldAnchor,
        private array $related,
        private ?string $architectureAnchor,
    ) {}

    public function getId(): string
    {
        return $this->id;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getOldAnchor(): string
    {
        return $this->oldAnchor;
    }

    /** @return list<string> */
    public function getRelated(): array
    {
        return $this->related;
    }

    public function getArchitectureAnchor(): ?string
    {
        return $this->architectureAnchor;
    }
}
