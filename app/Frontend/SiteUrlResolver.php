<?php

declare(strict_types=1);

namespace App\Frontend;

use Lemonade\Framework\Support\BaseUrlResolver;

/**
 * Sestavuje absolutni verejne adresy a jazykove alternativy webu
 */
final readonly class SiteUrlResolver
{
    public function __construct(
        private BaseUrlResolver $baseUrl,
    ) {}

    public function absolute(string $path = ''): string
    {
        return $this->baseUrl->baseUrl($path);
    }

    /**
     * @return array{cs: string, en: string, x-default: string}
     */
    public function alternates(SitePageUrls $urls, string $id): array
    {
        $czech = $this->absolute($urls->path($id, 'cs'));

        return [
            'cs' => $czech,
            'en' => $this->absolute($urls->path($id, 'en')),
            'x-default' => $czech,
        ];
    }
}
