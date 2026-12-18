<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\Component\Breadcrumb\BreadcrumbTrail;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var BreadcrumbTrail $trail
 */
?>
<nav aria-label="<?= e($navigation->label('breadcrumb')) ?>">
    <ol>
        <?php foreach ($trail->items() as $item): ?>
            <?php if ($item->url() === null): ?>
                <li aria-current="page"><?= e($item->label()) ?></li>
            <?php else: ?>
                <li><a href="<?= e($item->url()) ?>"><?= e($item->label()) ?></a></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>
