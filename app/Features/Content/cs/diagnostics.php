<?php

declare(strict_types=1);

return [
    'intro' => 'U pomalého výpisu knih obvykle zkusím změnit počet položek na stránce. Nejdřív si nechám vypsat deset knih, potom padesát. Jestli počet SQL dotazů vyskočí z jedenácti na jednapadesát, mám docela dobrou představu, kde začít hledat.',
    'sections' => [
        'headers' => [
            'title' => 'Co zjistím z hlaviček odpovědi',
            'blocks' => [
                '<p>Po zapnutí HTTP diagnostiky v nich vidím dobu zpracování požadavku, špičkovou spotřebu paměti PHP, počet dotazů a čas strávený jejich prováděním. U API si můžu obě odpovědi porovnat rovnou v klientovi.</p>',
                '<p>Jeden dotaz nejspíš načetl knihy a další pokaždé dohledal autora. Z čísel samotných to ale s jistotou nepoznám. Ve vývojovém balíčku Profiler se podívám na jednotlivé dotazy i vykreslování šablon. Třeba se ukáže, že se v cyklu načítají obálky.</p>',
            ],
        ],
        'comparison' => [
            'title' => 'Se kterým požadavkem porovnávat',
            'blocks' => [
                '<p>Po úpravě zopakuju obě velikosti výpisu se stejnými filtry. První požadavek po nasazení si poznamenám zvlášť. Může se při něm teprve připravovat konfigurace, kterou má další požadavek už k dispozici.</p>',
                '<p>Když se problém objeví jen občas, zajímá mě čas a adresa konkrétního požadavku. HTTP požadavky, chyby i zprávy aplikace můžu ukládat odděleně do denních logů mimo veřejný adresář. Podle času pak dohledám záznamy, které spolu souvisejí.</p>',
            ],
        ],
    ],
];
