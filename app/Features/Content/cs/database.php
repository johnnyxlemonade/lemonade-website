<?php

declare(strict_types=1);

return [
    'intro' => 'Redaktor opravil titulek. V noci proběhl import a ráno je v článku zase překlep. Z pohledu databáze proběhlo všechno v pořádku. V importu jsme si jen neřekli, kdo má po založení článku rozhodovat o jeho názvu.',
    'sections' => [
        'model' => [
            'title' => 'Co smí import přepsat',
            'blocks' => [
                '<p>U <code>firstOrCreate</code> se mi líbí, že je to vidět už při čtení kódu. Podle prvního pole model hledá záznam. Hodnoty z druhého potřebuje až při jeho založení.</p>',
                [
                    'file' => 'Vyhledání nebo založení článku',
                    'id' => 'feature-model',
                    'source' => 'pages/architecture/first-or-create.txt',
                ],
                '<p>Článek se stejným slugem si tedy ponechá stávající titulek. Jestli redakce může měnit i slug, pro párování bych sáhl po stálém identifikátoru ze zdroje. A pokud mohou běžet dva importy současně, patří k němu i unikátní klíč v databázi.</p>',
            ],
        ],
        'query' => [
            'title' => 'Jiný dotaz pro přehled',
            'blocks' => [
                '<p>U článku můžu v modelu určit, která pole smí aplikace hromadně vyplnit. Model umí zaznamenat čas změny i vrátit článek z koše. Pro přehled autorů s počty publikovaných článků vezmu Query Builder. Vyberu dva sloupce, spojím tabulky a seskupení nechám na databázi. Při větším exportu můžu řádky postupně číst přes kurzor.</p>',
            ],
        ],
        'commit' => [
            'title' => 'Kdy je článek uložený',
            'blocks' => [
                '<p>Článek a jeho vazby ukládám v jedné transakci. Přepočet přehledu můžu přes <code>afterCommit</code> naplánovat až po jejím potvrzení. Změnu struktury tabulek popíšu migrací v balíčku, kterému tabulky patří.</p>',
            ],
        ],
    ],
];
