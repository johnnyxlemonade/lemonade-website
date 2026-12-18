<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Připojení k databázi',
    'intro' => 'Při přechodu z lokálního SQLite na MySQL se mění způsob připojení i některé možnosti SQL. Lemonade proto vede ovladač a dialekt odděleně.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/database.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'volba-ovladace' => [
            'title' => 'Volba ovladače',
            'blocks' => [
                '<p>Do <code>shared</code> v <code>app/Config/Config.yaml</code> přidejte <code>Database</code>. V následujících variantách <code>Database.yaml</code> vyberte jednu konfiguraci. Adresu SQLite upravte na existující soukromý adresář, pro MySQL doplňte údaje svého prostředí.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">SQLite přes PDO</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">MySQL přes PDO</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">MySQLi</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'SQLite přes PDO',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/connections/volba-ovladace.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'MySQL přes PDO',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/connections/volba-ovladace-2.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'MySQLi',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/connections/volba-ovladace-3.txt'),
                ],
                '</div></div>',
            ],
        ],
        'prvni-dotaz' => [
            'title' => 'První dotaz',
            'blocks' => [
                '<p>Do konstruktoru služby si vyžádejte <code>Lemonade\\Framework\\Database\\Database</code>. Stejnou službu využívá i konzole. Pro kontrolu spojení není potřeba předem vytvořit tabulku.</p>',
                [
                    'file' => 'Kontrola spojení',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/connections/prvni-dotaz.txt'),
                ],
            ],
        ],
        'web-funguje-konzole-ne' => [
            'title' => 'Web funguje, konzole ne',
            'blocks' => [
                '<p>Porovnejte rozšíření načtená pro CLI a webový server. U SQLite zkontrolujte i práva k adresáři s databází. Je-li <code>Database</code> zařazena pouze pod <code>http</code>, příkazy migrací nastavení nedostanou.</p>',
            ],
        ],
        'ke-ktere-databazi-jsem-se-pripojil' => [
            'title' => 'Ke které databázi jsem se připojil',
            'blocks' => [
                '<p>Po nasazení se někdy web připojí bez chyby a přesto v něm chybí data. Z konzole i webu nechám stejnou službu ověřit, zda vidí tabulku katalogu. Pro srovnání si poznamenám i verzi serveru.</p>',
                [
                    'file' => 'V interním diagnostickém příkazu',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/connections/ke-ktere-databazi-jsem-se-pripojil.txt'),
                ],
                '<p>Verze serveru sama databázi neurčuje. Srovnávám také název výchozího spojení a nastavení obou vstupů aplikace. U SQLite bývá nejrychlejší porovnat absolutní cestu k souboru.</p>',
            ],
        ],
        'vlastni-dotaz-nebo-model' => [
            'title' => 'Vlastní dotaz nebo model',
            'blocks' => [
                '<p><code>select()</code> vrátí řádky, <code>statement()</code> počet ovlivněných záznamů a <code>cursor()</code> dovolí procházet výsledek postupně. Stejné spojení využije i <a href="' . e($urls->path('documentation.models')) . '">model</a> vytvořený přes kontejner.</p>',
                [
                    'file' => 'Čtení většího katalogu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/connections/vlastni-dotaz-nebo-model.txt'),
                ],
                '<p><code>$export</code> tu reprezentuje vlastní službu aplikace. Pokud za ni dosadím zápis do souboru, mohu začít zapisovat už s první knihou.</p>',
            ],
        ],
    ],
];
