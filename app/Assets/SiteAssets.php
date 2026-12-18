<?php

declare(strict_types=1);

namespace App\Assets;

use LogicException;

/**
 * Poskytuje spolecne vstupni soubory a staticke assety verejneho webu
 */
final readonly class SiteAssets
{
    /**
     * @param list<string> $styles
     * @param list<string> $fontPreloads
     * @param array<string, array{script: string, styles: list<string>, preloads: list<string>}> $entries
     * @param array<string, string> $images
     * @param array<string, string> $favicons
     * @param array<string, string> $socialCards
     * @param array<string, array<string, string>> $downloads
     * @param array<string, string> $profilerImages
     */
    public function __construct(
        private array $styles,
        private array $fontPreloads,
        private string $themeScript,
        private array $entries,
        private array $images,
        private array $favicons,
        private array $socialCards,
        private array $downloads,
        private array $profilerImages,
    ) {}

    /** @return list<string> */
    public function getStyles(): array
    {
        return $this->styles;
    }

    /** @return list<string> */
    public function getFontPreloads(): array
    {
        return $this->fontPreloads;
    }

    public function getThemeScript(): string
    {
        return $this->themeScript;
    }

    /** @return list<string> */
    public function getScripts(string $page): array
    {
        return [$this->entries['frontend']['script']];
    }

    /** @return list<string> */
    public function getPreloads(string $page): array
    {
        return $this->entries['frontend']['preloads'];
    }

    public function getImage(string $name): string
    {
        return $this->required($this->images, $name, 'image');
    }

    public function getFavicon(string $name): string
    {
        return $this->required($this->favicons, $name, 'favicon');
    }

    public function getSocialCard(string $locale): string
    {
        return $this->required($this->socialCards, $locale, 'social card');
    }

    public function getDownload(string $locale, string $name): string
    {
        $downloads = $this->downloads[$locale] ?? null;
        if (!is_array($downloads)) {
            throw new LogicException(sprintf('Unknown download locale "%s".', $locale));
        }

        return $this->required($downloads, $name, 'download');
    }

    public function getProfilerImage(string $name): string
    {
        return $this->required($this->profilerImages, $name, 'profiler image');
    }

    /**
     * @param array<string, string> $assets
     */
    private function required(array $assets, string $name, string $type): string
    {
        return $assets[$name] ?? throw new LogicException(sprintf('Unknown frontend %s "%s".', $type, $name));
    }
}
