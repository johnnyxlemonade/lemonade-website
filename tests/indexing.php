<?php

declare(strict_types=1);

use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$context = (new ApplicationContextFactory())->fromGlobals($root);
$baseUrl = rtrim((string) getenv('APP_BASE_URL'), '/');
$kernel = (new KernelFactory())->create($context);
$home = $kernel->run(new ServerRequest('GET', $baseUrl . '/'));
$robots = $kernel->run(new ServerRequest('GET', $baseUrl . '/robots.txt'));
$html = (string) $home->getBody();
$robotsText = (string) $robots->getBody();

if ($home->getStatusCode() !== 200 || $robots->getStatusCode() !== 200) {
    throw new RuntimeException('Indexing test requires successful home and robots responses.');
}

if (str_contains($html, 'noindex, nofollow')) {
    throw new RuntimeException('Public HTML must allow indexing.');
}

if (!str_contains($robotsText, 'Allow: /') || str_contains($robotsText, 'Disallow: /')) {
    throw new RuntimeException('robots.txt must allow indexing.');
}

$sitemaps = [
    'Sitemap: ' . $baseUrl . '/sitemap.xml',
    'Sitemap: ' . $baseUrl . '/en/sitemap.xml',
];
foreach ($sitemaps as $sitemap) {
    if (substr_count($robotsText, $sitemap) !== 1) {
        throw new RuntimeException("robots.txt must contain $sitemap exactly once.");
    }
}
if (substr_count($robotsText, 'Sitemap: ') !== count($sitemaps)) {
    throw new RuntimeException('robots.txt contains an unexpected sitemap URL.');
}

printf("Indexing enabled at %s\n", $baseUrl);
