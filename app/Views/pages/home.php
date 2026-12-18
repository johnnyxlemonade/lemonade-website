<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Ecosystem\PackageInfo;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var SiteNavigation $navigation
 * @var string $locale
 * @var list<string> $homeChapters
 * @var list<PackageInfo> $packages
 * @var array<string, string> $tags
 */

$text = $this->langGroup('home', $locale);
$catalog = $this->langGroup('architecture', $locale);
?>
<main id="obsah">
    <div class="container">
        <div class="row align-items-center hero">
            <div class="col-lg-6 col-md-7 intro">
                <h1>Lemonade<br>Framework</h1>
                <p><?= e($text['introduction']) ?></p>
                <div class="d-flex align-items-center flex-wrap actions">
                    <a class="btn btn-primary" href="<?= e($navigation->urls->path('getting-started')) ?>"><?= e($text['getting_started']) ?></a>
                    <a href="#priklad"><?= e($text['api_example']) ?></a>
                </div>
            </div>
            <div class="col-lg-6 col-md-5 art" aria-hidden="true">
                <img src="<?= e($siteAssets->getImage('illustration-type')) ?>" width="660" height="570" fetchpriority="high" alt="">
            </div>
        </div>
        <div class="install d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <code id="composer">composer require johnnyxlemonade/framework:^2.0</code><button class="copy" data-target="composer" aria-label="<?= e($text['copy_command']) ?>" title="<?= e($text['copy_command']) ?>"></button>
            </div><span>PHP 8.3–8.6 &nbsp; · &nbsp; PSR-7 &nbsp; · &nbsp; PSR-15</span>
        </div>
    </div>
    <section tabindex="-1" id="priklad">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5 story">
                    <h2><?= e($text['example_heading']) ?></h2>
                    <p>GET /api/articles/42</p>
                    <p id="note" aria-live="polite"></p>
                    <div class="d-flex flex-wrap gap-4">
                        <a href="<?= e($navigation->urls->path('examples')) ?>"><?= e($text['all_examples']) ?></a>
                        <a href="<?= e($navigation->urls->path('documentation.json-api')) ?>"><?= e($text['api_documentation']) ?></a>
                    </div>
                </div>
                <div class="col-lg-7 sample">
                    <div class="choices d-flex flex-wrap" role="group" aria-label="<?= e($text['example_files']) ?>">
                        <button aria-pressed="true"><?= e($text['route']) ?></button>
                        <button aria-pressed="false">Controller</button>
                        <button aria-pressed="false"><?= e($text['service']) ?></button>
                        <button aria-pressed="false">Model</button>
                        <button aria-pressed="false">JSON</button>
                    </div>
                    <div class="file">
                        <code id="file"></code><button class="copy" title="<?= e($text['copy_example']) ?>" aria-label="<?= e($text['copy_example']) ?>" data-target="source"></button>
                    </div>
                    <div id="responses" hidden>
                        <button aria-pressed="true">200 OK</button>
                        <button aria-pressed="false">404 Not Found</button>
                    </div>
                    <pre tabindex="0" aria-label="<?= e($text['code_example']) ?>"><code id="source"></code></pre>
                </div>
            </div>
        </div>
    </section>
    <section tabindex="-1" class="container" id="prirucka" data-documentation-search
             itemscope itemtype="https://schema.org/ItemList"
             data-search-endpoint="<?= e($this->url('documentation.search')) ?>"
             data-search-locale="<?= e($locale) ?>"
             data-search-loading="<?= e($navigation->label('searchLoading')) ?>"
             data-search-empty="<?= e($navigation->label('searchEmpty')) ?>"
             data-search-error="<?= e($navigation->label('searchError')) ?>"
             data-search-retry="<?= e($navigation->label('searchRetry')) ?>">
        <div class="head d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h2 itemprop="name"><?= e($text['documentation_heading']) ?></h2>
            <label>
                <svg viewBox="0 0 24 24" aria-hidden="true" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search" data-documentation-query aria-label="<?= e($text['search_chapters']) ?>" placeholder="<?= e($text['search_chapters']) ?>"></label>
        </div>
        <div data-search-results hidden aria-live="polite"></div>
        <div data-search-default>
        <div id="chapters" class="catalog-list">
            <?php foreach ($homeChapters as $position => $chapterId): ?>
                <?= $this->partial('partials.catalog-item', [
                    'title' => $navigation->title($chapterId),
                    'description' => $text[$chapterId] ?? $navigation->description($chapterId),
                    'url' => $navigation->urls->path($chapterId),
                    'catalogId' => $chapterId,
                    'listPosition' => $position + 1,
                ]) ?>
            <?php endforeach; ?>
        </div>
        <a href="<?= e($navigation->urls->path('documentation')) ?>"><?= e($text['all_chapters']) ?></a>
        </div>
    </section>
    <section id="modul" aria-labelledby="module-title">
        <div class="container">
            <div class="row gy-3 align-items-center head mb-0">
                <div class="col-lg-5">
                    <h2 id="module-title"><?= e($catalog['demo_link']) ?></h2>
                </div>
                <div class="col-lg-7 prose">
                    <p class="mb-0"><?= e($catalog['module_title_paragraph_3']) ?></p>
                </div>
            </div>
            <?= $this->partial('partials.publication-demo', ['text' => $catalog]) ?>
            <a class="catalog-screens-link" href="<?= e($navigation->urls->path('ecosystem.admin-platform')) ?>"><?= e($text['catalog_screens']) ?></a>
        </div>
    </section>
    <section tabindex="-1" id="balicky" itemscope itemtype="https://schema.org/ItemList">
        <div class="container">
            <div class="head d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h2 itemprop="name"><?= e($text['packages_heading']) ?></h2>
                <div class="d-flex flex-wrap gap-3 gap-md-4">
                    <a href="<?= e($navigation->urls->path('ecosystem')) ?>"><?= e($text['all_packages']) ?></a>
                    <a href="<?= e($navigation->urls->path('architecture')) ?>#modul"><?= e($text['catalog_demo']) ?></a>
                </div>
            </div>
            <div class="packages">
                <?= $this->partial('partials.packages', [
                    'navigation' => $navigation,
                    'packages' => $packages,
                    'tags' => $tags,
                    'withListMicrodata' => true,
                ]) ?>
            </div>
        </div>
    </section>
</main>
