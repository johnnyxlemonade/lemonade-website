<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Stahování a streamování',
    'intro' => 'Hotové PDF už na disku mám. Seznam několika tisíc titulů naproti tomu vzniká až ve chvíli, kdy o něj někdo požádá.',
    'links' => [
        [
            $urls->path('examples.controllers'),
            'Ukázka · Chybějící článek',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Http/Response/Responses.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'soubor-na-disku' => [
            'title' => 'Soubor na disku',
            'blocks' => [
                '<p>Nejdřív podle identifikátoru přílohy ověřte přístup ke konkrétnímu dokumentu. Až potom použijte uloženou cestu. Prohlížeč dostane název určený ke stažení, který se může lišit od interního názvu.</p>',
                [
                    'file' => 'Stažení po ověření oprávnění',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/responses/soubor-na-disku.txt'),
                ],
            ],
        ],
        'prubezny-export' => [
            'title' => 'Průběžný export',
            'blocks' => [
                '<p>Metoda <code>stream()</code> přijímá funkci, která postupně vrací řetězce. Tady čteme názvy knih po jednom z databázového kurzoru.</p>',
                [
                    'file' => 'Textový seznam titulů',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/responses/prubezny-export.txt'),
                ],
            ],
        ],
        'proc-se-chyba-muze-projevit-pozde' => [
            'title' => 'Proč se chyba může projevit pozdě',
            'blocks' => [
                '<p>Generátor se rozběhne při čtení těla odpovědi. Přístupová práva proto vyhodnoťte před vrácením odpovědi. Proud lze přečíst jen jednou a při předčasném ukončení může mít klient pouze část exportu.</p>',
            ],
        ],
        'co-klient-dostane-po-ulozeni' => [
            'title' => 'Co klient dostane po uložení',
            'blocks' => [
                '<p>Po založení knihy může stejná služba vrátit její ID jak formuláři, tak API. Až v controlleru rozhoduji, jestli má prohlížeč otevřít detail, nebo klient přečíst data přímo z odpovědi.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Formulář</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">API</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Formulář',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/responses/co-klient-dostane-po-ulozeni.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'API',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/responses/co-klient-dostane-po-ulozeni-2.txt'),
                ],
                '</div></div><p><code>redirect()</code> má výchozí stav <code>302</code>. Hodnotou <code>303</code> po POST dávám najevo, že další požadavek na detail má být GET. U JSON odpovědi očekávám <code>201</code> a adresu nového zdroje v <code>Location</code>.</p><p><code>text()</code> a <code>html()</code> dostávají hotový řetězec. Pokud text pochází z formuláře a má být součástí HTML, vykreslím ho raději v <a href="' . e($urls->path('documentation.views-and-layouts')) . '">šabloně</a> s ošetřením výstupu.</p>',
            ],
        ],
        'hlavicky-u-prubezneho-exportu' => [
            'title' => 'Hlavičky u průběžného exportu',
            'blocks' => [
                '<p>Generátoru nemusím kvůli názvu souboru měnit ani řádek. Předám ho metodě <code>stream()</code> spolu s typem obsahu a hlavičkou pro stažení.</p>',
                [
                    'file' => 'Stažení textového výpisu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/responses/hlavicky-u-prubezneho-exportu.txt'),
                ],
                '<p><code>$export</code> je funkce, která postupně vrací řetězce. Tělo je určené k jednomu průchodu. Middleware, který by ho celé přečetl kvůli logování, by ho tím mohl spotřebovat ještě před odesláním.</p>',
            ],
        ],
    ],
];
