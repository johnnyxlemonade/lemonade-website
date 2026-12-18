<?php

declare(strict_types=1);

return [
    'intro' => 'Na pomalém připojení mě u nahrávání souborů zajímá hlavně jedna věc. Když přenos těsně před koncem spadne, kolik toho budu posílat znovu?',
    'sections' => [
        'offset' => [
            'title' => 'Kolik dat už má server',
            'blocks' => [
                '<p>Při výchozí velikosti části 2 MiB se soubor o velikosti 5 MiB přenese ve třech požadavcích. Poslední část má jen 1 MiB. V ukázce vyberte 5 MiB a zkuste přenos pozastavit během druhé části. Po obnovení se zopakuje rozpracovaná část, první už je potvrzená.</p>',
                [
                    'demo' => 'upload',
                ],
                '<p>Prohlížeč může odeslat celou část a ztratit spojení dřív, než dostane odpověď. Proto se při navázání řídím počtem bajtů, které má uložené server. Ten při zápisu kontroluje, jestli další část začíná na očekávané pozici a vejde se do ohlášené velikosti souboru.</p>',
            ],
        ],
        'profiles' => [
            'title' => 'Obálka knihy a příloha ke stažení',
            'blocks' => [
                '<p>U obálky potřebuju znát rozměry obrázku. U rukopisu v PDF mě zajímá, kdo si ho bude moct stáhnout. Pro každé pole proto volím vlastní profil s limitem velikosti, povolenými typy souborů a cílovým úložištěm.</p>',
                '<p>Při zahájení přenosu se rezervuje místo v kvótě. Každou část Lemonade připíše do stejného pracovního souboru. Při dokončení přenosu zkontroluje celkovou velikost a předá soubor stejnému validátoru jako při běžném nahrání. Ten porovná zjištěný typ souboru s příponou. U obrázků může následovat kontrola rozměrů a nové zakódování. Soukromou přílohu ukládám mimo veřejný adresář a přístup k ní ověřím při stažení.</p>',
                '<p>Aplikace rozhoduje, kdo smí soubor připojit ke konkrétnímu záznamu. V Admin Platform už jsou připravené routy i ovládání přenosu v prohlížeči.</p>',
            ],
        ],
    ],
];
