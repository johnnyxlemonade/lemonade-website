<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Struktura projektu',
    'intro' => 'Při přesunu webu na jiný server se nejčastěji mění absolutní cesty. Aplikaci proto předávám její kořen hned ve vstupním souboru.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/application-context.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'zdrojove-soubory' => [
            'title' => 'Zdrojové soubory',
            'blocks' => [
                '<p>Při přidání stránky obvykle upravíte tři místa v <code>app/</code>. V <code>Config/Routing.php</code> jí přiřadíte adresu, v <code>Controllers/</code> připravíte data a ve <code>Views/</code> napíšete šablonu.</p>',
                [
                    'file' => 'Adresáře projektu',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/project-structure/zdrojove-soubory.txt'),
                ],
            ],
        ],
        'verejna-a-zapisovatelna-data' => [
            'title' => 'Veřejná a zapisovatelná data',
            'blocks' => [
                '<p>Webový server má zpřístupnit jen <code>public/</code>. Do <code>storage/</code> zapisuje aplikace za běhu. Práva k zápisu potřebuje PHP jen v těch podadresářích, které aplikace používá.</p><p>Knihovny ve <code>vendor/</code> spravuje Composer. Z kořene projektu můžete příkazem <code>vendor/bin/lemonade list</code> vypsat dostupné konzolové příkazy.</p>',
            ],
        ],
        'spusteni-z-jineho-adresare' => [
            'title' => 'Spuštění z jiného adresáře',
            'blocks' => [
                '<p>Příkaz z cronu může začínat v domovském adresáři uživatele. U webu i u vlastního CLI vstupu odvozujte cesty od umístění souboru. Pro <code>public/index.php</code> leží kořen o úroveň výš.</p>',
                [
                    'file' => 'public/index.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/project-structure/index.php.txt'),
                ],
            ],
        ],
        'co-zachovat-pri-aktualizaci' => [
            'title' => 'Co zachovat při aktualizaci',
            'blocks' => [
                '<p>Při výměně zdrojového kódu zachovejte nahrané originály pod <code>storage/uploads</code>. Vygenerované náhledy mají vlastní <a href="' . e($urls->path('documentation.images')) . '">úložiště v cache</a>. Při prvním nasazení si ověřte i práva uživatele, pod kterým poběží konzole.</p>',
            ],
        ],
        'stejny-soubor-z-webu-i-z-konzole' => [
            'title' => 'Stejný soubor z webu i z konzole',
            'blocks' => [
                '<p>Když import zapíše výsledek do souboru, který web nenajde, nechám si na obou místech vypsat cílovou cestu. V příkladu je <code>$context</code> instance <code>ApplicationContext</code> ze <a href="' . e($urls->path('documentation.installation')) . '#vstupni-soubor">vstupního souboru</a>.</p>',
                [
                    'file' => 'Cesty odvozené od kořene aplikace',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/project-structure/stejny-soubor-z-webu-i-z-konzole.txt'),
                ],
                '<p>Každá z těchto metod sestaví cestu. Samotný soubor tím ještě nevznikne. Podobně <code>resolveSessionPath()</code> už počítá s adresářem <code>storage/writable</code>. Pokud zadám <code>writable/sessions</code>, přidám si do cesty totéž jméno dvakrát.</p>',
            ],
        ],
        'kdyz-hosting-pouziva-www' => [
            'title' => 'Když hosting používá www',
            'blocks' => [
                '<p>Na hostingu s veřejným adresářem <code>www</code> nastavím <code>APP_PUBLIC_PATH=www</code>. Relativní hodnota se vyhodnotí vůči kořeni aplikace. Hodnota <code>APP_BASE_PATH</code> mění samotný kořen, tedy i to, kde aplikace hledá konfiguraci a úložiště. <a href="' . e($urls->path('documentation.shared-hosting')) . '">Nasazení na sdíleném hostingu</a>.</p>',
            ],
        ],
    ],
];
