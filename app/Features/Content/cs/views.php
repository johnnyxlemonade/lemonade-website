<?php

declare(strict_types=1);

return [
    'intro' => 'Na detailu knihy chci ukázat autory, obálku, anotaci a jednotlivá vydání. Ve výsledcích hledání mi stačí název, autor a věta, ve které se hledaný výraz našel. Obě stránky pracují se stejnou knihou. Pokus udělat pro ně jednu společnou šablonu obvykle skončí spoustou podmínek.',
    'sections' => [
        'data' => [
            'title' => 'Co má šablona dostat',
            'blocks' => [
                '<p>Controller předá data pod konkrétními názvy. V šabloně pak v běžném PHP projdu vydání a u každého vypíšu rok a nakladatele. Jestli je potřeba něco dohledat v databázi, chci to mít vyřešené ještě před vykreslením. U seznamu padesáti knih se totiž i jeden nenápadný dotaz uvnitř cyklu docela prodraží.</p>',
                '<p>U názvu knihy počítám i s uvozovkami a znaky jako <code>&amp;</code>. Hodnotu ošetřím při výpisu podle toho, jestli patří do textu, nebo třeba do atributu odkazu.</p>',
            ],
        ],
        'layout' => [
            'title' => 'Co mají stránky společné',
            'blocks' => [
                '<p>Společnou hlavičku a patičku nechám v layoutu. Metadata, drobečkovou navigaci a stránkování můžu sestavit pomocí komponent frameworku. U stránkování výsledků si hlavně pohlídám, aby se v odkazu na druhou stránku neztratil hledaný výraz.</p>',
                '<p>Když se na obou místech opakuje stejný zápis jmen autorů včetně odkazů, dává mi smysl vytáhnout právě ten do samostatné části šablony.</p>',
            ],
        ],
    ],
];
