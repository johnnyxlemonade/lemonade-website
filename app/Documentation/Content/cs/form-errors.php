<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Chyby polí a překlady',
    'intro' => 'U prázdného e-mailu nemá smysl uživateli vysvětlovat formát adresy. Hlášení můžete navázat přímo na pravidlo, které selhalo.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'text-u-pravidla' => [
            'title' => 'Text u pravidla',
            'blocks' => [
                '<p>Zpráva předaná metodě má přednost před výchozím překladem. Pro vícejazyčný formulář můžete společný text nechat v katalogu a přepisovat jen výjimky.</p>',
                [
                    'file' => 'Povinná adresa',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/form-errors/text-u-pravidla.txt'),
                ],
            ],
        ],
        'jedno-pole-nebo-cely-formular' => [
            'title' => 'Jedno pole nebo celý formulář',
            'blocks' => [
                '<p>Pro vykreslení chyby u konkrétního vstupu se hodí <code>error()</code>. Hromadný výsledek využijete například při odpovědi API.</p>',
                [
                    'file' => 'Výsledek validace',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/form-errors/jedno-pole-nebo-cely-formular.txt'),
                ],
            ],
        ],
        'navrat-k-formulari' => [
            'title' => 'Návrat k formuláři',
            'blocks' => [
                '<p>Při vykreslení téhož formuláře po chybě zachovejte hodnoty, které lze bezpečně znovu zobrazit. V šabloně je ošetřete stejně jako ostatní text. Heslo do hodnoty formulářového pole nevracejte.</p>',
            ],
        ],
        'podle-ceho-rozlisim-duvod-chyby' => [
            'title' => 'Podle čeho rozliším důvod chyby',
            'blocks' => [
                '<p>Text zprávy může někdo přeložit nebo přeformulovat. Když potřebuji v aplikaci rozlišit chybějící hodnotu od překlepu v adrese, podívám se na jméno pravidla.</p>',
                [
                    'file' => 'Rozlišení chyb bez porovnávání textu',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/form-errors/podle-ceho-rozlisim-duvod-chyby.txt'),
                ],
                '<p><code>failedRules()</code> vrací názvy neúspěšných pravidel po polích. U každého pole se validátor zastaví na první chybě. Po opravě e-mailu se tedy ještě může objevit chyba délky.</p>',
            ],
        ],
        'co-vratim-klientovi' => [
            'title' => 'Co vrátím klientovi',
            'blocks' => [
                '<p><code>toArray()</code> sestaví položky <code>valid</code>, <code>input</code>, <code>errors</code> a <code>failed_rules</code>. Při chybě může <code>input</code> obsahovat původní požadavek včetně hodnot, které do odpovědi nepatří. U přihlašovacího formuláře proto do JSON vybírám jen chyby polí.</p>',
            ],
        ],
    ],
];
