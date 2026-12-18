<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Adresy z titulků',
    'intro' => 'Titulek knihy může obsahovat diakritiku i interpunkci. Pro adresu z něj potřebuji krátký řetězec, podle kterého čtenář titul pořád pozná.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/support-utilities.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'prevod-textu' => [
            'title' => 'Převod textu',
            'blocks' => [
                '<p>Třída <code>Slugger</code> má ve výchozím nastavení českou mapu znaků a délku 120. Obojí můžete při volání upravit.</p>',
                [
                    'file' => 'Příklady převodu',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/slugs/prevod-textu.txt'),
                ],
            ],
        ],
        'dve-knihy-stejneho-nazvu' => [
            'title' => 'Dvě knihy stejného názvu',
            'blocks' => [
                '<p>Dvě vydání téže knihy mohou vytvořit stejný řetězec. V katalogu je proto rozlišuji ještě identifikátorem. Unikátnost adresy v konkrétním jazyce řeší aplikace, případně <a href="' . e($urls->path('ecosystem.cms-core')) . '">CMS Core</a>.</p>',
            ],
        ],
        'pozdejsi-oprava-titulku' => [
            'title' => 'Pozdější oprava titulku',
            'blocks' => [
                '<p>Pokud už na knihu vedou odkazy, zvažte ponechání původní adresy. Při změně uložte původní cestu pro přesměrování a do <a href="' . e($urls->path('documentation.sitemap')) . '">sitemap</a> zařaďte novou.</p>',
            ],
        ],
        'kdyz-z-titulku-nic-nezustane' => [
            'title' => 'Když z titulku nic nezůstane',
            'blocks' => [
                '<p>Název může obsahovat jen symboly. Převod na ASCII pak klidně vrátí prázdný řetězec. V katalogu mám vždycky k dispozici ID, takže i v takovém případě dokážu sestavit platnou adresu.</p>',
                [
                    'file' => 'Adresa detailu',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/slugs/kdyz-z-titulku-nic-nezustane.txt'),
                ],
                '<p>Pro titul „Město na Labi“ a ID 42 vznikne <code>/knihy/42-mesto-na-labi</code>. Pokud po převodu nic nezbude, dostanu <code>/knihy/42</code>. Nulový nebo záporný limit délky také vrací prázdný řetězec.</p>',
            ],
        ],
        'rucni-zmena-v-administraci' => [
            'title' => 'Ruční změna v administraci',
            'blocks' => [
                '<p>Automatický návrh vytvořím při založení knihy. Při pozdějším uložení už kontroluji upravený text přes <a href="' . e($urls->path('documentation.custom-rules')) . '">vlastní pravidlo</a> a <a href="' . e($urls->path('documentation.validation-rules')) . '#jedinecnost-pri-editaci">jedinečnost v databázi</a>. Jinak bych redaktorovi při každé opravě názvu přepsal i adresu, kterou zvolil ručně.</p>',
            ],
        ],
    ],
];
