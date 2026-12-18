<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'HTTP požadavek',
    'intro' => 'U adresy /clanky/42?nahled=1 dostanu číslo článku z routy a přepínač náhledu z query stringu. Obě hodnoty mají odlišný původ.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/routing.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'vstup-do-akce' => [
            'title' => 'Vstup do akce',
            'blocks' => [
                '<p>Akce může převzít PSR-7 požadavek jako parametr. Přepínač z adresy přichází jako řetězec. Za zapnutý tady považuji pouze hodnotu <code>1</code>.</p>',
                [
                    'file' => 'V controlleru',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/request/vstup-do-akce.txt'),
                ],
            ],
        ],
        'vysledek-routovani' => [
            'title' => 'Výsledek routování',
            'blocks' => [
                '<p>Middleware na routě má přístup k vybrané akci a jejím parametrům. Před routováním tento atribut ještě chybí.</p>',
                [
                    'file' => 'Middleware přiřazený k routě',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/request/vysledek-routovani.txt'),
                ],
            ],
        ],
        'data-formulare' => [
            'title' => 'Data formuláře',
            'blocks' => [
                '<p>Pro hodnoty formuláře použijte <code>getParsedBody()</code>. Výsledkem může být také <code>null</code> nebo objekt. Pokud <a href="' . e($urls->path('documentation.forms')) . '">validátor</a> očekává pole, ověřte typ před předáním dat. Náhled neveřejného článku musí aplikace povolit podle oprávnění uživatele.</p>',
            ],
        ],
        'dve-hodnoty-pod-stejnym-jmenem' => [
            'title' => 'Dvě hodnoty pod stejným jménem',
            'blocks' => [
                '<p>Na stránce <code>/knihy?sort=title</code> odešlu formulář, ve kterém má <code>sort</code> hodnotu <code>year</code>. Než začnu hledat chybu v řazení, podívám se, odkud jsem hodnotu vlastně přečetl.</p>',
                [
                    'file' => 'Služba Lemonade\\Framework\\Core\\Http\\RequestData',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/request/dve-hodnoty-pod-stejnym-jmenem.txt'),
                ],
                '<p><code>input()</code> začne v poli z <code>getParsedBody()</code>, potom zkusí parametry adresy a nakonec tělo JSON. První nalezený klíč rozhoduje, i když má hodnotu <code>null</code>. Když má řazení určovat výhradně odkaz, použiji <code>query()</code>.</p>',
            ],
        ],
        'cislo-stranky-a-prepinace' => [
            'title' => 'Číslo stránky a přepínače',
            'blocks' => [
                '<p>U chybějící stránky mi dává smysl výchozí jednička. Chybně zadané číslo objednávky bych naopak nikdy potichu nenahradil jiným.</p>',
                [
                    'file' => 'Výpis katalogu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/request/cislo-stranky-a-prepinace.txt'),
                ],
                '<p>Přepínač rozezná i <code>yes</code>, <code>no</code>, <code>on</code> a <code>off</code>. Převod na typ je praktický pro volby výpisu. Pokud má klient dostat konkrétní důvod odmítnutí, předám původní data <a href="' . e($urls->path('documentation.validation-rules')) . '">validátoru</a>.</p>',
            ],
        ],
        'co-prislo-a-co-mam-poslat-zpatky' => [
            'title' => 'Co přišlo a co mám poslat zpátky',
            'blocks' => [
                '<p><code>isJsonRequest()</code> se dívá na <code>Content-Type</code>. <code>acceptsJson()</code> zjišťuje, zda klient přijímá JSON. <code>expectsJson()</code> zohledňuje i AJAX. U formuláře odeslaného skriptem proto může aplikace očekávat odpověď v JSON, ačkoliv data přišla jako běžný formulář.</p><p>Pro načtení konkrétního vstupu slouží <code>jsonInput()</code>, <code>header()</code>, <code>cookie()</code> nebo <code>file()</code>. Celou kolekci dostanu přes <code>jsonPayload()</code>, <code>headers()</code>, <code>cookies()</code> a <code>files()</code>.</p>',
            ],
        ],
    ],
];
