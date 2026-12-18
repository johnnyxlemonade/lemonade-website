<?php

declare(strict_types=1);

use App\EmailDemo\EmailDemoBlock;
use App\Frontend\Page\Article;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var string $locale
 * @var string $id
 * @var string $section
 * @var Article $article
 * @var list<string> $siblings
 * @var ?string $previous
 * @var ?string $next
 * @var array<string, string> $filters
 * @var string $currentCategory
 * @var array<string, array{id: string, anchor: string, route: string, chapters: array<string, string>}> $chapters
 * @var array<string, mixed>|null $emailDemo
 */

$manual = $section === 'documentation';
$packages = $section === 'ecosystem';
$onPage = e($navigation->label('sections'));
$heading = $packages ? $onPage : e($navigation->title($section));
$emailDemo = $emailDemo ?? null;
$sections = $article->getSections();
$toc = $this->partial('partials.toc', ['sections' => $sections]);
$emailDemoSection = null;
foreach ($sections as $anchor => $part) {
    foreach ($part->getBlocks() as $block) {
        if ($block instanceof EmailDemoBlock) {
            $emailDemoSection = ['anchor' => $anchor, 'title' => $part->getTitle()];
            unset($sections[$anchor]);
            break 2;
        }
    }
}
?>
<main id="obsah" class="inside container reading<?= $manual ? ' manual' : '' ?>">
    <div class="row">
        <aside class="col-lg-3" aria-label="<?= $heading ?>">
            <div class="book">
                <div class="collapse d-lg-block" id="side"<?php if ($manual): ?> data-documentation-search
                     data-search-endpoint="<?= e($this->url('documentation.search')) ?>"
                     data-search-locale="<?= e($locale) ?>"
                     data-search-loading="<?= e($navigation->label('searchLoading')) ?>"
                     data-search-empty="<?= e($navigation->label('searchEmpty')) ?>"
                     data-search-error="<?= e($navigation->label('searchError')) ?>"
                     data-search-retry="<?= e($navigation->label('searchRetry')) ?>"<?php endif; ?>>
                    <div class="side-heading d-none d-lg-block"><?= $heading ?>
                    </div>
                    <?php if (!$packages): $find = e($navigation->label($manual ? 'searchBook' : 'searchExamples')); ?>
                        <label class="find">
                            <svg viewBox="0 0 24 24" aria-hidden="true" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><input type="search"<?= $manual ? ' data-documentation-query' : '' ?> aria-label="<?= $find ?>" placeholder="<?= $find ?>"></label>
                    <?php endif; ?>
                    <?php if ($manual): ?>
                        <div data-search-results hidden aria-live="polite"></div>
                        <div data-search-default>
                        <nav class="mini-toc d-lg-none" aria-label="<?= $onPage ?>"><strong><?= $onPage ?></strong><?= $toc ?>
                        </nav>
                        <nav class="manual-tree" aria-label="<?= e($navigation->label('chapters')) ?>"><?= $this->partial('partials.book', compact('navigation', 'chapters', 'id', 'currentCategory') + ['mode' => 'side']) ?>
                        </nav>
                        </div>
                    <?php else: ?>
                        <?php if ($packages): ?>
                            <nav class="side-group" aria-label="<?= $onPage ?>"><?= $toc ?>
                            </nav>
                            <nav class="side-group pack-links" aria-label="<?= e($navigation->label('packages')) ?>"><strong><?= e($navigation->label('packages')) ?></strong>
                        <?php else: ?>
                            <nav class="side-group" aria-label="<?= e($navigation->label('topics')) ?>">
                        <?php endif; ?>
                            <?php foreach ($siblings as $key): ?>
                                <a href="<?= e($navigation->urls->path($key)) ?>"<?php if (!$packages): ?> data-find="<?= e($filters[$key] ?? '') ?>"<?php endif; ?><?= $key === $id ? ' aria-current="page"' : '' ?>><?= e($navigation->title($key)) ?></a>
                            <?php endforeach; ?>
                        </nav>
                    <?php endif; ?>
                    <?php if (!$packages): ?>
                        <div id="empty" hidden>
                            <span role="status"><?= e($navigation->label('empty')) ?></span> <button type="button"><?= e($navigation->label('clear')) ?></button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </aside>
        <article class="col-lg-9 <?= $manual ? 'col-xl-7' : 'col-xl-8 offset-xl-1' ?>">
            <h1><?= e($article->getHeading()) ?></h1>
            <p class="introtext"><?= $article->getIntro() ?></p>
            <?php if ($manual): ?>
                <details class="d-none d-lg-block d-xl-none inline-toc"><summary><?= $onPage ?></summary><?= $toc ?></details>
            <?php elseif ($article->getComparison() !== null): ?>
                <?= $this->partial('partials.comparison', ['navigation' => $navigation, 'comparison' => $article->getComparison()]) ?>
            <?php endif; ?>
            <?php foreach ($sections as $anchor => $part): ?>
                <h2 id="<?= e($anchor) ?>"><a href="#<?= e($anchor) ?>"><?= e($part->getTitle()) ?></a></h2>
                <?= $this->partial('partials.blocks', ['navigation' => $navigation, 'blocks' => $part->getBlocks()]) ?>
            <?php endforeach; ?>
            <?= $manual ? '<div class="manual-more">' : '<p>' ?>
            <?php foreach ($article->getLinks() as [$href, $label]): ?>
                <a href="<?= e($href) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <?= $manual ? '</div>' : '</p>' ?>
            <nav class="paging" aria-label="<?= e($navigation->label('browse')) ?>">
                <?php foreach (array_filter(['prev' => $previous, 'next' => $next], static fn(?string $neighbor): bool => $neighbor !== null) as $rel => $neighbor): ?>
                    <a rel="<?= $rel ?>" href="<?= e($navigation->urls->path($neighbor)) ?>"><span><?= e($navigation->label($rel)) ?></span><?= e($navigation->title($neighbor)) ?></a>
                <?php endforeach; ?>
            </nav>
        </article>
        <?php if ($manual): ?>
            <div class="col-xl-2 d-none d-xl-block">
                <nav class="manual-toc" aria-label="<?= $onPage ?>"><strong><?= $onPage ?></strong><?= $toc ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php if ($emailDemoSection !== null && is_array($emailDemo)): ?>
    <?php
    $demoHeading = $emailDemoSection['anchor'] . '-heading';
    $demoLabels = is_array($emailDemo['labels'] ?? null) ? $emailDemo['labels'] : [];
    $demoIntro = is_string($demoLabels['intro'] ?? null) ? $demoLabels['intro'] : '';
    ?>
    <section class="email-demo-section" id="<?= e($emailDemoSection['anchor']) ?>" aria-labelledby="<?= e($demoHeading) ?>">
        <div class="container">
            <div class="row gy-3 align-items-center head mb-0">
                <div class="col-lg-5">
                    <h2 id="<?= e($demoHeading) ?>"><?= e($emailDemoSection['title']) ?></h2>
                </div>
                <div class="col-lg-7 prose">
                    <p class="mb-0"><?= e($demoIntro) ?></p>
                </div>
            </div>
            <?= $this->partial('ecosystem.email-demo', ['demo' => $emailDemo]) ?>
        </div>
    </section>
<?php endif; ?>
