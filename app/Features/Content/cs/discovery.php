<?php

declare(strict_types=1);

return [
    'intro' => 'Jedna kniha se v katalogu objeví pod autorem, v několika tématech a ve výsledcích hledání. K tomu si čtenář může změnit řazení a počet položek na stránce. Kdybych mapu webu sestavoval procházením všech odkazů, většinu času bych strávil různými kombinacemi filtrů.',
    'sections' => [
        'source' => [
            'title' => 'Jedna adresa pro každou vydanou knihu',
            'blocks' => [
                '<p>U statické stránky mi stačí název routy. Pro knihy přidám vlastní provider, který postupně prochází zveřejněné tituly a pro každý vrací adresu detailu. Když znám datum poslední obsahové změny, přidám ho k adrese.</p>',
                '<p>Když se přes noc změnila jediná anotace, mělo by to být poznat i z mapy webu. Kdybych všem knihám nastavil datum nočního exportu, tahle informace by se ztratila.</p>',
            ],
        ],
        'generate' => [
            'title' => 'Kdy XML vygenerovat',
            'blocks' => [
                '<p>Na malém webu může sitemap vzniknout při požadavku. U rozsáhlého katalogu ji raději připravím hned po dokončení importu z příkazové řádky.</p>',
                [
                    'file' => 'Terminál',
                    'id' => 'feature-sitemap',
                    'source' => 'documentation/sitemap/vetsi-katalog.txt',
                ],
                '<p>Pro jednotlivé soubory nastavím nejvyšší počet adres a velikost před kompresí. Framework je podle potřeby rozdělí, vytvoří společný index a na přání použije gzip. Adresu mapy pak můžu uvést v konfiguraci <code>robots.txt</code>.</p>',
                '<p>Neveřejný rukopis do výběru vůbec nezařadím. Přístup k němu musí aplikace ověřit i v případě, že někdo jeho adresu zná.</p>',
            ],
        ],
    ],
];
