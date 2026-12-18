<?php

declare(strict_types=1);

use App\Documentation\DocumentationRegistry;
use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
$chapterFixture = require __DIR__ . '/Fixtures/documentation-routes.php';
$categoryFixture = require __DIR__ . '/Fixtures/documentation-categories.php';
$context = (new ApplicationContextFactory())->fromGlobals($root);
$kernel = (new KernelFactory())->create($context);
$chapterRoutes = DocumentationRegistry::routes();
$categoryRoutes = DocumentationRegistry::categoryRoutes();
$ids = DocumentationRegistry::ids();
$annotations = [
    'cs' => [
        'categories' => require $root . '/app/Documentation/Content/cs/categories.php',
        'chapters' => require $root . '/app/Language/cs/descriptions.php',
    ],
    'en' => [
        'categories' => require $root . '/app/Documentation/Content/en/categories.php',
        'chapters' => require $root . '/app/Language/en/descriptions.php',
    ],
];

if (count($chapterFixture) !== 53 || count($ids) !== 53 || count($categoryFixture) !== 14) {
    throw new RuntimeException('Documentation must contain 53 chapters in 14 categories.');
}

$expectedIds = array_column($chapterFixture, 0);
if ($ids !== $expectedIds) {
    throw new RuntimeException('Documentation chapter order differs from the independent fixture.');
}

$validPaths = [];
$categoryPaths = [];
foreach ($categoryFixture as [$categoryId, $csPath, $enPath]) {
    $category = DocumentationRegistry::category($categoryId);
    $routeId = 'documentation.category.' . $categoryId;
    if (($categoryRoutes[$routeId] ?? null) !== ['cs' => $csPath, 'en' => $enPath]) {
        throw new RuntimeException("Unexpected route map for category $categoryId.");
    }

    foreach (['cs' => $csPath, 'en' => $enPath] as $locale => $path) {
        if (str_ends_with($path, '/')) {
            throw new RuntimeException("Documentation category URL has a trailing slash at $path.");
        }
        $validPaths[] = $path;
        $categoryPaths[$path] = $categoryId;
        $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
        $html = (string) $response->getBody();
        if ($response->getStatusCode() !== 200 || $response->getHeaderLine('Content-Language') !== $locale) {
            throw new RuntimeException("Documentation category failed at $path.");
        }
        if (!str_contains($html, 'class="no-js" lang="' . $locale . '"') || !str_contains($html, '<h1>' . e($category->getTitle($locale)) . '</h1>')) {
            throw new RuntimeException("Wrong category content at $path.");
        }
        if (!str_contains($html, 'rel="canonical" href="https://lemonadeframework.ddev.site' . $path . '"')) {
            throw new RuntimeException("Wrong category canonical at $path.");
        }
        $categoryChapters = DocumentationRegistry::chaptersIn($categoryId);
        if (substr_count($html, '<li') < 3 || substr_count($html, 'data-catalog-id="documentation.') !== count($categoryChapters)) {
            throw new RuntimeException("Incomplete category navigation at $path.");
        }
        if (str_contains($html, '<aside') || str_contains($html, 'class="introtext"')) {
            throw new RuntimeException("Category overview duplicates detail navigation at $path.");
        }
        foreach ($categoryChapters as $chapter) {
            if (!str_contains($html, 'href="' . $chapterRoutes[$chapter->getId()][$locale] . '"')) {
                throw new RuntimeException("Category $path does not link to {$chapter->getId()}.");
            }
            $annotation = $annotations[$locale]['chapters'][$chapter->getId()] ?? null;
            if (!is_string($annotation) || $annotation === '' || !str_contains($html, e($annotation))) {
                throw new RuntimeException("Category $path is missing the annotation for {$chapter->getId()}.");
            }
        }
    }
}

$retiredPaths = [];
foreach ($chapterFixture as [$id, $commonPath, $previousCs, $flatCs, $flatEn]) {
    $expected = [
        'cs' => '/dokumentace' . $commonPath,
        'en' => '/en/documentation' . $commonPath,
    ];
    if (($chapterRoutes[$id] ?? null) !== $expected) {
        throw new RuntimeException("Unexpected route map for $id.");
    }

    $relativeCs = substr($expected['cs'], strlen('/dokumentace'));
    $relativeEn = substr($expected['en'], strlen('/en/documentation'));
    if ($relativeCs !== $relativeEn) {
        throw new RuntimeException("Language roots do not share the same technical path for $id.");
    }

    foreach ($expected as $locale => $path) {
        if (str_ends_with($path, '/')) {
            throw new RuntimeException("Documentation chapter URL has a trailing slash at $path.");
        }
        $validPaths[] = $path;
        $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
        $html = (string) $response->getBody();
        if ($response->getStatusCode() !== 200 || $response->getHeaderLine('Content-Language') !== $locale) {
            throw new RuntimeException("Documentation route failed at $path.");
        }
        if (!str_contains($html, 'rel="canonical" href="https://lemonadeframework.ddev.site' . $path . '"')) {
            throw new RuntimeException("Wrong canonical URL at $path.");
        }
        $category = DocumentationRegistry::categoryFor($id);
        $categoryPath = $categoryRoutes[$category->getRouteId()][$locale];
        if (substr_count($html, '<li') < 4 || !str_contains($html, 'href="' . $categoryPath . '"')) {
            throw new RuntimeException("Missing category breadcrumb at $path.");
        }
    }

    foreach (array_filter([$previousCs, $flatCs, $flatEn], static fn(?string $path): bool => $path !== null) as $path) {
        $retiredPaths[$path] = str_starts_with($path, '/en/') ? 'en' : 'cs';
    }

    $name = substr($id, strlen('documentation.'));
    foreach (['cs', 'en'] as $locale) {
        if (!is_file($root . "/app/Documentation/Content/$locale/$name.php")) {
            throw new RuntimeException("Missing $locale content for $id.");
        }
    }
}

if (count(array_unique($validPaths)) !== 134) {
    throw new RuntimeException('Documentation route map contains a URL collision.');
}

foreach ($validPaths as $path) {
    $retiredPaths[$path . '/'] = str_starts_with($path, '/en/') ? 'en' : 'cs';
}
$retiredPaths['/dokumentace/'] = 'cs';
$retiredPaths['/en/documentation/'] = 'en';
foreach ($retiredPaths as $path => $locale) {
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
    if ($response->getStatusCode() !== 404 || $response->getHeaderLine('Content-Language') !== $locale) {
        throw new RuntimeException("Retired documentation route does not return localized 404 at $path.");
    }
    if ($response->hasHeader('Location')) {
        throw new RuntimeException("Retired documentation route redirects at $path.");
    }
}

foreach (['/dokumentace/http/installation' => 'cs', '/en/documentation/database/request' => 'en'] as $path => $locale) {
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
    if ($response->getStatusCode() !== 404 || $response->getHeaderLine('Content-Language') !== $locale) {
        throw new RuntimeException("Nonexistent category and chapter combination was accepted at $path.");
    }
}

$boundaries = [
    'documentation.environment' => ['previous' => 'documentation.configuration', 'next' => 'documentation.lifecycle'],
    'documentation.cors' => ['previous' => 'documentation.middleware', 'next' => 'documentation.views-and-layouts'],
    'documentation.sitemap' => ['previous' => 'documentation.shared-hosting', 'next' => null],
];
foreach ($boundaries as $id => $expected) {
    if (DocumentationRegistry::neighbors($id) !== $expected) {
        throw new RuntimeException("Registry order produced wrong neighbors for $id.");
    }
}

foreach (['/dokumentace' => 'cs', '/en/documentation' => 'en'] as $path => $locale) {
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
    $html = (string) $response->getBody();
    foreach (DocumentationRegistry::categories() as $category) {
        if (substr_count($html, 'id="' . $category->getAnchor() . '"') !== 1) {
            throw new RuntimeException("Missing unique category anchor {$category->getAnchor()} in $locale overview.");
        }
        if (!str_contains($html, 'href="' . $categoryRoutes[$category->getRouteId()][$locale] . '"')) {
            throw new RuntimeException("Overview does not link category {$category->getId()} in $locale.");
        }
        $annotation = $annotations[$locale]['categories'][$category->getId()] ?? null;
        if (!is_string($annotation) || $annotation === '' || $annotation !== strip_tags($annotation) || !str_contains($html, e($annotation))) {
            throw new RuntimeException("Overview is missing a plain-text annotation for {$category->getId()} in $locale.");
        }
    }
    if (substr_count($html, 'data-catalog-id="documentation.category.') !== 14) {
        throw new RuntimeException("Overview does not contain exactly 14 category rows in $locale.");
    }
}

echo "53 chapters, 14 category pairs, 134 current documentation routes and retired routes OK\n";
