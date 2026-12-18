<?php

declare(strict_types=1);

namespace App\Features;

use InvalidArgumentException;
use LogicException;

/**
 * Udrzuje jedinou mapu identit, poradi a adres stranek funkci
 */
final readonly class FeatureRegistry
{
    /** @return list<FeatureTopic> */
    public static function topics(): array
    {
        /** @var list<FeatureTopic>|null $topics */
        static $topics = null;

        if (is_array($topics)) {
            return $topics;
        }

        $definitions = require __DIR__ . '/Content/topics.php';
        $topics = [];
        foreach ($definitions as $id => $definition) {
            if (!is_string($id) || !is_array($definition)) {
                throw new LogicException('Feature registry contains an invalid topic.');
            }

            $topics[] = new FeatureTopic(
                id: $id,
                slug: self::string($definition, 'slug', $id),
                oldAnchor: self::string($definition, 'old_anchor', $id),
                related: self::stringList($definition['related'] ?? null, $id),
                architectureAnchor: isset($definition['architecture_anchor'])
                    ? self::string($definition, 'architecture_anchor', $id)
                    : null,
            );
        }

        return $topics;
    }

    public static function contains(string $id): bool
    {
        foreach (self::topics() as $topic) {
            if ($topic->getId() === $id) {
                return true;
            }
        }

        return false;
    }

    public static function get(string $id): FeatureTopic
    {
        foreach (self::topics() as $topic) {
            if ($topic->getId() === $id) {
                return $topic;
            }
        }

        throw new LogicException("Unknown feature topic $id");
    }

    /** @return list<string> */
    public static function ids(): array
    {
        return array_map(static fn(FeatureTopic $topic): string => $topic->getId(), self::topics());
    }

    /** @return array<string, array{cs: string, en: string}> */
    public static function routes(): array
    {
        $routes = [];
        foreach (self::topics() as $topic) {
            $slug = $topic->getSlug();
            $routes[$topic->getId()] = [
                'cs' => "/funkce/$slug/",
                'en' => "/en/features/$slug/",
            ];
        }

        return $routes;
    }

    /**
     * @return array<string, array{heading: string, summary: string}>
     */
    public static function content(string $locale): array
    {
        if (!in_array($locale, ['cs', 'en'], true)) {
            throw new InvalidArgumentException('Unsupported feature locale.');
        }

        $content = require __DIR__ . "/Content/$locale/topics.php";
        if (array_keys($content) !== self::ids()) {
            throw new LogicException("Feature summaries for $locale do not match the registry.");
        }

        return $content;
    }

    /** @param array<string, mixed> $definition */
    private static function string(array $definition, string $key, string $id): string
    {
        $value = $definition[$key] ?? null;
        if (!is_string($value) || $value === '') {
            throw new LogicException("Feature $id has an invalid $key.");
        }

        return $value;
    }

    /**
     * @return list<string>
     */
    private static function stringList(mixed $value, string $id): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new LogicException("Feature $id has invalid related pages.");
        }

        foreach ($value as $item) {
            if (!is_string($item) || $item === '') {
                throw new LogicException("Feature $id has invalid related pages.");
            }
        }

        return $value;
    }
}
