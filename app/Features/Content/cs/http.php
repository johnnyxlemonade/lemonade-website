<?php

declare(strict_types=1);

return [
    'intro' => 'Přejmenovat rubriku je práce na chvíli. Horší je vzpomenout si, kde všude na ni vedou odkazy. Jeden je v menu, další v detailu článku a na třetí obvykle přijdete až ve chvíli, kdy vám dorazí e-mail s odkazem na původní adresu.',
    'sections' => [
        'links' => [
            'title' => 'Odkud se bere adresa článku',
            'blocks' => [
                '<p>Routu pro detail článku si pojmenuju a při sestavení odkazu jí předám identifikátor článku. Když se z <code>/clanky/42/</code> stane <code>/magazin/42/</code>, upravím cestu v definici routy. Šablona i kód, který sestavuje e-mail, dál pracují se stejným názvem.</p>',
                '<p>Na už odeslaný e-mail to samozřejmě žádný vliv nemá. Má-li původní adresa dál fungovat, potřebuje svoje pravidlo pro přesměrování.</p>',
            ],
        ],
        'dispatch' => [
            'title' => 'Kdy se zavolá controller',
            'blocks' => [
                '<p>V opačném směru router hledá podle cesty a HTTP metody akci, která má požadavek vyřídit. Ještě před ní může odpovědět middleware. Třeba u požadavku <code>OPTIONS</code> se prohlížeč teprve ptá, jestli smí z jiné domény poslat vlastní požadavek. Načítat kvůli tomu článek z databáze by byla zbytečná práce.</p>',
                '<p>Při hledání příčiny chyby <code>404</code> se proto nejdřív podívám, jestli se vůbec spustila akce pro detail. Nenalezená routa a článek, který redaktor mezitím smazal, vypadají pro čtenáře stejně.</p>',
            ],
        ],
    ],
];
