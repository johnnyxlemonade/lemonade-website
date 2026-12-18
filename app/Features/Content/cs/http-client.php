<?php

declare(strict_types=1);

return [
    'intro' => 'Dodavatel každý večer posílá úplný seznam knih. Co v seznamu chybí, stáhneme z nabídky. Stačí, aby při výpadku služby vrátil import prázdné pole, a do rána máme prázdné knihkupectví.',
    'sections' => [
        'response' => [
            'title' => 'Kdy je katalog opravdu prázdný',
            'blocks' => [
                '<p>Při výpadku spojení nemám odpověď vůbec. U <code>503</code> mi server odpověděl, že je služba nedostupná. A i se stavem <code>200</code> můžu dostat HTML chybové stránky, přestože očekávám JSON. Ve všech třech případech nechám v nabídce data z posledního dokončeného importu.</p>',
                '<p>Teprve když odpověď přečtu a ověřím její strukturu, má smysl zabývat se prázdným seznamem. U úplného katalogu bych si i tak nechal tak výraznou změnu potvrdit.</p>',
            ],
        ],
        'transport' => [
            'title' => 'Čím požadavek odešlu',
            'blocks' => [
                '<p>V konstruktoru importu mi stačí <code>Psr\\Http\\Client\\ClientInterface</code>. Lemonade má připravené providery pro Guzzle, Symfony HTTP Client a PHP-HTTP cURL. Zvoleného klienta doinstaluju a zapojím v konfiguraci aplikace.</p>',
                '<p>Zvlášť můžu omezit čas na navázání spojení a celkovou dobu požadavku. Při stahování katalogu klidně počkám na přenos větší odpovědi. Čekat stejně dlouho, jestli se vůbec spojím, mi moc nepomůže.</p>',
            ],
        ],
    ],
];
