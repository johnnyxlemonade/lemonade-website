<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Service providers',
    'intro' => 'U balíčku s katalogem potřebuji zaregistrovat formátování citací a připojit adresář šablon. Každá z těchto operací patří do jiné chvíle při startu aplikace.',
    'links' => [
        [
            $urls->path('examples.service-providers'),
            'Ukázka · Výměna ceníku',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'kdy-je-sluzba-dostupna' => [
            'title' => 'Kdy je služba dostupná',
            'blocks' => [
                '<p>V <code>register()</code> popíšete způsob vytvoření služby. Jakmile proběhne registrace všech providerů, jádro uzavře definice a zavolá <code>boot()</code>. Teprve tady si provider vyžádá hotový registr šablon.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-0-1-file-0" aria-pressed="true">PublicationProvider.php</button><button type="button" aria-controls="files-0-1-file-1" aria-pressed="false">Providers.yaml</button><button type="button" aria-controls="files-0-1-file-2" aria-pressed="false">Config.yaml</button></div><div id="files-0-1-file-0">',
                [
                    'file' => 'PublicationProvider.php',
                    'id' => 'files-0-1-code-0',
                    'code' => $examples->load('documentation/packages/PublicationProvider.php.txt'),
                ],
                '</div><div id="files-0-1-file-1">',
                [
                    'file' => 'Providers.yaml',
                    'id' => 'files-0-1-code-1',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
                '</div><div id="files-0-1-file-2">',
                [
                    'file' => 'Config.yaml',
                    'id' => 'files-0-1-code-2',
                    'code' => $examples->load('documentation/packages/Config.yaml.txt'),
                ],
                '</div></div>',
            ],
        ],
        'poradi-provideru' => [
            'title' => 'Pořadí providerů',
            'blocks' => [
                '<p>Pokud druhý provider navazuje na první, implementuje <code>DependentServiceProviderInterface</code>. Závislost uvádím přímo u třídy. Když někdo přehází položky v YAML, vazba zůstane čitelná.</p>',
                [
                    'file' => 'Metoda závislého provideru',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/service-providers/poradi-provideru.txt'),
                ],
            ],
        ],
        'chyba-pri-startu' => [
            'title' => 'Chyba při startu',
            'blocks' => [
                '<p>Chybějící provider i cyklus v závislostech zastaví sestavení před registrací. Do konstruktoru provideru nevkládejte aktuální HTTP požadavek. Práci s ním svěřte službě s <a href="' . e($urls->path('documentation.service-lifetimes')) . '">životností požadavku</a>.</p>',
            ],
        ],
        'jedno-rozsireni-pro-web-i-prikaz' => [
            'title' => 'Jedno rozšíření pro web i příkaz',
            'blocks' => [
                '<p>U katalogu se na formát citace ptá stránka knihy i konzolový export. Kdybych načetl seznam providerů jen ve větvi <code>http</code>, na webu chybu nepoznám. Projeví se až při prvním spuštění exportu.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-3-1-file-0" aria-pressed="true">Config.yaml</button><button type="button" aria-controls="files-3-1-file-1" aria-pressed="false">Providers.yaml</button></div><div id="files-3-1-file-0">',
                [
                    'file' => 'Config.yaml',
                    'id' => 'files-3-1-code-0',
                    'code' => $examples->load('documentation/service-providers/Config.yaml.txt'),
                ],
                '</div><div id="files-3-1-file-1">',
                [
                    'file' => 'Providers.yaml',
                    'id' => 'files-3-1-code-1',
                    'code' => $examples->load('documentation/packages/Providers.yaml.txt'),
                ],
                '</div></div><p>Pokud už v aplikaci seznam providerů máte, přidejte do něj nový řádek. Ukázka používá třídu ze <a href="' . e($urls->path('examples.custom-package')) . '">stažitelného balíčku</a>.</p>',
            ],
        ],
        'co-zavislost-zaridi' => [
            'title' => 'Co závislost zařídí',
            'blocks' => [
                '<p><code>requires()</code> určí pořadí už přihlášených providerů. Chybějící třídu za mě do seznamu nepřidá. U nezávislých providerů zůstane zachované pořadí z konfigurace. Stejným pořadím se pak řídí jejich <code>boot()</code>.</p><p>Pokud potřebuji ovlivnit jinou službu, přidám <a href="' . e($urls->path('documentation.dependency-injection')) . '#dekorator-v-praxi">dekorátor</a> během registrace. Pokud chci připojit adresář k registru šablon, počkám na <code>boot()</code>. V tu chvíli už je seznam definic uzavřený.</p>',
            ],
        ],
    ],
];
