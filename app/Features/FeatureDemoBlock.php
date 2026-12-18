<?php

declare(strict_types=1);

namespace App\Features;

use App\Frontend\Page\ContentBlock;
use LogicException;

/**
 * Predava sablone jednu z podporovanych interaktivnich ukazek
 */
final readonly class FeatureDemoBlock implements ContentBlock
{
    /**
     * @param array<string, string> $labels
     */
    public function __construct(
        private string $type,
        private array $labels,
    ) {
        if (!in_array($type, ['upload', 'limit', 'errors'], true)) {
            throw new LogicException("Unknown feature demo $type");
        }
    }

    public function getType(): string
    {
        return $this->type;
    }

    /** @return array<string, string> */
    public function getLabels(): array
    {
        return $this->labels;
    }
}
