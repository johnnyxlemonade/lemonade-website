<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var string $locale
 * @var array{tags: string, graph: ?string} $meta
 * @var SiteAssets $siteAssets
 */
?>
<?= $meta['tags'] ?>
<link rel="icon" href="<?= e($siteAssets->getFavicon('ico')) ?>" sizes="16x16 32x32 48x48">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e($siteAssets->getFavicon('png-32')) ?>">
<link rel="icon" type="image/svg+xml" sizes="any" href="<?= e($siteAssets->getFavicon('svg')) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e($siteAssets->getFavicon('apple-touch')) ?>">
<link rel="manifest" href="<?= e($this->url($locale . '.manifest.webmanifest')) ?>" crossorigin="use-credentials">
<link rel="author" type="text/plain" href="<?= e($this->url($locale . '.humans.txt')) ?>">
