<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Logování a Profiler',
    'intro' => 'Když se výpis knih zpomalí, zajímá mě nejdřív počet SQL dotazů a jejich souhrnná doba. Teprve podle výsledku se rozhoduji, který dotaz budu rozebírat.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/observability.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'mereni-jednoho-pozadavku' => [
            'title' => 'Měření jednoho požadavku',
            'blocks' => [
                '<p>Do části <code>http</code> v manifestu doplňte <code>HttpDiagnostics</code>. Diagnostika je ve výchozím stavu vypnutá a zapíná se nezávisle na debug režimu. Při ladění ji používám na vývojovém webu.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">HttpDiagnostics.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Terminál</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'HttpDiagnostics.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/diagnostics/HttpDiagnostics.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Terminál',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/diagnostics/mereni-jednoho-pozadavku.txt'),
                ],
                '</div></div>',
            ],
        ],
        'co-porovnat' => [
            'title' => 'Co porovnat',
            'blocks' => [
                '<p>Načtěte stejnou stránku s deseti a dvaceti knihami. Jestli počet dotazů roste zhruba o jeden na knihu, podívejte se, zda v cyklu nenačítáte každého vydavatele zvlášť.</p><dl class="field-types"><dt><code>X-Lemonade-Time-Ms</code></dt><dd>Doba zpracování požadavku.</dd><dt><code>X-Lemonade-SQL-Count</code></dt><dd>Počet SQL dotazů.</dd><dt><code>X-Lemonade-SQL-Time-Ms</code></dt><dd>Součet naměřeného času SQL.</dd><dt><code>X-Lemonade-PHP-Peak-Bytes</code></dt><dd>Špičková spotřeba paměti PHP.</dd></dl>',
            ],
        ],
        'jednotlive-dotazy-a-logy' => [
            'title' => 'Jednotlivé dotazy a logy',
            'blocks' => [
                '<p>Historii požadavků, přehled SQL a vykreslení šablon zpřístupní vývojový balíček <a href="' . e($urls->path('ecosystem.profiler')) . '">Profiler</a>. Pro záznamy aplikace využijte <code>Psr\\Log\\LoggerInterface</code>. Výchozí denní soubory v <code>storage/writable/logs/</code> mají podle účelu předponu <code>app-</code>, <code>error-</code> nebo <code>request-</code>.</p>',
                [
                    'file' => 'V aplikační službě',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/diagnostics/jednotlive-dotazy-a-logy.txt'),
                ],
            ],
        ],
        'stejny-pocet-dotazu-delsi-odezva' => [
            'title' => 'Stejný počet dotazů, delší odezva',
            'blocks' => [
                '<p>Představte si dva požadavky na detail knihy. Oba provedly čtyři dotazy a SQL v obou případech zabralo 8 ms. První odpověď byla hotová za 45 ms, druhá za 900 ms. Samotné SQL mi ten rozdíl nevysvětluje.</p><p>Pokud na detailu načítám dostupnost knihy u distributora, změřím zvlášť dobu tohoto volání. Čas čekání se totiž do celkové doby požadavku započítá také. V ukázce zapisujeme měření i při výjimce.</p>',
                [
                    'file' => 'Měření volání distributora',
                    'id' => 'sample3-2',
                    'code' => $examples->load('documentation/diagnostics/stejny-pocet-dotazu-delsi-odezva.txt'),
                ],
            ],
        ],
    ],
];
