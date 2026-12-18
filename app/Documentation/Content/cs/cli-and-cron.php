<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CLI a cron',
    'intro' => 'Jestli má import běžet každou noc, chci mít možnost pustit tentýž příkaz ručně a podle návratového kódu poznat, jak skončil.',
    'links' => [
        [
            $urls->path('examples.installation-and-cli'),
            'Ukázka · PHP v cronu',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/cli-commands.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'definice-prikazu' => [
            'title' => 'Definice příkazu',
            'blocks' => [
                '<p>Příkaz <code>app:hello</code> vypíše pozdrav a vrátí kód <code>0</code>, který znamená úspěch. Při výpisu <code>list</code> nebo <code>help</code> stačí konzoli údaje z konfigurace, takže nemusí vytvářet instanci příkazu.</p>',
                [
                    'file' => 'app/Console/HelloCommand.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/cli-and-cron/HelloCommand.php.txt'),
                ],
            ],
        ],
        'registrace-a-spusteni' => [
            'title' => 'Registrace a spuštění',
            'blocks' => [
                '<p>Do části <code>cli</code> v <code>Config.yaml</code> patří položka <code>Commands</code>. V souboru <code>Commands.yaml</code> pak název <code>app:hello</code> odkazuje na třídu příkazu.</p>',
                [
                    'file' => 'app/Config/Commands.yaml',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/cli-and-cron/Commands.yaml.txt'),
                ],
                [
                    'file' => 'Terminál',
                    'id' => 'sample1-2',
                    'code' => $examples->load('documentation/cli-and-cron/registrace-a-spusteni.txt'),
                ],
                '<p>Tento záznam v crontabu spustí příkaz každý den v 8 hodin. Místo <code>/var/www/app</code> uveďte cestu ke svému projektu.</p>',
                [
                    'file' => 'Crontab',
                    'id' => 'sample1-4',
                    'code' => $examples->load('documentation/cli-and-cron/registrace-a-spusteni-2.txt'),
                ],
            ],
        ],
        'co-vidi-planovac' => [
            'title' => 'Co vidí plánovač',
            'blocks' => [
                '<p>Spusťte příkaz ručně pod stejným uživatelem jako cron. V shellu si hned po skončení přečtěte návratový kód. Při neznámém jménu příkazu vrátí jádro <code>1</code>.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/cli-and-cron/co-vidi-planovac.txt'),
                ],
            ],
        ],
        'kdyz-rucni-spusteni-funguje' => [
            'title' => 'Když ruční spuštění funguje',
            'blocks' => [
                '<p>Porovnejte pracovní adresář, cestu k PHP, dostupná rozšíření a nastavení prostředí. Pokud příkaz nenajdete ani ve výpisu, zkontrolujte položku <code>Commands</code> v části <code>cli</code> manifestu. Rozvrh spouštění patří plánovači na serveru.</p>',
            ],
        ],
        'prejmenovani-prikazu-pouzivaneho-cronem' => [
            'title' => 'Přejmenování příkazu používaného cronem',
            'blocks' => [
                '<p>U dlouho provozované aplikace bývá název příkazu i v plánovači, ke kterému se z repozitáře nedostanu. Po přejmenování proto na nějaký čas ponechám i staré jméno.</p>',
                [
                    'file' => 'Položka v seznamu commands',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/cli-and-cron/prejmenovani-prikazu-pouzivaneho-cronem.txt'),
                ],
                '<p>Touto definicí nahraďte původní položku a v <code>name()</code> upravte hlavní název. Jména a aliasy musí být jedinečné. Konzole umí vypsat popis přímo z konfigurace a příslušnou třídu si z kontejneru vyžádá až při spuštění příkazu.</p>',
            ],
        ],
    ],
];
