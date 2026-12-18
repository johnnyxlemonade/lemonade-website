<?php

declare(strict_types=1);

return [
    'intro' => 'Redaktor uloží článek a vrátí se na stránku s novinkami. Nad výpisem posledních dvaceti článků se mu objeví zpráva „Článek byl uložen“. Kdybych teď uložil do sdílené cache celou stránku, přečte si tohle potvrzení i příští návštěvník.',
    'sections' => [
        'key' => [
            'title' => 'Co musí být v klíči',
            'blocks' => [
                '<p>Přes <code>remember()</code> předám cache kód pro načtení článků. Spustí se, až když pod daným klíčem chybí platný výsledek. Pokud výpis závisí na jazyce, rubrice a čísle stránky, potřebuju v klíči všechny tři hodnoty.</p>',
                '<p>Představte si, že v klíči chybí jazyk. Po vyprázdnění cache rozhodne o jazyce novinek pro všechny ostatní první čtenář, který stránku otevře. Při zkoušení webu v jednom jazyce si toho vůbec nemusíte všimnout.</p>',
                '<p>Pro veřejný výpis můžu použít souborovou cache. Ke stejnému úložišti se dostanou i knihovny, které očekávají rozhraní PSR-6.</p>',
            ],
        ],
        'flash' => [
            'title' => 'Zpráva na jedno zobrazení',
            'blocks' => [
                '<p>Po uložení článku předám potvrzení přes <code>FlashBagInterface</code> a redaktora přesměruju. Na cílové stránce zprávu vyzvednu z jeho session. Při dalším obnovení už se nemá objevit. Pro session je k dispozici nativní úložiště PHP, soubory, databáze i Redis.</p>',
            ],
        ],
    ],
];
