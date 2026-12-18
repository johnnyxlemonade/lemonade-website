<?php

declare(strict_types=1);

namespace App\Frontend\Page;

/**
 * Uchovava duveryhodne redakcni HTML z lokalniho obsahoveho souboru
 */
final readonly class TrustedHtmlBlock implements ContentBlock
{
    public function __construct(
        private string $html,
    ) {}

    public function getHtml(): string
    {
        return $this->html;
    }
}
