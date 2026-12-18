<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Podmíněná validace',
    'intro' => 'Fyzická osoba a firma mohou mít společný formulář. Rozdíl mezi povinným a nepoužitým polem se projeví ve chvíli, kdy uživatel přepne typ účtu až po vyplnění údajů.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'kdy-je-hodnota-povinna' => [
            'title' => 'Kdy je hodnota povinná',
            'blocks' => [
                '<p>Při volbě <code>company</code> vyžadujte název firmy. Typ účtu ověřte zvlášť, aby libovolná neznámá hodnota neobešla pravidla formuláře.</p>',
                [
                    'file' => 'Typ účtu',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/conditional-validation/kdy-je-hodnota-povinna.txt'),
                ],
            ],
        ],
        'kdy-pole-vynechat' => [
            'title' => 'Kdy pole vynechat',
            'blocks' => [
                '<p>Samotné <code>requiredIf()</code> řeší povinnost vyplnit hodnotu. Pokud se další pravidla mají uplatnit výhradně u firmy, použijte také <code>skipUnless()</code>. Volba v HTML může pole skrýt, ale dříve vyplněná hodnota se může stále odeslat.</p>',
            ],
        ],
        'telefon-nebo-e-mail' => [
            'title' => 'Telefon nebo e-mail',
            'blocks' => [
                '<p>Stačí mi jeden způsob, jak se čtenáři ozvat. Pravidlo <code>requiredWithout()</code> vyžaduje hodnotu, pokud zůstala všechna uvedená pole prázdná. Naopak <code>requiredWith()</code> se uplatní, když je vyplněné alespoň jedno z nich.</p>',
                [
                    'file' => 'Kontakt',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/conditional-validation/telefon-nebo-e-mail.txt'),
                ],
            ],
        ],
        'co-vyzkouset' => [
            'title' => 'Co vyzkoušet',
            'blocks' => [
                '<p>Odešlete firmu bez názvu, jednotlivce bez názvu a formulář s neznámým typem. U první varianty čekejte chybu pole <code>name</code>, druhá projde a u třetí musí selhat <code>type</code>.</p>',
            ],
        ],
        'skryte-pole-muze-porad-obsahovat-text' => [
            'title' => 'Skryté pole může pořád obsahovat text',
            'blocks' => [
                '<p>Uživatel vyplní název firmy a nakonec přepne účet na osobní. Prohlížeč schová pole, ale v požadavku může zůstat celý původní název. Proto řeším zvlášť, která pravidla se mají provést a co se má uložit.</p>',
                [
                    'file' => 'Od kontroly k uložení',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/conditional-validation/skryte-pole-muze-porad-obsahovat-text.txt'),
                ],
                '<p><code>skipUnless()</code> zastaví další kontroly pole, pokud se podmínka nesplní. <code>skipIf()</code> je zastaví při shodě. Ani jedna z metod nemaže hodnotu z výsledku. Pravidla pro povinné hodnoty se navíc vyhodnocují před ostatními. Samostatné <code>required()</code> bych tímto způsobem nevypnul.</p>',
            ],
        ],
    ],
];
