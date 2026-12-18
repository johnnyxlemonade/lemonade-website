<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Proč import funguje ručně, ale v noci spadne?',
    'intro' => 'Na hostingu může web používat jiné PHP než konzole. A ani příkaz spuštěný z mého terminálu ještě neříká, který soubor spouští cron.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="PHP v cronu" hidden><button type="button" aria-controls="variant-instalace-a-cli-0" aria-pressed="true">Z terminálu</button><button type="button" aria-controls="variant-instalace-a-cli-1" aria-pressed="false">Z naplánované úlohy</button></div><div id="variant-instalace-a-cli-0">',
        [
            'file' => 'Terminál',
            'id' => 'variant-instalace-a-cli-0-code',
            'code' => $examples->load('examples/installation-and-cli/example.txt'),
        ],
        '<p class="case-result">Získám cestu a verzi PHP, které našel můj shell. Stejné údaje potřebuji i z naplánované úlohy.</p></div><div id="variant-instalace-a-cli-1">',
        [
            'file' => 'VersionCommand.php',
            'id' => 'variant-instalace-a-cli-1-code',
            'code' => $examples->load('examples/installation-and-cli/VersionCommand.php.txt'),
        ],
        '<p class="case-result">Ve výstupu cronu porovnám i pracovní adresář. Pokud se liší, bývá problém v relativní cestě k souboru.</p></div></div>',
    ],
    'topic' => 'documentation.cli-and-cron',
    'links' => [
        [
            $urls->path('documentation.cli-and-cron'),
            'CLI a cron v dokumentaci',
        ],
    ],
    'sections' => [
        'stejny-prikaz-ve-dvou-prostredich' => [
            'title' => 'Stejný příkaz ve dvou prostředích',
            'blocks' => [
                '<p>Na webu mi stačí znát verzi PHP pro webový server. Při chybě nočního importu potřebuji výstup přímo z cronu. Příklad počítá s tím, že Composer hledá třídy <code>App\\</code> v adresáři <code>app/</code>. Pokud už máte Lemonade nainstalovaný, můžete rovnou přidat soubor <code>VersionCommand.php</code>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/installation/instalace-pres-composer.txt'),
                ],
            ],
        ],
        'trida-prikazu' => [
            'title' => 'Třída příkazu',
            'blocks' => [
                '<p>Konzole a webový server mohou používat různé verze PHP. Konstanta <code>PHP_VERSION</code> v tomto příkazu patří procesu spuštěnému z terminálu.</p>',
                [
                    'file' => 'app/Console/VersionCommand.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/installation-and-cli/VersionCommand.php-2.txt'),
                ],
            ],
        ],
        'registrace-a-spusteni' => [
            'title' => 'Registrace a spuštění',
            'blocks' => [
                '<p>V <code>app/Config/Config.yaml</code> přidejte <code>Commands</code> do části <code>cli</code>. Po registraci v <code>Commands.yaml</code> se <code>app:version</code> objeví ve výpisu <code>list</code>.</p>',
                [
                    'file' => 'app/Config/Commands.yaml',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/installation-and-cli/Commands.yaml.txt'),
                ],
                [
                    'file' => 'Terminál',
                    'id' => 'sample2-2',
                    'code' => $examples->load('examples/installation-and-cli/registrace-a-spusteni.txt'),
                ],
            ],
        ],
    ],
];
