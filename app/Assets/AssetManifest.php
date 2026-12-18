<?php

declare(strict_types=1);

namespace App\Assets;

use JsonException;
use RuntimeException;

/**
 * Nacita a kontroluje frontendove soubory vytvorene pomoci Vite
 */
final class AssetManifest
{
    /** @var array<string, array<string, mixed>>|null */
    private ?array $loadedManifest = null;

    /**
     * Nastavuje cesty k manifestu a sestavenym souborum
     */
    public function __construct(
        private readonly string $manifestPath,
        private readonly string $buildPath,
        private readonly string $publicPrefix = '/assets/frontend',
    ) {}

    /**
     * Vraci hlavni JavaScriptovy soubor vcetne CSS a dalsich zavislosti
     *
     * @return array{script: string, styles: list<string>, preloads: list<string>}
     */
    public function entry(string $source): array
    {
        $manifest = $this->manifest();
        $entry = $manifest[$source] ?? null;

        if (!is_array($entry) || ($entry['isEntry'] ?? false) !== true) {
            throw new RuntimeException(sprintf('Vite entry "%s" is missing from manifest.', $source));
        }

        $script = $this->assetUrl($this->requiredFile($entry, $source));
        $styles = [];
        $preloads = [];

        $this->collectDependencies($manifest, $entry, $styles, $preloads, []);

        return [
            'script' => $script,
            'styles' => array_values(array_unique($styles)),
            'preloads' => array_values(array_unique($preloads)),
        ];
    }

    /**
     * Vraci URL samostatneho CSS souboru z manifestu
     */
    public function stylesheet(string $source): string
    {
        $manifest = $this->manifest();
        $entry = $manifest[$source] ?? null;

        if (!is_array($entry) || ($entry['isEntry'] ?? false) !== true) {
            throw new RuntimeException(sprintf('Vite entry "%s" is missing from manifest.', $source));
        }

        $file = $this->requiredFile($entry, $source);
        if (pathinfo($file, PATHINFO_EXTENSION) !== 'css') {
            throw new RuntimeException(sprintf('Vite entry "%s" is not a stylesheet.', $source));
        }

        return $this->assetUrl($file);
    }

    /**
     * Vraci URL lokalniho WOFF2 fontu z manifestu
     */
    public function font(string $source): string
    {
        $entry = $this->manifest()[$source] ?? null;
        if (!is_array($entry)) {
            throw new RuntimeException(sprintf('Vite font "%s" is missing from manifest.', $source));
        }

        $file = $this->requiredFile($entry, $source);
        if (pathinfo($file, PATHINFO_EXTENSION) !== 'woff2') {
            throw new RuntimeException(sprintf('Vite font "%s" is not a WOFF2 file.', $source));
        }

        return $this->assetUrl($file);
    }

    /**
     * Vraci URL statickeho souboru bez vyhledavani v manifestu
     */
    public function staticAsset(string $file): string
    {
        return $this->assetUrl($file);
    }

    /**
     * Nacte manifest z JSON souboru a ulozi jej do pameti pro dalsi pouziti
     *
     * @return array<string, array<string, mixed>>
     */
    private function manifest(): array
    {
        if ($this->loadedManifest !== null) {
            return $this->loadedManifest;
        }

        if (!is_file($this->manifestPath) || !is_readable($this->manifestPath)) {
            throw new RuntimeException(sprintf('Vite manifest is missing or unreadable: %s', $this->manifestPath));
        }

        $contents = file_get_contents($this->manifestPath);
        if (!is_string($contents)) {
            throw new RuntimeException(sprintf('Vite manifest could not be read: %s', $this->manifestPath));
        }

        try {
            $manifest = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Vite manifest contains invalid JSON.', previous: $exception);
        }

        if (!is_array($manifest)) {
            throw new RuntimeException('Vite manifest must contain a JSON object.');
        }

        /** @var array<string, array<string, mixed>> $manifest */
        return $this->loadedManifest = $manifest;
    }

    /**
     * Postupne dohledava vsechny CSS a JavaScriptove zavislosti souboru
     * Zamezuje nekonecnemu prochazeni vzajemne propojenych zavislosti
     *
     * @param array<string, array<string, mixed>> $manifest
     * @param array<string, mixed> $entry
     * @param list<string> $styles
     * @param list<string> $preloads
     * @param array<string, true> $visited
     */
    private function collectDependencies(
        array $manifest,
        array $entry,
        array &$styles,
        array &$preloads,
        array $visited,
    ): void {
        foreach ($this->stringList($entry['css'] ?? []) as $file) {
            $styles[] = $this->assetUrl($file);
        }

        foreach ($this->stringList($entry['imports'] ?? []) as $import) {
            if (isset($visited[$import])) {
                continue;
            }

            $importedEntry = $manifest[$import] ?? null;
            if (!is_array($importedEntry)) {
                throw new RuntimeException(sprintf('Vite manifest import "%s" is missing.', $import));
            }

            $visited[$import] = true;
            $preloads[] = $this->assetUrl($this->requiredFile($importedEntry, $import));
            $this->collectDependencies($manifest, $importedEntry, $styles, $preloads, $visited);
        }
    }

    /**
     * Vraci vyslednou cestu k souboru ze zaznamu v manifestu
     *
     * @param array<string, mixed> $entry
     */
    private function requiredFile(array $entry, string $key): string
    {
        $file = $entry['file'] ?? null;
        if (!is_string($file) || $file === '') {
            throw new RuntimeException(sprintf('Vite manifest entry "%s" has no output file.', $key));
        }

        return $file;
    }

    /**
     * Overuje, ze seznam obsahuje pouze neprazdne textove retezce
     *
     * @return list<string>
     */
    private function stringList(mixed $value): array
    {
        if (!is_array($value)) {
            throw new RuntimeException('Vite manifest dependency list must be an array.');
        }

        $files = [];
        foreach ($value as $file) {
            if (!is_string($file) || $file === '') {
                throw new RuntimeException('Vite manifest dependency paths must be non-empty strings.');
            }
            $files[] = $file;
        }

        return $files;
    }

    /**
     * Overi existenci souboru na disku a sestavi jeho verejnou URL
     */
    private function assetUrl(string $file): string
    {
        $normalized = $this->normalizedPath($file);

        $path = $this->buildPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
        if (!is_file($path)) {
            throw new RuntimeException(sprintf('Frontend asset is missing: %s', $path));
        }

        return rtrim($this->publicPrefix, '/') . '/' . $normalized;
    }

    /**
     * Odstranuje pocatecni lomitka a kontroluje nepovolene cesty
     */
    private function normalizedPath(string $path): string
    {
        $normalized = ltrim($path, '/');
        if ($normalized === '' || str_contains($normalized, '..')) {
            throw new RuntimeException(sprintf('Vite assets contain an unsafe path: %s', $path));
        }

        return $normalized;
    }
}
