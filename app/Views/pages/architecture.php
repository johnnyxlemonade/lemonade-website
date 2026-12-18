<?php

declare(strict_types=1);

use App\Frontend\SiteNavigation;
use Lemonade\Framework\View\View;

/**
 * @var View $this
 * @var SiteNavigation $navigation
 * @var string $locale
 * @var array<string, string> $samples
 */

$text = $this->langGroup('architecture', $locale);
?>
<main id="obsah" class="inside container architecture">
    <h1><?= e($text['intro_title']) ?></h1>
    <div class="row gy-3 essay-opening">
        <div class="col-lg-7 prose">
            <p class="introtext"><?= e($text['intro_paragraph']) ?></p>
            <p><?= e($text['intro_paragraph_2']) ?></p>
            <p><?= e($text['intro_paragraph_3']) ?></p>
        </div>
        <nav class="col-lg-4 offset-lg-1 arch-links" aria-label="<?= e($text['intro_aria_label']) ?>">
            <a href="#standardy"><?= e($text['standards_link']) ?></a>
            <a href="#spusteni"><?= e($text['startup_link']) ?></a>
            <a href="#kontexty"><?= e($text['contexts_link']) ?></a>
            <a href="#balicky"><?= e($text['packages_link']) ?></a>
            <a href="#modul"><?= e($text['demo_link']) ?></a>
            <a href="#styl-kodu">Developer Experience</a>
            <a href="#udrzba"><?= e($text['maintenance_link']) ?></a>
        </nav>
    </div>
    <div class="row gy-4 arch-part" id="standardy">
        <div class="col-lg-5 prose">
            <h2><?= e($text['standards_link']) ?></h2>
            <p><?= e($text['standardy_paragraph_4']) ?></p>
            <p><?= $this->lang('architecture.standardy_paragraph_5', ['php_fig' => '<a href="https://www.php-fig.org/psr/">PHP-FIG</a>'], $locale) ?></p>
            <a id="http" href="<?= e($navigation->urls->path('examples.middleware')) ?>"><?= e($text['standardy_link_8']) ?></a>
        </div>
        <div class="col-lg-7">
            <table class="arch-table" aria-label="<?= e($text['standardy_aria_label_2']) ?>">
                <thead>
                    <tr><th scope="col">Standard</th><th scope="col"><?= e($text['standardy_th']) ?></th>
                </tr></thead>
                <tbody>
                    <tr><th scope="row">PSR-3</th><td><?= e($text['standardy_td']) ?></td>
                    </tr>
                    <tr><th scope="row">PSR-6</th><td>Cache</td>
                    </tr>
                    <tr><th scope="row">PSR-7</th><td><?= e($text['standardy_td_2']) ?></td>
                    </tr>
                    <tr><th scope="row">PSR-11</th><td><?= e($text['standardy_td_3']) ?></td>
                    </tr>
                    <tr><th scope="row">PSR-15</th><td><?= e($text['standardy_td_4']) ?></td>
                    </tr>
                    <tr><th scope="row">PSR-17</th><td><?= e($text['standardy_td_5']) ?></td>
                    </tr>
                    <tr><th scope="row">PSR-18</th><td><?= e($text['standardy_td_6']) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row gy-3 arch-part" id="implementace">
        <div class="col-lg-5">
            <h2><?= e($text['implementace_heading']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= $this->lang('architecture.implementace_paragraph_6', ['psr7' => '<a href="https://github.com/Nyholm/psr7">Nyholm PSR-7</a>', 'yaml' => '<a href="https://github.com/symfony/yaml">' . e($text['implementace_link_10']) . '</a>'], $locale) ?></p>
            <p><?= e($text['implementace_paragraph_7']) ?></p>
            <p><?= e($text['implementace_paragraph_8']) ?></p>
        </div>
    </div>
    <div class="row gy-4 arch-part" id="spusteni">
        <div class="col-lg-5 prose">
            <h2><?= e($text['startup_link']) ?></h2>
            <p><?= $this->lang('architecture.spusteni_paragraph_9', ['provider' => '<code>ArticleProvider</code>'], $locale) ?></p>
            <p><?= $this->lang('architecture.spusteni_paragraph_10', ['store' => '<code>ArticleStoreInterface</code>'], $locale) ?></p>
            <p><?= $this->lang('architecture.spusteni_paragraph_11', ['register' => '<code>register()</code>'], $locale) ?></p>
            <a href="<?= e($navigation->urls->path('documentation.dependency-injection')) ?>"><?= e($text['spusteni_link_12']) ?></a>
        </div>
        <div class="col-lg-7 prose">
            <div class="snippet">
                <div class="file"><code>app/Providers/ArticleProvider.php</code><button type="button" class="copy" data-target="article-provider" aria-label="<?= e($text['spusteni_aria_label_3']) ?>" title="<?= e($text['spusteni_aria_label_3']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="app/Providers/ArticleProvider.php"><code class="sample-code" id="article-provider"><?= e($samples['article-provider']) ?></code></pre>
            </div>
            <p><?= $this->lang('architecture.spusteni_paragraph_12', ['boot' => '<code>boot()</code>'], $locale) ?></p>
        </div>
    </div>
    <div id="kontexty" class="arch-part">
        <div class="row gy-3">
            <div class="col-lg-5">
                <h2><?= e($text['kontexty_heading_2']) ?></h2>
            </div>
            <div class="col-lg-7 prose">
                <p><?= e($text['kontexty_paragraph_13']) ?></p>
                <p><?= $this->lang('architecture.kontexty_paragraph_14', ['scope' => '<code>scope</code>'], $locale) ?></p>
            </div>
        </div>
        <div class="row gy-3 runtime-example">
            <div class="col-lg-5">
                <div class="runtime-switch" role="group" aria-label="<?= e($text['kontexty_aria_label_4']) ?>"><button data-runtime="0" aria-pressed="true" aria-controls="context">HTTP</button>
                    <button data-runtime="1" aria-pressed="false" aria-controls="context">CLI</button>
                    <button data-runtime="2" aria-pressed="false" aria-controls="context"><?= e($text['kontexty_button']) ?></button>
                </div>
                <svg viewBox="0 0 540 240" class="runtime-map" role="img" aria-label="<?= e($text['kontexty_aria_label_5']) ?>">
                    <text x="2" y="126">DI container</text><g data-branch="0"><path d="M153 120 H203 C270 120 261 36 330 36 H390"/><circle cx="390" cy="36" r="5"/><text x="411" y="42">Request</text></g><g data-branch="1"><path d="M153 120 H203 C270 120 261 120 330 120 H390"/><circle cx="390" cy="120" r="5"/><text x="411" y="126">Command</text></g><g data-branch="2"><path d="M153 120 H203 C270 120 261 204 330 204 H390"/><circle cx="390" cy="204" r="5"/><text x="411" y="210">Job</text></g><circle cx="153" cy="120" r="5" fill="#2348f7"/></svg>
            </div>
            <div class="col-lg-7 prose" id="context" aria-live="polite">
                <div data-panel="0">
                    <h3><?= e($text['kontexty_h3']) ?></h3><code>GET /clanky/42</code>
                    <p><?= $this->lang('architecture.kontexty_paragraph_15', ['action' => '<code>ArticleController::show()</code>', 'show' => '<code>show()</code>'], $locale) ?></p>
                    <p><?= e($text['kontexty_paragraph_16']) ?></p><a href="<?= e($navigation->urls->path('examples.controllers')) ?>"><?= e($text['kontexty_link_13']) ?></a>
                </div>
                <div data-panel="1" hidden>
                    <h3><?= e($text['kontexty_h3_2']) ?></h3><code>vendor/bin/lemonade list</code>
                    <p><?= e($text['kontexty_paragraph_17']) ?></p>
                    <p><?= e($text['kontexty_paragraph_18']) ?></p><a href="<?= e($navigation->urls->path('documentation.cli-and-cron')) ?>"><?= e($text['kontexty_link_14']) ?></a>
                </div>
                <div data-panel="2" hidden>
                    <h3><?= e($text['kontexty_h3_3']) ?></h3><code>ScopeKind::Job</code>
                    <p><?= e($text['kontexty_paragraph_19']) ?></p>
                    <p><?= $this->lang('architecture.kontexty_paragraph_20', ['invoker' => '<code>JobHandlerInvoker</code>'], $locale) ?></p><a href="#zivotnost-sluzeb"><?= e($text['kontexty_link_15']) ?></a>
                </div>
            </div>
        </div>
        <div class="row gy-3 lifetime" id="zivotnost-sluzeb">
            <div class="col-lg-5 prose">
                <h3><?= e($text['kontexty_h3_4']) ?></h3>
                <p><?= e($text['kontexty_paragraph_21']) ?></p>
                <p><?= e($text['kontexty_paragraph_22']) ?></p>
            </div>
            <div class="col-lg-7">
                <table class="arch-table" aria-label="<?= e($text['kontexty_aria_label_6']) ?>">
                    <thead>
                        <tr><th scope="col"><?= e($text['kontexty_th_2']) ?></th><th scope="col"><?= e($text['kontexty_th_3']) ?></th>
                    </tr></thead>
                    <tbody>
                        <tr><th scope="row">singleton()</th><td><?= e($text['kontexty_td_7']) ?></td>
                        </tr>
                        <tr><th scope="row">scoped()</th><td><?= e($text['kontexty_td_8']) ?></td>
                        </tr>
                        <tr><th scope="row">transient()</th><td><?= e($text['kontexty_td_9']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row gy-3 arch-part" id="balicky">
        <div class="col-lg-5">
            <h2><?= e($text['packages_link']) ?></h2>
        </div>
        <div class="col-lg-7 prose">
            <p><?= e($text['balicky_paragraph_23']) ?></p>
            <p><?= $this->lang('architecture.balicky_paragraph_24', ['admin_platform' => '<a href="' . e($navigation->urls->path('ecosystem.admin-platform')) . '">Admin Platform</a>', 'cms_core' => '<a href="' . e($navigation->urls->path('ecosystem.cms-core')) . '">CMS Core</a>', 'content_types' => '<a href="' . e($navigation->urls->path('ecosystem.cms-content-types')) . '">Content Types</a>', 'profiler' => '<a href="' . e($navigation->urls->path('ecosystem.profiler')) . '">Profiler</a>'], $locale) ?></p>
            <p><?= e($text['balicky_paragraph_25']) ?></p>
        </div>
    </div>
    <div id="modul" class="arch-part" role="region" aria-labelledby="module-title">
        <div class="row gy-3">
            <div class="col-lg-5">
                <h2 id="module-title"><?= e($text['module_title_heading']) ?></h2>
            </div>
            <div class="col-lg-7 prose">
                <p><?= e($text['module_title_paragraph']) ?></p>
                <p><?= $this->lang('architecture.module_title_paragraph_2', ['content_types' => '<a href="' . e($navigation->urls->path('ecosystem.cms-content-types')) . '">Content Types</a>', 'admin_platform' => '<a href="' . e($navigation->urls->path('ecosystem.admin-platform')) . '">Admin Platform</a>'], $locale) ?></p>
                <p class="mb-0"><?= e($text['module_title_paragraph_3']) ?></p>
            </div>
        </div>
        <div class="publication-demo" id="catalog-demo" hidden>
            <div class="row gy-4">
                <div class="col-lg-4">
                    <h3 id="field-heading"><?= e($text['field_heading_h3']) ?></h3>
                    <div id="field-options" role="group" aria-labelledby="field-heading">
                    </div>
                    <details id="add-field">
                        <summary><?= e($text['add_field_summary']) ?></summary>
                        <form id="field-form" autocomplete="off">
                            <label for="field-name"><?= e($text['field_form_label']) ?></label>
                            <input id="field-name" class="form-control" required maxlength="32" placeholder="<?= e($text['field_form_placeholder']) ?>">
                            <label for="field-type"><?= e($text['field_form_label_2']) ?></label>
                            <select id="field-type" class="form-select">
                                <option value="integer"><?= e($text['field_form_option']) ?></option>
                                <option value="text">Text</option>
                                <option value="boolean"><?= e($text['field_form_option_2']) ?></option>
                                <option value="date"><?= e($text['field_form_option_3']) ?></option>
                            </select>
                            <button type="submit" class="btn btn-primary"><?= e($text['field_form_button']) ?></button>
                        </form>
                    </details>
                </div>
                <div class="col-lg-7 offset-lg-1">
                    <h3 id="editor-heading"><?= e($text['editor_heading_h3']) ?></h3>
                    <div class="row gy-3" id="book-editor" role="group" aria-labelledby="editor-heading">
                    </div>
                    <div class="grid-header">
                        <h3 id="books-heading"><?= e($text['modul_h3']) ?></h3>
                        <select hidden class="form-select" id="publisher-filter" aria-label="<?= e($text['modul_aria_label']) ?>"></select>
                    </div>
                    <div id="book-scroll" role="region" aria-labelledby="books-heading" tabindex="0">
                        <table aria-labelledby="books-heading" id="book-table">
                            <thead></thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="demo-meta">
                <span><?= e($text['modul_span']) ?></span>
                <button id="demo-reset" type="button"><?= e($text['modul_button']) ?></button>
            </div>
            <div class="visually-hidden" role="status" id="catalog-message">
            </div>
        </div>
        <noscript>
        <p><?= e($text['modul_paragraph']) ?></p></noscript>
        <div class="row gy-3">
            <div class="col-lg-5">
                <h3><?= e($text['modul_h3_2']) ?></h3>
            </div>
            <div class="col-lg-7 prose">
                <p><?= $this->lang('architecture.modul_paragraph_2', ['registration' => '<a href="https://github.com/johnnyxlemonade/admin-cms-content-types/blob/main/src/Record/RecordRegistration.php"><code>RecordRegistration</code></a>'], $locale) ?></p>
                <p class="mb-0"><?= $this->lang('architecture.modul_paragraph_3', ['factory' => '<a href="https://github.com/johnnyxlemonade/admin-cms-content-types/blob/main/src/Record/RecordProviderFactory.php"><code>RecordProviderFactory</code></a>', 'editor' => '<code>RecordEditor</code>', 'data_grid' => '<code>RecordDataGrid</code>'], $locale) ?></p>
            </div>
        </div>
    </div>
    <div class="row gy-4 arch-part" id="styl-kodu">
        <div class="col-lg-5 prose">
            <h2 lang="en">Developer Experience</h2>
            <p><?= $this->lang('architecture.styl_kodu_paragraph_4', ['first_or_create' => '<code>firstOrCreate()</code>'], $locale) ?></p>
            <p><?= e($text['styl_kodu_paragraph_5']) ?></p>
            <p><?= e($text['styl_kodu_paragraph_6']) ?></p>
        </div>
        <div class="col-lg-7 prose">
            <div class="snippet">
                <div class="file"><code><?= e($text['styl_kodu_example_6']) ?></code><button type="button" class="copy" data-target="json-response" aria-label="<?= e($text['spusteni_aria_label_3']) ?>" title="<?= e($text['spusteni_aria_label_3']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="<?= e($text['styl_kodu_example_6']) ?>"><code class="sample-code" id="json-response"><?= e($samples['json-response']) ?></code></pre>
            </div>
            <div class="snippet">
                <div class="file"><code><?= e($text['styl_kodu_example_7']) ?></code><button type="button" class="copy" data-target="first-or-create" aria-label="<?= e($text['spusteni_aria_label_3']) ?>" title="<?= e($text['spusteni_aria_label_3']) ?>"></button>
                </div>
                <pre tabindex="0" aria-label="<?= e($text['styl_kodu_example_7']) ?>"><code class="sample-code" id="first-or-create"><?= e($samples['first-or-create']) ?></code></pre>
            </div>
            <details class="controller-source">
                <summary><?= e($text['styl_kodu_summary']) ?></summary>
                <div class="snippet">
                    <div class="file"><code>app/Controllers/ArticleController.php</code><button type="button" class="copy" data-target="article-controller" aria-label="<?= e($text['spusteni_aria_label_3']) ?>" title="<?= e($text['spusteni_aria_label_3']) ?>"></button>
                    </div>
                    <pre tabindex="0" aria-label="app/Controllers/ArticleController.php"><code class="sample-code" id="article-controller"><?= e($samples['article-controller']) ?></code></pre>
                </div>
                <a href="<?= e($navigation->urls->path('examples.controllers')) ?>"><?= e($text['styl_kodu_link']) ?></a>
            </details>
        </div>
    </div>
    <div class="row gy-4 arch-part" id="udrzba">
        <div class="col-lg-5 prose">
            <h2><?= e($text['maintenance_link']) ?></h2>
            <p><?= e($text['udrzba_paragraph_7']) ?></p>
            <p><?= $this->lang('architecture.udrzba_paragraph_8', ['catalog' => '<a href="#modul">' . e($text['udrzba_link_2']) . '</a>', 'year' => '<code>year</code>'], $locale) ?></p>
        </div>
        <div class="col-lg-7 prose">
            <h3><?= e($text['udrzba_h3_3']) ?></h3>
            <p><?= e($text['udrzba_paragraph_9']) ?></p>
            <h3><?= e($text['udrzba_h3_4']) ?></h3>
            <p><?= e($text['udrzba_paragraph_10']) ?></p>
            <p><?= $this->lang('architecture.udrzba_paragraph_11', ['eris' => '<a href="https://github.com/johnnyxlemonade/framework/blob/main/tests/Property/Support/Slug/SluggerPropertiesTest.php">' . e($text['udrzba_link_4']) . '</a>'], $locale) ?></p>
            <p><?= $this->lang('architecture.udrzba_paragraph_12', ['infection' => '<a href="https://github.com/johnnyxlemonade/framework/blob/main/docs/development.md">Infection</a>'], $locale) ?></p>
        </div>
    </div>
    <figure class="essay-close">
    <blockquote><?= e($text['udrzba_blockquote']) ?></blockquote>
    <figcaption><a href="<?= e($navigation->urls->path('about')) ?>">Johnny X. Lemonade</a></figcaption>
    </figure>
</main>
