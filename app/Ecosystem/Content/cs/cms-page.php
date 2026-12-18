<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS Page',
    'intro' => 'Když redakce přesune „Otevírací dobu“ z „Kontaktů“ pod „Pro návštěvníky“, nechci kvůli tomu přepisovat menu v šabloně. Menu i drobečkovou navigaci proto skládám ze stejného stromu stránek, který redakce upravuje v administraci.',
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
                '<p>„Otevírací dobu“ stačí přesunout jednou. Spolu s českou stránkou se přesune i anglická a německá verze. Šablonu taky vybírám jen jednou pro všechny jazyky. U každého překladu zvlášť pak upravuju text a údaje pro vyhledávače a rozhoduju, jestli a kdy ho zveřejním.</p><p>Když se mi anglická verze na webu nezobrazí, zkontroluju, jestli je angličtina aktivní, překlad zveřejněný a jeho kanonická adresa dostupná. Pak projdu strom až ke kořeni. Stačí jedna smazaná stránka cestou nahoru a k „Otevírací době“ se návštěvník nedostane. Termín vydání se přitom posuzuje u každé stránky samostatně.</p>',
            ],
        ],
        'navigace-a-drobeckova-cesta' => [
            'title' => 'Navigace a drobečková cesta',
            'blocks' => [
                '<p>První úroveň menu načtu přes <code>children(null, $locale)</code>. Když místo <code>null</code> předám ID stránky „Pro návštěvníky“, dostanu její přímé podstránky včetně „Otevírací doby“. Z ní se přes <code>parent()</code> dostanu o úroveň výš. Pro drobečkovou navigaci potřebuju všechny nadřazené stránky, takže volám <code>ancestors()</code>.</p>',
                [
                    'file' => 'Data pro detail stránky',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-page/navigace-a-drobeckova-cesta.txt'),
                ],
                '<p>V proměnné <code>$pages</code> mám službu <code>PublishedPageReadModel</code>. V ukázce si pro šablonu připravím i odkazy do přepínače jazyků. Ze samotné stránky pak přes <code>getThumbnail()</code> získám hlavní obrázek, přes <code>getGallery()</code> fotky z galerie a přes <code>getAttachments()</code> třeba provozní řád v PDF.</p>',
            ],
        ],
        'vlastni-sablony' => [
            'title' => 'Vlastní šablony',
            'blocks' => [
                '<p>Na otevírací dobu mi stačí šablona <code>default</code>, kterou dostanu s modulem. Na úvodní stránce sekce „Pro návštěvníky“ chci ale pod úvodním textem vypsat podstránky i s obrázky. Přidám si proto vlastní šablonu a v kontejneru ji zaregistruju jako službu typu <code>PageTemplateDefinition</code>.</p>',
                [
                    'file' => 'Registrace v metodě register()',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-page/vlastni-sablony.txt'),
                ],
                '<p>Třídu <code>PageTemplateDefinition</code> najdete v namespace <code>Lemonade\\Cms\\Page\\Template</code>. První argument je jedinečný klíč šablony. V tomhle případě se ke stránce uloží „landing“. Druhý argument je klíč pro překlad názvu, který redaktor uvidí v nabídce. Překlad i samotné vykreslení stránky doplním v aplikaci. Když později šablonu z nabídky odeberu, u stránek, které ji už používají, zůstane klíč uložený.</p>',
            ],
        ],
        'hledani-a-mapa-webu' => [
            'title' => 'Hledání a mapa webu',
            'blocks' => [
                '<p>Přes <code>search()</code> dostanu celé stránky. Ve výsledcích hledání ale většinou vypisuju jen titulek a kousek textu. Na to mi stačí <code>searchSummaries()</code>, které vynechá média. Když chci dát do patičky odkaz na otevírací dobu, předám metodě <code>links()</code> ID stránky a dostanu její kanonickou adresu. Odkazy můžu dohledat i podle klíčů šablon.</p><p>Pro mapu webu si přes <code>sitemapEntries()</code> načtu adresy stránek a čas poslední změny u každé z nich. Pokud jsem některou šablonu přestal na webu používat, můžu v <code>Discovery.yaml</code> zaregistrovat vlastní provider a do mapy zařadit jen stránky, které aplikace umí vykreslit.</p>',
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
                '<p>Po instalaci modulu spusťte migrace, synchronizujte oprávnění a <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publikujte soubory administrace</a>. U rolí, které mají mít přístup ke správě stránek, nastavte příslušná oprávnění. Redaktoři pak najdou správu stránek na adrese <code>&lt;admin-base&gt;/cms/pages</code>.</p>',
            ],
        ],
    ],
];
