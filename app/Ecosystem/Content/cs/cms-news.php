<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS News',
    'intro' => 'Na titulce mám pět posledních aktualit. Když během týdne vyjde dalších pět zpráv, pozvánka na výstavu z titulky zmizí, i když do vernisáže zbývá ještě měsíc. Proto si vedle novinek nechávám místo i na výběr redakce.',
    'links' => [
        [
            'https://github.com/johnnyxlemonade/admin-cms-news',
            'Repozitář na GitHubu',
        ],
    ],
    'sections' => [
        'vydani-clanku' => [
            'title' => 'Vydání článku',
            'blocks' => [
                '<p>Pozvánku si v pátek připravím v administraci a jako datum vydání nastavím pondělí v osm ráno. Dřív se v českém výpisu neobjeví. Anglický překlad můžu zatím nechat rozepsaný jako koncept. U každé jazykové verze se zvlášť kontroluje stav překladu, datum vydání a to, jestli má aktivní kanonickou adresu.</p><p>Do perexu napíšu, kdy a kde se výstava koná. Kromě samotného textu můžu vyplnit autora a údaje pro vyhledávače. Plakát použiju jako hlavní obrázek, program přiložím ke stažení a po vernisáži přidám fotky do galerie.</p>',
            ],
        ],
        'uvodni-stranka-a-souvisejici-zpravy' => [
            'title' => 'Úvodní stránka a související zprávy',
            'blocks' => [
                '<p>Pět nejnovějších zpráv načtu přes <code>latest()</code>. Na titulce je nestránkuju. Hodí se mi tedy, že tahle metoda vynechá dotaz na celkový počet článků. Přes <code>recommended()</code> si vedle nich vytáhnu až tři články, které redakce označila jako doporučené. Pod pozvánkou chci ještě čtyři další zprávy o výstavách. Metodě <code>others()</code> proto předám štítek a ID pozvánky, aby ji z výpisu vynechala.</p>',
                [
                    'file' => 'Krátké výpisy',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-news/uvodni-stranka-a-souvisejici-zpravy.txt'),
                ],
                '<p>Podle štítku můžu filtrovat všechny tři výpisy. Na titulce si jen musím dát pozor na jednu věc. Když redakce pozvánku hned při vydání doporučí, můžou mi ji vrátit obě metody, <code>latest()</code> i <code>recommended()</code>.</p>',
            ],
        ],
        'archiv-aktualit' => [
            'title' => 'Archiv aktualit',
            'blocks' => [
                '<p>V archivu už stránkování potřebuju. Přes <code>PublishedNewsReadModel</code> si tady vybírám články vydané v roce 2026, po dvanácti na stránku a od nejnovějšího. Čtenář si může vybrat štítek a zadat hledaný výraz. Výpis můžu taky omezit jen na články, které redakce doporučila.</p>',
                [
                    'file' => 'Výběr podle data a štítku',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-news/archiv-aktualit.txt'),
                ],
                '<p>Když si čtenář vybere štítek „Výstavy“ a hledá „Děčín“, chce i na druhé stránce vidět výstavy v Děčíně. Proto do <code>getPagination()</code> předávám štítek i hledaný výraz. Oba se tak dostanou do odkazů na další stránky. Články pro aktuální stránku mi vrátí <code>$page-&gt;getItems()</code>.</p>',
            ],
        ],
        'detail-a-jazykove-verze' => [
            'title' => 'Detail a jazykové verze',
            'blocks' => [
                '<p>V pondělí po osmé už mi <code>record($articleId, $locale)</code> pro češtinu vrátí pozvánku. Pro angličtinu dostanu <code>null</code>, dokud je překlad jen koncept. V šabloně se podle nastavení článku rozhodnu, jestli zobrazím autora, datum vydání, hlavní obrázek, dobu čtení, štítky a tlačítka pro sdílení.</p><p>Odkazy do přepínače jazyků beru z <code>languageAlternatives()</code>. Jakmile redakce zveřejní i anglickou verzi, můžu čtenáře odkázat přímo na ni. Pro mapu webu používám <code>sitemapEntries()</code>, odkud dostanu k veřejným adresám i čas poslední změny.</p>',
            ],
        ],
        'instalace' => [
            'title' => 'Instalace',
            'blocks' => [
                [
                    'file' => 'Composer',
                    'id' => 'pkg',
                    'code' => $examples->load('ecosystem/cms-news/instalace.txt'),
                ],
                '<p>Po instalaci balíčku spusťte migrace, synchronizujte oprávnění a <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publikujte soubory administrace</a>. Pak přidělte redaktorům oprávnění ke správě aktualit. Modul najdou na adrese <code>&lt;admin-base&gt;/cms/news</code>.</p>',
            ],
        ],
    ],
];
