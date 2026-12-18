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
 * @var array<string, string> $samples
 */

$text = $this->langGroup('getting_started', $locale);
?>
<main id="obsah" class="inside container reading">
    <div class="row">
        <aside class="col-lg-3" aria-label="<?= e($text['intro_aria_label']) ?>">
            <div class="book">
                <div class="collapse d-lg-block" id="side">
                    <div class="side-heading d-none d-lg-block"><?= e($text['intro_aria_label']) ?>
                    </div>
                    <nav class="side-group" aria-label="<?= e($text['intro_aria_label']) ?>"><a href="#instalace"><?= e($text['intro_link']) ?></a>
                        <a href="#vstupni-soubor"><?= e($text['intro_link_2']) ?></a>
                        <a href="#routa"><?= e($text['intro_link_3']) ?></a>
                        <a href="#controller">Controller</a>
                        <a href="#spusteni"><?= e($text['intro_link_4']) ?></a>
                    </nav>
                </div>
            </div>
        </aside>
        <article class="col-lg-9 col-xl-8 offset-xl-1">
            <h1><?= e($text['intro_title']) ?></h1>
            <p class="introtext"><?= e($text['intro_paragraph']) ?></p><a class="starter-link" href="<?= e($siteAssets->getDownload($locale, 'first-project')) ?>" download><?= e($text['intro_link_5']) ?></a>
            <h2 id="instalace"><a href="#instalace"><?= e($text['intro_link']) ?></a></h2>
            <p><?= $this->lang('getting_started.installation_requirements', ['fileinfo' => '<code>fileinfo</code>', 'mbstring' => '<code>mbstring</code>', 'xmlwriter' => '<code>xmlwriter</code>', 'project' => '<code>' . e($text['project_directory']) . '</code>', 'install' => '<code>composer install</code>', 'server' => '<a href="#spusteni">' . e($text['instalace_link']) . '</a>'], $locale) ?></p>
            <p><?= $this->lang('getting_started.manual_project', ['project' => '<code>' . e($text['project_directory']) . '</code>', 'composer' => '<code>composer.json</code>', 'namespace' => '<code>App\</code>', 'app' => '<code>app/</code>'], $locale) ?></p>
            <div class="snippet">
                <div class="file"><code>composer.json</code><button type="button" class="copy" data-target="sample0-2" aria-label="<?= e($text['instalace_aria_label']) ?>" title="<?= e($text['instalace_aria_label']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="composer.json"><code class="sample-code" id="sample0-2"><?= e($samples['composer.json']) ?></code></pre>
            </div>
            <div class="snippet">
                <div class="file"><code><?= e($text['terminal']) ?></code><button type="button" class="copy" data-target="sample0-3" aria-label="<?= e($text['instalace_aria_label']) ?>" title="<?= e($text['instalace_aria_label']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="<?= e($text['terminal']) ?>"><code class="sample-code" id="sample0-3"><?= e($samples['install']) ?></code></pre>
            </div>
            <h2 id="vstupni-soubor"><a href="#vstupni-soubor"><?= e($text['intro_link_2']) ?></a></h2>
            <p><?= $this->lang('getting_started.public_entry', ['public' => '<code>public/</code>', 'index' => '<code>index.php</code>'], $locale) ?></p>
            <div class="snippet">
                <div class="file"><code>public/index.php</code><button type="button" class="copy" data-target="sample1-1" aria-label="<?= e($text['instalace_aria_label']) ?>" title="<?= e($text['instalace_aria_label']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="public/index.php"><code class="sample-code" id="sample1-1"><?= e($samples['index.php']) ?></code></pre>
            </div>
            <h2 id="routa"><a href="#routa"><?= e($text['intro_link_3']) ?></a></h2>
            <p><?= $this->lang('getting_started.route_binding', ['home' => '<code>home</code>', 'request' => '<code>GET /</code>', 'controller' => '<code>HomeController::index()</code>'], $locale) ?></p>
            <div class="snippet">
                <div class="file"><code>app/Config/Routing.php</code><button type="button" class="copy" data-target="sample2-1" aria-label="<?= e($text['instalace_aria_label']) ?>" title="<?= e($text['instalace_aria_label']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="app/Config/Routing.php"><code class="sample-code" id="sample2-1"><?= e($samples['Routing.php']) ?></code></pre>
            </div>
            <h2 id="controller"><a href="#controller">Controller</a></h2>
            <p><?= $this->lang('getting_started.controller_response', ['responses' => '<code>Responses</code>', 'html' => '<code>html()</code>'], $locale) ?></p>
            <div class="snippet">
                <div class="file"><code>app/Controllers/HomeController.php</code><button type="button" class="copy" data-target="sample3-1" aria-label="<?= e($text['instalace_aria_label']) ?>" title="<?= e($text['instalace_aria_label']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="app/Controllers/HomeController.php"><code class="sample-code" id="sample3-1"><?= e($samples['HomeController.php']) ?></code></pre>
            </div>
            <h2 id="spusteni"><a href="#spusteni"><?= e($text['intro_link_4']) ?></a></h2>
            <p><?= $this->lang('getting_started.server_start', ['project' => '<code>' . e($text['project_directory']) . '</code>', 'composer' => '<code>composer.json</code>'], $locale) ?></p>
            <div class="snippet">
                <div class="file"><code><?= e($text['terminal']) ?></code><button type="button" class="copy" data-target="sample4-1" aria-label="<?= e($text['instalace_aria_label']) ?>" title="<?= e($text['instalace_aria_label']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="<?= e($text['terminal']) ?>"><code class="sample-code" id="sample4-1"><?= e($samples['server']) ?></code></pre>
            </div>
            <p><?= $this->lang('getting_started.server_verify', ['url' => '<code>http://127.0.0.1:8000/</code>', 'status' => '<code>200</code>', 'controller' => '<code>HomeController.php</code>', 'stop' => '<code>Ctrl+C</code>'], $locale) ?></p>
            <p><?= $this->lang('getting_started.next_examples', ['route_example' => '<a href="' . e($navigation->urls->path('examples.routing')) . '">' . e($text['spusteni_link']) . '</a>', 'view_documentation' => '<a href="' . e($navigation->urls->path('documentation.views-and-layouts')) . '">' . e($text['spusteni_link_3']) . '</a>'], $locale) ?></p>
        </article>
    </div>
</main>
