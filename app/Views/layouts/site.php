<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\Component\Breadcrumb\BreadcrumbTrail;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var SiteNavigation $navigation
 * @var BreadcrumbTrail $trail
 * @var array{tags: string, graph: ?string} $meta
 * @var string $id
 * @var string $locale
 * @var string $section
 * @var string $content
 * @var bool $hasContentsPanel
 */
?>
<!doctype html>
<html class="no-js" lang="<?= e($locale) ?>">
<head>
    <?= $this->partial('partials.meta', compact('meta', 'locale', 'siteAssets')) ?>
    <script src="<?= e($siteAssets->getThemeScript()) ?>"></script>
    <?php foreach ($siteAssets->getStyles() as $style): ?>
        <link rel="stylesheet" href="<?= e($style) ?>">
    <?php endforeach; ?>
    <?php foreach ($siteAssets->getFontPreloads() as $font): ?>
        <link rel="preload" href="<?= e($font) ?>" as="font" type="font/woff2" crossorigin>
    <?php endforeach; ?>
</head>
<body class="<?= $id === 'home' ? 'front' : 'subpage' ?>">
    <a class="skip" href="#obsah"><?= e($navigation->label('skip')) ?></a>
    <?= $this->partial('partials.header', compact('navigation', 'id', 'section', 'trail', 'hasContentsPanel')) ?>
    <?= $content ?>
    <?= $this->partial('partials.footer', compact('navigation', 'id', 'siteAssets')) ?>
    <div role="status" id="message"></div>
    <?php if ($meta['graph'] !== null): ?>
        <script type="application/ld+json"><?= $meta['graph'] ?></script>
    <?php endif; ?>
    <?php foreach ($siteAssets->getPreloads($id) as $preload): ?>
        <link rel="modulepreload" href="<?= e($preload) ?>">
    <?php endforeach; ?>
    <?php foreach ($siteAssets->getScripts($id) as $script): ?>
        <script type="module" src="<?= e($script) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
