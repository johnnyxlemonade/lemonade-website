<?php

declare(strict_types=1);

use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Core\KernelFactory;
use Nyholm\Psr7\ServerRequest;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$context = (new ApplicationContextFactory())->fromGlobals($root);
$kernel = (new KernelFactory())->create($context);

foreach ([
    ['/en/out-of-print', 'en'],
    ['/enough', 'cs'],
    ['/missing?next=/en/', 'cs'],
    ['/en/out-of-print', 'en'],
] as [$path, $language]) {
    $request = new ServerRequest('GET', 'http://localhost' . $path);
    $response = $kernel->run($request);

    $html = (string) $response->getBody();
    $heading = $language === 'en' ? 'Page not found' : 'Stránka nenalezena';

    if ($response->getStatusCode() !== 404
        || $response->getHeaderLine('Content-Language') !== $language
        || !str_contains($html, 'class="no-js" lang="' . $language . '"')
        || !str_contains($html, "<h1>$heading</h1>")
    ) {
        throw new RuntimeException("Expected 404 ($language) at $path");
    }

    echo "404 $language $path\n";
}
