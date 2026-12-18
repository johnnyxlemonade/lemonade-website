<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Platform',
    'intro' => 'Přihlášení, role, audit a společné rozhraní pro správu obsahu. Moduly používají stejný editor, tabulky i správu souborů.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-platform',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'ucty-a-opravneni' => [
            'title' => 'Účty a oprávnění',
            'blocks' => [
                '<p>Redaktor může připravovat zprávy, zatímco vedoucí redakce rozhoduje o jejich vydání. Každé roli přiřadíte sadu oprávnění. Konkrétnímu uživateli můžete některé z nich přidat nebo odebrat.</p><p>Administrace vede historii změn. Uživatelé mají k dispozici oznámení a úvodní stránku s přehledy z jednotlivých modulů.</p><p>Součástí platformy je také správa médií, jazyků a překladů. Pořadí zapnutých jazyků může web převzít z <code>LanguageRegistry::enabledLocaleCodes()</code>.</p>',
            ],
        ],
        'vypisy-v-datagridu' => [
            'title' => 'Výpisy v DataGridu',
            'blocks' => [
                '<p>Modul určuje sloupce, dostupné filtry, povolené řazení a velikost stránky. Například u aktualit může být výchozím pořadím datum vydání, u seznamu uživatelů příjmení.</p><p>Prohlížeč si pamatuje nastavení výpisu pro každý modul zvlášť. Akce na řádku může otevřít detail, zobrazit dialog nebo změnit záznam. Po uložení lze obnovit samotný výpis.</p><p>Rozhraní <code>DataGridProviderInterface</code> spojuje <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/datagrid.md">definici tabulky</a> s dotazem na data a oprávněním k jejich čtení.</p>',
            ],
        ],
        'formulare-v-admineditoru' => [
            'title' => 'Formuláře v AdminEditoru',
            'blocks' => [
                '<p>Pole, oddíly, záložky a boční panel se definují v <code>AdminEditorBuilder</code>. Hodnoty záznamu, rozepsané změny a chyby validace dostane editor zvlášť. Stejná definice tak slouží při založení i úpravě záznamu.</p><p>Editor před uložením zkontroluje oprávnění k jednotlivým polím. Pokud například zadaný kód mezitím obsadil jiný záznam, může modul vrátit chybu přímo k poli. <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/admin-editor.md">Editor na stránce i v dialogu</a> používá stejný mechanismus zamykání záznamů.</p>',
            ],
        ],
        'registrace-modulu' => [
            'title' => 'Registrace modulů',
            'blocks' => [
                '<p>Moduly psané v PHP i typy obsahu vytvořené v administraci používají stejné registry. <a href="' . e($urls->path('architecture')) . '#modul">Vyzkoušejte si, jak z definice vznikne editor a výpis publikací.</a></p><p>Balíček uvádí svůj manifest v <code>extra.lemonade.modules</code> v souboru <code>composer.json</code>. Při spuštění čte <code>ModuleCatalog</code> seznam instalovaných balíčků z <code>vendor/composer/installed.json</code>. Přehled modulů v administraci slouží ke kontrole této sestavy.</p><p>Modul může přidat položku do navigace, editor, výpis, akce, pravidla pro soubory i vlastní widget. Jeho migrace se registrují ve společném <code>MigrationRegistry</code>. <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/permissions.md">Synchronizace oprávnění</a> doplní katalog práv. Přiřazení rolím je na správci.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/admin-platform/instalace.txt'),
                ],
                '<p>V aplikaci zaregistrujte <code>Lemonade\\Admin\\AdminPackageServiceProvider</code> a nastavte základní cestu administrace. Po migracích a synchronizaci oprávnění sestavte styly a skripty z nainstalovaného balíčku.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample4-2',
                    'code' => $examples->load('ecosystem/admin-platform/instalace-2.txt'),
                ],
                '<p>Soubor <code>storage/writable/installation/completed</code> musí být dostupný webu i konzoli. Při obnově instalace patří ke stejné záloze jako databáze.</p>',
            ],
        ],
    ],
];
