<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Instalace a první aplikace',
    'intro' => 'U nového projektu začínám stránkou, která vypíše jediný nadpis. Jakmile ho vidím, vím, že server našel vstupní soubor, Composer načetl třídy a router předal požadavek controlleru.',
    'links' => [
        [
            $urls->path('getting-started'),
            'Projekt ke stažení',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/http-flow.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'instalace-pres-composer' => [
            'title' => 'Instalace přes Composer',
            'blocks' => [
                '<p>Lemonade podporuje PHP 8.3 až 8.6. Potřebujete Composer 2.2 nebo novější a rozšíření PHP <code>fileinfo</code>, <code>mbstring</code> a <code>xmlwriter</code>. Příkaz spusťte v kořeni projektu.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/installation/instalace-pres-composer.txt'),
                ],
            ],
        ],
        'vstupni-soubor' => [
            'title' => 'Vstupní soubor',
            'blocks' => [
                '<p>Všechny požadavky na aplikaci procházejí souborem <code>public/index.php</code>. Proměnná <code>$root</code> ukazuje o úroveň výš, kde jsou adresáře <code>vendor/</code> a <code>app/</code>.</p>',
                [
                    'file' => 'public/index.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/installation/index.php.txt'),
                ],
            ],
        ],
        'prvni-odpoved' => [
            'title' => 'První odpověď',
            'blocks' => [
                '<p>V <code>composer.json</code> doplňte mapování PSR-4 pro <code>App</code> do <code>app/</code> a spusťte <code>composer dump-autoload</code>. Zde jsou soubory použité ve <a href="' . e($urls->path('getting-started')) . '">stažitelném projektu</a>.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-2-1-file-0" aria-pressed="true">composer.json</button><button type="button" aria-controls="files-2-1-file-1" aria-pressed="false">app/Config/Routing.php</button><button type="button" aria-controls="files-2-1-file-2" aria-pressed="false">app/Controllers/HomeController.php</button></div><div id="files-2-1-file-0">',
                [
                    'file' => 'composer.json',
                    'id' => 'files-2-1-code-0',
                    'code' => $examples->load('documentation/installation/composer.json.txt'),
                ],
                '</div><div id="files-2-1-file-1">',
                [
                    'file' => 'app/Config/Routing.php',
                    'id' => 'files-2-1-code-1',
                    'code' => $examples->load('documentation/installation/Routing.php.txt'),
                ],
                '</div><div id="files-2-1-file-2">',
                [
                    'file' => 'app/Controllers/HomeController.php',
                    'id' => 'files-2-1-code-2',
                    'code' => $examples->load('documentation/installation/HomeController.php.txt'),
                ],
                '</div></div>',
            ],
        ],
        'lokalni-server' => [
            'title' => 'Lokální server',
            'blocks' => [
                '<p>Server spusťte z kořene projektu. Přepínač <code>-t public</code> určuje, který adresář má být přístupný z webu.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/installation/lokalni-server.txt'),
                ],
                '<p>Pokud na <code>http://127.0.0.1:8000/</code> dostanete odpověď <code>404</code>, zkontrolujte, jestli máte pro <code>GET /</code> <a href="' . e($urls->path('documentation.routing')) . '">definovanou routu</a>. V <a href="' . e($urls->path('getting-started')) . '">ukázkovém projektu</a> už je úvodní stránka připravená.</p>',
            ],
        ],
        'kde-hledat-chybu' => [
            'title' => 'Kde hledat chybu',
            'blocks' => [
                '<p>Když chybí <code>vendor/autoload.php</code>, ověřte instalaci závislostí ve stejném adresáři, na který ukazuje <code>$root</code>. Jestliže aplikace odpovídá, ale vrací <code>404</code>, zkontrolujte vedle cesty také HTTP metodu. U přiložené routy má <code>GET /</code> vrátit nadpis „První stránka v Lemonade“.</p>',
            ],
        ],
        'projde-pozadavek-az-do-aplikace' => [
            'title' => 'Projde požadavek až do aplikace?',
            'blocks' => [
                '<p>Než začnu měnit konfiguraci routeru, porovnám dvě adresy. První je úvodní stránka staženého projektu. Druhou jsem v něm záměrně nikde nezaregistroval.</p>',
                [
                    'file' => 'Z druhého terminálu',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/installation/projde-pozadavek-az-do-aplikace.txt'),
                ],
                '<p>Na první adrese očekávám <code>200</code> a nadpis stránky, na druhé <code>404</code>. Jestliže místo úvodní stránky dostanu výpis adresáře, zkontroluji, kam jsem nasměroval webový server. Při chybě načítání třídy ověřím i velikost písmen v názvu souboru.</p>',
            ],
        ],
        'jake-php-spousti-composer' => [
            'title' => 'Jaké PHP spouští Composer',
            'blocks' => [
                '<p>Na počítači s více verzemi PHP kontroluji požadavky v adresáři, do kterého jsem balíčky skutečně nainstaloval.</p>',
                [
                    'file' => 'Kořen projektu',
                    'id' => 'sample6-1',
                    'code' => $examples->load('documentation/installation/jake-php-spousti-composer.txt'),
                ],
                '<p>Výsledek platí pro konzoli. U webu může být jiná verze PHP i jiná sada rozšíření. <a href="' . e($urls->path('examples.installation-and-cli')) . '">Jak porovnávám konzoli a cron</a>.</p>',
            ],
        ],
    ],
];
