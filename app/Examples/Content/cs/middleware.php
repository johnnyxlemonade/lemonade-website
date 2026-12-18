<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Jedna akce, dvě různé odpovědi',
    'intro' => 'Při opravě textu si redaktor otevírá náhled pořád dokola. Kdyby mu prohlížeč ukázal starou verzi, vypadalo by to, že se poslední úprava neuložila.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Náhled bez cache" hidden><button type="button" aria-controls="variant-middleware-0" aria-pressed="true">Náhled</button><button type="button" aria-controls="variant-middleware-1" aria-pressed="false">Běžný detail</button></div><div id="variant-middleware-0">',
        [
            'file' => 'PreviewHeaders.php',
            'id' => 'variant-middleware-0-code',
            'code' => $examples->load('examples/middleware/PreviewHeaders.php.txt'),
        ],
        '<p class="case-result">Na cestě <code>/nahled/42</code> přidávám <code>Cache-Control: no-store</code> až do hotové odpovědi.</p></div><div id="variant-middleware-1">',
        [
            'file' => 'Routing.php',
            'id' => 'variant-middleware-1-code',
            'code' => $examples->load('examples/middleware/Routing.php.txt'),
        ],
        '<p class="case-result">U <code>/clanky/42</code> se tento middleware nespustí. Ostatní pravidla pro ukládání odpovědi zůstanou v platnosti.</p></div></div>',
    ],
    'topic' => 'documentation.middleware',
    'links' => [
        [
            $urls->path('documentation.middleware'),
            'Middleware v dokumentaci',
        ],
    ],
    'sections' => [
        'kdy-pridam-hlavicku' => [
            'title' => 'Kdy přidám hlavičku',
            'blocks' => [
                '<p>V metodě pro detail nechci zkoumat, z jaké adresy se na ni čtenář dostal. Rozdíl mezi náhledem a běžným článkem vyřeším už u routy. Volání <code>$handler-&gt;handle()</code> vrátí odpověď aplikace. Metoda <code>withHeader()</code> vytvoří její kopii s hlavičkou <code>Cache-Control: no-store</code>. Právě tu musí middleware vrátit.</p>',
                [
                    'file' => 'app/Http/PreviewHeaders.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/middleware/PreviewHeaders.php-2.txt'),
                ],
            ],
        ],
        'pouze-pro-nahled' => [
            'title' => 'Pouze pro náhled',
            'blocks' => [
                '<p>Třída <code>PreviewHeaders</code> je přiřazená jen k routě <code>article.preview</code>. Běžný detail na adrese <code>/clanky/{id}</code> tímto middlewarem neprojde.</p>',
                [
                    'file' => 'Výřez z app/Config/Routing.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/middleware/pouze-pro-nahled.txt'),
                ],
            ],
        ],
        'kontrola-hlavicky' => [
            'title' => 'Kontrola hlavičky',
            'blocks' => [
                '<p>Obě adresy používají <a href="' . e($urls->path('examples.controllers')) . '">controller článků</a>. Přepínač <code>-i</code> vypíše kromě těla odpovědi i hlavičky. U <code>/nahled/42</code> bude navíc <code>Cache-Control: no-store</code>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/middleware/kontrola-hlavicky.txt'),
                ],
                '<p>Pokud má middleware požadavek rovnou odmítnout, může vrátit vlastní odpověď bez volání <code>handle()</code>.</p>',
            ],
        ],
    ],
];
