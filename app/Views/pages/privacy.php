<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var string $locale
 */

$text = $this->langGroup('privacy', $locale);
?>
<main id="obsah" class="inside container reading">
    <div class="row">
        <aside class="col-lg-3" aria-label="<?= e($text['intro_aria_label']) ?>">
            <div class="book">
                <div class="collapse d-lg-block" id="side">
                    <div class="side-heading d-none d-lg-block"><?= e($text['intro_aria_label']) ?>
                    </div>
                    <nav class="side-group" aria-label="<?= e($text['intro_aria_label']) ?>"><a href="#provoz-webu"><?= e($text['intro_link']) ?></a>
                        <a href="#e-mail"><?= e($text['intro_link_2']) ?></a>
                        <a href="#cookies-a-uloziste"><?= e($text['intro_link_3']) ?></a>
                        <a href="#externi-sluzby"><?= e($text['intro_link_4']) ?></a>
                        <a href="#uchovavani-udaju"><?= e($text['intro_link_5']) ?></a>
                        <a href="#vase-prava"><?= e($text['intro_link_6']) ?></a>
                        <a href="#kontakt"><?= e($text['intro_link_7']) ?></a>
                    </nav>
                </div>
            </div>
        </aside>
        <article class="col-lg-9 col-xl-8 offset-xl-1">
            <h1><?= e($text['intro_title']) ?></h1>
            <p class="introtext"><?= e($text['intro_paragraph']) ?></p>
            <h2 id="provoz-webu"><a href="#provoz-webu"><?= e($text['intro_link']) ?></a></h2>
            <p><?= e($text['provoz_webu_paragraph']) ?></p>
            <h2 id="e-mail"><a href="#e-mail"><?= e($text['intro_link_2']) ?></a></h2>
            <p><?= e($text['e_mail_paragraph']) ?></p>
            <h2 id="cookies-a-uloziste"><a href="#cookies-a-uloziste"><?= e($text['intro_link_3']) ?></a></h2>
            <p><?= $this->lang('privacy.cookies_a_uloziste_paragraph', ['local_storage' => '<code>localStorage</code>'], $locale) ?></p>
            <h2 id="externi-sluzby"><a href="#externi-sluzby"><?= e($text['intro_link_4']) ?></a></h2>
            <p><?= e($text['externi_sluzby_paragraph']) ?></p>
            <h2 id="uchovavani-udaju"><a href="#uchovavani-udaju"><?= e($text['intro_link_5']) ?></a></h2>
            <p><?= e($text['uchovavani_udaju_paragraph']) ?></p>
            <h2 id="vase-prava"><a href="#vase-prava"><?= e($text['intro_link_6']) ?></a></h2>
            <p><?= $this->lang('privacy.vase_prava_paragraph', ['office' => '<a href="https://uoou.gov.cz/">' . e($text['vase_prava_link']) . '</a>'], $locale) ?></p>
            <h2 id="kontakt"><a href="#kontakt"><?= e($text['intro_link_7']) ?></a></h2>
            <p><?= $this->lang('privacy.kontakt_paragraph', ['email' => '<a href="mailto:honzamudrak@gmail.com">honzamudrak@gmail.com</a>', 'issues' => '<a href="' . e($navigation->urls->path('contact')) . '#issues">' . e($text['kontakt_link_2']) . '</a>'], $locale) ?></p>
        </article>
    </div>
</main>
