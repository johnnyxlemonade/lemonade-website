<?php

declare(strict_types=1);

use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;
use Psr\Http\Message\ResponseInterface;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$routes = require $root . '/app/Config/Pages.php';
$context = (new ApplicationContextFactory())->fromGlobals($root);
$baseUrl = rtrim((string) getenv('APP_BASE_URL'), '/');
$kernel = (new KernelFactory())->create($context);

$expected = ['cs' => [], 'en' => []];
foreach ($routes as $id => $languages) {
    if ($id === 'missing') {
        continue;
    }

    foreach ($languages as $locale => $path) {
        $expected[$locale][] = $baseUrl . $path;
    }
}

$responses = [
    'cs-first' => $kernel->run((new ServerRequest('GET', 'http://localhost/sitemap.xml'))->withHeader('Accept-Language', 'en')),
    'en' => $kernel->run((new ServerRequest('GET', 'http://localhost/en/sitemap.xml'))->withHeader('Accept-Language', 'cs')),
    'cs-second' => $kernel->run((new ServerRequest('GET', 'http://localhost/sitemap.xml'))->withHeader('Accept-Language', 'en')),
];

$bodies = [];
foreach ($responses as $name => $response) {
    assertSitemapResponse($response, str_starts_with($name, 'cs') ? 'cs' : 'en', $name);
    $bodies[$name] = (string) $response->getBody();
}

$locations = [
    'cs' => sitemapLocations($bodies['cs-first']),
    'en' => sitemapLocations($bodies['en']),
];
if (sitemapLocations($bodies['cs-second']) !== $locations['cs']) {
    throw new RuntimeException('Repeated Czech sitemap differs on one kernel.');
}

foreach (['cs', 'en'] as $locale) {
    if ($locations[$locale] !== $expected[$locale]) {
        throw new RuntimeException("$locale sitemap differs from public canonical routes.");
    }
    if (count($locations[$locale]) !== 118 || count(array_unique($locations[$locale])) !== 118) {
        throw new RuntimeException("$locale sitemap must contain 118 unique URLs.");
    }

    foreach ($locations[$locale] as $location) {
        $parts = parse_url($location);
        if (!is_array($parts)
            || ($parts['scheme'] ?? null) !== 'https'
            || ($parts['host'] ?? null) !== 'lemonadeframework.ddev.site'
            || isset($parts['query'])
            || isset($parts['fragment'])) {
            throw new RuntimeException("Invalid $locale sitemap location $location.");
        }

        $path = $parts['path'] ?? null;
        if (!is_string($path)) {
            throw new RuntimeException("Sitemap location has no path: $location.");
        }
        $page = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
        $html = (string) $page->getBody();
        if ($page->getStatusCode() !== 200 || !str_contains($html, 'rel="canonical" href="' . $location . '"')) {
            throw new RuntimeException("Sitemap location does not match HTML canonical: $location.");
        }
    }
}

$intersection = array_intersect($locations['cs'], $locations['en']);
if ($intersection !== [] || count(array_unique([...$locations['cs'], ...$locations['en']])) !== 236) {
    throw new RuntimeException('Localized sitemaps overlap or do not cover every canonical page.');
}
if (!in_array($baseUrl . '/', $locations['cs'], true) || !in_array($baseUrl . '/en/', $locations['en'], true)) {
    throw new RuntimeException('Localized sitemaps are missing their home pages.');
}
foreach ($bodies as $name => $body) {
    if (str_contains($body, 'xmlns:xhtml') || str_contains($body, 'hreflang') || str_contains($body, 'x-default')) {
        throw new RuntimeException("Sitemap $name contains HTML language alternatives.");
    }
}

$robots = $kernel->run(new ServerRequest('GET', 'http://localhost/robots.txt'));
$robotsText = (string) $robots->getBody();
foreach (['/sitemap.xml', '/en/sitemap.xml'] as $path) {
    if (substr_count($robotsText, 'Sitemap: ' . $baseUrl . $path) !== 1) {
        throw new RuntimeException("robots.txt must contain $path exactly once.");
    }
}
if (substr_count($robotsText, 'Sitemap: ') !== 2) {
    throw new RuntimeException('robots.txt must contain exactly two sitemap entries.');
}

echo "118 Czech and 118 English sitemap URLs, empty intersection and two robots entries OK\n";

function assertSitemapResponse(ResponseInterface $response, string $locale, string $name): void
{
    if ($response->getStatusCode() !== 200
        || $response->hasHeader('Location')
        || $response->getHeaderLine('Content-Language') !== $locale
        || !str_starts_with($response->getHeaderLine('Content-Type'), 'application/xml; charset=UTF-8')) {
        throw new RuntimeException("Invalid sitemap response $name.");
    }
}

/** @return list<string> */
function sitemapLocations(string $xml): array
{
    $document = new DOMDocument();
    if (!$document->loadXML($xml, LIBXML_NONET)) {
        throw new RuntimeException('Sitemap is not valid XML.');
    }
    if ($document->documentElement?->localName !== 'urlset'
        || $document->documentElement->namespaceURI !== 'http://www.sitemaps.org/schemas/sitemap/0.9') {
        throw new RuntimeException('Sitemap has an invalid root element or namespace.');
    }

    $xpath = new DOMXPath($document);
    $xpath->registerNamespace('sitemap', 'http://www.sitemaps.org/schemas/sitemap/0.9');
    $nodes = $xpath->query('/sitemap:urlset/sitemap:url/sitemap:loc');
    if ($nodes === false) {
        throw new RuntimeException('Sitemap locations could not be queried.');
    }

    $locations = [];
    foreach ($nodes as $node) {
        if (!$node instanceof DOMElement) {
            throw new RuntimeException('Sitemap location is not an XML element.');
        }
        $locations[] = $node->textContent;
    }

    return $locations;
}
