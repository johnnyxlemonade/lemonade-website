<?php

declare(strict_types=1);

use App\Examples\ExampleCodeLoader;
use App\Frontend\SitePageUrls;

return static fn(SitePageUrls $urls, ExampleCodeLoader $examples): array => [
    'heading' => 'CMS News',
    'intro' => 'Redakce aktualit s plánováním vydání, doporučenými články, štítky a médii. Web může číst nejnovější zprávy i stránkovaný archiv.',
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
                '<p>Česká zpráva naplánovaná na pondělí v osm ráno se do té doby ve veřejném výpisu neobjeví. Anglický překlad může zatím zůstat konceptem. V každém jazyce se kontroluje stav překladu, datum vydání a aktivní kanonická adresa.</p><p>U článku může redakce vyplnit perex, vlastní text, autora a údaje pro vyhledávače. Hlavní obrázek, galerie a soubory ke stažení jsou dostupné samostatně.</p>',
            ],
        ],
        'uvodni-stranka-a-souvisejici-zpravy' => [
            'title' => 'Úvodní stránka a související zprávy',
            'blocks' => [
                '<p>Na titulní stránku se obvykle vybírá několik posledních zpráv. Metoda <code>latest()</code> je načte bez dotazu na celkový počet. Výběr redakce vrací <code>recommended()</code>, pod detailem článku se hodí <code>others()</code>, která vynechá právě čtený článek.</p>',
                [
                    'file' => 'Krátké výpisy',
                    'id' => 'sample1-1',
                    'code' => $examples->load('ecosystem/cms-news/uvodni-stranka-a-souvisejici-zpravy.txt'),
                ],
                '<p>Všechny tři výpisy lze omezit na konkrétní štítek. Pokud použijete <code>latest()</code> a <code>recommended()</code> na jedné stránce, může se čerstvě vydaný doporučený článek objevit v obou.</p>',
            ],
        ],
        'archiv-aktualit' => [
            'title' => 'Archiv aktualit',
            'blocks' => [
                '<p>Ve stránkovaném výpisu ze služby <code>PublishedNewsReadModel</code> můžete filtrovat podle data vydání, štítku, hledaného výrazu a příznaku doporučení. Zde se do archivu vybírají články z roku 2026 od nejnovějšího.</p>',
                [
                    'file' => 'Výběr podle data a štítku',
                    'id' => 'sample2-1',
                    'code' => $examples->load('ecosystem/cms-news/archiv-aktualit.txt'),
                ],
                '<p>Parametry v <code>getPagination()</code> zachovají vybraný štítek a hledaný výraz i při přechodu na další stránku. Záznamy pro aktuální stránku vrátí <code>$page-&gt;getItems()</code>.</p>',
            ],
        ],
        'detail-a-jazykove-verze' => [
            'title' => 'Detail a jazykové verze',
            'blocks' => [
                '<p>Metoda <code>record($articleId, $locale)</code> vrátí zveřejněný článek nebo <code>null</code>. Šablona může respektovat volby redakce pro zobrazení autora, data vydání, hlavního obrázku, doby čtení, štítků a sdílení.</p><p>Adresy dostupných překladů poskytne <code>languageAlternatives()</code>. Pro mapu webu vrací <code>sitemapEntries()</code> veřejné adresy s časy posledních změn.</p>',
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
                '<p>Po instalaci balíčku spusťte migrace a synchronizaci oprávnění. Jakmile <a href="' . e($urls->path('ecosystem.admin-platform')) . '#instalace">publikujete soubory administrace</a> a přidělíte oprávnění redakci, najde správu aktualit na <code>&lt;admin-base&gt;/cms/news</code>.</p>',
            ],
        ],
    ],
];
