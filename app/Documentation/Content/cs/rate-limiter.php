<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Rate limiter',
    'intro' => 'Pokusy o zadání hesla a ověřovacího kódu počítám zvlášť. Kdybych pro obojí použil stejný klíč, každé chybně zadané heslo by uživateli ubralo jeden pokus o zadání kódu.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/src/RateLimit/DatabaseRateLimiter.php',
            'Zdrojový kód na GitHubu',
        ],
    ],
    'sections' => [
        'tabulka-a-identita-limitu' => [
            'title' => 'Tabulka a identita limitu',
            'blocks' => [
                '<p>Databázová implementace vyžaduje MySQL nebo MariaDB a neprázdný aplikační klíč. Tabulku <code>framework_rate_limit</code> vytváří aplikace vlastní migrací. Příklad odpovídá sloupcům, se kterými služba pracuje.</p>',
                [
                    'file' => 'Příklad schématu pro MySQL',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/rate-limiter/tabulka-a-identita-limitu.txt'),
                ],
                '<p>Položka <code>scope</code> slouží pro diagnostiku. Dvě operace oddělte už v klíči, ze kterého služba vytváří HMAC. Do názvu oblasti nepatří uživatelské údaje.</p>',
            ],
        ],
        'ktery-pokus-se-prave-pocita' => [
            'title' => 'Který pokus se právě počítá',
            'blocks' => [
                '<p>Metoda <code>status()</code> čte stav. Metoda <code>hit()</code> atomicky započítá pokus a vrátí stav po zápisu. U limitu tří pokusů už po třetím neúspěchu nezbývá další volný pokus.</p>',
                [
                    'file' => 'Kontrola před ověřením a zápis po neúspěchu',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/rate-limiter/ktery-pokus-se-prave-pocita.txt'),
                ],
            ],
        ],
        'chovani-pod-zatezi' => [
            'title' => 'Chování pod zátěží',
            'blocks' => [
                '<p>Samostatné čtení a následný zápis nejsou jedna společná rezervace. U souběžných požadavků může stejný stav přečíst více klientů. V <a href="' . e($urls->path('features.rate-limiter')) . '#window">simulaci pevného okna</a> se počítá každý přijatý požadavek. Ukázka v PHP započítává jen neúspěšná ověření.</p>',
            ],
        ],
        'tri-pozadavky-za-patnact-sekund' => [
            'title' => 'Tři požadavky za patnáct sekund',
            'blocks' => [
                '<p>První požadavek přijde v čase 0, druhý ve čtvrté sekundě a třetí v osmé. Všechny projdou. Při dalším pokusu v desáté sekundě zbývá pět sekund do obnovení limitu. Těch pět sekund patří do hlavičky <code>Retry-After</code>.</p><p>Pokud pak uživatel počká až do dvacáté sekundy, otevře nové okno právě tehdy. Další limit vyprší v čase 35. Bez pokusu se v databázi žádné nové okno nezakládá.</p><p>V <a href="' . e($urls->path('features.rate-limiter')) . '#window">simulaci</a> můžete časy volit ručně. Automatická série vyčerpá povolený počet požadavků, jeden odešle navíc a po obnovení ho zopakuje. V historii zůstane odmítnutí i první úspěšná odpověď z nového okna.</p>',
            ],
        ],
        'co-znamena-vysledek-po-zapisu' => [
            'title' => 'Co znamená výsledek po zápisu',
            'blocks' => [
                '<p>Když zavolám <code>status()</code> před třetím pokusem, <code>remaining()</code> ještě vrátí jednu. Po započítání třetího pokusu už <code>hit()</code> vrátí nulu a <code>allowed()</code> bude <code>false</code>. Popisuje stav pro další pokus. V této ukázce rozhoduje o přijetí aktuálního požadavku kontrola před zápisem.</p>',
            ],
        ],
    ],
];
