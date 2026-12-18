<?php

declare(strict_types=1);

namespace App\Frontend\Page;

/**
 * Popisuje jednu volbu interaktivniho porovnani
 */
final readonly class ComparisonVariant
{
    public function __construct(
        private string $label,
        private string $panelId,
        private CodeBlock $code,
        private string $result,
    ) {}

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getPanelId(): string
    {
        return $this->panelId;
    }

    public function getCode(): CodeBlock
    {
        return $this->code;
    }

    public function getResult(): string
    {
        return $this->result;
    }
}
