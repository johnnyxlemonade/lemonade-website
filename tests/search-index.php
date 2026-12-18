<?php

declare(strict_types=1);

use App\Documentation\DocumentationRegistry;
use App\Documentation\DocumentationSearchIndex;
use App\Documentation\DocumentationSearchIndexStorage;
use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
$context = (new ApplicationContextFactory())->fromGlobals($root);
$storage = new DocumentationSearchIndexStorage($context);
$original = [];

foreach (['cs', 'en'] as $locale) {
    $path = $storage->getPath($locale);
    $contents = file_get_contents($path);
    if (!is_string($contents)) {
        throw new RuntimeException("Could not read $locale search index.");
    }
    $original[$locale] = $contents;
    $index = $storage->read($locale);
    if ($index['version'] !== DocumentationSearchIndex::VERSION || count($index['entries']) !== 53) {
        throw new RuntimeException("Search index has wrong structure for $locale.");
    }
    if (array_column($index['entries'], 'id') !== DocumentationRegistry::ids()) {
        throw new RuntimeException("Search index uses wrong stable identities for $locale.");
    }
    if (str_contains($contents, 'lemonadeframework.ddev.site') || str_contains($contents, 'window.lemonadeManual')) {
        throw new RuntimeException("Search index contains an environment URL or executable JavaScript for $locale.");
    }
}

if ($storage->isCurrent(['cs' => $original['cs'] . 'stale', 'en' => $original['en']])) {
    throw new RuntimeException('Stale search index was accepted as current.');
}

$kernel = (new KernelFactory())->create($context);
$sentinel = json_encode(
    ['version' => DocumentationSearchIndex::VERSION, 'locale' => 'cs', 'entries' => []],
    JSON_THROW_ON_ERROR,
) . "\n";

try {
    $storage->write(['cs' => $sentinel, 'en' => $original['en']]);
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost/api/documentation/search?q=sentinel&locale=cs'));
    $payload = json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR);
    if ($response->getStatusCode() !== 200 || ($payload['data']['total'] ?? null) !== 0) {
        throw new RuntimeException('HTTP request generated the index instead of reading prepared data.');
    }

    $englishPath = $storage->getPath('en');
    if (!rename($englishPath, $englishPath . '.missing')) {
        throw new RuntimeException('Could not prepare missing search index scenario.');
    }
    try {
        $storage->read('en');
        throw new RuntimeException('Missing search index was accepted.');
    } catch (RuntimeException $exception) {
        if (!str_contains($exception->getMessage(), 'documentation:search-index:generate')) {
            throw $exception;
        }
    } finally {
        rename($englishPath . '.missing', $englishPath);
    }

    file_put_contents($englishPath, '{broken', LOCK_EX);
    try {
        $storage->read('en');
        throw new RuntimeException('Damaged search index was accepted.');
    } catch (RuntimeException $exception) {
        if (!str_contains($exception->getMessage(), 'invalid JSON')) {
            throw $exception;
        }
    }
} finally {
    $storage->write(['cs' => $original['cs'], 'en' => $original['en']]);
}

foreach (['/manual-index.js', '/en/manual-index.js'] as $path) {
    if (is_file($root . '/public' . $path)) {
        throw new RuntimeException("Retired public search index remains at $path.");
    }
    $response = $kernel->run(new ServerRequest('GET', 'http://localhost' . $path));
    if ($response->getStatusCode() !== 404) {
        throw new RuntimeException("Retired public search index is still served at $path.");
    }
}

if (!$storage->isCurrent(['cs' => $original['cs'], 'en' => $original['en']])) {
    throw new RuntimeException('Search indexes were not restored after the test.');
}

echo "Private, stable, stale, damaged and missing documentation search indexes OK\n";
