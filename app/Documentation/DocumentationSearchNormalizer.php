<?php

declare(strict_types=1);

namespace App\Documentation;

/**
 * Pripravuje citelny a normalizovany text pro index a dotazy dokumentace
 */
final readonly class DocumentationSearchNormalizer
{
    public function text(string $value): string
    {
        $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $separated = preg_replace('/<[^>]+>/u', ' ', $decoded) ?? $decoded;

        return trim(preg_replace('/\s+/u', ' ', $separated) ?? $separated);
    }

    public function normalize(string $value): string
    {
        $value = mb_strtolower($this->text($value), 'UTF-8');
        $value = strtr($value, [
            'á' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'í' => 'i',
            'ň' => 'n', 'ó' => 'o', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u',
            'ů' => 'u', 'ý' => 'y', 'ž' => 'z',
        ]);

        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }
}
