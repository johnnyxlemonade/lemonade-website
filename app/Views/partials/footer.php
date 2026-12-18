<?php

declare(strict_types=1);

use App\Assets\SiteAssets;
use App\Frontend\SiteNavigation;
use App\Frontend\SiteSettings;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteAssets $siteAssets
 * @var SiteNavigation $navigation
 * @var string $id
 */

$currentLocale = $navigation->locale;
$languageNames = [
    'cs' => $navigation->label('czech'),
    'en' => $navigation->label('english'),
];
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-primary">
            <div class="footer-identity">
                <a class="brand-foot" href="<?= e($navigation->urls->path('home')) ?>"><img src="<?= e($siteAssets->getImage('brand-mark')) ?>" width="36" height="30" alt="">Lemonade Framework</a>
                <p class="footer-description"><?= e($navigation->label('footerDescription')) ?></p>
            </div>
            <nav class="footer-navigation" data-footer-navigation aria-label="<?= e($navigation->label('footer')) ?>">
                <?php foreach (SiteNavigation::FOOTER as $groupLabel => $items): ?>
                    <details class="footer-group" data-footer-group="<?= e($groupLabel) ?>"<?= $groupLabel === 'footerDevelopers' ? ' open' : '' ?>>
                        <summary><?= e($navigation->label($groupLabel)) ?></summary>
                        <ul class="footer-links">
                            <?php foreach ($items as $item): ?>
                                <?php $external = SiteNavigation::isExternalFooterItem($item); ?>
                                <li><a data-footer-link href="<?= e($navigation->footerUrl($item)) ?>"<?= !$external && $item === $id ? ' aria-current="page"' : '' ?>><?= e($navigation->footerTitle($item)) ?><?php if ($external): ?> <span class="external-arrow" aria-hidden="true">↗</span><?php endif; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php endforeach; ?>
            </nav>
        </div>
        <div class="footer-bottom">
            <div class="footer-legal">
                <span>© <?= date('Y') ?> <?= e(SiteSettings::AUTHOR_NICKNAME) ?></span>
                <a href="https://www.apache.org/licenses/LICENSE-2.0">Apache License 2.0</a>
                <a href="<?= e($navigation->urls->path('terms')) ?>"><?= e($navigation->title('terms')) ?></a>
                <a href="<?= e($navigation->urls->path('privacy')) ?>"><?= e($navigation->label('footerPrivacy')) ?></a>
            </div>
            <div class="footer-utilities">
                <nav class="footer-languages" aria-label="<?= e($navigation->label('pageLanguage')) ?>">
                    <?php foreach (['cs', 'en'] as $locale): ?>
                        <?php if ($locale === $currentLocale): ?>
                            <span lang="<?= $locale ?>" aria-label="<?= e($languageNames[$locale]) ?>" aria-current="true"><?= strtoupper($locale) ?></span>
                        <?php else: ?>
                            <a data-language-switch lang="<?= $locale ?>" hreflang="<?= $locale ?>" aria-label="<?= e($languageNames[$locale]) ?>" href="<?= e($navigation->urls->path($id, $locale)) ?>"><?= strtoupper($locale) ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
                <a href="#nahoru" class="to-top"><?= e($navigation->label('top')) ?> <span aria-hidden="true">↑</span></a>
            </div>
        </div>
    </div>
</footer>
