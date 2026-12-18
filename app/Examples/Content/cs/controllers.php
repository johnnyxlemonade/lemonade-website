<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Odkaz pořád funguje, článek už neexistuje',
    'intro' => 'Když čtenář otevře rok starý odkaz, router může najít správnou routu a controller přesto vrátí 404. Při hledání chyby mě zajímá, kam až požadavek došel.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Chybějící článek" hidden><button type="button" aria-controls="variant-controllery-0" aria-pressed="true">Článek 42</button><button type="button" aria-controls="variant-controllery-1" aria-pressed="false">Článek 99</button></div><div id="variant-controllery-0">',
        [
            'file' => 'ArticleController.php',
            'id' => 'variant-controllery-0-code',
            'code' => $examples->load('examples/controllers/ArticleController.php.txt'),
        ],
        '<p class="case-result"><code>200 OK</code>. Ukázková služba zná článek „Nový jízdní řád“.</p></div><div id="variant-controllery-1">',
        [
            'file' => 'ArticleController.php',
            'id' => 'variant-controllery-1-code',
            'code' => $examples->load('examples/controllers/ArticleController.php-2.txt'),
        ],
        '<p class="case-result"><code>404 Not Found</code>. Routa sedí, ale číslo 99 v datech chybí. Odpověď sestavil až controller.</p></div></div>',
    ],
    'topic' => 'documentation.controllers',
    'links' => [
        [
            $urls->path('documentation.controllers'),
            'Controllery a odpovědi v dokumentaci',
        ],
    ],
    'sections' => [
        'kde-vznikla-odpoved-404' => [
            'title' => 'Kde vznikla odpověď 404',
            'blocks' => [
                '<p>V tomhle příkladu mám pro chybějící článek vlastní zprávu „Nenalezeno“. Když ji dostanu v JSON, vím, že jsem se dostal až do metody <code>show()</code>. Služby <code>Articles</code> a <code>Responses</code> dodá kontejner do konstruktoru. O tom, jakou odpověď klient dostane, rozhoduje výsledek <code>find()</code>.</p>',
                [
                    'file' => 'app/Controllers/ArticleController.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/controllers/ArticleController.php-3.txt'),
                ],
            ],
        ],
        'data-bez-databaze' => [
            'title' => 'Data bez databáze',
            'blocks' => [
                '<p>Pro oba případy stačí jediný záznam přímo v PHP. Metoda <code>find(42)</code> vrátí pole s názvem článku a jeho ID. Pro jakékoli jiné ID vrátí <code>null</code>.</p>',
                [
                    'file' => 'app/Services/Articles.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/controllers/Articles.php.txt'),
                ],
            ],
        ],
        'overeni-pres-http' => [
            'title' => 'Ověření přes HTTP',
            'blocks' => [
                '<p>Oba příkazy používají stejnou <a href="' . e($urls->path('examples.routing')) . '">routu pro detail článku</a>. Na adrese <code>/clanky/42</code> dostanete <code>200 OK</code> a článek „Nový jízdní řád“. Na <code>/clanky/99</code> dostanete <code>404 Not Found</code>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/controllers/overeni-pres-http.txt'),
                ],
            ],
        ],
    ],
];
