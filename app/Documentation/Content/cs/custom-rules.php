<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Vlastní validační pravidlo',
    'intro' => 'Adresu článku může navrhnout Slugger a redaktor ji pak upravit. Pro ručně zadanou hodnotu chci odhalit dvojité pomlčky a pomlčku na konci.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/validation.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'pravidlo-pro-rucne-zadanou-adresu' => [
            'title' => 'Pravidlo pro ručně zadanou adresu',
            'blocks' => [
                '<p>Třída vrací výsledek jediné kontroly. Jméno pole ani jazyk formuláře nepotřebuje znát. V ukázce má třída jmenný prostor <code>App\\Validation</code>.</p>',
                [
                    'file' => 'app/Validation/SlugRule.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/custom-rules/SlugRule.php.txt'),
                ],
            ],
        ],
        'propojeni-s-formularem' => [
            'title' => 'Propojení s formulářem',
            'blocks' => [
                '<p>V <code>boot()</code> si z kontejneru vyžádejte <code>RuleRegistry</code>. Pod zvoleným klíčem pak pravidlo použijete i v dalším formuláři.</p><div class="file-set"><div class="file-tabs" role="group" aria-label="Soubory ukázky" hidden><button type="button" aria-controls="files-1-1-file-0" aria-pressed="true">Registrace v boot()</button><button type="button" aria-controls="files-1-1-file-1" aria-pressed="false">Použití pravidla</button></div><div id="files-1-1-file-0">',
                [
                    'file' => 'Registrace v boot()',
                    'id' => 'files-1-1-code-0',
                    'code' => $examples->load('documentation/custom-rules/propojeni-s-formularem.txt'),
                ],
                '</div><div id="files-1-1-file-1">',
                [
                    'file' => 'Použití pravidla',
                    'id' => 'files-1-1-code-1',
                    'code' => $examples->load('documentation/custom-rules/propojeni-s-formularem-2.txt'),
                ],
                '</div></div>',
            ],
        ],
        'zavislosti-a-chyby' => [
            'title' => 'Závislosti a chyby',
            'blocks' => [
                '<p>Při registraci názvem třídy může pravidlo dostat závislosti z kontejneru. Pokud chcete také ověřit, zda adresa existuje, oddělte tuto kontrolu od formátu. Redaktor pak pozná, zda má odstranit chybný znak, nebo zvolit jinou adresu.</p>',
            ],
        ],
        'co-presne-pravidlo-prijme' => [
            'title' => 'Co přesně pravidlo přijme',
            'blocks' => [
                '<p>U názvu knihy bych dvě pomlčky nejspíš přehlédl. U adresy je chci zachytit, ať už ji navrhl systém, nebo ji někdo opsal ručně. Samotnou třídu mohu vyzkoušet bez controlleru.</p>',
                [
                    'file' => 'Příklady vstupů pro SlugRule',
                    'id' => 'sample3-1',
                    'code' => $examples->load('documentation/custom-rules/co-presne-pravidlo-prijme.txt'),
                ],
                '<p>V samostatném testu volám pravidlo přímo. V celém formuláři se u prázdné nepovinné hodnoty běžná kontrola formátu přeskočí. Pokud adresu vyžaduji vždy, přidám před vlastní pravidlo i <code>required()</code>.</p>',
            ],
        ],
        'proc-se-pravidlo-nenaslo' => [
            'title' => 'Proč se pravidlo nenašlo',
            'blocks' => [
                '<p>Nejdřív si v registru ověřím <code>$registry-&gt;has("slug")</code> a potom přes <code>get("slug")</code> zkontroluji, co jsem zaregistroval. V případě třídy musí fungovat i její načtení Composerem. Seznam vestavěných jmen <code>ValidationRuleName</code> kvůli vlastnímu pravidlu měnit nemusím.</p>',
            ],
        ],
    ],
];
