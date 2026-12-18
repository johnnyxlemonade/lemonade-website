<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var SiteNavigation $navigation
 * @var string $locale
 * @var array<string, array{anchor: string, chapters: array<string, string>}> $chapters
 */

$text = $this->langGroup('missing', $locale);
?>
<main id="obsah" class="inside container profile missing" data-documentation-search
      data-search-endpoint="<?= e($this->url('documentation.search')) ?>"
      data-search-locale="<?= e($locale) ?>"
      data-search-loading="<?= e($navigation->label('searchLoading')) ?>"
      data-search-empty="<?= e($navigation->label('searchEmpty')) ?>"
      data-search-error="<?= e($navigation->label('searchError')) ?>"
      data-search-retry="<?= e($navigation->label('searchRetry')) ?>">
    <div class="row align-items-center gy-4 profile-top">
        <div class="col-lg-6 prose">
            <h1><?= e($text['title']) ?></h1>
            <p class="introtext"><?= e($text['message']) ?></p>
            <label class="find">
                <svg viewBox="0 0 24 24" aria-hidden="true" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search" data-documentation-query aria-label="<?= e($text['search']) ?>" placeholder="<?= e($text['search']) ?>"></label>
            <div data-search-results hidden aria-live="polite"></div>
            <div data-search-default>
            <div class="source-links" id="short-index">
                <a href="<?= e($navigation->urls->path('home')) ?>"><?= e($text['back_home']) ?></a>
                <a href="<?= e($navigation->urls->path('documentation')) ?>"><?= e($text['chapters']) ?></a>
            </div>
            </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
            <img src="<?= e($siteAssets->getImage('illustration-404')) ?>" alt="404" class="drawing" width="660" height="460">
        </div>
    </div>
    <div class="manual-list" aria-live="polite" data-search-default>
        <?= $this->partial('partials.book', ['navigation' => $navigation, 'chapters' => $chapters, 'mode' => 'missing']) ?>
        <div id="empty" hidden>
            <span role="status"><?= e($text['no_results']) ?></span> <button type="button"><?= e($text['clear_search']) ?></button>
        </div>
    </div>
</main>
