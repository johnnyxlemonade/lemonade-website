<?php

declare(strict_types=1);

return [
    'intro' => 'V deset hodin redaktor vydá článek. V deset nula dvě opraví titulek a v deset nula pět se začne rozesílat e-mail. Který titulek má přijít čtenářům?',
    'sections' => [
        'payload' => [
            'title' => 'Co předat do fronty',
            'blocks' => [
                '<p>Když předám jen identifikátor článku, úloha si při zpracování načte aktuální verzi. Jestli má odejít přesně to, co redaktor schválil, předám odkaz na konkrétní revizi nebo uložím schválené údaje přímo do zprávy. Tohle rozhodnutí se při synchronním spuštění snadno přehlédne.</p>',
                '<p>Při použití databázové fronty může úlohu převzít samostatný worker a odeslání jde odložit. Zprávu o vydání článku zadám až po potvrzení databázové transakce. Jinak může mít worker náskok před samotným zápisem.</p>',
            ],
        ],
        'versions' => [
            'title' => 'Včerejší zpráva v dnešním kódu',
            'blocks' => [
                '<p>Každý typ zprávy má stálý název a verzi dat. Způsob zápisu a načtení určuje aplikace. Díky tomu může i po změně formátu dál číst starší zprávy. Před zpracováním framework ověří integritu dat pomocí HMAC. Obsah přitom zůstává čitelný.</p>',
                '<p>Worker má pro každou úlohu vlastní kontext. Neúspěšné úlohy najdete v samostatné tabulce. Před opakováním rozesílky bych se podíval, komu už e-mail odešel. Chyba totiž mohla nastat až při ukládání výsledku.</p>',
            ],
        ],
    ],
];
