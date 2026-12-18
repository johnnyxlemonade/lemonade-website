<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Frontend\SiteNavigation;
use Lemonade\Framework\Component\Breadcrumb\BreadcrumbTrail;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var SiteNavigation $navigation
 * @var string $id
 * @var string $section
 * @var BreadcrumbTrail $trail
 * @var bool $hasContentsPanel
 */

$menu = SiteNavigation::MENU;
?>
<header id="nahoru" tabindex="-1">
    <div class="navbar navbar-expand-xl">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= e($navigation->urls->path('home')) ?>"><img src="<?= e($siteAssets->getImage('brand-mark')) ?>" alt="" width="34" height="30">Lemonade</a>
            <input class="nav-toggle d-xl-none" type="checkbox" id="nav-toggle" aria-label="Menu" aria-controls="nav">
            <label class="navbar-toggler" for="nav-toggle"><span class="menu-icon" aria-hidden="true"></span></label>
            <nav id="nav" class="site-navigation" aria-label="<?= e($navigation->label('menu')) ?>">
                <div class="navbar-nav align-items-xl-center">
                    <?php foreach ($menu as $key):
                        $current = $key === $id ? ' aria-current="page"' : ($key === $section ? ' aria-current="true"' : '');
                        ?>
                        <a class="nav-link<?= $key === 'getting-started' ? ' d-xl-none' : '' ?>" href="<?= e($navigation->urls->path($key)) ?>"<?= $current ?>><?= e($navigation->title($key)) ?></a>
                    <?php endforeach; ?>
                    <?= $this->partial('partials.github') ?>
                    <div class="nav-preferences d-flex align-items-center">
                        <button class="theme-toggle" type="button" data-theme-control
                                data-theme-light-label="<?= e($navigation->label('themeSwitchLight')) ?>"
                                data-theme-dark-label="<?= e($navigation->label('themeSwitchDark')) ?>"
                                aria-label="<?= e($navigation->label('themeSwitchDark')) ?>"
                                title="<?= e($navigation->label('themeSwitchDark')) ?>">
                            <svg class="theme-icon theme-icon-light" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3.5"/><path d="M12 2v2.25M12 19.75V22M2 12h2.25M19.75 12H22M4.93 4.93l1.59 1.59M17.48 17.48l1.59 1.59M19.07 4.93l-1.59 1.59M6.52 17.48l-1.59 1.59"/></svg>
                            <svg class="theme-icon theme-icon-dark" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.1A8.6 8.6 0 0 1 8.9 3.8 8.6 8.6 0 1 0 20.2 15.1Z"/></svg>
                        </button>
                        <a class="nav-link" data-language-switch lang="<?= $navigation->other ?>" hreflang="<?= $navigation->other ?>" href="<?= e($navigation->urls->path($id, $navigation->other)) ?>" title="<?= $navigation->other === 'en' ? 'English' : 'Česky' ?>"><?= strtoupper($navigation->other) ?></a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <?php if ($id !== 'home'): ?>
        <div class="container trail">
            <?= $this->partial('partials.breadcrumb', compact('navigation', 'trail')) ?>

            <?php if ($hasContentsPanel): ?>
                <button type="button" class="contents-toggle d-lg-none" data-bs-toggle="collapse"
                        data-bs-target="#side" aria-expanded="false" aria-controls="side"><?= e($navigation->label('contents')) ?></button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</header>
