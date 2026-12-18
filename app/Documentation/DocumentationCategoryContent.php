<?php

declare(strict_types=1);

namespace App\Documentation;

use LogicException;

/**
 * Cte lokalizovane anotace kategorii oddelene od technickeho registru
 */
final readonly class DocumentationCategoryContent
{
    /** @return array<string, string> */
    public function all(string $locale): array
    {
        if (!in_array($locale, ['cs', 'en'], true)) {
            throw new LogicException(sprintf('Unsupported documentation locale "%s".', $locale));
        }

        /** @var array<string, string> $content */
        $content = require __DIR__ . '/Content/' . $locale . '/categories.php';

        return $content;
    }

    public function get(string $locale, string $categoryId): string
    {
        return $this->all($locale)[$categoryId]
            ?? throw new LogicException(sprintf('Missing %s introduction for documentation category "%s".', $locale, $categoryId));
    }
}
