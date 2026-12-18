<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Konfigurace a prostředí',
    'intro' => 'Na webu i z konzole chci číst ze stejné databáze. Seznam příkazů ale při vykreslování stránky nepotřebuji. O tom, co se kdy načte, rozhoduje manifest.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/configuration.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'vyber-konfigurace' => [
            'title' => 'Výběr konfigurace',
            'blocks' => [
                '<p>Soubor <code>app/Config/Config.yaml</code> je volitelný. Bez něj se použijí výchozí nastavení frameworku. Pokud ho přidáte, načte se nejprve seznam <code>shared</code> a potom podle způsobu spuštění buď <code>http</code>, nebo <code>cli</code>.</p>',
                [
                    'file' => 'app/Config/Config.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/configuration/Config.yaml.txt'),
                ],
                '<p>V tomto příkladu se <code>App.yaml</code> a <code>Providers.yaml</code> načtou vždy, <code>Commands.yaml</code> jen v konzoli a <code>HtmlMinify.yaml</code> jen na webu. Každý uvedený soubor musí existovat. Routy z <code>Routing.php</code> se načítají zvlášť.</p>',
            ],
        ],
        'promenne-prostredi' => [
            'title' => 'Proměnné prostředí',
            'blocks' => [
                '<p>Na serveru můžete základní adresu webu nastavit v <code>APP_BASE_URL</code>. Pokud proměnná chybí, použije se adresa z položky <code>default</code>.</p>',
                [
                    'file' => 'app/Config/App.yaml',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/configuration/App.yaml.txt'),
                ],
                '<p>Hodnotu <code>APP_SECRET</code> nastavte v prostředí serveru a vynechte ji z verzovaných souborů.</p>',
            ],
        ],
        'pridani-modulu' => [
            'title' => 'Přidání modulu',
            'blocks' => [
                '<p>Vytvoření souboru <code>Database.yaml</code> samo o sobě konfiguraci nezapne. Do stávajícího seznamu <code>shared</code> v <code>Config.yaml</code> doplňte <code>Database</code>. Stejně postupujte u dalších uvedených souborů YAML. Zachovejte přitom ostatní položky manifestu.</p>',
                [
                    'file' => 'app/Config/Config.yaml',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/configuration/Config.yaml-2.txt'),
                ],
            ],
        ],
        'kdyz-se-nastaveni-neprojevi' => [
            'title' => 'Když se nastavení neprojeví',
            'blocks' => [
                '<p>Ověřte, zda soubor patří do větve, ze které aplikaci spouštíte. Routy v <code>Routing.php</code> se načítají samostatně. V produkci má každý způsob spuštění <a href="' . e($urls->path('documentation.environment')) . '">vlastní cache konfigurace</a>.</p>',
            ],
        ],
        'proc-se-novy-soubor-nenacetl' => [
            'title' => 'Proč se nový soubor nenačetl',
            'blocks' => [
                '<p>V manifestu kontroluji nejdřív jméno. U zápisu <code>Database</code> se hledá varianta s příponou <code>.yaml</code> nebo <code>.yml</code>. Jakmile příponu vyplním, musí sedět přesně. U aplikace s Linuxem se počítá i velikost písmen.</p>',
                [
                    'file' => 'Jedna konfigurace pro oba vstupy',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/configuration/proc-se-novy-soubor-nenacetl.txt'),
                ],
                '<p>Bez manifestu aplikace nesbírá všechny soubory v adresáři. Použije výchozí konfiguraci. <code>Routing.php</code> má vlastní pravidla načítání. Pokud je přítomný, mohou ho využít i příkazy, které pracují s routami.</p>',
            ],
        ],
        'kdy-pouziji-php-misto-yaml' => [
            'title' => 'Kdy použiji PHP místo YAML',
            'blocks' => [
                '<p>V konfiguračním souboru PHP musí být výsledkem objekt implementující <code>ConfigDefinitionInterface</code>. Obyčejné pole vrácené přes <code>return</code> nestačí. Při změně jediného údaje podle serveru mi obvykle stačí odkaz na proměnnou prostředí v YAML.</p><p>Pokud má změna účinek jen v konzoli, zkontrolujte <a href="' . e($urls->path('documentation.environment')) . '">prostředí obou procesů</a>.</p>',
            ],
        ],
    ],
];
