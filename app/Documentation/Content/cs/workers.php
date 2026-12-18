<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Workery a neúspěšné úlohy',
    'intro' => 'Ve frontě pořád vidím úlohu, která měla odeslat fakturu. Dostal ji zákazník? Pokud se worker zastavil těsně po odeslání, může mít zákazník fakturu v poště a já ve frontě pořád nepotvrzenou úlohu.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/Queue/Cli/QueueWorkCommand.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'spusteni-workeru' => [
            'title' => 'Spuštění workeru',
            'blocks' => [
                '<p>Příkaz přijímá název fronty, transport, nejvyšší počet zpracovaných úloh a délku čekání při prázdné frontě v milisekundách. Předpokládá připravený <a href="' . e($urls->path('documentation.queues')) . '">databázový transport</a>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/workers/spusteni-workeru.txt'),
                ],
                '<p>Číslo 20 omezuje počet zpracovaných úloh. Pokud jich přijde pouze pět, proces dál čeká. Na hostingu s časovým limitem proto tento argument sám o sobě nezaručí včasné ukončení.</p>',
            ],
        ],
        'prerusena-prace' => [
            'title' => 'Přerušená práce',
            'blocks' => [
                '<p>Databáze uloží dočasnou rezervaci. Po jejím vypršení může úlohu převzít další worker. Výchozí rezervace trvá 300 sekund. Dlouhá obsluha ji může během práce obnovit přes <code>QueueLeaseInterface::renew()</code> ještě před vypršením.</p>',
            ],
        ],
        'kdyz-obsluha-vyhodi-vyjimku' => [
            'title' => 'Když obsluha vyhodí výjimku',
            'blocks' => [
                '<p>Výjimka z handleru vede k neúspěšnému ukončení úlohy. Nastavení <code>max_attempts</code> omezuje počet rezervací při přerušeném zpracování. Nenastavuje automatické opakování každé chyby.</p>',
            ],
        ],
        'pred-opetovnym-odeslanim' => [
            'title' => 'Před opětovným odesláním',
            'blocks' => [
                '<p>Proces se může přerušit mezi odesláním faktury a potvrzením úlohy. U externí služby proto ověřte výsledek předchozího pokusu a pro jednu operaci používejte stejný identifikátor. <a href="' . e($urls->path('features.error-handling')) . '#boundary">Porovnat chování výjimek</a>.</p>',
            ],
        ],
        'dlouhy-import-po-davkach' => [
            'title' => 'Dlouhý import po dávkách',
            'blocks' => [
                '<p>U importu po stovkách knih mám mezi dávkami přirozené místo, kde můžu rezervaci prodloužit. Do konstruktoru handleru zaregistrovaného názvem třídy si pro databázovou frontu předám <code>QueueLeaseInterface</code>.</p>',
                [
                    'file' => 'Uvnitř handleru importu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/workers/dlouhy-import-po-davkach.txt'),
                ],
                '<p>Obnova vrací nový čas vypršení podle hodin databáze. Když už rezervaci převzal jiný proces, <code>renew()</code> vyhodí <code>QueueLeaseLostException</code>. Další dávku v takové chvíli nezačínám. Pokud jediné volání <code>saveBatch()</code> může běžet déle než celá rezervace, zmenšete dávku nebo prodlužte <code>lease_seconds</code>. Framework během blokujícího volání rezervaci sám neobnovuje.</p>',
            ],
        ],
    ],
];
