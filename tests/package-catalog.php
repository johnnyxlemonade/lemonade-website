<?php

declare(strict_types=1);

use App\Ecosystem\PackageCatalog;

require dirname(__DIR__) . '/vendor/autoload.php';

$catalog = new PackageCatalog();
$packages = $catalog->all();
$issues = $catalog->issues();

if (count($packages) !== 8 || count($issues) !== 8) {
    throw new RuntimeException('Expected eight ecosystem packages.');
}

foreach ($packages as $package) {
    if ($issues[$package->getId()] !== $package->getIssuesUrl()) {
        throw new RuntimeException('Issue URL must be derived from explicit package metadata.');
    }
}

$adminPlatform = $packages[0];
$reorderedPresentationLinks = [
    ['https://example.test/docs', 'Documentation'],
    [$adminPlatform->getRepositoryUrl(), 'Repository'],
];

if ($reorderedPresentationLinks[0][0] . '/issues' === $adminPlatform->getIssuesUrl()) {
    throw new RuntimeException('Test data must demonstrate that presentation link order is not canonical.');
}

if ($issues[$adminPlatform->getId()] !== 'https://github.com/johnnyxlemonade/admin-platform/issues') {
    throw new RuntimeException('Changing presentation link order changed the issue target.');
}

echo "Package catalog and issue targets OK\n";
