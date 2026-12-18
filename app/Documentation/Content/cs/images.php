<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Obrázky a náhledy',
    'intro' => 'Z obálky publikace bývá na webu vidět jen malý náhled. Při změně layoutu ale může být zapotřebí obrázek dvakrát větší. Proto zachovávám originál odděleně od vygenerovaných variant.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/uploads.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'profil-obalky' => [
            'title' => 'Profil obálky',
            'blocks' => [
                '<p>V <code>Upload.yaml</code> přidejte pod <code>config</code> větev <code>images</code> vedle <code>files</code>. Pro nové zakódování potřebujete rozšíření GD.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">Upload.yaml</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Zpracování obrázku</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'Upload.yaml',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/images/Upload.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Zpracování obrázku',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/images/profil-obalky.txt'),
                ],
                '</div></div>',
            ],
        ],
        'rozmery-vysledku' => [
            'title' => 'Rozměry výsledku',
            'blocks' => [
                '<p>Ověřuje se čitelnost obrazu, jeho formát a rozměry. I při vypnutém <code>reencode</code> se vstupní obrázek před uložením dekóduje. Hodnoty <code>width()</code> a <code>height()</code> patří výslednému souboru.</p>',
            ],
        ],
        'kdy-vznika-nahled' => [
            'title' => 'Kdy vzniká náhled',
            'blocks' => [
                '<p>Samotný profil přijme obrázek. Vazbu na konkrétní záznam a požadované varianty doplňuje aplikace. U <a href="' . e($urls->path('ecosystem.admin-image')) . '">Admin Image</a> můžete stejný zdroj využít pro seznam i detail. Odvozené soubory pod <code>storage/cache/images</code> lze z původního zdroje znovu vytvořit.</p>',
            ],
        ],
        'jake-rozmery-napsat-k-poli' => [
            'title' => 'Jaké rozměry napsat k poli',
            'blocks' => [
                '<p>Když se v profilu změní velikost obálky, snadno zapomenu upravit nápovědu pod formulářem. Raději si z profilu vyžádám stejné hodnoty, se kterými bude pracovat uploader.</p>',
                [
                    'file' => 'Podklady pro šablonu',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/images/jake-rozmery-napsat-k-poli.txt'),
                ],
                '<p>V ukázce je omezená velikost souboru. Hranice pro šířku a výšku v šabloně vypisuji jen tehdy, když jsou v profilu nastavené.</p>',
            ],
        ],
        'po-vymene-je-porad-videt-stara-obalka' => [
            'title' => 'Po výměně je pořád vidět stará obálka',
            'blocks' => [
                '<p>U náhledu záleží i na tom, z jaké verze originálu vznikl. Pokud skládáte klíč pro cache sami, zahrňte do něj vedle identifikátoru obrázku také verzi zdroje a parametry náhledu. Po výměně obálky se pak změní adresa malého i velkého náhledu a ostatním knihám cache zůstane.</p>',
            ],
        ],
    ],
];
