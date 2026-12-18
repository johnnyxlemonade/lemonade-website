<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Články se stěhují do magazínu',
    'intro' => 'Adresu článku používám v menu, ve výsledcích hledání i pod dalšími články. Při přejmenování rubriky chci mít jistotu, že jsem na žádný z těch odkazů nezapomněl.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Změna adresy" hidden><button type="button" aria-controls="variant-routing-0" aria-pressed="true">Původní adresa</button><button type="button" aria-controls="variant-routing-1" aria-pressed="false">Po přejmenování</button></div><div id="variant-routing-0">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-routing-0-code',
            'code' => $examples->load('examples/middleware/Routing.php.txt'),
        ],
        '<p class="case-result">Šablona zavolá <code>$this-&gt;url("article.show", ["id" =&gt; 42])</code> a dostane <code>/clanky/42</code>.</p></div><div id="variant-routing-1">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-routing-1-code',
            'code' => $examples->load('examples/routing/Routing.php.txt'),
        ],
        '<p class="case-result">Stejná šablona teď odkazuje na <code>/magazin/42</code>. Pro odkazy v už odeslaných e-mailech ještě potřebuji přesměrování ze staré adresy.</p></div></div>',
    ],
    'topic' => 'documentation.routing',
    'links' => [
        [
            $urls->path('documentation.routing'),
            'Routing a URL v dokumentaci',
        ],
    ],
    'sections' => [
        'jmeno-nechavam-cestu-menim' => [
            'title' => 'Jméno nechávám, cestu měním',
            'blocks' => [
                '<p>Na článku 42 si nejdřív ověřím původní cestu. Adresa <code>/clanky/42</code> odpovídá vzoru <code>/clanky/{id}</code>. Při požadavku <code>GET</code> se zavolá <code>ArticleController::show()</code> s hodnotou <code>42</code>. Pro odkazy má routa název <code>article.show</code>.</p>',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/routing/Routing.php-2.txt'),
                ],
            ],
        ],
        'co-se-starymi-odkazy' => [
            'title' => 'Co se starými odkazy',
            'blocks' => [
                '<p>Změna pojmenované routy se projeví všude, kde odkazy sestavuji přes <code>url()</code>. Uložím-li ale hotovou adresu do e-mailu, nemám už jak ji změnit. Starou cestu proto nechám přesměrovat na novou a zkontroluji na ní i číslo článku.</p>',
            ],
        ],
        'povolene-hodnoty' => [
            'title' => 'Povolené hodnoty',
            'blocks' => [
                '<p>Na místě <code>{category}</code> má router přijmout jen <code>novinky</code> a <code>navody</code>. Díky <code>constrainParameter()</code> se například adresa <code>/rubrika/archiv</code> s touto routou neshoduje.</p>',
                [
                    'file' => 'Registrace rubriky',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/routing/povolene-hodnoty.txt'),
                ],
            ],
        ],
        'odkaz-ze-sablony' => [
            'title' => 'Odkaz ze šablony',
            'blocks' => [
                '<p>Pro <code>id</code> s hodnotou <code>42</code> vrátí <code>url()</code> cestu <code>/clanky/42</code>. Při změně adresy článků stačí upravit vzor v <code>Routing.php</code>.</p>',
                [
                    'file' => 'app/Views/articles/list.php',
                    'id' => 'sample3-1',
                    'code' => $examples->load('examples/routing/list.php.txt'),
                ],
            ],
        ],
    ],
];
