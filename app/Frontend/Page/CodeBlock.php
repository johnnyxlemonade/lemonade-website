<?php

declare(strict_types=1);

namespace App\Frontend\Page;

/**
 * Uchovava popisek a zdrojovy kod, ktery sablona vzdy escapuje
 */
final readonly class CodeBlock implements ContentBlock
{
    public function __construct(
        private string $file,
        private string $id,
        private string $code,
        private ?string $ariaLabel = null,
    ) {}

    public function getFile(): string
    {
        return $this->file;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getAriaLabel(): string
    {
        return $this->ariaLabel ?? $this->file;
    }
}
