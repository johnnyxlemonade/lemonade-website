<?php

declare(strict_types=1);

use App\Documentation\DocumentationCategory;
use App\Documentation\DocumentationChapter;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var string $locale
 * @var DocumentationCategory $category
 * @var list<DocumentationChapter> $categoryChapters
 */

$search = e($navigation->label('searchChapters'));
?>
<main id="obsah" class="inside container catalog manual-list" data-documentation-search
      data-search-endpoint="<?= e($this->url('documentation.search')) ?>"
      data-search-locale="<?= e($locale) ?>"
      data-search-loading="<?= e($navigation->label('searchLoading')) ?>"
      data-search-empty="<?= e($navigation->label('searchEmpty')) ?>"
      data-search-error="<?= e($navigation->label('searchError')) ?>"
      data-search-retry="<?= e($navigation->label('searchRetry')) ?>">
    <div class="page-head">
        <h1><?= e($category->getTitle($locale)) ?></h1>
        <label class="find">
            <svg viewBox="0 0 24 24" aria-hidden="true" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search" data-documentation-query aria-label="<?= $search ?>" placeholder="<?= $search ?>"></label>
    </div>
    <div data-search-results hidden aria-live="polite"></div>
    <div class="catalog-list" data-search-default>
        <?php foreach ($categoryChapters as $chapter):
            $chapterId = $chapter->getId();
            ?>
            <?= $this->partial('partials.catalog-item', [
                'title' => $navigation->title($chapterId),
                'description' => $navigation->description($chapterId),
                'url' => $navigation->urls->path($chapterId),
                'catalogId' => $chapterId,
            ]) ?>
        <?php endforeach; ?>
    </div>
</main>
