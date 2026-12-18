<?php

declare(strict_types=1);

use App\Documentation\DocumentationSearchIndexStorage;
use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\Kernel;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
$context = (new ApplicationContextFactory())->fromGlobals($root);
$kernel = (new KernelFactory())->create($context);
$storage = new DocumentationSearchIndexStorage($context);

/** @return array<string, mixed> */
function search(Kernel $kernel, string $query, string $locale): array
{
    $uri = 'http://localhost/api/documentation/search?q=' . rawurlencode($query) . '&locale=' . $locale;
    $response = $kernel->run(new ServerRequest('GET', $uri));
    if ($response->getStatusCode() !== 200 || $response->getHeaderLine('Content-Type') !== 'application/json; charset=utf-8') {
        throw new RuntimeException("Search failed for $locale:$query.");
    }

    $payload = json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR);

    return $payload['data'] ?? throw new RuntimeException('Search response has no data envelope.');
}

foreach (['cs', 'en'] as $locale) {
    foreach ([
        'firstOrCreate' => ['documentation.models', true],
        'decorate(' => ['documentation.dependency-injection', true],
        '2FA' => ['documentation.totp', false],
    ] as $query => [$expected, $sectionExpected]) {
        $result = search($kernel, $query, $locale);
        if (($result['results'][0]['id'] ?? null) !== $expected) {
            throw new RuntimeException("Wrong first result for $locale:$query.");
        }
        $url = $result['results'][0]['url'] ?? '';
        if (!is_string($url) || ($sectionExpected && !str_contains($url, '#'))) {
            throw new RuntimeException("Search result does not target a section for $locale:$query.");
        }
    }

    $afterCommit = search($kernel, 'afterCommit', $locale);
    $ids = array_column($afterCommit['results'], 'id');
    foreach (['documentation.events', 'documentation.transactions', 'documentation.private-storage', 'documentation.queues'] as $expected) {
        if (!in_array($expected, $ids, true)) {
            throw new RuntimeException("afterCommit did not find $expected in $locale.");
        }
    }

    $empty = search($kernel, 'term-without-any-result-xyz', $locale);
    if ($empty['total'] !== 0 || $empty['results'] !== []) {
        throw new RuntimeException("Empty search returned results in $locale.");
    }
}

if ((search($kernel, 'pripojeni', 'cs')['results'][0]['id'] ?? null) !== 'documentation.connections') {
    throw new RuntimeException('Czech search without diacritics failed.');
}

foreach ([
    ['routing', 'cs', 'documentation.routing'],
    ['routing', 'en', 'documentation.routing'],
    ['models', 'en', 'documentation.models'],
    ['TOTP', 'cs', 'documentation.totp'],
    ['TOTP', 'en', 'documentation.totp'],
    ['Query Builder', 'cs', 'documentation.query-builder'],
    ['Query Builder', 'en', 'documentation.query-builder'],
    ['dependency injection', 'cs', 'documentation.dependency-injection'],
    ['dependency injection', 'en', 'documentation.dependency-injection'],
] as [$query, $locale, $expected]) {
    if ((search($kernel, $query, $locale)['results'][0]['id'] ?? null) !== $expected) {
        throw new RuntimeException("Wrong chapter title priority for $locale:$query.");
    }
}

foreach ([
    '/api/documentation/search' => 400,
    '/api/documentation/search?q=x&locale=cs' => 400,
    '/api/documentation/search?q=valid&locale=de' => 400,
    '/api/documentation/search?q%5B%5D=valid&locale=cs' => 400,
    '/api/framework/health' => 200,
    '/api/framework/openapi.json' => 404,
    '/api/framework/docs' => 404,
] as $path => $status) {
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
    if ($response->getStatusCode() !== $status) {
        throw new RuntimeException("Expected HTTP $status at $path.");
    }
    if ($status === 400 && !str_starts_with($response->getHeaderLine('Content-Type'), 'application/problem+json')) {
        throw new RuntimeException("Invalid search did not return Problem Details at $path.");
    }
}

$czechPath = $storage->getPath('cs');
if (!rename($czechPath, $czechPath . '.unavailable')) {
    throw new RuntimeException('Could not prepare unavailable search scenario.');
}
try {
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost/api/documentation/search?q=model&locale=cs'));
    if ($response->getStatusCode() !== 503 || !str_starts_with($response->getHeaderLine('Content-Type'), 'application/problem+json')) {
        throw new RuntimeException('Unavailable index did not return JSON HTTP 503.');
    }
    if (str_contains((string) $response->getBody(), $czechPath)) {
        throw new RuntimeException('Unavailable response exposes the internal index path.');
    }
} finally {
    rename($czechPath . '.unavailable', $czechPath);
}

echo "Documentation search API ranking, validation, framework health and failures OK\n";
