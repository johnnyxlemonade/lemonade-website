<?php

declare(strict_types=1);

return [
    'intro' => 'Do katalogu přibude vydavatel knihy. U formuláře je změna jednoduchá. Přidám pole a označím ho jako povinné. Jenže do stejné tabulky zapisuje ještě import a ve frontě na něj čeká pár tisíc knih, u kterých zatím žádný vydavatel není.',
    'sections' => [
        'compatibility' => [
            'title' => 'Jak dlouho může vydavatel chybět',
            'blocks' => [
                '<p>Nový sloupec nechám zpočátku prázdný u knih, kde údaj neznám. Původní import může doběhnout, nová verze už vydavatele ukládá. Ještě před odesláním první zprávy v novém formátu potřebuju mít worker, který jí rozumí a dokáže zpracovat i starší zprávy.</p>',
                '<p>Povinnost v databázi zavedu až po doplnění starších knih a kontrole všech míst, odkud se do katalogu zapisuje. Klidně to může být až v některé z dalších verzí.</p>',
            ],
        ],
        'migrations' => [
            'title' => 'Co se při návratu ke starší verzi nezmění',
            'blocks' => [
                '<p>Stav migrací zjistíte přes <code>vendor/bin/lemonade database:migrate:status</code>. Lemonade označí migraci jako provedenou po dokončení metody <code>up()</code>. Migrace jsou jednosměrné. Když vrátím předchozí verzi PHP, nový sloupec i údaje o vydavatelích v databázi zůstanou.</p>',
                '<p>Po nasazení proto vyzkouším detail knihy i příkaz konzole. Každý používá vlastní cache konfigurace. Dlouho běžící workery nechám dokončit rozpracovanou dávku a spustím je znovu, aby načetly nový kód.</p>',
            ],
        ],
    ],
];
