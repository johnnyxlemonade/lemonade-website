<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var array<string, string> $examples
 */

$search = e($navigation->label('searchExamples'));
?>
<main id="obsah" class="inside container catalog example-index">
    <div class="page-head">
        <h1><?= e($navigation->label('code')) ?></h1>
        <label class="find">
            <svg viewBox="0 0 24 24" aria-hidden="true" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search" aria-label="<?= $search ?>" placeholder="<?= $search ?>"></label>
    </div>
    <div class="catalog-list">
        <?php foreach (array_keys($examples) as $exampleId): ?>
            <?= $this->partial('partials.catalog-item', [
                'title' => $navigation->title($exampleId),
                'description' => $navigation->description($exampleId),
                'url' => $navigation->urls->path($exampleId),
                'catalogId' => $exampleId,
            ]) ?>
        <?php endforeach; ?>
    </div>
    <div id="empty" hidden>
        <span role="status"><?= e($navigation->label('empty')) ?></span> <button type="button"><?= e($navigation->label('clear')) ?></button>
    </div>
    <a class="starter-link" href="<?= e($navigation->urls->path('architecture')) ?>#modul"><?= e($navigation->label('moduleDemo')) ?></a>
</main>
