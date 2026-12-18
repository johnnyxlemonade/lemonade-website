<?php

declare(strict_types=1);

$root = dirname(__DIR__) . '/app/Language';
$files = glob($root . '/cs/*.php');
if ($files === false) {
    throw new RuntimeException('Translation directory could not be read.');
}
$groups = array_map('basename', $files);
sort($groups);

foreach ($groups as $group) {
    $czech = flattenTranslations(require $root . '/cs/' . $group);
    $english = flattenTranslations(require $root . '/en/' . $group);

    $czechKeys = array_keys($czech);
    $englishKeys = array_keys($english);
    sort($czechKeys);
    sort($englishKeys);
    if ($czechKeys !== $englishKeys) {
        throw new RuntimeException("Translation keys differ in $group.");
    }

    foreach ($czech as $key => $czechText) {
        $englishText = $english[$key];
        $czechPlaceholders = placeholders($czechText);
        $englishPlaceholders = placeholders($englishText);
        if ($czechPlaceholders !== $englishPlaceholders) {
            throw new RuntimeException("Translation placeholders differ for $group:$key.");
        }

        if (in_array(trim($czechText), ['.', ',', ';', ':', '!', '?'], true)
            || in_array(trim($englishText), ['.', ',', ';', ':', '!', '?'], true)) {
            throw new RuntimeException("Translation $group:$key contains punctuation without text.");
        }
    }
}

echo count($groups) . " translation groups, matching keys, placeholders and complete text values OK\n";

/** @return list<string> */
function placeholders(string $text): array
{
    preg_match_all('/\{([a-z][a-z0-9_]*)\}/', $text, $matches);
    $placeholders = array_values(array_unique($matches[1]));
    sort($placeholders);

    return $placeholders;
}

/**
 * @param array<string, mixed> $values
 * @return array<string, string>
 */
function flattenTranslations(array $values, string $prefix = ''): array
{
    $translations = [];
    foreach ($values as $key => $value) {
        $name = $prefix === '' ? $key : "$prefix.$key";
        if (is_array($value)) {
            $translations += flattenTranslations($value, $name);
            continue;
        }
        if (!is_string($value)) {
            throw new RuntimeException("Translation $name must be a string.");
        }
        $translations[$name] = $value;
    }

    return $translations;
}
