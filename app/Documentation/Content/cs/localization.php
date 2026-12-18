<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Lokalizace',
    'intro' => 'Když měním text odkazu, chci upravit překlad. Když měním jeho adresu, hledám routu. V šabloně se tyto dvě informace potkají.',
    'links' => [
        [
            $urls->path('examples.localization'),
            'Ukázka · Chybějící překlad',
        ],
        [
            'https://github.com/johnnyxlemonade/framework/blob/main/docs/service-providers.md',
            'Dokumentace na GitHubu',
        ],
    ],
    'sections' => [
        'katalog-textu' => [
            'title' => 'Katalog textů',
            'blocks' => [
                '<p>První část klíče <code>messages.home</code> označuje soubor <code>messages.php</code>, druhá položku <code>home</code> v jeho poli. Česká verze souboru patří do <code>app/Language/cs/</code>.</p>',
                [
                    'file' => 'app/Language/cs/messages.php',
                    'id' => 'sample0-1',
                    'code' => $examples->load('documentation/localization/messages.php.txt'),
                ],
                '<p>Soubor <code>Localization.yaml</code> určuje dostupné jazyky, výchozí jazyk a jazyk, ve kterém se má hledat chybějící překlad.</p>',
            ],
        ],
        'lokalizovany-odkaz' => [
            'title' => 'Lokalizovaný odkaz',
            'blocks' => [
                '<p>Pro routu <code>home</code> registrovanou přes <code>localizedGroup()</code> sestaví <code>localizedUrl()</code> adresu v aktuálním jazyce. Text odkazu načte <code>lang()</code> z katalogu.</p>',
                [
                    'file' => 'PHP šablona',
                    'id' => 'sample1-1',
                    'code' => $examples->load('documentation/localization/lokalizovany-odkaz.txt'),
                ],
                '<p>V češtině se zobrazí „Úvodní stránka“. Anglický text patří pod stejný klíč <code>home</code> do souboru <code>app/Language/en/messages.php</code>.</p>',
            ],
        ],
        'preklady-v-balicku' => [
            'title' => 'Překlady v balíčku',
            'blocks' => [
                '<p>Provider může v <code>boot()</code> připojit adresář se strukturou <code>cs/messages.php</code>, <code>en/messages.php</code> a dalšími jazyky.</p>',
                [
                    'file' => 'V metodě boot()',
                    'id' => 'sample2-1',
                    'code' => $examples->load('documentation/localization/preklady-v-balicku.txt'),
                ],
            ],
        ],
        'kdyz-se-dva-preklady-jmenuji-stejne' => [
            'title' => 'Když se dva překlady jmenují stejně',
            'blocks' => [
                '<p>Nejprve se načtou překlady frameworku, potom zdroje providerů v pořadí registrace a nakonec překlady aplikace. Při shodě rozhodne poslední hodnota konkrétního klíče. Pro změnu jediného textu tak stačí do aplikace doplnit jeden klíč.</p>',
            ],
        ],
        'odkaz-na-stejnou-knihu-v-jinem-jazyce' => [
            'title' => 'Odkaz na stejnou knihu v jiném jazyce',
            'blocks' => [
                '<p>Přepínač jazyka má čtenáře nechat na detailu knihy. Proto generuji adresu ze stejné lokalizované routy a předám jí stejné ID. Jazyk odkazu nastavím zvlášť.</p>',
                [
                    'file' => 'Anglická varianta detailu',
                    'id' => 'sample4-1',
                    'code' => $examples->load('documentation/localization/odkaz-na-stejnou-knihu-v-jinem-jazyce.txt'),
                ],
                '<p>Routu <code>books.detail</code> předem zaregistrujte uvnitř <code>localizedGroup()</code>. V konfiguraci musí být angličtina mezi podporovanými jazyky. Aktuální jazyk si v šabloně přečtu přes <code>currentLocale()</code>.</p>',
            ],
        ],
        'preklad-mimo-stranku' => [
            'title' => 'Překlad mimo stránku',
            'blocks' => [
                '<p>Pro potvrzení objednávky ve frontě vycházím z jazyka uloženého u objednávky. Metodě <code>get()</code> na <code>TranslatorInterface</code> ho předám jako třetí argument. Nemusím kvůli jedné zprávě přepínat jazyk dalších úloh.</p>',
                [
                    'file' => 'Překlad pro jednoho příjemce',
                    'id' => 'sample5-1',
                    'code' => $examples->load('documentation/localization/preklad-mimo-stranku.txt'),
                ],
                '<p>Pokud chybí jediný překlad, porovnám přes <code>group("mail", $locale)</code> obsah daného slovníku. <a href="' . e($urls->path('examples.localization')) . '">Jak poznám chybějící překlad v navigaci</a>.</p>',
            ],
        ],
    ],
];
