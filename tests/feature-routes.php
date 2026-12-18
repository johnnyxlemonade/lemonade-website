<?php

declare(strict_types=1);

use App\Features\FeatureRegistry;
use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

/**
 * @var array<string, array{
 *     slug: string,
 *     oldAnchor: string,
 *     related: list<string>,
 *     architectureAnchor?: string,
 *     cs: array{heading: string, summary: string, sections: list<string>},
 *     en: array{heading: string, summary: string, sections: list<string>}
 * }> $expected
 */
$expected = require __DIR__ . '/Fixtures/feature-routes.php';
/**
 * @var array<string, array{previousCs: string, cs: string, en: string}> $expectedExamples
 */
$expectedExamples = require __DIR__ . '/Fixtures/example-routes.php';
$routes = require $root . '/app/Config/Pages.php';
$kernel = (new KernelFactory())->create((new ApplicationContextFactory())->fromGlobals($root));
$exampleAnnotations = [
    'cs' => require $root . '/app/Language/cs/descriptions.php',
    'en' => require $root . '/app/Language/en/descriptions.php',
];

$request = static function (string $path) use ($kernel): array {
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));

    return [$response->getStatusCode(), (string) $response->getBody(), $response->getHeaderLine('Location')];
};
$check = static function (bool $valid, string $message): void {
    if (!$valid) {
        throw new RuntimeException($message);
    }
};

$check(array_keys($expected) === FeatureRegistry::ids(), 'Feature IDs or ordering differ from the fixture.');
$check(count($expected) === 21, 'Expected 21 feature topics.');

$overviews = [];
foreach (['cs' => '/funkce/', 'en' => '/en/features/'] as $locale => $path) {
    [$status, $html] = $request($path);
    $check($status === 200, "Feature overview returned $status at $path");
    $check(substr_count($html, '<h1') === 1, "Feature overview must have one H1 at $path");
    $check(substr_count($html, 'data-catalog-id="features.') === 21, "Feature overview must contain 21 rows at $path");
    $check(!str_contains($html, '<aside') && !str_contains($html, 'class="introtext"'), "Feature overview duplicates its navigation at $path");
    $overviews[$locale] = $html;
}

foreach ($expected as $id => $topic) {
    $registered = FeatureRegistry::get($id);
    $check($registered->getSlug() === $topic['slug'], "Slug differs for $id");
    $check($registered->getOldAnchor() === $topic['oldAnchor'], "Old anchor differs for $id");
    $check($registered->getRelated() === $topic['related'], "Related pages differ for $id");
    $check($registered->getArchitectureAnchor() === ($topic['architectureAnchor'] ?? null), "Architecture anchor differs for $id");

    $pair = [
        'cs' => '/funkce/' . $topic['slug'] . '/',
        'en' => '/en/features/' . $topic['slug'] . '/',
    ];
    $check($routes[$id] === $pair, "Routes differ for $id");

    foreach ($pair as $locale => $path) {
        $content = $topic[$locale];
        $other = $pair[$locale === 'cs' ? 'en' : 'cs'];
        [$status, $html] = $request($path);
        $check($status === 200, "Feature returned $status at $path");
        $check(substr_count($html, '<h1') === 1, "Feature must have one H1 at $path");
        $check(str_contains($html, '<h1>' . e($content['heading']) . '</h1>'), "Heading differs at $path");
        $check(str_contains($html, '<meta name="description" content="' . e($content['summary']) . '">'), "Description differs at $path");
        $check(str_contains($html, 'rel="canonical" href="https://lemonadeframework.ddev.site' . $path . '"'), "Canonical differs at $path");
        $check(str_contains($html, 'href="' . $other . '" title="'), "Language switch differs at $path");

        foreach ($content['sections'] as $section) {
            $check(str_contains($html, '<h2 id="' . $section . '">'), "Section $section is missing at $path");
        }

        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $json);
        $graph = json_decode($json[1] ?? '', true, flags: JSON_THROW_ON_ERROR);
        $breadcrumbs = $graph['@graph'][2]['breadcrumb']['itemListElement'];
        $check(count($breadcrumbs) === 3, "Breadcrumb count differs at $path");
        $check(parse_url($breadcrumbs[1]['item'], PHP_URL_PATH) === ($locale === 'cs' ? '/funkce/' : '/en/features/'), "Feature breadcrumb parent differs at $path");
        $check(parse_url($breadcrumbs[2]['item'], PHP_URL_PATH) === $path, "Feature breadcrumb destination differs at $path");

        foreach ($topic['related'] as $related) {
            $href = $routes[$related][$locale];
            if ($related === 'architecture' && isset($topic['architectureAnchor'])) {
                $href .= '#' . $topic['architectureAnchor'];
            }
            $check(str_contains($html, 'href="' . $href . '"'), "Related link $related is missing at $path");
        }

        $check(str_contains($overviews[$locale], 'href="' . $path . '"'), "Overview link is missing for $id ($locale)");
        $check(str_contains($overviews[$locale], e($content['summary'])), "Overview summary is missing for $id ($locale)");
    }
}

foreach ([
    '/funkce/upload/' => ['upload-demo', 'offset'],
    '/en/features/upload/' => ['upload-demo', 'offset'],
    '/funkce/rate-limiter/' => ['limit-demo', 'window'],
    '/en/features/rate-limiter/' => ['limit-demo', 'window'],
    '/funkce/error-handling/' => ['chyba-web', 'boundary'],
    '/en/features/error-handling/' => ['chyba-web', 'boundary'],
] as $path => [$demo, $section]) {
    [, $html] = $request($path);
    $check(str_contains($html, 'id="' . $demo . '"'), "Demo $demo is missing at $path");
    $check(str_contains($html, 'id="' . $section . '"'), "Demo section $section is missing at $path");
}
[, $plainFeature] = $request('/funkce/http/');
$check(!str_contains($plainFeature, 'id="upload-demo"') && !str_contains($plainFeature, 'id="limit-demo"'), 'Plain feature contains an unrelated demo.');
[, $databaseFeature] = $request('/funkce/database/');
$check(str_contains($databaseFeature, 'firstOrCreate'), 'Feature code sample was not loaded.');

foreach (['/funkce/unknown/', '/en/features/unknown/'] as $path) {
    [$status, , $location] = $request($path);
    $check($status === 404 && $location === '', "Unknown feature is not a direct 404 at $path");
}

$changedExamplePaths = 0;
foreach ($expectedExamples as $id => $pair) {
    $check($routes[$id] === ['cs' => $pair['cs'], 'en' => $pair['en']], "Example routes differ for $id");
    foreach (['cs', 'en'] as $locale) {
        [$status] = $request($pair[$locale]);
        $check($status === 200, "Example returned $status at {$pair[$locale]}");
    }

    if ($pair['previousCs'] !== $pair['cs']) {
        $changedExamplePaths++;
        [$status, , $location] = $request($pair['previousCs']);
        $check($status === 404 && $location === '', "Old example path is not a direct 404 at {$pair['previousCs']}");
    }
}
$check($changedExamplePaths === 8, 'Expected eight retired Czech example paths.');

foreach (['/ukazky/' => 'cs', '/en/examples/' => 'en'] as $path => $locale) {
    [$status, $html] = $request($path);
    $check($status === 200, "Example overview returned $status at $path");
    $check(!str_contains($html, 'sample-select') && !str_contains($html, 'data-preview') && !str_contains($html, '?tema='), "Example overview still uses client-side switching at $path");
    $check(substr_count($html, 'data-catalog-id="examples.') === 11, "Example overview must contain 11 rows at $path");
    foreach ($expectedExamples as $id => $pair) {
        $check(str_contains($html, 'href="' . $pair[$locale] . '"'), "Example overview link is missing at $path");
        $annotation = $exampleAnnotations[$locale][$id] ?? null;
        $check(is_string($annotation) && $annotation !== '' && $annotation === strip_tags($annotation), "Example annotation is invalid for $id ($locale)");
        $check(str_contains($html, e($annotation)), "Example annotation is missing for $id at $path");
    }
}

echo "21 feature pairs, 11 example pairs, content, navigation, demos and retired paths OK\n";
