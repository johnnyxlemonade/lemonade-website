<?php

declare(strict_types=1);

namespace App\Frontend;

use App\Documentation\DocumentationRegistry;
use App\Ecosystem\PackageCatalog;
use App\Examples\ExampleCatalog;
use App\Features\FeatureRegistry;

final readonly class SiteRouteMap
{
    /** @return array<string, array{cs: string, en: string}> */
    public static function pages(): array
    {
        static $pages;

        return $pages ??= require __DIR__ . '/../Config/Pages.php';
    }

    public static function isArticle(string $id): bool
    {
        if (DocumentationRegistry::contains($id)) {
            return true;
        }

        return FeatureRegistry::contains($id)
            || in_array($id, [...ExampleCatalog::ids(), ...PackageCatalog::ids()], true);
    }

    public static function isDocumentationCategory(string $id): bool
    {
        return str_starts_with($id, 'documentation.category.');
    }
}
