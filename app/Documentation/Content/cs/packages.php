<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Vlastní Composer balíčky',
    'intro' => 'Formát citace používají dva weby. Změnu zápisu roku chci opravit jen jednou a každému projektu ponechat vlastní termín aktualizace.',
    'links' => [
        [
            $urls->path('examples.custom-package'),
            'Ukázka · Jedna citace pro dva weby',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'kde-balicek-konci' => [
            'title' => 'Kde balíček končí',
            'blocks' => [
                '<p>V <a href="' . e($urls->path('examples.custom-package')) . '">katalogu ke stažení</a> je v adresáři <code>packages/publications</code> samostatná knihovna. Obsahuje službu a šablonu. Volba knihy i routa pro detail patří konkrétnímu webu.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">composer.json</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">CitationFormatter.php</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">PublicationProvider.php</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'composer.json',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/packages/composer.json.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'CitationFormatter.php',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/packages/CitationFormatter.php.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'PublicationProvider.php',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/packages/PublicationProvider.php.txt'),
                ],
                '</div></div>',
            ],
        ],
        'zapojeni-do-aplikace' => [
            'title' => 'Zapojení do aplikace',
            'blocks' => [
                '<p>Po instalaci provider uveďte mezi <code>providers</code> v <code>Providers.yaml</code>. V našem příkladu ho potřebuje web, proto je <code>Providers</code> v části <code>http</code>. Pro použití z konzole dejte společné služby do <code>shared</code>. Šablona se bude vyhledávat pod názvem <code>publications::citation</code>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Config.yaml</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Providers.yaml</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Config.yaml',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/packages/Config.yaml.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Providers.yaml',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
                '</div></div>',
            ],
        ],
        'co-pripojuje-provider' => [
            'title' => 'Co připojuje provider',
            'blocks' => [
                '<p>V <code>register()</code> popíšete služby. Pro <a href="' . e($urls->path('documentation.migrations')) . '">migrace</a>, <a href="' . e($urls->path('documentation.localization')) . '">překlady</a> a adresář šablon použijte registry v <code>boot()</code>. Jméno adresáře šablon smí zaregistrovat pouze jeden provider.</p>',
            ],
        ],
        'opravil-jsem-citaci-ale-web-ji-porad-vypisuje-postaru' => [
            'title' => 'Opravil jsem citaci, ale web ji pořád vypisuje postaru',
            'blocks' => [
                '<p>V ukázkovém katalogu je balíček uložený vedle aplikace. Composer ho instaluje z lokálního adresáře a při nastavení <code>symlink: false</code> vytváří ve <code>vendor</code> kopii. Při úpravě zdrojové třídy se proto vyplatí podívat, kterou z těch dvou kopií PHP načetlo.</p>',
                [
                    'file' => 'Z kořene katalogu',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/packages/opravil-jsem-citaci-ale-web-ji-porad-vypisuje-postaru.txt'),
                ],
                '<p>Jestli výpis ukazuje na původní kopii ve <code>vendor</code>, po úpravě zdroje spusťte v ukázkovém projektu <code>composer reinstall demo/publications</code>. Když se načítá správná třída, ale chybí šablona, zkontrolujte ještě registraci jména <code>publications</code> v metodě <code>boot()</code>.</p>',
            ],
        ],
    ],
];
