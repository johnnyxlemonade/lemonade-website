<?php

declare(strict_types=1);

return [
    'intro' => 'Při čtení anglické anotace si občas přepnu web do češtiny, abych zjistil, pod jakým názvem kniha vyšla u nás. Pokud mě přepínač pošle na úvodní stránku, můžu začít hledat znovu.',
    'sections' => [
        'identity' => [
            'title' => 'Podle čeho najít druhou verzi',
            'blocks' => [
                '<p>U cesty <code>/knihy/42/mesto-na-labi/</code> se při překladu může změnit rubrika i poslední část adresy. V angličtině můžu skončit na <code>/en/books/42/a-town-on-the-elbe/</code>. V obou jazycích hledám stejný záznam s číslem 42.</p>',
                '<p>Pro přepínač proto sestavím odkaz z cílové routy a údajů přeložené knihy. Se samotným titulkem pomůže <code>Slugger</code>. Z názvu „Město na Labi“ vytvoří <code>mesto-na-labi</code>. Jazyk převodu i největší délku můžu zvolit při každém volání.</p>',
            ],
        ],
        'fallback' => [
            'title' => 'Když chybí překlad',
            'blocks' => [
                '<p>U popisku tlačítka se hodí, že překladač umí sáhnout do náhradního jazyka. U rozepsané anotace bych se nejdřív zeptal redakce, jestli už ji vůbec smíme zveřejnit. Dostupnost článku v určitém jazyce je rozhodnutí redakce.</p>',
                '<p>A ještě drobnost, která se projeví až při překládání. Větu o počtu nalezených knih předávám překladateli celou. V angličtině může potřebovat číslo úplně jinde.</p>',
            ],
        ],
    ],
];
