<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var string $locale
 */

$text = $this->langGroup('terms', $locale);
?>
<main id="obsah" class="inside container reading">
    <div class="row">
        <aside class="col-lg-3" aria-label="<?= e($text['intro_aria_label']) ?>">
            <div class="book">
                <div class="collapse d-lg-block" id="side">
                    <div class="side-heading d-none d-lg-block"><?= e($text['intro_aria_label']) ?>
                    </div>
                    <nav class="side-group" aria-label="<?= e($text['intro_aria_label']) ?>"><a href="#obsah-webu"><?= e($text['intro_link']) ?></a>
                        <a href="#ukazky-a-odpovednost"><?= e($text['intro_link_2']) ?></a>
                        <a href="#licence"><?= e($text['intro_link_3']) ?></a>
                        <a href="#externi-odkazy"><?= e($text['intro_link_4']) ?></a>
                        <a href="#kontakt"><?= e($text['intro_link_5']) ?></a>
                    </nav>
                </div>
            </div>
        </aside>
        <article class="col-lg-9 col-xl-8 offset-xl-1">
            <h1><?= e($text['intro_title']) ?></h1>
            <p class="introtext"><?= e($text['intro_paragraph']) ?></p>
            <h2 id="obsah-webu"><a href="#obsah-webu"><?= e($text['intro_link']) ?></a></h2>
            <p><?= e($text['obsah_webu_paragraph']) ?></p>
            <h2 id="ukazky-a-odpovednost"><a href="#ukazky-a-odpovednost"><?= e($text['intro_link_2']) ?></a></h2>
            <p><?= e($text['ukazky_a_odpovednost_paragraph']) ?></p>
            <h2 id="licence"><a href="#licence"><?= e($text['intro_link_3']) ?></a></h2>
            <p><?= $this->lang('terms.licence_paragraph', ['license' => '<a href="https://www.apache.org/licenses/LICENSE-2.0">Apache License 2.0</a>', 'license_file' => '<code>LICENSE</code>', 'repository' => '<a href="https://github.com/johnnyxlemonade/framework">' . e($text['licence_link_2']) . '</a>'], $locale) ?></p>
            <p><?= e($text['licence_paragraph_2']) ?></p>
            <h2 id="externi-odkazy"><a href="#externi-odkazy"><?= e($text['intro_link_4']) ?></a></h2>
            <p><?= e($text['externi_odkazy_paragraph']) ?></p>
            <h2 id="kontakt"><a href="#kontakt"><?= e($text['intro_link_5']) ?></a></h2>
            <p><?= $this->lang('terms.kontakt_paragraph', ['email' => '<a href="mailto:honzamudrak@gmail.com">honzamudrak@gmail.com</a>', 'issues' => '<a href="' . e($navigation->urls->path('contact')) . '#issues">' . e($text['kontakt_link_2']) . '</a>'], $locale) ?></p>
        </article>
    </div>
</main>
