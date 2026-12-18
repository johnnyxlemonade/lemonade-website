<?php

declare(strict_types=1);

use App\Assets\AssetManifest;

require dirname(__DIR__) . '/vendor/autoload.php';

$directory = sys_get_temp_dir() . '/lemonade-assets-' . bin2hex(random_bytes(6));
$build = $directory . '/build';
$manifestFile = $directory . '/manifest.json';

if (!mkdir($build . '/js', 0777, true) && !is_dir($build . '/js')) {
    throw new RuntimeException('Could not create temporary asset directory.');
}

try {
    file_put_contents($build . '/js/frontend.js', 'export {};');
    file_put_contents($build . '/font.woff2', 'font');
    file_put_contents($build . '/logo.svg', '<svg></svg>');
    file_put_contents($manifestFile, json_encode([
        'source/frontend.js' => [
            'file' => 'js/frontend.js',
            'isEntry' => true,
        ],
        'source/font.woff2' => [
            'file' => 'font.woff2',
        ],
    ], JSON_THROW_ON_ERROR));

    $manifest = new AssetManifest($manifestFile, $build);
    $entry = $manifest->entry('source/frontend.js');
    if ($entry['script'] !== '/assets/frontend/js/frontend.js') {
        throw new RuntimeException('Manifest entry did not resolve to its built asset.');
    }
    if ($manifest->staticAsset('logo.svg') !== '/assets/frontend/logo.svg') {
        throw new RuntimeException('Static asset did not resolve to its public URL.');
    }
    if ($manifest->font('source/font.woff2') !== '/assets/frontend/font.woff2') {
        throw new RuntimeException('Manifest font did not resolve to its built asset.');
    }

    file_put_contents($manifestFile, '{broken');
    $invalidManifest = new AssetManifest($manifestFile, $build);
    try {
        $invalidManifest->entry('source/frontend.js');
        throw new RuntimeException('Invalid manifest JSON was accepted.');
    } catch (RuntimeException $exception) {
        if ($exception->getMessage() !== 'Vite manifest contains invalid JSON.') {
            throw $exception;
        }
    }

    file_put_contents($manifestFile, json_encode([
        'source/frontend.js' => [
            'file' => 'js/missing.js',
            'isEntry' => true,
        ],
    ], JSON_THROW_ON_ERROR));
    $missingAsset = new AssetManifest($manifestFile, $build);
    try {
        $missingAsset->entry('source/frontend.js');
        throw new RuntimeException('Missing manifest output was accepted.');
    } catch (RuntimeException $exception) {
        if (!str_starts_with($exception->getMessage(), 'Frontend asset is missing:')) {
            throw $exception;
        }
    }
} finally {
    foreach ([$build . '/js/frontend.js', $build . '/font.woff2', $build . '/logo.svg', $manifestFile] as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    if (is_dir($build . '/js')) {
        rmdir($build . '/js');
    }
    if (is_dir($build)) {
        rmdir($build);
    }
    if (is_dir($directory)) {
        rmdir($directory);
    }
}

echo "Vite manifest and static asset diagnostics OK\n";
