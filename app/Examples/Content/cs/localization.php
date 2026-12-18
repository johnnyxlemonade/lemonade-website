<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Kam vede odkaz, když chybí jeho překlad?',
    'intro' => 'Na anglické stránce vidím v menu české „Články“. Než začnu hledat chybu v routách, podívám se, co se skutečně vygenerovalo do href.',
    'comparison' => [
        '<div class="case-switch"><div class="runtime-switch" data-variants role="group" aria-label="Chybějící překlad" hidden><button type="button" aria-controls="variant-lokalizace-0" aria-pressed="true">Text odkazu</button><button type="button" aria-controls="variant-lokalizace-1" aria-pressed="false">Cíl odkazu</button></div><div id="variant-lokalizace-0">',
        [
            'file' => 'navigation.php',
            'id' => 'variant-lokalizace-0-code',
            'code' => $examples->load('examples/localization/navigation.php.txt'),
        ],
        '<p class="case-result">Když v anglickém slovníku klíč chybí, v ukázkové konfiguraci se použije čeština.</p></div><div id="variant-lokalizace-1">',
        [
            'file' => 'navigation.php',
            'id' => 'variant-lokalizace-1-code',
            'code' => $examples->load('examples/localization/navigation.php-2.txt'),
        ],
        '<p class="case-result">Adresu sestaví router pro zvolený jazyk. Doplněním textu „Articles“ do slovníku se adresa nezmění.</p></div></div>',
    ],
    'topic' => 'documentation.localization',
    'links' => [
        [
            $urls->path('documentation.localization'),
            'Lokalizace v dokumentaci',
        ],
    ],
    'sections' => [
        'odkud-se-vzala-cestina' => [
            'title' => 'Odkud se vzala čeština',
            'blocks' => [
                '<p>Když se v anglickém menu objeví jeden český odkaz, nejdřív porovnám klíče v obou slovnících. Modul <code>Localization</code> načtěte v <code>Config.yaml</code>. V této konfiguraci je čeština výchozím jazykem a použije se i v případě, že chybí anglický překlad.</p>',
                [
                    'file' => 'app/Config/Localization.yaml',
                    'id' => 'sample0-1',
                    'code' => $examples->load('examples/localization/Localization.yaml.txt'),
                ],
            ],
        ],
        'slovniky' => [
            'title' => 'Slovníky',
            'blocks' => [
                '<p>Klíč <code>navigation.articles</code> je pro oba jazyky stejný. Liší se adresář, ze kterého se načte soubor <code>navigation.php</code>.</p>',
                [
                    'file' => 'app/Language/cs/navigation.php',
                    'id' => 'sample1-1',
                    'code' => $examples->load('examples/localization/navigation.php-3.txt'),
                ],
                [
                    'file' => 'app/Language/en/navigation.php',
                    'id' => 'sample1-2',
                    'code' => $examples->load('examples/localization/navigation.php-4.txt'),
                ],
            ],
        ],
        'odkaz-v-navigaci' => [
            'title' => 'Odkaz v navigaci',
            'blocks' => [
                '<p>Metoda <code>localizedGroup()</code> zaregistruje jazykové varianty routy <code>articles</code>. V šabloně určuje <code>localizedUrl()</code> adresu odkazu a <code>lang()</code> jeho text.</p>',
                [
                    'file' => 'Výřez z app/Config/Routing.php',
                    'id' => 'sample2-1',
                    'code' => $examples->load('examples/localization/odkaz-v-navigaci.txt'),
                ],
                [
                    'file' => 'app/Views/navigation.php',
                    'id' => 'sample2-2',
                    'code' => $examples->load('examples/localization/navigation.php-5.txt'),
                ],
            ],
        ],
    ],
];
