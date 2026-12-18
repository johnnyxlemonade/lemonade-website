<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Page',
    'intro' => 'Strom stránek, vlastní šablony a překlady s oddělenými termíny vydání. Ze stromu lze sestavit navigaci i drobečkovou cestu.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-cms-page',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'strom-stranek-a-preklady' => [
            'title' => 'Strom stránek a překlady',
            'blocks' => [
                '<p>Když stránku „Otevírací doba“ přesunete pod „Pro návštěvníky“, přesunou se s ní všechny překlady. Také volba šablony je pro všechny jazyky společná. Každý překlad má vlastní obsah, údaje pro vyhledávače a stav vydání.</p><p>Pro veřejný detail musí být jazyk aktivní, překlad zveřejněný a kanonická adresa dostupná. Cesta přes nadřazené stránky musí vést až ke kořeni bez smazaných položek. Termín zveřejnění se u každé stránky posuzuje samostatně.</p>',
            ],
        ],
        'navigace-a-drobeckova-cesta' => [
            'title' => 'Navigace a drobečková cesta',
            'blocks' => [
                '<p>Metoda <code>children(null, $locale)</code> vrátí stránky na první úrovni. Pro výpis podstránek se místo <code>null</code> předává ID aktuální stránky. Nadřazenou stránku vrátí <code>parent()</code>, celou posloupnost předků získáte přes <code>ancestors()</code>.</p>',
                [
                    'file' => 'Data pro detail stránky',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-page/navigace-a-drobeckova-cesta.txt'),
                ],
                '<p>V ukázce je <code>$pages</code> služba <code>PublishedPageReadModel</code>. Šablona může vedle textu stránky načíst hlavní obrázek přes <code>getThumbnail()</code>, galerii přes <code>getGallery()</code> a přílohy přes <code>getAttachments()</code>.</p>',
            ],
        ],
        'vlastni-sablony' => [
            'title' => 'Vlastní šablony',
            'blocks' => [
                '<p>Součástí modulu je šablona <code>default</code>. Další možnosti přidává aplikace jako služby typu <code>PageTemplateDefinition</code>. První argument určuje uložený klíč, druhý odkazuje na překlad názvu v editoru.</p>',
                [
                    'file' => 'Registrace v metodě register()',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-page/vlastni-sablony.txt'),
                ],
                '<p>Třídu <code>PageTemplateDefinition</code> najdete v <code>Lemonade\\Cms\\Page\\Template</code>. Aplikace doplní překlad názvu a vykreslení stránky. Každá šablona musí mít jedinečný klíč. Po odebrání šablony z nabídky zůstane klíč u dosavadních stránek uložený.</p>',
            ],
        ],
        'hledani-a-mapa-webu' => [
            'title' => 'Hledání a mapa webu',
            'blocks' => [
                '<p>Při hledání vrací <code>search()</code> celé stránky. Pokud výsledky obsahují jen nadpis a úryvek, <code>searchSummaries()</code> vynechá média. Metoda <code>links()</code> vyhledá kanonické odkazy podle ID stránek nebo klíčů šablon.</p><p>Pro mapu webu poskytuje <code>sitemapEntries()</code> adresy a časy posledních změn. Vlastní provider v <code>Discovery.yaml</code> může vybrat jen stránky, jejichž šablony aplikace umí vykreslit.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-page/instalace.txt'),
                ],
                '<p>Po instalaci modulu spusťte migrace, synchronizujte oprávnění a <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publikujte soubory administrace</a>. Správu stránek najdete na <code>&lt;admin-base&gt;/cms/pages</code>. Přístup k ní nastavíte u příslušných rolí.</p>',
            ],
        ],
    ],
];
