<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var array<string, mixed> $featureText
 * @var array<string, array{heading: string, summary: string}> $topics
 */

$search = e($featureText['search']);
?>
<main id="obsah" class="inside container catalog feature-index">
    <div class="page-head">
        <h1><?= e($featureText['heading']) ?></h1>
        <label class="find">
            <svg viewBox="0 0 24 24" aria-hidden="true" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search" aria-label="<?= $search ?>" placeholder="<?= $search ?>"></label>
    </div>
    <div class="catalog-list">
        <?php foreach ($topics as $topicId => $topic): ?>
            <?= $this->partial('partials.catalog-item', [
                'title' => $topic['heading'],
                'description' => $topic['summary'],
                'url' => $navigation->urls->path($topicId),
                'catalogId' => $topicId,
            ]) ?>
        <?php endforeach; ?>
    </div>
    <div id="empty" hidden>
        <span role="status"><?= e($featureText['empty']) ?></span> <button type="button"><?= e($navigation->label('clear')) ?></button>
    </div>
</main>
