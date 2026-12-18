<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Kolik knih vyexportuji, když žádnou nezaškrtnu?',
    'intro' => 'V katalogu je 23 zveřejněných knih. Čtenář nevybral žádnou. Ve filtru to obvykle znamená „zobrazit všechno“. U tlačítka pro export by mě takový výsledek překvapil.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Prázdný výběr" hidden><button type="button" aria-controls="variant-vyber-knih-0" aria-pressed="true">Výpis katalogu</button><button type="button" aria-controls="variant-vyber-knih-1" aria-pressed="false">Export označených</button></div><div id="variant-vyber-knih-0">',
        [
            'file' => 'Catalog.php',
            'id' => 'variant-vyber-knih-0-code',
            'code' => $examples->load('examples/book-selection/Catalog.php.txt'),
        ],
        '<p class="case-result">Výpis obsahuje všech 23 knih. Pro prázdné pole builder podmínku <code>IN</code> vynechá.</p></div><div id="variant-vyber-knih-1">',
        [
            'file' => 'Export.php',
            'id' => 'variant-vyber-knih-1-code',
            'code' => $examples->load('examples/book-selection/Export.php.txt'),
        ],
        '<p class="case-result">Výsledkem je prázdné pole. Pokud není co vyvézt, databáze žádný dotaz nedostane.</p></div></div>',
    ],
    'topic' => 'documentation.query-builder',
    'links' => [
        [
            $urls->path('documentation.query-builder'),
            'Query Builder v dokumentaci',
        ],
    ],
    'sections' => [
        'co-je-spolecne-pro-vypis-i-export' => [
            'title' => 'Co je společné pro výpis i export',
            'blocks' => [
                '<p>Obě místa smějí pracovat jen se zveřejněnými knihami. Jednou sestavím výchozí dotaz. Teprve potom se rozhodnu, jestli budu stránkovat, nebo vracet označené řádky.</p>',
                [
                    'file' => 'Základ dotazu',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/book-selection/co-je-spolecne-pro-vypis-i-export.txt'),
                ],
            ],
        ],
        'vyber-se-muze-mezitim-zmenit' => [
            'title' => 'Výběr se může mezitím změnit',
            'blocks' => [
                '<p>Mezi otevřením výpisu a exportem může redaktor knihu skrýt. Proto se při exportu vracím ke stejnému dotazu. Samotný seznam ID z formuláře by mi pověděl jen to, co čtenář označil.</p>',
                [
                    'file' => 'Výpis a export',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/book-selection/vyber-se-muze-mezitim-zmenit.txt'),
                ],
                '<p>Když už kniha 57 není veřejná, ve výsledku smí zůstat jen 42. Pořadí ani limit první stránky se do exportu nepřenesou. Každá větev pracuje s vlastní kopií dotazu.</p>',
            ],
        ],
        'kdy-mi-staci-model' => [
            'title' => 'Kdy mi stačí model',
            'blocks' => [
                '<p>Pro interní seznam konkrétních knih mohu zavolat i <code>$books-&gt;findMany($ids)</code>. S prázdným polem dostanu rovnou prázdný výsledek. Ve veřejném katalogu ale potřebuji ještě podmínku zveřejnění, proto tu používám builder.</p>',
            ],
        ],
    ],
];
