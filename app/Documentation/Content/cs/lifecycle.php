<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Životní cyklus aplikace',
    'intro' => 'Při hledání chyby v aplikaci si nejdřív potřebuji ujasnit, jak daleko se požadavek vůbec dostal. Výjimka při registraci služby vzniká ještě před výběrem controlleru.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/http-flow.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'co-je-spolecne' => [
            'title' => 'Co je společné',
            'blocks' => [
                '<p>Vstupní soubor určí kořen projektu. Z něj vznikne aplikační kontext a jádro načte konfiguraci. Pro web zvolí HTTP služby, pro konzoli služby příkazové řádky. Společné providery tak mohou být stejné, i když se import spouští bez prohlížeče.</p>',
            ],
        ],
        'bezny-pozadavek' => [
            'title' => 'Běžný požadavek',
            'blocks' => [
                '<p>Po sestavení služeb se načtou routy. Globální middleware dostane požadavek před výběrem routy, middleware přiřazený k routě už zná výsledek párování. Akce předá odpověď zpět přes middleware. Kontext požadavku se uzavře i při výjimce.</p>',
                [
                    'file' => 'Vstup z testu nebo jiné aplikace',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/lifecycle/bezny-pozadavek.txt'),
                ],
            ],
        ],
        'co-overi-health-check' => [
            'title' => 'Co ověří health check',
            'blocks' => [
                '<p>Po nasazení se nejdřív podívám, co mi vrátí <code>/api/framework/health</code>. Požadavek projde přes middleware a router až ke controlleru. V odpovědi vidím i verzi frameworku, kterou má aplikace nainstalovanou.</p><p>Pak ještě otevřu katalog a vyhledám si knihu, o které vím, že tam je. Jestli se aplikace připojí k databázi a najde správný záznam, mi samotný health check neřekne. <a href="' . e($urls->path('architecture')) . '#kontexty">Porovnat web, konzoli a frontu</a>.</p>',
            ],
        ],
        'kdy-se-odpoved-odesle' => [
            'title' => 'Kdy se odpověď odešle',
            'blocks' => [
                '<p>Vstupní soubor webu obvykle skončí voláním <code>handle()</code>. Při testu stejné stránky ale potřebuji přečíst návratový kód ještě v PHP. Obě varianty používají stejný postup sestavení odpovědi.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">V testu s PSR-7 požadavkem</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Ve vstupním souboru</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'V testu s PSR-7 požadavkem',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/lifecycle/kdy-se-odpoved-odesle.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Ve vstupním souboru',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/lifecycle/kdy-se-odpoved-odesle-2.txt'),
                ],
                '</div></div><p><code>run()</code> předá odpověď volajícímu. <code>handle()</code> ji předá k odeslání a nic nevrací. Obě metody proto pro tentýž požadavek nevolám za sebou. Například odeslání formuláře by se zpracovalo dvakrát.</p>',
            ],
        ],
        'test-jazyka' => [
            'title' => 'Může předchozí požadavek ovlivnit další?',
            'blocks' => [
                '<p>Dva samostatně spuštěné testy můžou projít, i když si služba pamatuje jazyk prvního požadavku. Proto pouštím střídavě české a anglické adresy přes jeden kernel. Ukázku můžete uložit do <code>tests/request-language.php</code> a spustit příkazem <code>php tests/request-language.php</code>.</p>',
                [
                    'file' => 'tests/request-language.php',
                    'id' => 'practice-test-jazyka-1',
                    'code' => $examples->load('documentation/lifecycle/request-language.php.txt'),
                ],
                '<p>Kernel sestavím jednou. První a poslední adresa je schválně stejná. Mezi nimi chci dvakrát češtinu a na konci zase angličtinu. Stačí si v některé sdílené službě nechat jazyk z minulého požadavku a pořadí začne hrát roli.</p>',
                [
                    'file' => 'Výstup v terminálu',
                    'id' => 'practice-test-jazyka-3',
                    'code' => $examples->load('documentation/lifecycle/test-jazyka.txt'),
                ],
                '<p>Jestli máte v šabloně jiný nadpis, upravte v testu obě hodnoty <code>$heading</code>. U <a href="' . e($urls->path('documentation.errors')) . '#jazyk-404">chybové stránky</a> se dívám i na přeložený text. Správná hlavička <code>Content-Language</code> a atribut <code>lang</code> mi ještě nezaručí, že návštěvník dostane zprávu ve svém jazyce.</p>',
            ],
        ],
        'co-zustane-po-chybe' => [
            'title' => 'Co zůstane po chybě',
            'blocks' => [
                '<p>Konfigurace se načte před vytvořením kontextu požadavku. Do něj se pak naváže PSR-7 požadavek. I při nenalezené routě, výjimce v middleware nebo zkrácené odpovědi na kontrolu dostupnosti jádro kontext uzavře. Pokud data přežila do dalšího požadavku, zajímá mě, kdo si je nechal mimo <a href="' . e($urls->path('documentation.service-lifetimes')) . '">tento kontext</a>.</p>',
            ],
        ],
    ],
];
