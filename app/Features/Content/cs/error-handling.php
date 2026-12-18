<?php

declare(strict_types=1);

return [
    'intro' => 'Představte si, že při načítání knihy vypadne spojení s databází. Ten samý kus kódu používá detail knihy, API i noční export. Co bych měl v místě, kde se načítá kniha, vypsat na obrazovku?',
    'sections' => [
        'boundary' => [
            'title' => 'Kdo čeká na výsledek',
            'blocks' => [
                '<p>V místě, kde čtu data, bych nevypisoval vůbec nic. Odpověď má připravit až ta část aplikace, která ví, kdo na výsledek čeká. Přepněte si v ukázce, odkud se katalog načítá.</p>',
                [
                    'demo' => 'errors',
                ],
                '<p>U exportu si toho všimnete obzvlášť snadno. Stačí doprostřed řádku CSV vypsat chybovou zprávu a další aplikace ji může považovat za název knihy. Proto posílám data na standardní výstup a chyby zvlášť na <code>stderr</code>. Podle návratového kódu pak volající pozná, jak příkaz skončil.</p>',
            ],
        ],
        'missing' => [
            'title' => 'Kdy vrátit 404',
            'blocks' => [
                '<p>Když dotaz doběhne a kniha s daným číslem neexistuje, můžu vrátit <code>404</code>. Při výpadku spojení o její existenci nevím vůbec nic. Zachytit obě situace a vrátit v obou případech prázdný výsledek by mi později dost zkomplikovalo hledání příčiny.</p>',
                '<p>Podrobnosti o výjimce proto hledám v chybovém logu. V produkci nechávám ladění vypnuté.</p>',
            ],
        ],
    ],
];
