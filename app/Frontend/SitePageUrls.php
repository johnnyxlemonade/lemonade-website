<?php

declare(strict_types=1);

namespace App\Frontend;

use Lemonade\Framework\Routing\UrlGenerator;

final readonly class SitePageUrls
{
    public function __construct(
        private UrlGenerator $urls,
        public string $locale,
    ) {}

    public function path(string $id, ?string $locale = null): string
    {
        $locale ??= $this->locale;

        // Chybova stranka nema vlastni routu. Prepinac jazyka musi zachovat stav 404.
        if ($id === 'missing') {
            return SiteRouteMap::pages()['missing'][$locale];
        }

        $path = rtrim($this->urls->route("$locale.$id"), '/');

        return $id === 'documentation' || str_starts_with($id, 'documentation.')
            ? $path
            : $path . '/';
    }
}
