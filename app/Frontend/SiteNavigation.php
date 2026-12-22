<?php

declare(strict_types=1);

namespace App\Frontend;

use LogicException;

/**
 * Poskytuje lokalizovane popisky a odkazy verejne navigace
 */
final readonly class SiteNavigation
{
    public const array MENU = [
        'getting-started', 'documentation', 'features', 'architecture',
        'examples', 'ecosystem', 'about', 'contact',
    ];

    public const array FOOTER = [
        'footerFramework' => ['features', 'architecture', 'ecosystem', 'pixeleaf'],
        'footerDevelopers' => ['getting-started', 'documentation', 'examples', 'api'],
        'footerProject' => ['about', 'github', 'packagist', 'contact', 'email'],
    ];

    private const array FOOTER_LABELS = [
        'examples' => 'code',
        'api' => 'reference',
        'about' => 'footerAbout',
    ];

    private const array FOOTER_URLS = [
        'pixeleaf' => SiteSettings::PIXELEAF,
        'api' => SiteSettings::API_REFERENCE,
        'github' => SiteSettings::GITHUB_REPOSITORY,
        'packagist' => SiteSettings::PACKAGIST,
        'email' => 'mailto:' . SiteSettings::AUTHOR_EMAIL,
    ];

    private const array FOOTER_EXTERNAL_ITEMS = [
        'pixeleaf' => true,
        'api' => true,
        'github' => true,
        'packagist' => true,
    ];

    public string $other;

    /**
     * @param array<string, string> $titles
     * @param array<string, string> $descriptions
     * @param array<string, string> $labels
     * @param array<string, string> $categoryTitles
     * @param array<string, string> $categoryDescriptions
     */
    public function __construct(
        public string $locale,
        public SitePageUrls $urls,
        private array $titles,
        private array $descriptions,
        private array $labels,
        private array $categoryTitles,
        private array $categoryDescriptions,
    ) {
        $this->other = $locale === 'cs' ? 'en' : 'cs';
    }

    public function label(string $key): string
    {
        return $this->labels[$key] ?? throw new LogicException("Missing UI label $key");
    }

    public function title(string $id): string
    {
        return $this->titles[$id] ?? $this->categoryTitles[$id] ?? throw new LogicException("Missing title for $id");
    }

    public function description(string $id): string
    {
        return $this->descriptions[$id] ?? $this->categoryDescriptions[$id]
            ?? throw new LogicException("Missing description for $id");
    }

    public function footerTitle(string $id): string
    {
        if ($id === 'github') {
            return 'GitHub';
        }

        if ($id === 'packagist') {
            return 'Packagist';
        }

        if ($id === 'pixeleaf') {
            return 'Pixeleaf';
        }

        if ($id === 'email') {
            return SiteSettings::AUTHOR_EMAIL;
        }

        $label = self::FOOTER_LABELS[$id] ?? null;

        return $label === null ? $this->title($id) : $this->label($label);
    }

    public function footerUrl(string $id): string
    {
        return self::FOOTER_URLS[$id] ?? $this->urls->path($id);
    }

    public static function isExternalFooterItem(string $id): bool
    {
        return isset(self::FOOTER_EXTERNAL_ITEMS[$id]);
    }
}
