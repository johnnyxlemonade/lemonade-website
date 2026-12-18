<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Kdo má poslední slovo při opravě názvu?',
    'intro' => 'V katalogu někdo napsal „Město na Labbi“. Redaktor jedno b smazal. V noci přišel stejný soubor znovu. Který název ráno uvidí čtenář?',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Noční import" hidden><button type="button" aria-controls="variant-import-knih-0" aria-pressed="true">Ponechat opravu</button><button type="button" aria-controls="variant-import-knih-1" aria-pressed="false">Převzít název ze souboru</button></div><div id="variant-import-knih-0">',
        [
            'file' => 'Import.php',
            'id' => 'variant-import-knih-0-code',
            'code' => $examples->load('examples/book-import/Import.php.txt'),
        ],
        '<p class="case-result">Ráno zůstane <code>Město na Labi</code>. Knihu už pod kódem A-42 mám, takže se druhý argument vůbec nepoužije.</p></div><div id="variant-import-knih-1">',
        [
            'file' => 'Import.php',
            'id' => 'variant-import-knih-1-code',
            'code' => $examples->load('examples/book-import/Import.php-2.txt'),
        ],
        '<p class="case-result">Překlep je zpátky. <code>Město na Labbi</code> je přesně to, co dodavatel poslal. Tuhle variantu volím, když opravy dělá přímo on.</p></div></div>',
    ],
    'topic' => 'documentation.models',
    'links' => [
        [
            $urls->path('documentation.models'),
            'Modely a ukládání dat v dokumentaci',
        ],
    ],
    'sections' => [
        'nejdriv-si-ujasnim-co-poznam-z-dat' => [
            'title' => 'Nejdřív si ujasním, co poznám z dat',
            'blocks' => [
                '<p>Pro import používám <a href="' . e($urls->path('documentation.models')) . '">model Book</a>. Dodavatel mi ke každé knize pošle stálý kód <code>source_id</code>. Ten si v databázi hlídám unikátním indexem. Název se může změnit kdykoliv.</p>',
                [
                    'file' => 'První řádek souboru',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/book-import/nejdriv-si-ujasnim-co-poznam-z-dat.txt'),
                ],
            ],
        ],
        'kdyz-obe-strany-smeji-opravit-nazev' => [
            'title' => 'Když obě strany smějí opravit název',
            'blocks' => [
                '<p>U knihy může redaktor opravit překlep a dodavatel později doplnit podtitul. Kdybych musel pokaždé vybrat jen jednu verzi, o část údajů přijdu. Ve druhé variantě proto ukládám oba názvy. Do tabulky přidám sloupce <code>source_title</code> a <code>editor_title</code> a povolím je v modelu. Ruční oprava smí být <code>NULL</code>.</p>',
                [
                    'file' => 'Import s odděleným názvem',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/book-import/kdyz-obe-strany-smeji-opravit-nazev.txt'),
                ],
                '<p>Redaktor nyní mění jen <code>editor_title</code>. Jakmile svou opravu zruší, uložím do něj <code>null</code>. Čtenář hned uvidí poslední název z katalogu, i když se import mezitím spustil několikrát.</p>',
            ],
        ],
        'co-si-u-importu-overim' => [
            'title' => 'Co si u importu ověřím',
            'blocks' => [
                '<p>Spustím stejný soubor dvakrát. Počet knih se nesmí změnit. Potom v redakci opravím název, v souboru změním původní hodnotu a import zopakuji. Teprve po zrušení ruční opravy se má ve výpisu objevit nová hodnota od dodavatele.</p><p>Pokud potřebujete při nočním importu zpracovat více řádků jediným dotazem, podívejte se na <a href="' . e($urls->path('documentation.query-builder')) . '#vice-radku-jednim-dotazem">zápis přes Query Builder</a>.</p>',
            ],
        ],
    ],
];
