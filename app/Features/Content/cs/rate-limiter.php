<?php

declare(strict_types=1);

return [
    'intro' => 'Když API odmítne můj požadavek, potřebuju vědět, jak dlouho mám počkat. A taky jestli jsem si tím posledním pokusem čekání právě neprodloužil.',
    'sections' => [
        'window' => [
            'title' => 'Patnáct sekund od prvního požadavku',
            'blocks' => [
                '<p>Nastavte si limit na tři požadavky za patnáct sekund. První odešlete hned, druhý po čtyřech sekundách a třetí po osmi. Když to po deseti sekundách zkusíte počtvrté, zbývá vám pět sekund čekání. Konec intervalu se neposunul.</p>',
                [
                    'demo' => 'limit',
                ],
                '<p>Automatická série začne od nuly a odmítnutý požadavek po uplynutí intervalu zopakuje. V ručním režimu zkuste naopak chvíli počkat. Když další požadavek odešlete až ve dvacáté sekundě, nové okno skončí v pětatřicáté.</p>',
            ],
        ],
        'key' => [
            'title' => 'Komu požadavky počítat',
            'blocks' => [
                '<p>Databázový rate limiter ukládá do MySQL nebo MariaDB počet pokusů a konec intervalu pro zvolený klíč. V API může být klíčem konkrétní klient. Při překročení limitu mu můžu vrátit <code>429 Too Many Requests</code> a v našem příkladu hlavičku <code>Retry-After: 5</code>.</p>',
                '<p>Během přihlašování se mění i to, co o člověku víme. U hesla pracuje Admin Platform s přihlašovacím jménem a IP adresou. Když dojde na kód z telefonu, heslo už prošlo a pokusy můžeme počítat konkrétnímu účtu.</p>',
            ],
        ],
    ],
];
