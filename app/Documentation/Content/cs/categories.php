<?php

declare(strict_types=1);

return [
    'getting-started' => 'Jak rozběhnout první stránku, kam uložit vlastní kód a které soubory mají při nasazení zůstat mimo veřejný adresář.',
    'core' => 'Co se děje od spuštění aplikace po odeslání odpovědi. Jak se zaregistrují služby a které z nich potkáte i v dalším požadavku.',
    'http' => 'Jak se požadavek dostane ke controlleru, kdy může odpovědět už middleware a jak odeslat velký soubor po částech.',
    'templates-and-languages' => 'Co mají stránky společné v layoutu a jak přepnout jazyk, když má přeložený článek úplně jinou adresu.',
    'database' => 'U jednotlivé knihy mě zajímá, kdo ji naposledy upravil. U celého katalogu potřebuju spočítat knihy podle vydavatele. Kdy použít model a kdy Query Builder?',
    'validation' => 'Název firmy je povinný jen u firemní objednávky. Jak takovou podmínku zapsat a vrátit chybu ke správnému poli ve formuláři.',
    'security' => 'Heslo už sedí, přihlášení ale ještě neskončilo. Jak ověřit kód z telefonu a počítat pokusy o jeho zadání zvlášť.',
    'files' => 'U obálky mě zajímají rozměry náhledu, u rukopisu přístup ke stažení. A u velkého souboru hlavně to, odkud po výpadku pokračovat.',
    'api' => 'Aplikace si stahuje knihy od dodavatele a sama nabízí katalog přes API. Kde nastavit HTTP klienta a kde popsat vlastní endpointy pro OpenAPI.',
    'cache-and-sessions' => 'Výpis novinek může být pro všechny stejný. Potvrzení o uložení článku má vidět jen redaktor a jen jednou.',
    'queues' => 'Co uložit do zprávy, kdy ji převezme worker a co se stane, když se zpracování přeruší těsně před potvrzením výsledku.',
    'console' => 'Jak spustit stejný import ručně i z cronu a jak příkaz spolu s jeho službami přenést do vlastního balíčku pro Composer.',
    'diagnostics' => 'Který dotaz zpomaluje výpis a kde hledat výjimku, když uživatel viděl jen chybovou stránku.',
    'deployment' => 'Jak nasadit změnu databáze za provozu, co ověřit na sdíleném hostingu a kdy připravit sitemap předem.',
];
