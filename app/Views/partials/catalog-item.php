<?php

declare(strict_types=1);

use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var string $title
 * @var string $description
 * @var string $url
 * @var string $catalogId
 * @var string|null $anchor
 * @var string|null $find
 * @var string|null $package
 * @var int|null $listPosition
 */

$anchor ??= null;
$find ??= $description;
$package ??= null;
$listPosition ??= null;
?>
<a<?= $anchor === null ? '' : ' id="' . e($anchor) . '"' ?>
   class="catalog-item"
   <?= $listPosition === null ? '' : 'itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" ' ?>
   data-catalog-id="<?= e($catalogId) ?>"
   data-find="<?= e($find) ?>"<?= $package === null ? '' : ' data-package="' . e($package) . '"' ?>
   href="<?= e($url) ?>"><?php if ($listPosition !== null): ?><meta itemprop="position" content="<?= $listPosition ?>"><meta itemprop="url" content="<?= e($url) ?>"><?php endif; ?><strong<?= $listPosition === null ? '' : ' itemprop="name"' ?>><?= e($title) ?></strong><span<?= $listPosition === null ? '' : ' itemprop="description"' ?>><?= e($description) ?></span></a>
