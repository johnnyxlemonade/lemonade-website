<?php

declare(strict_types=1);

use Lemonade\Framework\Container\Container;
use Lemonade\Framework\Container\ScopeKind;
use Lemonade\Framework\Core\CliKernelFactory;
use Lemonade\Framework\Core\Context\ApplicationContextFactory;
use Lemonade\Framework\Support\BaseUrlResolver;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$context = (new ApplicationContextFactory())->fromGlobals($root);
$container = new Container();
$output = fopen('php://temp', 'w+b');
if (!is_resource($output)) {
    throw new RuntimeException('Unable to open temporary CLI output.');
}
$kernel = (new CliKernelFactory($container, $output, $output))->create($context);
$kernel->handle(['lemonade', 'list']);
$scope = $container->beginScope(ScopeKind::Command);
$resolved = $scope->get(BaseUrlResolver::class)->baseUrl('/cli-check');
$environmentUrl = getenv('APP_BASE_URL');
$expected = rtrim($environmentUrl !== false && $environmentUrl !== '' ? $environmentUrl : 'http://127.0.0.1:8080', '/') . '/cli-check';

if ($resolved !== $expected) {
    throw new RuntimeException("Expected $expected, got $resolved");
}

$scope->close();
fclose($output);

echo "CLI base URL $resolved\n";
