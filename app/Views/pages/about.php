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
 */

$text = $this->langGroup('about', $locale);
?>
<main id="obsah" class="inside container profile about">
    <div class="row align-items-center gy-4 profile-top">
        <div class="col-lg-7 prose">
            <h1><?= e($text['title']) ?></h1>
            <p class="introtext"><?= e($text['introduction']) ?></p>
            <p><?= $this->lang('about.github_profile', ['profile' => '<a href="https://github.com/johnnyxlemonade">Johnny X. Lemonade</a>'], $locale) ?></p>
            <div class="source-links">
                <a href="https://github.com/johnnyxlemonade/framework"><?= e($text['source_code']) ?></a>
                <a href="https://www.apache.org/licenses/LICENSE-2.0">Apache License 2.0</a>
            </div>
        </div>
        <div class="col-lg-5">
            <img class="drawing monogram" src="<?= e($siteAssets->getImage('illustration-type')) ?>" alt="" width="660" height="570">
        </div>
    </div>
    <div class="row profile-row gy-3">
        <div class="col-lg-5">
            <h2><?= e($text['history_heading']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= e($text['predecessor']) ?></p>
            <p><?= e($text['admin_experience']) ?></p>
            <p><?= $this->lang('about.framework_design', ['admin_platform' => '<a href="' . e($navigation->urls->path('ecosystem.admin-platform')) . '">Admin Platform</a>'], $locale) ?></p>
        </div>
    </div>
    <div class="row profile-row gy-3">
        <div class="col-lg-5">
            <h2><?= e($text['experience_heading']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= e($text['frameworks']) ?></p>
            <p><?= e($text['import_example']) ?></p>
            <a href="<?= e($navigation->urls->path('architecture')) ?>#kontexty"><?= e($text['architecture_link']) ?></a>
        </div>
    </div>
    <div class="row profile-row gy-3">
        <div class="col-lg-5">
            <h2><?= e($text['fields_heading']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= e($text['publisher_example']) ?></p>
            <p><?= $this->lang('about.content_types_relationship', ['content_types' => '<a href="' . e($navigation->urls->path('ecosystem.cms-content-types')) . '">Content Types</a>'], $locale) ?></p>
            <a href="<?= e($navigation->urls->path('architecture')) ?>#modul"><?= e($text['demo_link']) ?></a>
            <p class="author-signoff">Honza</p>
        </div>
    </div>
</main>
