<?php

declare(strict_types=1);

return [
    'intro' => 'V objednávce si můžu vybrat, jestli nakupuju jako soukromá osoba, nebo na firmu. Zobrazit a schovat pole pro název firmy je snadné. Co ale udělá server s názvem, který v něm po změně volby zůstal?',
    'sections' => [
        'rules' => [
            'title' => 'Která hodnota rozhoduje',
            'blocks' => [
                '<p>U e-mailu se kontroluje vyplnění, formát a délka. U typu účtu stačí povolit dvě známé hodnoty. Až podle jedné z nich se z názvu firmy stane povinný údaj.</p>',
                [
                    'file' => 'Údaje objednávky',
                    'id' => 'feature-validation',
                    'source' => 'pages/features/feature-validation-cs.txt',
                ],
                '<p>Zkuste si objednávku rozmyslet až po vyplnění názvu firmy a přepnout zpátky na soukromou osobu. Pravidlo <code>requiredIf</code> už vyplnění nevyžaduje. Tím ještě nikdo nerozhodl, jestli se má dříve vyplněný název uložit. Při sestavení objednávky ho v takovém případě vynechám.</p>',
            ],
        ],
        'feedback' => [
            'title' => 'Chyba patří k poli',
            'blocks' => [
                '<p>Když neprojde jediné pole, vrátím do formuláře ostatní běžné hodnoty a k příslušnému poli vypíšu zprávu v jazyce návštěvníka. U hesla bych opětovné vyplnění naopak nechtěl.</p>',
                '<p>Opakovanou kontrolu, třeba pravidlo pro interní číslo objednávky, můžu pojmenovat a přidat jako vlastní pravidlo. Ověření CSRF tokenu řeším zvlášť. I úplně správně vyplněnou objednávku může někdo zkusit odeslat z cizí stránky.</p>',
            ],
        ],
    ],
];
