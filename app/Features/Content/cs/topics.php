<?php

declare(strict_types=1);

return [
    'features.http' => [
        'heading' => 'HTTP a routing',
        'summary' => 'Co se změní v aplikaci, když článek přesunete z jedné adresy na druhou.',
    ],
    'features.database' => [
        'heading' => 'Databáze a migrace',
        'summary' => 'Jak opakovat import, zachovat ruční úpravy a vybrat data pro přehled.',
    ],
    'features.upload' => [
        'heading' => 'Nahrávání souborů',
        'summary' => 'Kde po přerušení navázat a co ještě zbývá zkontrolovat po přenosu poslední části.',
    ],
    'features.validation' => [
        'heading' => 'Formuláře a validace',
        'summary' => 'Kdy vyžadovat název firmy a jak po chybě vrátit člověka ke správnému poli.',
    ],
    'features.totp' => [
        'heading' => 'Dvoufaktorové ověřování',
        'summary' => 'Jak se účet propojí s ověřovací aplikací a proč může být i platný kód odmítnut.',
    ],
    'features.rate-limiter' => [
        'heading' => 'Omezení počtu požadavků',
        'summary' => 'Tři požadavky za patnáct sekund. Kdy může klient poslat čtvrtý?',
    ],
    'features.api' => [
        'heading' => 'REST API a OpenAPI',
        'summary' => 'Odkud se bere popis endpointu a co z něj zjistí člověk, který píše klienta.',
    ],
    'features.http-client' => [
        'heading' => 'Volání externích služeb',
        'summary' => 'Jak při importu rozlišit prázdný katalog, chybnou odpověď a výpadek spojení.',
    ],
    'features.queues' => [
        'heading' => 'Fronty a úlohy na pozadí',
        'summary' => 'Co má rozesílka udělat, když redaktor po vydání článku ještě změní titulek.',
    ],
    'features.views' => [
        'heading' => 'Šablony a komponenty',
        'summary' => 'Co předat šabloně detailu knihy, když stejnou knihu zobrazujete i ve výsledcích hledání.',
    ],
    'features.localization' => [
        'heading' => 'Lokalizace a adresy',
        'summary' => 'Jak při přepnutí jazyka zůstat u stejné knihy, i když se změní celá cesta.',
    ],
    'features.discovery' => [
        'heading' => 'Sitemap a robots.txt',
        'summary' => 'Které adresy má katalog nabídnout vyhledávačům a kdy se vyplatí XML připravit předem.',
    ],
    'features.services' => [
        'heading' => 'Služby a události',
        'summary' => 'Jak změnit ceník pro jediný export a kdy dát ostatním balíčkům vědět o změně.',
    ],
    'features.packages' => [
        'heading' => 'Vlastní balíčky pro Composer',
        'summary' => 'Kterou část katalogu má smysl sdílet, když každý web vypadá jinak.',
    ],
    'features.configuration' => [
        'heading' => 'Konfigurace a prostředí',
        'summary' => 'Proč web po změně nastavení funguje a příkaz spuštěný v noci dál používá starou adresu.',
    ],
    'features.cache-and-sessions' => [
        'heading' => 'Cache a session',
        'summary' => 'Co může sdílet celý katalog a proč by potvrzení o uložení měl vidět jen jeden redaktor.',
    ],
    'features.error-handling' => [
        'heading' => 'Chyby a výjimky',
        'summary' => 'Co se o výpadku databáze dozví čtenář, klient API, cron a obsluha fronty.',
    ],
    'features.diagnostics' => [
        'heading' => 'Diagnostika a logování',
        'summary' => 'Co prozradí počet SQL dotazů, když změníte počet výsledků na stránce.',
    ],
    'features.console' => [
        'heading' => 'Konzole a cron',
        'summary' => 'Jak spustit stejný import ručně i v noci a poznat, že skutečně doběhl.',
    ],
    'features.deployment' => [
        'heading' => 'Nasazení nové verze',
        'summary' => 'Co udělá včerejší import s povinným údajem, který včera ještě neexistoval.',
    ],
    'features.shared-hosting' => [
        'heading' => 'Provoz na sdíleném hostingu',
        'summary' => 'Co si u hostingu ověřit dřív, než na něj přesunete přenosy souborů a noční úlohy.',
    ],
];
