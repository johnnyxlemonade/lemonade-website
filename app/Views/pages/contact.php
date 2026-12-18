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
 * @var array<string, string> $projects
 */

$text = $this->langGroup('contact', $locale);
?>
<main id="obsah" class="inside container profile contact">
    <div class="row align-items-center gy-4 profile-top">
        <div class="col-lg-6">
            <h1><?= e($text['title']) ?></h1>
            <p class="introtext"><?= e($text['introduction']) ?></p>
            <div class="address d-flex align-items-center gap-1">
                <a id="email" href="mailto:honzamudrak@gmail.com">honzamudrak@gmail.com</a>
                <button type="button" class="copy" data-target="email" aria-label="<?= e($text['copy_email']) ?>" title="<?= e($text['copy_email']) ?>"></button>
            </div>
            <address><a href="<?= e($navigation->urls->path('about')) ?>">Jan Mudrák</a> · Johnny X. Lemonade<br><?= e($text['location']) ?></address>
        </div>
        <div class="col-lg-6">
            <img class="drawing town" src="<?= e($siteAssets->getImage('illustration-decin')) ?>" width="720" height="380" fetchpriority="high" alt="<?= e($text['city_alt']) ?>">
        </div>
    </div>
    <div class="row gy-3 profile-row">
        <div class="col-lg-5">
            <h2><?= e($text['issues_heading']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= e($text['reproduction_steps']) ?></p>
            <p><?= e($text['issue_details']) ?></p>
            <div class="issue-links d-flex align-items-center flex-wrap">
                <select class="form-select" id="issue-project" aria-label="<?= e($text['package_label']) ?>" hidden><?= $this->partial('partials.projects', compact('navigation', 'projects')) ?></select>
                <a id="issues" href="https://github.com/johnnyxlemonade/framework/issues"><?= e($text['open_issue']) ?></a>
            </div>
            <noscript><a href="<?= e($navigation->urls->path('ecosystem')) ?>"><?= e($text['repositories']) ?></a></noscript>
        </div>
    </div>
    <div class="row gy-3 profile-row">
        <div class="col-lg-5">
            <h2><?= e($text['feedback_heading']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= $this->lang('contact.feedback', ['chapter_link' => '<a href="mailto:honzamudrak@gmail.com">' . e($text['feedback_link']) . '</a>'], $locale) ?></p>
            <p class="author-signoff">Honza</p>
        </div>
    </div>
</main>
