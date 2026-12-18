<?php

declare(strict_types=1);

namespace App\Documentation;

use JsonException;
use Lemonade\Framework\Core\Context\ApplicationContext;
use RuntimeException;

/**
 * Cte a atomicky uklada pripravene JSON indexy v neverejnem ulozisti
 */
final readonly class DocumentationSearchIndexStorage
{
    public function __construct(private ApplicationContext $context) {}

    /** @return array{version: int, locale: string, entries: list<array<string, mixed>>} */
    public function read(string $locale): array
    {
        $contents = $this->readRaw($locale);

        try {
            $index = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Documentation search index contains invalid JSON.', previous: $exception);
        }

        if (!is_array($index)
            || ($index['version'] ?? null) !== DocumentationSearchIndex::VERSION
            || ($index['locale'] ?? null) !== $locale
            || !isset($index['entries'])
            || !is_array($index['entries'])
            || !array_is_list($index['entries'])) {
            throw new RuntimeException('Documentation search index has an unsupported structure.');
        }

        foreach ($index['entries'] as $entry) {
            if (!is_array($entry)
                || !is_string($entry['id'] ?? null)
                || !is_string($entry['title'] ?? null)
                || !is_string($entry['search'] ?? null)
                || !is_array($entry['category'] ?? null)
                || !is_array($entry['sections'] ?? null)) {
                throw new RuntimeException('Documentation search index contains an invalid entry.');
            }
        }

        /** @var array{version: int, locale: string, entries: list<array<string, mixed>>} $index */
        return $index;
    }

    /** @param array{cs: string, en: string} $indexes */
    public function write(array $indexes): void
    {
        foreach ($indexes as $locale => $contents) {
            $path = $this->path($locale);
            $directory = dirname($path);
            if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new RuntimeException(sprintf('Could not create search index directory: %s', $directory));
            }

            $temporary = tempnam($directory, '.documentation-search-');
            if (!is_string($temporary)) {
                throw new RuntimeException(sprintf('Could not create temporary search index in: %s', $directory));
            }

            try {
                if (file_put_contents($temporary, $contents, LOCK_EX) !== strlen($contents)) {
                    throw new RuntimeException(sprintf('Could not write search index: %s', $temporary));
                }
                if (!chmod($temporary, 0644)) {
                    throw new RuntimeException(sprintf('Could not set search index permissions: %s', $temporary));
                }
                if (!rename($temporary, $path)) {
                    throw new RuntimeException(sprintf('Could not replace search index: %s', $path));
                }
            } finally {
                if (is_file($temporary)) {
                    unlink($temporary);
                }
            }
        }
    }

    /** @param array{cs: string, en: string} $indexes */
    public function isCurrent(array $indexes): bool
    {
        foreach ($indexes as $locale => $contents) {
            try {
                if ($this->readRaw($locale) !== $contents) {
                    return false;
                }
                $this->read($locale);
            } catch (RuntimeException) {
                return false;
            }
        }

        return true;
    }

    public function getPath(string $locale): string
    {
        return $this->path($locale);
    }

    private function readRaw(string $locale): string
    {
        $path = $this->path($locale);
        $contents = is_readable($path) ? file_get_contents($path) : false;
        if (!is_string($contents)) {
            throw new RuntimeException(sprintf(
                'Documentation search index is missing: %s. Run documentation:search-index:generate.',
                $path,
            ));
        }

        return $contents;
    }

    private function path(string $locale): string
    {
        if (!in_array($locale, ['cs', 'en'], true)) {
            throw new RuntimeException(sprintf('Unsupported documentation search locale "%s".', $locale));
        }

        return $this->context->resolveWritablePath('documentation/search/' . $locale . '.json');
    }
}
