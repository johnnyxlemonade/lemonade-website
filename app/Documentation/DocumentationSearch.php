<?php

declare(strict_types=1);

namespace App\Documentation;

use App\Frontend\SitePageUrls;

/**
 * Vyhodnocuje dotaz nad pripravenym indexem jednoho jazyka
 */
final readonly class DocumentationSearch
{
    public function __construct(
        private DocumentationSearchIndexStorage $storage,
        private DocumentationSearchNormalizer $normalizer,
    ) {}

    /**
     * @return array{query: string, locale: string, total: int, results: list<array{id: string, title: string, category: string, section: string|null, url: string, excerpt: string}>}
     */
    public function search(string $query, string $locale, SitePageUrls $urls): array
    {
        $normalizedQuery = $this->normalizer->normalize($query);
        $terms = array_values(array_filter(
            explode(' ', $normalizedQuery),
            static fn(string $term): bool => $term !== '',
        ));
        $identifierQuery = trim($query, " \t\n\r\0\x0B()[]{};,");
        /** @var list<array{score: int, order: int, result: array{id: string, title: string, category: string, section: string|null, url: string, excerpt: string}}> $matches */
        $matches = [];

        foreach ($this->storage->read($locale)['entries'] as $entry) {
            $search = $this->requiredString($entry, 'search');
            if (!$this->containsAll($search, $terms)) {
                continue;
            }

            $section = $this->bestSection($entry, $terms, $identifierQuery);
            $matches[] = [
                'score' => $this->score($entry, $normalizedQuery, $identifierQuery, $section),
                'order' => $this->requiredInt($entry, 'order'),
                'result' => $this->result($entry, $query, $urls, $section),
            ];
        }

        usort($matches, static function (array $left, array $right): int {
            $score = $right['score'] <=> $left['score'];

            return $score !== 0 ? $score : $left['order'] <=> $right['order'];
        });

        return [
            'query' => $query,
            'locale' => $locale,
            'total' => count($matches),
            'results' => array_column(array_slice($matches, 0, 10), 'result'),
        ];
    }

    /** @param list<string> $terms */
    private function containsAll(string $text, array $terms): bool
    {
        foreach ($terms as $term) {
            if (!str_contains($text, $term)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<string, mixed> $entry
     * @param list<string> $terms
     * @return array<string, mixed>|null
     */
    private function bestSection(array $entry, array $terms, string $identifierQuery): ?array
    {
        $best = null;
        $bestScore = 0;
        foreach ($this->sections($entry) as $section) {
            $search = $this->requiredString($section, 'search');
            if (!$this->containsAll($search, $terms)) {
                continue;
            }

            $score = 100;
            if ($this->identifierMatch($section, $identifierQuery, true)) {
                $score = 400;
            } elseif ($this->identifierMatch($section, $identifierQuery, false)) {
                $score = 360;
            } elseif (str_contains($this->normalizer->normalize($this->requiredString($section, 'title')), implode(' ', $terms))) {
                $score = 300;
            }

            if ($score > $bestScore) {
                $best = $section;
                $bestScore = $score;
            }
        }

        return $best;
    }

    /**
     * @param array<string, mixed> $entry
     * @param array<string, mixed>|null $section
     */
    private function score(array $entry, string $query, string $identifierQuery, ?array $section): int
    {
        $title = $this->normalizer->normalize($this->requiredString($entry, 'title'));
        if ($title === $query) {
            return 1000;
        }
        if ($this->containsWholePhrase($title, $query)) {
            return 975;
        }
        if ($this->identifierMatch($entry, $identifierQuery, true)) {
            return 950;
        }
        if ($this->identifierMatch($entry, $identifierQuery, false)) {
            return 900;
        }
        if (str_contains($title, $query)) {
            return 800;
        }
        if (str_contains($this->normalizer->normalize($this->requiredString($entry, 'aliases')), $query)) {
            return 700;
        }
        if ($section !== null) {
            return 400 + (int) str_contains(
                $this->normalizer->normalize($this->requiredString($section, 'title')),
                $query,
            ) * 200;
        }

        return 100;
    }

    private function containsWholePhrase(string $text, string $phrase): bool
    {
        if ($phrase === '') {
            return false;
        }

        return preg_match(
            '/(?<![\p{L}\p{N}_])' . preg_quote($phrase, '/') . '(?![\p{L}\p{N}_])/u',
            $text,
        ) === 1;
    }

    /**
     * @param array<string, mixed> $entry
     * @param array<string, mixed>|null $section
     * @return array{id: string, title: string, category: string, section: string|null, url: string, excerpt: string}
     */
    private function result(array $entry, string $query, SitePageUrls $urls, ?array $section): array
    {
        $id = $this->requiredString($entry, 'id');
        $category = $entry['category'] ?? null;
        if (!is_array($category)) {
            throw new \RuntimeException('Documentation search entry has no category.');
        }

        $anchor = $section === null ? null : $this->requiredString($section, 'anchor');
        $source = $section === null
            ? $this->requiredString($entry, 'text')
            : $this->requiredString($section, 'text');

        return [
            'id' => $id,
            'title' => $this->requiredString($entry, 'title'),
            'category' => $this->requiredString($category, 'title'),
            'section' => $section === null ? null : $this->requiredString($section, 'title'),
            'url' => $urls->path($id) . ($anchor === null ? '' : '#' . rawurlencode($anchor)),
            'excerpt' => $this->excerpt($source, $query),
        ];
    }

    private function excerpt(string $text, string $query): string
    {
        $text = $this->normalizer->text($text);
        $normalized = $this->normalizer->normalize($text);
        $needle = $this->normalizer->normalize($query);
        $position = mb_strpos($normalized, $needle, 0, 'UTF-8');
        $start = $position === false ? 0 : max(0, $position - 70);
        $excerpt = mb_substr($text, $start, 180, 'UTF-8');

        return ($start > 0 ? '…' : '') . $excerpt . (mb_strlen($text, 'UTF-8') > $start + 180 ? '…' : '');
    }

    /** @param array<string, mixed> $item */
    private function identifierMatch(array $item, string $query, bool $caseSensitive): bool
    {
        $identifiers = $item['identifiers'] ?? null;
        if (!is_array($identifiers) || $query === '') {
            return false;
        }

        foreach ($identifiers as $identifier) {
            if (!is_string($identifier)) {
                continue;
            }
            if ($caseSensitive ? $identifier === $query : strcasecmp($identifier, $query) === 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<string, mixed> $entry
     * @return list<array<string, mixed>>
     */
    private function sections(array $entry): array
    {
        $sections = $entry['sections'] ?? null;
        if (!is_array($sections) || !array_is_list($sections)) {
            throw new \RuntimeException('Documentation search entry has invalid sections.');
        }

        /** @var list<array<string, mixed>> $sections */
        return $sections;
    }

    /** @param array<string, mixed> $item */
    private function requiredString(array $item, string $key): string
    {
        $value = $item[$key] ?? null;
        if (!is_string($value)) {
            throw new \RuntimeException(sprintf('Documentation search value "%s" is invalid.', $key));
        }

        return $value;
    }

    /** @param array<string, mixed> $item */
    private function requiredInt(array $item, string $key): int
    {
        $value = $item[$key] ?? null;
        if (!is_int($value)) {
            throw new \RuntimeException(sprintf('Documentation search value "%s" is invalid.', $key));
        }

        return $value;
    }
}
