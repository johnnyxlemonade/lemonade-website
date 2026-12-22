<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Documentation\DocumentationCategory;
use App\Frontend\SiteNavigation;
use App\Frontend\SiteSettings;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var SiteNavigation $navigation
 * @var string $locale
 * @var string $id
 * @var array<string, array{id: string, anchor: string, route: string, chapters: array<string, string>}> $chapters
 * @var list<DocumentationCategory> $documentationCategories
 * @var list<string> $packages
 * @var array<string, string> $tags
 */

$manual = $id === 'documentation';
$search = e($navigation->label($manual ? 'searchChapters' : 'searchEcosystem'));
?>
<main id="obsah" class="inside container catalog <?= $manual ? 'manual-list' : 'packages' ?>"<?php if ($manual): ?> data-documentation-search
      data-search-endpoint="<?= e($this->url('documentation.search')) ?>"
      data-search-locale="<?= e($locale) ?>"
      data-search-loading="<?= e($navigation->label('searchLoading')) ?>"
      data-search-empty="<?= e($navigation->label('searchEmpty')) ?>"
      data-search-error="<?= e($navigation->label('searchError')) ?>"
      data-search-retry="<?= e($navigation->label('searchRetry')) ?>"<?php endif; ?>>
    <div class="page-head">
        <h1><?= e($navigation->title($id)) ?></h1>
        <label class="find">
            <svg viewBox="0 0 24 24" aria-hidden="true" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search"<?= $manual ? ' data-documentation-query' : '' ?> aria-label="<?= $search ?>" placeholder="<?= $search ?>"></label>
    </div>
    <?php if ($manual): ?>
        <div data-search-results hidden aria-live="polite"></div>
        <div data-search-default>
        <nav class="doc-resources" aria-label="<?= e($navigation->label('more')) ?>">
            <a href="<?= e($navigation->urls->path('getting-started')) ?>"><?= e($navigation->title('getting-started')) ?></a>
            <a href="<?= e($navigation->urls->path('examples')) ?>"><?= e($navigation->label('code')) ?></a>
            <a href="https://docs.lemonadeframework.cz/"><?= e($navigation->label('reference')) ?></a>
        </nav>
        <div class="catalog-list">
            <?php foreach ($documentationCategories as $category):
                $routeId = $category->getRouteId();
                ?>
                <?= $this->partial('partials.catalog-item', [
                    'title' => $category->getTitle($locale),
                    'description' => $navigation->description($routeId),
                    'url' => $navigation->urls->path($routeId),
                    'catalogId' => $routeId,
                    'anchor' => $category->getAnchor(),
                ]) ?>
            <?php endforeach; ?>
        </div>
        </div>
    <?php else: ?>
        <?= $this->partial('partials.packages', compact('navigation', 'packages', 'tags')) ?>
        <section class="catalog-project" data-find="Pixeleaf">
            <h2>
                <span class="visually-hidden">Pixeleaf</span>
                <?php foreach (['light', 'dark'] as $theme): ?>
                    <img class="project-logo-<?= $theme ?>" src="<?= e($siteAssets->getImage('pixeleaf-' . $theme)) ?>" width="182" height="38" alt="" loading="lazy">
                <?php endforeach; ?>
            </h2>
            <div>
                <p><?= e($navigation->label('pixeleafDescription')) ?></p>
                <a href="<?= e(SiteSettings::PIXELEAF) ?>"><?= e($navigation->label('visitProject')) ?> <span class="visually-hidden">Pixeleaf</span> <span class="external-arrow" aria-hidden="true">↗</span></a>
            </div>
        </section>
    <?php endif; ?>
    <div id="empty" hidden>
        <span role="status"><?= e($navigation->label('empty')) ?></span> <button type="button"><?= e($navigation->label('clear')) ?></button>
    </div>
</main>
