<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var string|null $id
 * @var 'home'|'documentation'|'side'|'missing' $mode
 * @var string|null $currentCategory
 * @var array<string, array{id: string, anchor: string, route: string, chapters: array<string, string>}> $chapters
 */

$id ??= null;
$currentCategory ??= null;
$side = $mode === 'side';
$home = $mode === 'home';
$hidden = $home || $mode === 'missing';
?>
<?php foreach ($chapters as $title => $group):
    $rows = $group['chapters'];
    ?>
    <?php if ($side): ?>
        <details data-group class="side-group"<?= $group['id'] === $currentCategory || isset($rows[$id]) ? ' open' : '' ?>>
            <summary><?= e($title) ?></summary>
            <a class="category-link" data-find="<?= e($title) ?>"
               href="<?= e($navigation->urls->path($group['route'])) ?>"<?= $id === $group['route'] ? ' aria-current="page"' : '' ?>><?= e($title) ?></a>
    <?php else: ?>
        <div data-group<?= $mode === 'documentation' ? ' id="' . e($group['anchor']) . '"' : '' ?><?= $hidden ? ' hidden' : '' ?> class="docrow row gy-2">
            <?php if ($home): ?>
                <h3 class="col-lg-3"><?= e($title) ?></h3>
            <?php else: ?>
                <h2 class="col-lg-4"><a href="<?= e($navigation->urls->path($group['route'])) ?>"><?= e($title) ?></a></h2>
            <?php endif; ?>
            <div class="<?= $home ? 'col-lg-9' : 'col-lg-8' ?> links">
    <?php endif; ?>

    <?php foreach ($rows as $key => $stableId): ?>
        <a data-doc="<?= e($stableId) ?>"
           data-find="<?= e($title) ?>"
           href="<?= e($navigation->urls->path($key)) ?>"<?= $id === $key ? ' aria-current="page"' : '' ?>><?= e($navigation->title($key)) ?></a>
    <?php endforeach; ?>

    <?php if ($side): ?>
        </details>
    <?php else: ?>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
