<?php

declare(strict_types=1);

return [
    'intro' => 'Košík a export pro obchodního partnera používají stejný ceník. Pak se s partnerem domluvíte na velkoobchodních cenách. Kvůli téhle dohodě bych nerad v každém výpočtu ceny zjišťoval, kdo se zrovna ptá.',
    'sections' => [
        'binding' => [
            'title' => 'Jiný ceník pro export',
            'blocks' => [
                '<p>Obě služby si v konstruktoru řeknou o stejné rozhraní. Přes <code>when()</code> určím, kterou implementaci dostane export. Košíku zůstane původní ceník. Pokud mě později zajímá, kolikrát se na cenu ptáme, můžu přes <code>decorate()</code> obalit službu počítadlem.</p>',
                '<p>U exportů se mi osvědčuje ještě jedna možnost. Každý balíček označí svůj formát přes <code>tag()</code>. Při sestavování nabídky projdu služby přes <code>tagged()</code> v pořadí registrace. Nový formát tak přibude spolu s balíčkem.</p>',
            ],
        ],
        'events' => [
            'title' => 'Kdo potřebuje znát výsledek',
            'blocks' => [
                '<p>Bez vypočtené ceny objednávku nedokončím. Tam chci obyčejné volání služby a konkrétní výsledek. Po zveřejnění nového ceníku se naopak může přihlásit několik zájemců. Jeden smaže staré ceny z cache, druhý naplánuje export.</p>',
                '<p>K tomu slouží událost. Pořadí listenerů určuje priorita a jejich závislosti se vyhodnotí v kontextu, ve kterém událost vznikla. Odeslání do fronty je pak konkrétní práce jednoho z listenerů.</p>',
            ],
        ],
    ],
];
