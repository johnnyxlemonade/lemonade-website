<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Cache',
    'intro' => 'Do klíče pro výpis knih patří všechno, co rozhoduje o výsledku. Když se mezi dvěma načteními změní jazyk, nechci čtenáři vrátit první uloženou verzi.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/infrastructure.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'souborove-uloziste' => [
            'title' => 'Souborové úložiště',
            'blocks' => [
                '<p>Výchozí úložiště používá soubory. Pro úpravu jeho nastavení přidejte <code>Cache</code> do manifestu. K obsluze položek můžete použít službu <code>CacheManager</code> nebo PSR-6 pool.</p>',
                [
                    'file' => 'Cache.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/cache/Cache.yaml.txt'),
                ],
            ],
        ],
        'prvni-a-druhe-nacteni' => [
            'title' => 'První a druhé načtení',
            'blocks' => [
                '<p>Příklad předpokládá stejný veřejný výpis pro všechny návštěvníky daného jazyka. Při prvním načtení se volá repozitář, při druhém může metoda vrátit již uloženou hodnotu. Další filtry zahrňte do klíče.</p>',
                [
                    'file' => 'Výpis na pět minut',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/cache/prvni-a-druhe-nacteni.txt'),
                ],
            ],
        ],
        'po-zmene-dat' => [
            'title' => 'Po změně dat',
            'blocks' => [
                '<p>Jednu položku odstraníte přes <code>forget($key)</code>. Pokud změna pořadí ovlivní více stránek, samotné smazání první stránky nestačí. Klíče můžete doplnit o verzi výpisu. Staré položky s konečnou platností postupně vyprší.</p>',
            ],
        ],
        'ma-cenu-ukladat-prazdny-vysledek' => [
            'title' => 'Má cenu ukládat prázdný výsledek?',
            'blocks' => [
                '<p>Kniha bez recenze bývá ve výpisu měsíce. Kdybych při každém <code>null</code> znovu sahal do databáze, ušetřím si práci právě jen u knih, které recenzi mají.</p>',
                [
                    'file' => 'Poslední recenze knihy',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/cache/ma-cenu-ukladat-prazdny-vysledek.txt'),
                ],
                '<p><code>remember()</code> se dívá na <code>isHit()</code> položky PSR-6. I uložené <code>null</code> je tedy platný výsledek. Při zveřejnění první recenze nezapomeňte stejný klíč odstranit přes <code>forget()</code>, ideálně <a href="' . e($urls->path('documentation.transactions')) . '">až po potvrzení zápisu</a>.</p>',
            ],
        ],
        'kdyz-potrebuji-pracovat-primo-s-polozkou' => [
            'title' => 'Když potřebuji pracovat přímo s položkou',
            'blocks' => [
                '<p>Přes <code>$cache-&gt;pool()</code> získáte stejný <code>CacheItemPoolInterface</code>, který používá <code>CacheManager</code>. Do knihovny, která už PSR-6 podporuje, můžete rovnou předat toto rozhraní.</p>',
            ],
        ],
    ],
];
