<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'Admin Platform',
    'intro' => 'Když do administrace přidávám katalog publikací, zajímá mě, co všechno budu u knihy evidovat a kdo ji smí zveřejnit. Přihlášení, správu souborů, editor i tabulku s výpisem už mám k dispozici v Admin Platform.',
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
                '<p>Redaktor může do katalogu přidat knihu, napsat anotaci a nahrát obálku. O tom, kdy se kniha objeví na webu, rozhoduje vedoucí redakce. Podle toho nastavím oprávnění oběma rolím.</p>'
                . '<p>Co když jede vedoucí na dovolenou a jeden z redaktorů ho zastupuje? Právo zveřejňovat můžu přidat přímo tomu, kdo ho potřebuje. Ostatním redaktorům zůstanou práva stejná. U konkrétního účtu můžu naopak i odebrat oprávnění, které uživatel zdědil z role.</p>'
                . '<p>V auditním logu dohledám, kdo a kdy záznam upravil. Když chci dát všem redaktorům vědět, že se mění pravidla pro nahrávání obálek, pošlu oznámení celé roli. Na úvodní stránce má každý uživatel přehledy z jednotlivých modulů.</p>'
                . '<p>V administraci spravuju taky média, jazyky a překlady. Pokud chci mít na webu jazyky ve stejném pořadí jako v administraci, vezmu si seznam aktivních jazyků z <code>LanguageRegistry::enabledLocaleCodes()</code>.</p>',
            ],
        ],
        'vypisy-v-datagridu' => [
            'title' => 'Výpisy v DataGridu',
            'blocks' => [
                '<p>V katalogu si vyfiltruju knihy jednoho vydavatele a seřadím je od nejnovějších. Pak potřebuju kolegovi upravit účet. Když se od uživatelů vrátím ke knihám, mám pořád vybraného stejného vydavatele. Prohlížeč si nastavení výpisu pamatuje pro každý modul zvlášť.</p>'
                . '<p>Modul určuje, které sloupce se v tabulce zobrazí, podle čeho můžu filtrovat a řadit i kolik řádků uvidím na stránce. Přes <code>DataGridProviderInterface</code> propojím <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/datagrid.md">definici tabulky</a> s dotazem na data a určím, jaké oprávnění uživatel potřebuje k jejich čtení.</p>'
                . '<p>Z nabídky na řádku můžu otevřít detail knihy, zobrazit dialog nebo rovnou provést akci se záznamem. Po uložení stačí obnovit samotný výpis.</p>',
            ],
        ],
        'formulare-v-admineditoru' => [
            'title' => 'Formuláře v AdminEditoru',
            'blocks' => [
                '<p>Při zakládání knihy i při opravě překlepu v anotaci používám stejný formulář. V <code>AdminEditorBuilder</code> si rozvrhnu pole do oddílů a záložek. Do bočního panelu můžu dát třeba stav publikace a datum zveřejnění.</p>'
                . '<p>Hodnoty z databáze, rozepsané změny a chyby validace dostane editor zvlášť. Když mezitím někdo jiné knize přidělí stejný evidenční kód, modul může vrátit chybu přímo k poli s kódem. Redaktor ho opraví a anotaci, kterou právě dopsal, má pořád ve formuláři.</p>'
                . '<p>Před uložením editor zkontroluje i oprávnění k jednotlivým polím. Záznam se zamyká stejně, ať <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/admin-editor.md">editor otevřu na samostatné stránce nebo v dialogu</a>.</p>',
            ],
        ],
        'registrace-modulu' => [
            'title' => 'Registrace modulů',
            'blocks' => [
                '<p>Správa uživatelů je modul napsaný v PHP. Katalog publikací si můžu sestavit přímo v administraci jako vlastní typ obsahu. Oba používají stejné registry pro editor, výpis i oprávnění.</p>'
                . '<p>V <a href="' . e($urls->path('architecture')) . '#modul">ukázkovém katalogu</a> zkuste přidat pole „Vydavatel“. U jedné z knih vyberte vydavatele, uložte ji a pak si podle něj vyfiltrujte knihy ve výpisu.</p>'
                . '<p>U modulu, který dodávám jako balíček, uvedu manifest v <code>composer.json</code> pod klíčem <code>extra.lemonade.modules</code>. Při startu aplikace si <code>ModuleCatalog</code> přečte <code>vendor/composer/installed.json</code>. V přehledu modulů v administraci si pak můžu ověřit, které moduly Composer do projektu nainstaloval.</p>'
                . '<p>Modul může přidat položku do menu, editor, výpis, akce nad záznamy, pravidla pro práci se soubory i vlastní widget na úvodní stránku. Migrace se registrují ve společném <code>MigrationRegistry</code>.</p>'
                . '<p>Po instalaci modulu spustím <a href="https://github.com/johnnyxlemonade/admin-platform/blob/main/docs/permissions.md">synchronizaci oprávnění</a>. Ta doplní nová práva do katalogu. Která z nich dostane třeba redaktor, určí správce při úpravě role.</p>',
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
                '<p>V aplikaci zaregistrujte <code>Lemonade\\Admin\\AdminPackageServiceProvider</code> a nastavte základní cestu administrace. Potom spusťte migrace a synchronizaci oprávnění. Následující příkazy sestaví styly a skripty z nainstalovaného balíčku a zkopírují je do veřejné části webu.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'sample4-2',
                    'code' => $examples->load('ecosystem/admin-platform/instalace-2.txt'),
                ],
                '<p>Při stěhování administrace na jiný server beru se zálohou databáze i soubor <code>storage/writable/installation/completed</code>. Podle něj administrace pozná, že instalace už proběhla. Ke stejnému souboru musí mít přístup web i konzole.</p>',
            ],
        ],
    ],
];
