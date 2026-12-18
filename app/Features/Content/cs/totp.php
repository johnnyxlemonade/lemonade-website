<?php

declare(strict_types=1);

return [
    'intro' => 'Zkuste si otevřít přihlášení ve dvou oknech. V obou zadáte správné heslo a vzápětí opíšete z telefonu stejný kód. Na displeji pořád svítí stejné číslo. Má vás administrace pustit dovnitř i podruhé?',
    'sections' => [
        'pairing' => [
            'title' => 'První kód při nastavení účtu',
            'blocks' => [
                '<p>Při zapnutí dvoufaktorového ověřování načtete v ověřovací aplikaci QR kód. Telefon tak získá tajný klíč, ze kterého spolu s aktuálním časem počítá krátký číselný kód. Stejný výpočet dokáže provést i server.</p>',
                '<p>Proto už při nastavení nechám uživatele opsat první kód. Je to příležitost ověřit, že obě strany došly ke stejnému výsledku, dokud má uživatel účet ještě otevřený.</p>',
            ],
        ],
        'replay' => [
            'title' => 'Dvě okna, jeden kód',
            'blocks' => [
                '<p>Framework ověří časový kód TOTP. Admin Platform si navíc u účtu pamatuje, pro který interval už kód přijala. Ve druhém okně proto stejný kód ve stejném intervalu neprojde. Telefon o prvním přihlášení nic neví a bude kód zobrazovat až do další změny.</p>',
                '<p>Pokusy o zadání kódu se počítají zvlášť od pokusů o zadání hesla. Když někdo řeší potíže s přístupem, v auditu najde zapnutí ověřování, neúspěšná ověření i případný reset.</p>',
            ],
        ],
    ],
];
