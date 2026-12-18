<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var string $lang
 */

$en = ($lang ?? 'cs') === 'en'; ?>
<!doctype html>
<html class="no-js" lang="<?= $en ? 'en' : 'cs' ?>">
    <head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <meta name="robots" content="noindex"><title>500 — Lemonade Framework</title>
        <script src="<?= e($siteAssets->getThemeScript()) ?>"></script>
        <?php foreach ($siteAssets->getStyles() as $style): ?>
            <link rel="stylesheet" href="<?= e($style) ?>">
        <?php endforeach; ?>
        <?php foreach ($siteAssets->getFontPreloads() as $font): ?>
            <link rel="preload" href="<?= e($font) ?>" as="font" type="font/woff2" crossorigin>
        <?php endforeach; ?>
    </head>
    <body>
        <main class="container py-5">
            <h1><?= $en ? 'Server error' : 'Chyba serveru' ?></h1>
            <a href="<?= $en ? '/en/' : '/' ?>"><?= $en ? 'Home' : 'Zpět na úvod' ?></a>
</main></body></html>
