<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Middleware',
    'intro' => 'Náhled a zveřejněný článek může vykreslit stejná akce. Jen u náhledu je potřeba zakázat uložení odpovědi do cache.',
    'links' => [
        [
            $urls->path('examples.middleware'),
            'Ukázka · Náhled bez cache',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/http-flow.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'zpracovani-pozadavku' => [
            'title' => 'Zpracování požadavku',
            'blocks' => [
                '<p>Metoda <code>process()</code> předá požadavek dalšímu handleru. Až od něj dostane odpověď, doplní do ní hlavičku <code>Cache-Control: no-store</code>.</p>',
                [
                    'file' => 'CachePolicy.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/middleware/CachePolicy.php.txt'),
                ],
            ],
        ],
        'rozsah-platnosti' => [
            'title' => 'Rozsah platnosti',
            'blocks' => [
                '<p>Globální middleware se spouští ještě před výběrem routy. Pokud se má zákaz ukládání týkat jen uživatelského účtu, patří <code>CachePolicy</code> přímo k routě <code>account</code>.</p>',
                [
                    'file' => 'Výřez z Routing.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/middleware/rozsah-platnosti.txt'),
                ],
                '<p>Middleware může vrátit i vlastní odpověď. Když nezavolá <code>$handler-&gt;handle()</code>, požadavek se už do controlleru nedostane.</p>',
            ],
        ],
        'proc-prirazuji-navratovou-hodnotu' => [
            'title' => 'Proč přiřazuji návratovou hodnotu',
            'blocks' => [
                '<p>Metoda <code>withHeader()</code> vrátí novou odpověď. Kdybyste pouze zavolali metodu a pak vrátili původní objekt, hlavička by v něm chyběla. V prohlížeči zkontrolujte u příslušného požadavku výslednou hodnotu <code>Cache-Control</code>.</p>',
            ],
        ],
        'kdyz-se-controller-nespusti' => [
            'title' => 'Když se controller nespustí',
            'blocks' => [
                '<p>Projděte místo, kde middleware předává řízení dál. U formuláře může odpověď vytvořit už <a href="' . e($urls->path('documentation.csrf')) . '">kontrola CSRF</a>, ještě než se začne vyhodnocovat obsah jednotlivých polí.</p>',
            ],
        ],
        'proc-pred-routovanim-nevidim-jmeno-akce' => [
            'title' => 'Proč před routováním nevidím jméno akce',
            'blocks' => [
                '<p>Když měřím dobu zpracování celé stránky, začnu v globálním middleware. Když potřebuji vědět, kterou akci router vybral, připojím middleware až k routě. Před jejím výběrem totiž <code>RouteMatch</code> ještě neexistuje.</p>',
                [
                    'file' => 'V metodě process() na routě',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/middleware/proc-pred-routovanim-nevidim-jmeno-akce.txt'),
                ],
                '<p>Akce může přečíst <code>page.route</code> přes <code>getAttribute()</code>. Původní objekt požadavku, který drží vnější vrstva, se tím nezmění. Pokud potřebuji předat údaj zpět, vložím ho do odpovědi nebo do služby s životností požadavku.</p>',
            ],
        ],
        'kdo-jeste-dostane-odpoved' => [
            'title' => 'Kdo ještě dostane odpověď',
            'blocks' => [
                '<p>Představte si globální měření času, kontrolu přihlášení na routě a controller. Pokud kontrola vrátí přesměrování, controller se nespustí. Měření přesto dostane odpověď, protože kontrolu obalilo. To je důvod, proč ve stejném měření uvidím i čas neúspěšného pokusu.</p>',
            ],
        ],
    ],
];
