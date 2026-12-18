<?php

declare(strict_types=1);

namespace App\Frontend\Page;

/**
 * Popisuje prepinatelne priklady bez HTML ovladacich prvku v obsahu
 */
final readonly class ComparisonBlock
{
    /** @param list<ComparisonVariant> $variants */
    public function __construct(private string $ariaLabel, private array $variants) {}

    public function getAriaLabel(): string
    {
        return $this->ariaLabel;
    }

    /** @return list<ComparisonVariant> */
    public function getVariants(): array
    {
        return $this->variants;
    }
}
